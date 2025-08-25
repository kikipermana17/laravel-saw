<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use App\Models\Kinerja;
use App\Models\Kriteria;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SAWController extends Controller
{
    public function index(Request $request)
    {
        // Batasi akses jika perlu
        if (!in_array(Auth::user()->role, ['admin','manager'], true)) {
            abort(403);
        }

        $tahun = (int)($request->input('tahun') ?: now()->year);
        $bulan = (int)($request->input('bulan') ?: now()->month);

        // Periode awal-akhir bulan
        $awal   = Carbon::create($tahun, $bulan, 1)->startOfDay();
        $akhir  = Carbon::create($tahun, $bulan, 1)->endOfMonth()->endOfDay();

        // Ambil kriteria
        $kriterias = Kriteria::orderBy('id')->get();
        if ($kriterias->isEmpty()) {
            return view('saw.index', [
                'tahun'      => $tahun,
                'bulan'      => $bulan,
                'kriterias'  => $kriterias,
                'karyawans'  => collect(),
                'raw'        => [],
                'norm'       => [],
                'skor'       => [],
            ])->with('warning', 'Belum ada kriteria.');
        }

        // Normalisasi bobot -> sum(w) = 1
        $sumBobot = max(1e-12, (float)$kriterias->sum('bobot'));
        foreach ($kriterias as $k) {
            $k->bobot_norm = (float)$k->bobot / $sumBobot;
        }

        // Kandidat
        $karyawans = User::where('role', 'staf')->orderBy('name')->get();

        // Hari kerja (exclude Sabtu/Minggu)
        $hariKerja = $this->hitungHariKerja($awal, $akhir);

        // Ambang keterlambatan dari ENV (opsional)
        $batasMasuk = env('ATTENDANCE_BATAS_MASUK', '08:00:00'); // jam mulai
        $toleransi  = (int) env('ATTENDANCE_TOLERANSI_MENIT', 10);

        $batasPlusToleransi = function (string $tanggal) use ($batasMasuk, $toleransi): Carbon {
            // $tanggal = 'Y-m-d' (karena absensis.tanggal = DATE)
            $base = Carbon::parse($tanggal . ' ' . $batasMasuk)->timezone(config('app.timezone'));
            return $base->copy()->addMinutes($toleransi);
        };

        // Nilai mentah per user-kriteria
        $raw = []; // [user_id][kriteria_id] = float

        foreach ($karyawans as $kar) {
            // ========= ABSENSI (kolom `tanggal` = DATE) =========
            $absensi = Absensi::where('user_id', $kar->id)
                ->whereBetween('tanggal', [
                    $awal->toDateString(),   // "Y-m-d"
                    $akhir->toDateString(),  // "Y-m-d"
                ])
                ->get();

            $hadir = (int) $absensi->count();

            // Kedisiplinan dari waktu_masuk vs batas+toleransi
            $tepatCount = 0;
            foreach ($absensi as $row) {
                if (!$row->waktu_masuk) continue;

                // --- FIX: paksa ambil bagian tanggal & jam secara aman ---
                $tgl  = $this->dateString($row->tanggal);       // selalu "Y-m-d"
                $jam  = $this->timeString($row->waktu_masuk);   // selalu "H:i:s" atau null
                if (!$jam) continue; // skip jika tak bisa parse jam

                // gabungkan ke "Y-m-d H:i:s" secara tegas
                $actual = Carbon::createFromFormat('Y-m-d H:i:s', "{$tgl} {$jam}", config('app.timezone'));

                $cutoff = $batasPlusToleransi($tgl); // cutoff pakai tanggal hari itu + toleransi
                if ($actual->lte($cutoff)) {
                    $tepatCount++;
                }
            }

            $kehadiranPersen    = $hariKerja > 0 ? ($hadir / $hariKerja) * 100.0 : 0.0;
            $kedisiplinanPersen = $hadir > 0 ? ($tepatCount / max(1, $hadir)) * 100.0 : 0.0;

            // ========= KINERJA (opsional) =========
            $kinerjaRows = Kinerja::where('user_id', $kar->id)
                ->whereBetween('tanggal_evaluasi', [
                    $awal->toDateString(),    // asumsi DATE
                    $akhir->toDateString(),
                ])
                ->get();

            if ($kinerjaRows->isNotEmpty()) {
                $kinerjaAvg   = (float) round($kinerjaRows->avg('kinerja') ?? 0, 4);
                $kerjasamaAvg = (float) round($kinerjaRows->avg('kerjasama') ?? 0, 4);
                // $etosAvg      = (float) round($kinerjaRows->avg('etos_kerja') ?? 0, 4);
            } else {
                $row = Kinerja::where('user_id', $kar->id)
                    ->whereDate('tanggal_evaluasi', $akhir->toDateString())
                    ->first();
                $kinerjaAvg   = $row ? (float)$row->kinerja    : 0.0;
                $kerjasamaAvg = $row ? (float)$row->kerjasama  : 0.0;
                // $etosAvg      = $row ? (float)$row->etos_kerja : 0.0;
            }

            // Mapping kriteria berdasarkan NAMA (tanpa rumus)
            foreach ($kriterias as $krit) {
                $nama = strtolower($krit->nama);
                $val  = 0.0;
                switch ($nama) {
                    case 'kehadiran':
                        $val = $kehadiranPersen;    break;
                    case 'kedisiplinan':
                        $val = $kedisiplinanPersen; break;
                    case 'kinerja':      // opsional
                        $val = $kinerjaAvg;         break;
                    case 'kerjasama':    // opsional
                        $val = $kerjasamaAvg;       break;
                    // case 'etos_kerja':   // opsional
                    //     $val = $etosAvg;            break;
                    default:
                        $val = 0.0; // kriteria lain yang belum dimapping
                }
                $raw[$kar->id][$krit->id] = (float) round($val, 6);
            }
        }

        // ========= Normalisasi SAW (benefit/cost) =========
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
                        $n = 0.0;
                    } else {
                        $n = $minX > 0 ? $minX / $x : (1.0 / (1.0 + $x));
                    }
                }
                $norm[$kar->id][$krit->id] = (float) round($n, 6);
            }
        }

        // ========= Agregasi Skor =========
        $skor = []; // [user_id] => float
        foreach ($karyawans as $kar) {
            $s = 0.0;
            foreach ($kriterias as $krit) {
                $s += ($norm[$kar->id][$krit->id] ?? 0.0) * (float) $krit->bobot_norm;
            }
            $skor[$kar->id] = (float) round($s, 6);
        }
        arsort($skor);

        return view('saw.index', compact(
            'tahun', 'bulan', 'kriterias', 'karyawans', 'raw', 'norm', 'skor'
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

    /**
     * Pastikan output selalu "Y-m-d" meskipun input berupa DATE, DATETIME, atau Carbon.
     */
    private function dateString($value): string
    {
        if ($value instanceof Carbon) return $value->toDateString();
        try {
            return Carbon::parse((string)$value)->toDateString();
        } catch (\Throwable $e) {
            // fallback kasar; asumsi sudah Y-m-d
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
