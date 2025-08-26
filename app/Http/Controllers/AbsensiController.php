<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Absensi;
use App\Models\LokasiAbsen;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PengajuanCuti;
use App\Exports\AbsensiExport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\LuxandApiService;
use Illuminate\Support\Facades\Log;
use App\Services\LokasiAbsenService;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    private $luxandService;

    public function __construct(LuxandApiService $luxandService)
    {
        $this->middleware('auth');
        $this->luxandService = $luxandService;
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->isKaryawan()) {
            $absensiList = Absensi::where('user_id', $user->id)
                ->orderBy('tanggal', 'desc')
                // ->paginate(10);
                ->get();
        } else {
            $absensiList = Absensi::with('user')
                ->orderBy('tanggal', 'desc')
                // ->paginate(10);
                ->get();
        }

        return view('absensi.index', compact('absensiList'));
    }

    public function create()
    {
        $user = auth()->user();

        // Cek jika user sedang dalam masa cuti
        $cutiAktif = $this->checkActiveCuti($user->id);
        if ($cutiAktif) {
            return redirect()->route('absensi.index')->withErrors([
                'error' => "Anda sedang dalam masa {$cutiAktif->type} dari tanggal {$cutiAktif->tanggal_mulai->format('d/m/Y')} sampai {$cutiAktif->tanggal_selesai->format('d/m/Y')}. Tidak bisa melakukan absensi."
            ]);
        }

        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();

        // Ambil lokasi aktif (id, nama, lat, lng, radius) untuk dipakai front-end
        $lokasiAktif = LokasiAbsen::where('aktif', true)
            ->get(['id', 'nama', 'latitude', 'longitude', 'radius_meter']);

        return view('absensi.create', compact('absensiHariIni', 'lokasiAktif'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto' => 'required',
            'tipe' => 'required|in:masuk,keluar',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'akurasi' => 'nullable|numeric|min:0'
        ]);

        $lat = (float) $request->input('latitude');
        $lng = (float) $request->input('longitude');

        // Validasi geofence (hanya jika ada lokasi aktif)
        $lokasiService = app(LokasiAbsenService::class);
        $cek = $lokasiService->cekDiDalamZona($lat, $lng);
        if (!$cek['boleh']) {
            return back()->withErrors([
                'error' => $cek['pesan'] ?? 'Lokasi tidak valid untuk absensi.'
            ])->withInput();
        }

        $user = auth()->user();

        // Check if user has active leave/permission
        $cutiAktif = $this->checkActiveCuti($user->id);
        if ($cutiAktif) {
            return back()->withErrors([
                'error' => "Anda sedang dalam masa {$cutiAktif->type} dari tanggal {$cutiAktif->tanggal_mulai->format('d/m/Y')} sampai {$cutiAktif->tanggal_selesai->format('d/m/Y')}. Tidak bisa melakukan absensi."
            ]);
        }

        if (!$user->luxand_uuid) {
            return back()->withErrors([
                'error' => 'Wajah Anda belum terdaftar. Silakan hubungi admin.'
            ]);
        }

        // Ubah base64 menjadi file
        $imageData = $request->input('foto');
        if (strpos($imageData, 'data:image') !== 0) {
            return back()->withErrors('Format foto tidak sesuai.');
        }
        $base64image = preg_replace('#^data:image/\w+;base64,#i', '', $imageData);
        $namaFoto = 'absensi_' . $user->id . '_' . time() . '.jpg';
        $pathFoto = 'public/absensi/' . $namaFoto;
        Storage::makeDirectory('public/absensi');
        $fullPath = storage_path('app/' . $pathFoto);
        file_put_contents($fullPath, base64_decode($base64image));

        // Kenali wajah
        // $hasilPengenalan = $this->luxandService->kenaliWajah($fullPath);
        $hasilPengenalan = app('App\Services\LuxandApiService')->kenaliWajah($fullPath);

        if (!$hasilPengenalan || !is_array($hasilPengenalan) || empty($hasilPengenalan)) {
            Storage::delete($pathFoto);
            return back()->withErrors('Wajah tidak dapat dikenali.');
        }

        // Cek apakah wajah cocok
        $threshold = 0.85;
        $wajahCocok = false;
        foreach ($hasilPengenalan as $face) {
            if (isset($face['uuid']) && $face['uuid'] === $user->luxand_uuid && isset($face['probability']) && $face['probability'] >= $threshold) {
                $wajahCocok = true;
                break;
            }
        }

        if (!$wajahCocok) {
            Storage::delete($pathFoto);
            return back()->withErrors([
                'error' => 'Wajah tidak cocok dengan data yang terdaftar.'
            ]);
        }

        // Proses absensi
        $tanggalHariIni = today();
        $waktuSekarang = now()->format('H:i:s');

        $absensi = Absensi::firstOrCreate(
            [
                'user_id' => $user->id,
                'tanggal' => $tanggalHariIni
            ],
            [
                'status' => 'hadir'
            ]
        );

        if ($request->tipe === 'masuk') {
            if ($absensi->waktu_masuk) {
                Storage::delete($pathFoto);
                return redirect()->back()->withErrors([
                    'error' => 'Anda sudah melakukan absensi masuk hari ini.'
                ]);
            }

            // Cek keterlambatan (batas jam 08:00)
            $batasWaktu = Carbon::createFromTime(8, 0, 0); // 08:00:00
            $waktuMasuk = Carbon::now(); // Current time

            $status = $waktuMasuk->gt($batasWaktu) ? 'terlambat' : 'hadir';

            Log::debug('Updating with:', [
                'waktu_masuk' => $waktuSekarang,
                'status' => $status,
                'foto_masuk' => $namaFoto
            ]);

            $absensi->update([
                'waktu_masuk' => $waktuSekarang,
                'status' => $status,
                'foto_masuk' => $namaFoto
            ]);

            $pesan = $status === 'terlambat' ?
                'Absensi masuk berhasil. Anda terlambat.' :
                'Absensi masuk berhasil.';
        } else { // keluar
            if (!$absensi->waktu_masuk) {
                Storage::delete($pathFoto);
                return redirect()->back()->withErrors([
                    'error' => 'Anda belum melakukan absensi masuk.'
                ]);
            }

            if ($absensi->waktu_keluar) {
                Storage::delete($pathFoto);
                return redirect()->back()->withErrors([
                    'error' => 'Anda sudah melakukan absensi keluar hari ini.'
                ]);
            }

            $absensi->update([
                'waktu_keluar' => $waktuSekarang,
                'foto_keluar' => $namaFoto
            ]);

            $pesan = 'Absensi keluar berhasil.';
        }

        return redirect()->route('absensi.index')->with('success', $pesan);
    }

    public function show($id)
    {
        $absensi = Absensi::with('user')->findOrFail($id);
        return view('absensi.show', compact('absensi'));
    }

    public function laporanHarian(Request $request)
    {
        $tanggal = $request->get('tanggal', today()->format('Y-m-d'));

        $absensiList = Absensi::with('user')
            ->whereDate('tanggal', $tanggal)
            ->orderBy('waktu_masuk')
            ->get();

        return view('absensi.laporan-harian', compact('absensiList', 'tanggal'));
    }

    public function laporanBulanan(Request $request)
    {
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);

        $absensiAll = Absensi::with('user')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('absensi.laporan-bulanan', compact('absensiAll', 'bulan', 'tahun'));
    }

    public function recognize(Request $request)
    {
        $user = auth()->user();

        // Check if user has active leave/permission
        $cutiAktif = $this->checkActiveCuti($user->id);
        if ($cutiAktif) {
            return response()->json([
                'success' => false,
                'message' => "Anda sedang dalam masa {$cutiAktif->type} sampai tanggal {$cutiAktif->tanggal_selesai->format('d/m/Y')}."
            ]);
        }

        if (!$user->luxand_uuid) {
            return response()->json(['success' => false, 'message' => 'Wajah Anda belum terdaftar.']);
        }
        $imageData = $request->input('image');
        if (!$imageData) {
            return response()->json(['success' => false, 'message' => 'Foto tidak terkirim.']);
        }
        try {
            // Decode dan simpan file sementara
            $base64image = preg_replace('#^data:image/\w+;base64,#i', '', $imageData);
            $filename = 'absensi_webcam_' . $user->id . '_' . time() . '_' . Str::random(5) . '.jpg';
            Storage::makeDirectory('public/absensi');
            $filepath = storage_path('app/public/absensi/' . $filename);
            file_put_contents($filepath, base64_decode($base64image));

            // Recognize
            $hasil = app('App\Services\LuxandApiService')->kenaliWajah($filepath);

            // Hapus file sementara
            @unlink($filepath);

            // Cek hasil (pastikan Luxand response berupa array list face)
            if (!$hasil || !is_array($hasil) || count($hasil) == 0) {
                return response()->json(['success' => false, 'message' => 'Wajah tidak dikenali.']);
            }
            $found = null;
            foreach ($hasil as $face) {
                if (isset($face['uuid']) && $face['uuid'] === $user->luxand_uuid) {
                    $found = $face;
                    break;
                }
            }
            if (!$found) {
                return response()->json(['success' => false, 'message' => 'Wajah tidak cocok dengan data Anda.']);
            }
            return response()->json([
                'success' => true,
                'face' => [
                    'probability' => $found['probability'],
                    'name' => $found['name'] ?? null
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function tandaiAlpaManual()
    {
        $hariIni = Carbon::today()->toDateString();
        $jamSekarang = Carbon::now()->format('H:i:s');

        if ($jamSekarang < '17:00:00') {
            return redirect()->back()->with('error', 'Aksi ini hanya bisa dilakukan setelah jam 17:00');
        }

        $userSudahAbsen = Absensi::whereDate('tanggal', $hariIni)->pluck('user_id')->toArray();
        $userSemua = User::where('role', 'staf')->pluck('id')->toArray();
        $userBelumAbsen = array_diff($userSemua, $userSudahAbsen);

        foreach ($userBelumAbsen as $userId) {

            // Cek jika user sedang dalam masa cuti sebelum membuat absensi
            $cutiAktif = $this->checkActiveCuti($userId, $hariIni);

            if (!$cutiAktif) {
                Absensi::create([
                    'user_id' => $userId,
                    'tanggal' => $hariIni,
                    'jam_masuk' => null,
                    'jam_keluar' => null,
                    'status' => 'alpa',
                ]);
            }
        }

        return redirect()->back()->with('success', 'Karyawan yang belum absen ditandai sebagai alpa.');
    }

    private function checkActiveCuti($userId, $tanggal = null)
    {
        $tanggal = $tanggal ? Carbon::parse($tanggal) : now();

        return PengajuanCuti::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->where('tanggal_mulai', '<=', $tanggal->format('Y-m-d'))
            ->where('tanggal_selesai', '>=', $tanggal->format('Y-m-d'))
            ->first();
    }

    public function exportExcel(Request $request)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isManager()) {
            abort(403);
        }

        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun');

        $absensiAll = Absensi::with('user')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'asc')
            ->get();

        return Excel::download(new AbsensiExport($absensiAll, $bulan, $tahun), "Laporan_Absensi_{$bulan}_{$tahun}.xlsx");
    }

    public function exportPdf(Request $request)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isManager()) {
            abort(403);
        }

        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun');

        $absensiAll = Absensi::with('user')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'asc')
            ->get();

        $pdf = PDF::loadView('absensi.exports.pdf', [
            'absensiAll' => $absensiAll,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream("Laporan_Absensi_{$bulan}_{$tahun}.pdf");
    }
}
