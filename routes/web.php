<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KaryawanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function() {
    // Absensi routes
    Route::resource('absensi', AbsensiController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/absensi/recognize', [AbsensiController::class, 'recognize'])->name('absensi.recognize');
    Route::get('absensi/laporan/harian', [AbsensiController::class, 'laporanHarian'])->name('absensi.laporan-harian');
    Route::get('absensi/laporan/bulanan', [AbsensiController::class, 'laporanBulanan'])->name('absensi.laporan-bulanan');
    
    // Karyawan routes (admin only)
    Route::resource('karyawan', KaryawanController::class);
    Route::patch('karyawan/{id}/nonaktifkan', [KaryawanController::class, 'nonaktifkan'])->name('karyawan.nonaktifkan');
    Route::patch('karyawan/{id}/aktifkan', [KaryawanController::class, 'aktifkan'])->name('karyawan.aktifkan');
    Route::patch('/karyawan/{id}/toggle-status', [KaryawanController::class, 'toggleStatus'])->name('karyawan.toggle-status');
});
