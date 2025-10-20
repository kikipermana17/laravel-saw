<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->dashboardAdmin($request);
        } elseif ($user->isManager()) {
            return $this->dashboardManager($request);
        } else {
            return $this->dashboardKaryawan();
        }
    }

    private function dashboardAdmin(Request $request)
    {
        // Get filter parameters
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);

        $totalKaryawan = User::where('role', 'staf')->count();
        $totalManager = User::where('role', 'manager')->count();
        $absensiHariIni = Absensi::whereDate('tanggal', today())->count();
        $karyawanHadir = Absensi::whereDate('tanggal', today())
            ->whereIn('status', ['hadir', 'terlambat'])
            ->count();

        // Data untuk chart absensi berdasarkan filter
        $statistikAbsensiBulanIni = $this->getStatistikAbsensiBulanIni($bulan, $tahun);

        return view('dashboard.admin', compact(
            'totalKaryawan',
            'totalManager',
            'absensiHariIni',
            'karyawanHadir',
            'statistikAbsensiBulanIni',
            'bulan',
            'tahun'
        ));
    }

    private function dashboardManager(Request $request)
    {
        // Get filter parameters
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);

        $totalKaryawan = User::where('role', 'staf')->count();
        $absensiHariIni = Absensi::whereDate('tanggal', today())->count();
        $karyawanTerlambat = Absensi::whereDate('tanggal', today())
            ->where('status', 'terlambat')
            ->count();

        // Data untuk chart absensi berdasarkan filter
        $statistikAbsensiBulanIni = $this->getStatistikAbsensiBulanIni($bulan, $tahun);

        return view('dashboard.manager', compact(
            'totalKaryawan',
            'absensiHariIni',
            'karyawanTerlambat',
            'statistikAbsensiBulanIni',
            'bulan',
            'tahun'
        ));
    }

    private function dashboardKaryawan()
    {
        $user = auth()->user();
        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();

        $totalAbseniBulanIni = Absensi::where('user_id', $user->id)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();

        return view('dashboard.karyawan', compact(
            'absensiHariIni',
            'totalAbseniBulanIni',
            // 'rankingBulanLalu'
        ));
    }

    /**
     * Get statistics for attendance chart for specific month and year
     */
    private function getStatistikAbsensiBulanIni($bulan = null, $tahun = null)
    {
        $currentMonth = $bulan ?: now()->month;
        $currentYear = $tahun ?: now()->year;

        // Get daily attendance count for specified month
        $absensiHarian = Absensi::select(
                DB::raw('DAY(tanggal) as day'),
                DB::raw('COUNT(*) as total_absensi'),
                DB::raw('SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir'),
                DB::raw('SUM(CASE WHEN status = "terlambat" THEN 1 ELSE 0 END) as terlambat'),
                DB::raw('SUM(CASE WHEN status = "izin" THEN 1 ELSE 0 END) as izin'),
                DB::raw('SUM(CASE WHEN status = "sakit" THEN 1 ELSE 0 END) as sakit'),
                DB::raw('SUM(CASE WHEN status = "cuti" THEN 1 ELSE 0 END) as cuti'),
                DB::raw('SUM(CASE WHEN status = "alpa" THEN 1 ELSE 0 END) as alpa')
            )
            ->whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->groupBy(DB::raw('DAY(tanggal)'))
            ->orderBy('day')
            ->get();

        // Get monthly summary
        $ringkasanBulanan = Absensi::select(
                DB::raw('COUNT(*) as total_absensi'),
                DB::raw('SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir'),
                DB::raw('SUM(CASE WHEN status = "terlambat" THEN 1 ELSE 0 END) as terlambat'),
                DB::raw('SUM(CASE WHEN status = "izin" THEN 1 ELSE 0 END) as izin'),
                DB::raw('SUM(CASE WHEN status = "sakit" THEN 1 ELSE 0 END) as sakit'),
                DB::raw('SUM(CASE WHEN status = "cuti" THEN 1 ELSE 0 END) as cuti'),
                DB::raw('SUM(CASE WHEN status = "alpa" THEN 1 ELSE 0 END) as alpa')
            )
            ->whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->first();

        // Get top 5 employees with most attendance this month
        $karyawanTerbanyakAbsen = Absensi::with('user')
            ->select('user_id', DB::raw('COUNT(*) as total_kehadiran'))
            ->whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->whereIn('status', ['hadir', 'terlambat'])
            ->groupBy('user_id')
            ->orderByDesc('total_kehadiran')
            ->limit(5)
            ->get();

        // Get month name
        $monthName = \DateTime::createFromFormat('!m', $currentMonth)->format('F');

        return [
            'absensi_harian' => $absensiHarian,
            'ringkasan_bulanan' => $ringkasanBulanan,
            'karyawan_terbanyak_absen' => $karyawanTerbanyakAbsen,
            'bulan' => $currentMonth,
            'tahun' => $currentYear,
            'nama_bulan' => $monthName
        ];
    }
}
