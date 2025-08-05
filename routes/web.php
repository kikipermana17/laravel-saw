<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KriteriaController;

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
    
    // Karyawan routes (admin only)
    Route::group(['middleware'=>'role:admin', 'prefix' => 'admin'],function () {
        // Kriteria routes
        Route::get('kriteria', [KriteriaController::class, 'index'])->name('kriteria.index');
        Route::post('kriteria', [KriteriaController::class, 'store'])->name('kriteria.store');
        Route::get('kriteria/create', [KriteriaController::class, 'create'])->name('kriteria.create');
        Route::get('kriteria/{kriteria}', [KriteriaController::class, 'show'])->name('kriteria.show');
        Route::put('kriteria/{kriteria}', [KriteriaController::class, 'update'])->name('kriteria.update');
        Route::delete('kriteria/{kriteria}', [KriteriaController::class, 'destroy'])->name('kriteria.destroy');
        Route::get('kriteria/{kriteria}/edit', [KriteriaController::class, 'edit'])->name('kriteria.edit');

        // Karyawan routes
        Route::resource('karyawan', KaryawanController::class);
        Route::patch('karyawan/{id}/nonaktifkan', [KaryawanController::class, 'nonaktifkan'])->name('karyawan.nonaktifkan');
        Route::patch('karyawan/{id}/aktifkan', [KaryawanController::class, 'aktifkan'])->name('karyawan.aktifkan');
        Route::patch('/karyawan/{id}/toggle-status', [KaryawanController::class, 'toggleStatus'])->name('karyawan.toggle-status');
    });

    Route::group(['middleware'=>'role:admin,manager', 'prefix' => 'data'],function () {
        Route::get('laporan/harian', [AbsensiController::class, 'laporanHarian'])->name('absensi.laporan-harian');
        Route::get('laporan/bulanan', [AbsensiController::class, 'laporanBulanan'])->name('absensi.laporan-bulanan');
    });
});
