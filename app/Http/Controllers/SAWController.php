<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kinerja;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Kriteria;
use App\Models\SkorKaryawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SAWController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        // Default ke bulan dan tahun saat ini
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);

        // Validasi input
        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }
        if ($tahun < 2020 || $tahun > now()->year) {
            $tahun = now()->year;
        }

        // Cek apakah user memiliki akses
        if (!Auth::user()->role == 'admin' || !Auth::user()->role == 'manager') {
            abort(403);
        }

        // Ambil semua kriteria
        $kriteria = Kriteria::all();
        
        if ($kriteria->isEmpty()) {
            return view('saw.index', [
                'error' => 'Belum ada kriteria yang didefinisikan. Silakan tambahkan kriteria terlebih dahulu.',
                'bulan' => $bulan,
                'tahun' => $tahun
            ]);
        }

        // Validasi total bobot kriteria harus = 1
        $totalBobot = $kriteria->sum('bobot');
        if (abs($totalBobot - 1.0) > 0.01) {
            return view('saw.index', [
                'error' => "Total bobot kriteria harus sama dengan 1.0. Saat ini total bobot = {$totalBobot}",
                'bulan' => $bulan,
                'tahun' => $tahun
            ]);
        }

        // Ambil semua karyawan (staf) yang aktif
        $karyawan = User::where('role', 'staf')
            ->where('status_aktif', true)
            ->get();

        if ($karyawan->isEmpty()) {
            return view('saw.index', [
                'error' => 'Tidak ada karyawan aktif yang ditemukan.',
                'bulan' => $bulan,
                'tahun' => $tahun
            ]);
        }

        // Cek apakah semua karyawan sudah memiliki data kinerja untuk bulan tersebut
        $tanggalEvaluasi = Carbon::create($tahun, $bulan, 30)->format('Y-m-d');
        $karyawanTanpaKinerja = [];

        foreach ($karyawan as $k) {
            $kinerjaData = Kinerja::where('user_id', $k->id)
                ->whereDate('tanggal_evaluasi', $tanggalEvaluasi)
                ->first();
            
            if (!$kinerjaData) {
                $karyawanTanpaKinerja[] = $k->name;
            }
        }

        if (!empty($karyawanTanpaKinerja)) {
            $namaKaryawan = implode(', ', $karyawanTanpaKinerja);
            return view('saw.index', [
                'error' => "Data kinerja dan kerjasama untuk bulan {$bulan}/{$tahun} belum lengkap. Karyawan yang belum dinilai: {$namaKaryawan}",
                'bulan' => $bulan,
                'tahun' => $tahun
            ]);
        }

        // Proses perhitungan SAW
        $hasilSAW = $this->hitungSAW($karyawan, $kriteria, $bulan, $tahun);

        return view('saw.index', compact('hasilSAW', 'bulan', 'tahun', 'kriteria'));
    }

    private function hitungSAW($karyawan, $kriteria, $bulan, $tahun)
    {
        $dataKaryawan = [];
        $tanggalEvaluasi = Carbon::create($tahun, $bulan, 30)->format('Y-m-d');

        // Hitung nilai untuk setiap karyawan
        foreach ($karyawan as $k) {
            $nilai = [];
            
            // 1. Kriteria Kehadiran (dari data absensi)
            $totalHariKerja = $this->getTotalHariKerja($bulan, $tahun);
            $jumlahHadir = Absensi::where('user_id', $k->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->whereIn('status', ['hadir', 'terlambat'])
                ->count();
            
            $nilai['kehadiran'] = $totalHariKerja > 0 ? ($jumlahHadir / $totalHariKerja) * 100 : 0;

            // 2. Kriteria Kedisiplinan (dari status kehadiran)
            $jumlahTepat = Absensi::where('user_id', $k->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->where('status', 'hadir')
                ->count();
            
            $nilai['kedisiplinan'] = $jumlahHadir > 0 ? ($jumlahTepat / $jumlahHadir) * 100 : 0;

            // 3. Kriteria Kinerja (dari data kinerja)
            $kinerjaData = Kinerja::where('user_id', $k->id)
                ->whereDate('tanggal_evaluasi', $tanggalEvaluasi)
                ->first();
            
            $nilai['kinerja'] = $kinerjaData ? $kinerjaData->nilai_kinerja : 0;

            // 4. Kriteria Kerjasama (dari data kinerja)
            $nilai['kerjasama'] = $kinerjaData ? $kinerjaData->nilai_kerjasama : 0;

            $dataKaryawan[] = [
                'user' => $k,
                'nilai' => $nilai,
                'kinerja_data' => $kinerjaData
            ];
        }

        // Normalisasi nilai
        $nilaiTernormalisasi = $this->normalisasiNilai($dataKaryawan, $kriteria);

        // Hitung skor akhir SAW
        $hasilAkhir = [];
        foreach ($nilaiTernormalisasi as $data) {
            $skorAkhir = 0;
            foreach ($kriteria as $k) {
                $namaKriteria = strtolower($k->nama);
                $skorAkhir += $data['nilai_normalisasi'][$namaKriteria] * $k->bobot;
            }

            $hasilAkhir[] = [
                'user' => $data['user'],
                'nilai_asli' => $data['nilai_asli'],
                'nilai_normalisasi' => $data['nilai_normalisasi'],
                'skor_akhir' => $skorAkhir,
                'kinerja_data' => $data['kinerja_data']
            ];
        }

        // Urutkan berdasarkan skor tertinggi
        usort($hasilAkhir, function($a, $b) {
            return $b['skor_akhir'] <=> $a['skor_akhir'];
        });

        return $hasilAkhir;
    }

    private function normalisasiNilai($dataKaryawan, $kriteria)
    {
        $nilaiTernormalisasi = [];

        // Cari nilai maksimal dan minimal untuk setiap kriteria
        $maxMin = [];
        foreach ($kriteria as $k) {
            $namaKriteria = strtolower($k->nama);
            $nilaiKriteria = array_column(array_column($dataKaryawan, 'nilai'), $namaKriteria);
            $maxMin[$namaKriteria] = [
                'max' => max($nilaiKriteria),
                'min' => min($nilaiKriteria)
            ];
        }

        // Normalisasi setiap nilai
        foreach ($dataKaryawan as $data) {
            $nilaiNormalisasi = [];
            
            foreach ($kriteria as $k) {
                $namaKriteria = strtolower($k->nama);
                $nilaiAsli = $data['nilai'][$namaKriteria];
                $max = $maxMin[$namaKriteria]['max'];
                $min = $maxMin[$namaKriteria]['min'];

                if ($k->type === 'benefit') {
                    // Untuk kriteria benefit: semakin tinggi semakin baik
                    $nilaiNormalisasi[$namaKriteria] = $max > 0 ? $nilaiAsli / $max : 0;
                } else {
                    // Untuk kriteria cost: semakin rendah semakin baik
                    $nilaiNormalisasi[$namaKriteria] = $nilaiAsli > 0 ? $min / $nilaiAsli : 0;
                }
            }

            $nilaiTernormalisasi[] = [
                'user' => $data['user'],
                'nilai_asli' => $data['nilai'],
                'nilai_normalisasi' => $nilaiNormalisasi,
                'kinerja_data' => $data['kinerja_data']
            ];
        }

        return $nilaiTernormalisasi;
    }

    private function getTotalHariKerja($bulan, $tahun)
    {
        // Hitung total hari kerja dalam bulan (exclude Sabtu dan Minggu)
        $tanggalAwal = Carbon::create($tahun, $bulan, 1);
        $tanggalAkhir = $tanggalAwal->copy()->endOfMonth();
        
        $totalHariKerja = 0;
        $current = $tanggalAwal->copy();
        
        while ($current->lte($tanggalAkhir)) {
            // Senin = 1, Sabtu = 6, Minggu = 0
            if ($current->dayOfWeek !== 0 && $current->dayOfWeek !== 6) {
                $totalHariKerja++;
            }
            $current->addDay();
        }
        
        return $totalHariKerja;
    }

    public function detail(Request $request, $userId)
    {
        if (!Auth::user()->role == 'admin' || !Auth::user()->role == 'manager') {
            abort(403);
        }

        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);
        
        $karyawan = User::where('id', $userId)
            ->where('role', 'staf')
            ->where('status_aktif', true)
            ->firstOrFail();

        // Ambil data absensi untuk bulan tersebut
        $absensiData = Absensi::where('user_id', $userId)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal')
            ->get();

        // Ambil data kinerja
        $tanggalEvaluasi = Carbon::create($tahun, $bulan, 30)->format('Y-m-d');
        $kinerjaData = Kinerja::where('user_id', $userId)
            ->whereDate('tanggal_evaluasi', $tanggalEvaluasi)
            ->with('evaluator')
            ->first();

        // Hitung statistik
        $totalHariKerja = $this->getTotalHariKerja($bulan, $tahun);
        $jumlahHadir = $absensiData->whereIn('status', ['hadir', 'terlambat'])->count();
        $jumlahTepat = $absensiData->where('status', 'hadir')->count();
        $jumlahTerlambat = $absensiData->where('status', 'terlambat')->count();
        $jumlahAlpa = $totalHariKerja - $jumlahHadir;

        $statistik = [
            'total_hari_kerja' => $totalHariKerja,
            'jumlah_hadir' => $jumlahHadir,
            'jumlah_tepat' => $jumlahTepat,
            'jumlah_terlambat' => $jumlahTerlambat,
            'jumlah_alpa' => $jumlahAlpa,
            'persentase_kehadiran' => $totalHariKerja > 0 ? ($jumlahHadir / $totalHariKerja) * 100 : 0,
            'persentase_kedisiplinan' => $jumlahHadir > 0 ? ($jumlahTepat / $jumlahHadir) * 100 : 0,
            'persentase_kinerja' => $kinerjaData ? $kinerjaData->nilai_kinerja : 0,
            'persentase_kerjasama' => $kinerjaData ? $kinerjaData->nilai_kerjasama : 0
        ];

        return view('saw.show', compact(
            'karyawan', 'absensiData', 'kinerjaData', 'statistik', 'bulan', 'tahun'
        ));
    }
}
