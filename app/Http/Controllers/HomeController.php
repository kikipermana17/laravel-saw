<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            return $this->dashboardAdmin();
        } elseif ($user->isManager()) {
            return $this->dashboardManager();
        } else {
            return $this->dashboardKaryawan();
        }
    }

    private function dashboardAdmin()
    {
        $totalKaryawan = User::where('role', 'staf')->count();
        $totalManager = User::where('role', 'manager')->count();
        $absensiHariIni = Absensi::whereDate('tanggal', today())->count();
        $karyawanHadir = Absensi::whereDate('tanggal', today())
            ->whereIn('status', ['hadir', 'terlambat'])
            ->count();

        return view('dashboard.admin', compact(
            'totalKaryawan', 
            'totalManager', 
            'absensiHariIni', 
            'karyawanHadir'
        ));
    }

    private function dashboardManager()
    {
        $totalKaryawan = User::where('role', 'staf')->count();
        $absensiHariIni = Absensi::whereDate('tanggal', today())->count();
        $karyawanTerlambat = Absensi::whereDate('tanggal', today())
            ->where('status', 'terlambat')
            ->count();

        return view('dashboard.manager', compact(
            'totalKaryawan', 
            'absensiHariIni', 
            'karyawanTerlambat'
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
}
