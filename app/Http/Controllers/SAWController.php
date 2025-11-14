<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Absensi;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use App\Models\PengajuanCuti;
use Illuminate\Support\Facades\Auth;

class SAWController extends Controller
{
    public function index(Request $request)
    {
        // Batasi akses
        if (!in_array(Auth::user()->role, ['admin','manager'], true)) {
            abort(403);
        }

        $tahun = (int)($request->input('tahun') ?: now()->year);
        $bulan = (int)($request->input('bulan') ?: now()->month);

        // Periode awal-akhir bulan
        $awal   = Carbon::create($tahun, $bulan, 1)->startOfDay();
        $akhir  = Carbon::create($tahun, $bulan, 1)->endOfMonth()->endOfDay();

        // Hari kerja (exclude Sabtu/Minggu)
        $hariKerja = $this->hitungHariKerja($awal, $akhir);

        // Ambil kriteria
        $kriterias = Kriteria::orderBy('id')->get();
        if ($kriterias->isEmpty()) {
            return view('saw.index', [
                'tahun'     => $tahun,
                'bulan'     => $bulan,
                'kriterias' => $kriterias,
                'karyawans' => collect(),
                'raw'       => [],
                'norm'      => [],
                'skor'      => [],
                'dividers'  => [],
                'divTypes'  => [],
                'ranking'   => collect(),
                'hariKerja' => 0,
            ]);
        }

        // Normalisasi bobot -> sum(w) = 1
        $sumBobot = max(1e-12, (float)$kriterias->sum('bobot'));
        foreach ($kriterias as $k) {
            $k->bobot_norm = (float)$k->bobot / $sumBobot;
        }

        // Kandidat staf
        $karyawans = User::where('role', 'staf')->orderBy('name')->get();

        // Ambang keterlambatan dari ENV
        $batasMasuk = env('ATTENDANCE_BATAS_MASUK', '08:00:00'); // jam mulai
        $toleransi  = (int) env('ATTENDANCE_TOLERANSI_MENIT', 10);

        $batasPlusToleransi = function (string $tanggal) use ($batasMasuk, $toleransi): Carbon {
            $base = Carbon::parse($tanggal . ' ' . $batasMasuk)->timezone(config('app.timezone'));
            return $base->copy()->addMinutes($toleransi);
        };

        // NILAI MENTAH (raw)
        $raw = []; // [user_id][kriteria_id] = float
        foreach ($karyawans as $kar) {
            // Absensi periode ini
            $absensi = Absensi::where('user_id', $kar->id)
                ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
                ->get();

            // Hanya record yang benar-benar hadir (hadir / terlambat)
            // tambahkan izin/sakit jika tidak ingin tidak dianggap absen ['hadir', 'terlambat', 'izin', 'sakit']
            $absensiHadir = $absensi->whereIn('status', ['hadir', 'terlambat']);

            $hadir = (int) $absensiHadir->count();

            // Kedisiplinan: waktu_masuk <= batas + toleransi, dihitung dari yang hadir saja
            $tepatCount = 0;
            foreach ($absensiHadir as $row) {
                if (!$row->waktu_masuk) continue;

                $tgl = $this->dateString($row->tanggal);       // "Y-m-d"
                $jam = $this->timeString($row->waktu_masuk);   // "H:i:s" atau null
                if (!$jam) continue;

                $actual = Carbon::createFromFormat('Y-m-d H:i:s', "{$tgl} {$jam}", config('app.timezone'));
                $cutoff = $batasPlusToleransi($tgl);

                if ($actual->lte($cutoff)) {
                    $tepatCount++;
                }
            }

            // - kehadiranPersen = (hari hadir / hari kerja) * 100
            // - kedisiplinanPersen = (hadir tepat waktu / hari hadir) * 100
            $kehadiranPersen    = $hariKerja > 0 ? ($hadir / $hariKerja) * 100.0 : 0.0;
            $kedisiplinanPersen = $hadir > 0 ? ($tepatCount / max(1, $hadir)) * 100.0 : 0.0;

            $cutiHari = $this->hitungCutiHari($kar->id, $awal, $akhir);

            // Mapping kriteria berdasarkan NAMA
            foreach ($kriterias as $krit) {
                $nama = strtolower($krit->nama);
                $val  = 0.0;
                switch ($nama) {
                    case 'kehadiran':    $val = $kehadiranPersen;    break;
                    case 'kedisiplinan': $val = $kedisiplinanPersen; break;
                    case 'cuti':         $val = (float) $cutiHari;   break; // COST
                    default:             $val = 0.0;
                }
                $raw[$kar->id][$krit->id] = (float) round($val, 6);
            }
        }

        // Pembagi Normalisasi
        // MAX untuk benefit, MIN untuk cost
        $dividers = [];   // [kriteria_id] => float
        $divTypes = [];   // [kriteria_id] => 'max'|'min'
        foreach ($kriterias as $krit) {
            $kolom = [];
            foreach ($karyawans as $kar) {
                $kolom[] = (float) ($raw[$kar->id][$krit->id] ?? 0.0);
            }
            $maxX = count($kolom) ? max($kolom) : 0.0;
            $minX = count($kolom) ? min($kolom) : 0.0;

            $type = ($krit->type === 'cost') ? 'min' : 'max';
            $divTypes[$krit->id] = $type;
            $dividers[$krit->id] = ($type === 'max') ? $maxX : $minX;
        }

        // Normalisasi SAW (benefit/cost)
        $norm = []; // [user_id][kriteria_id] = float
        foreach ($kriterias as $krit) {
            $kolom = [];
            foreach ($karyawans as $kar) {
                $kolom[] = (float) ($raw[$kar->id][$krit->id] ?? 0.0);
            }
            $maxX = count($kolom) ? max($kolom) : 0.0;
            $minX = count($kolom) ? min($kolom) : 0.0;

            foreach ($karyawans as $kar) {
                $x = (float) ($raw[$kar->id][$krit->id] ?? 0.0);
                if ($krit->type === 'benefit') {
                    $n = $maxX > 0 ? $x / $maxX : 0.0;
                } else { // cost
                    if ($x <= 0.0) {
                        $n = 1.0;
                    } else {
                        $n = $minX > 0 ? $minX / $x : (1.0 / (1.0 + $x));
                    }
                }
                $norm[$kar->id][$krit->id] = (float) round($n, 6);
            }
        }

        // Agregasi Skor
        $skor = []; // [user_id] => float
        foreach ($karyawans as $kar) {
            $s = 0.0;
            foreach ($kriterias as $krit) {
                $s += ($norm[$kar->id][$krit->id] ?? 0.0) * (float) $krit->bobot_norm;
            }
            $skor[$kar->id] = (float) round($s, 6);
        }
        arsort($skor); // descending

        // Bentuk $ranking untuk view
        $ranking = collect();
        foreach ($skor as $uid => $score) {
            $user = $karyawans->firstWhere('id', $uid) ?: User::find($uid);
            if ($user) {
                $ranking->push([
                    'user'  => $user,
                    'score' => $score,
                ]);
            }
        }

        return view('saw.index', compact(
            'tahun',
            'bulan',
            'kriterias',
            'karyawans',
            'raw',
            'norm',
            'skor',
            'dividers',
            'divTypes',
            'ranking',
            'hariKerja'
        ));
    }

    private function hitungHariKerja(Carbon $awal, Carbon $akhir): int
    {
        $hari = 0; $c = $awal->copy();
        while ($c->lte($akhir)) {
            if (!in_array($c->dayOfWeekIso, [6, 7], true)) {
                $hari++;
            }
            $c->addDay();
        }
        return $hari;
    }

    // Hitung total hari cuti Disetujui yang overlap dengan periode.
    private function hitungCutiHari(int $userId, Carbon $awal, Carbon $akhir): int
    {
        $rows = PengajuanCuti::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->where(function ($q) use ($awal, $akhir) {
                $a = $awal->toDateString();
                $b = $akhir->toDateString();

                $q->whereBetween('tanggal_mulai', [$a, $b])
                ->orWhereBetween('tanggal_selesai', [$a, $b])
                ->orWhere(function ($qq) use ($a, $b) {
                    $qq->where('tanggal_mulai', '<=', $a)
                        ->where('tanggal_selesai', '>=', $b);
                });
            })
            ->get();

        $total = 0;
        foreach ($rows as $r) {
            // cast ke Carbon
            $mulai   = $r->tanggal_mulai instanceof Carbon ? $r->tanggal_mulai->copy() : Carbon::parse($r->tanggal_mulai);
            $selesai = $r->tanggal_selesai instanceof Carbon ? $r->tanggal_selesai->copy() : Carbon::parse($r->tanggal_selesai);

            // trim ke jendela penilaian
            if ($mulai->lt($awal))   $mulai = $awal->copy();
            if ($selesai->gt($akhir)) $selesai = $akhir->copy();

            if ($selesai->lt($mulai)) continue;

            $total += $mulai->diffInDays($selesai) + 1; // inklusif
        }
        return $total;
    }

    /**
     * Pastikan output "Y-m-d".
     */
    private function dateString($value): string
    {
        if ($value instanceof Carbon) return $value->toDateString();
        try {
            return Carbon::parse((string)$value)->toDateString();
        } catch (\Throwable $e) {
            return (string)$value;
        }
    }

    /**
     * Kembalikan jam dalam format "H:i:s" dari input yang bisa berupa:
     * - "HH:MM" / "HH:MM:SS"
     * - DATETIME "Y-m-d H:i:s"
     * - Carbon
     * Return null jika tak bisa di-parse.
     */
    private function timeString($value): ?string
    {
        if (!$value) return null;

        // Sudah time?
        if (is_string($value) && preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $value)) {
            return strlen($value) === 5 ? $value . ':00' : $value;
        }

        try {
            $c = $value instanceof Carbon ? $value : Carbon::parse((string)$value);
            return $c->format('H:i:s');
        } catch (\Throwable $e) {
            return null;
        }
    }
}
