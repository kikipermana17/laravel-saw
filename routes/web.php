<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SAWController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KinerjaController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\LokasiAbsenController;
use App\Http\Controllers\AbsensiManualController;
use App\Http\Controllers\PengajuanCutiController;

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

    // Cuti routes
    Route::get('/cuti', [PengajuanCutiController::class, 'index'])->name('cuti.index');
    Route::post('/cuti', [PengajuanCutiController::class, 'store'])->name('cuti.store');
    Route::get('/cuti/create', [PengajuanCutiController::class, 'create'])->name('cuti.create');
    Route::get('/cuti/{pengajuanCuti}', [PengajuanCutiController::class, 'show'])->name('cuti.show');
    Route::delete('/cuti/{pengajuanCuti}', [PengajuanCutiController::class, 'destroy'])->name('cuti.destroy');
    Route::get('/cuti/{pengajuanCuti}/edit', [PengajuanCutiController::class, 'edit'])->name('cuti.edit');
    Route::put('/cuti/{pengajuanCuti}', [PengajuanCutiController::class, 'update'])->name('cuti.update');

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
        // Route::resource('karyawan', KaryawanController::class);
        Route::get('karyawan', [KaryawanController::class,'index'])->name('karyawan.index');
        Route::post('karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
        Route::get('karyawan/create', [KaryawanController::class, 'create'])->name('karyawan.create');
        Route::get('karyawan/{karyawan}', [KaryawanController::class, 'show'])->name('karyawan.show');
        Route::put('karyawan/{karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');
        Route::delete('karyawan/{karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');
        Route::get('karyawan/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
        Route::patch('karyawan/{id}/nonaktifkan', [KaryawanController::class, 'nonaktifkan'])->name('karyawan.nonaktifkan');
        Route::patch('karyawan/{id}/aktifkan', [KaryawanController::class, 'aktifkan'])->name('karyawan.aktifkan');
        // Route::patch('/karyawan/{id}/toggle-status', [KaryawanController::class, 'toggleStatus'])->name('karyawan.toggle-status');
        // Menjadi:
        Route::patch('karyawan/{idKaryawan}/toggle-status', [KaryawanController::class, 'toggleStatus'])->name('karyawan.toggle-status');

        Route::resource('lokasi-absen', LokasiAbsenController::class)->except('show');
    });

    Route::group(['middleware'=>'role:admin,manager', 'prefix' => 'data'],function () {
        // Laporan Absensi
        Route::get('laporan/harian', [AbsensiController::class, 'laporanHarian'])->name('absensi.laporan-harian');
        Route::get('/laporan-bulanan', [AbsensiController::class, 'laporanBulanan'])
            ->name('absensi.laporan-bulanan');

        // Kinerja
        Route::get('kinerja', [KinerjaController::class, 'index'])->name('kinerja.index');
        // Route::get('kinerja/create', [KinerjaController::class, 'create'])->name('kinerja.create');
        Route::post('kinerja', [KinerjaController::class, 'store'])->name('kinerja.store');
        Route::get('kinerja/{kinerja}', [KinerjaController::class, 'show'])->name('kinerja.show');
        Route::get('kinerja/{kinerja}/edit', [KinerjaController::class, 'edit'])->name('kinerja.edit');
        Route::put('kinerja/{kinerja}', [KinerjaController::class, 'update'])->name('kinerja.update');
        Route::delete('kinerja/{kinerja}', [KinerjaController::class, 'destroy'])->name('kinerja.destroy');

        Route::get('absensi/export-excel', [AbsensiController::class, 'exportExcel'])->name('absensi.export-excel');
        Route::get('absensi/export-pdf', [AbsensiController::class, 'exportPdf'])->name('absensi.export-pdf');

        // SAW Karyawan Terbaik
        Route::get('/saw', [SAWController::class, 'index'])->name('saw.index');
        Route::get('/saw/detail/{userId}', [SAWController::class, 'detail'])->name('saw.show');

        Route::post('/absensi/tandai-alpa', [AbsensiController::class, 'tandaiAlpaManual'])->name('absensi.tandaiAlpaManual');
    });

    // Absensi Manual (khusus admin/manager)
    Route::group(['middleware' => 'role:manager,admin', 'prefix' => 'absensi/manual', 'as' => 'absensi.manual.'], function () {
        Route::get('/manual',            [AbsensiManualController::class, 'index'])->name('index');
        Route::get('/manual/create',      [AbsensiManualController::class, 'create'])->name('create');
        Route::post('/manual',           [AbsensiManualController::class, 'store'])->name('store');
        Route::get('/manual/{absensi}/edit', [AbsensiManualController::class, 'edit'])->name('edit');
        Route::put('/manual/{absensi}',   [AbsensiManualController::class, 'update'])->name('update');
    });

    Route::group(['middleware'=>'role:manager,admin', 'prefix'=>'cuti'], function () {
        Route::post('/cuti/{pengajuanCuti}/disetujui', [PengajuanCutiController::class, 'approve'])
            ->name('cuti.disetujui');
        Route::post('/cuti/{pengajuanCuti}/ditolak', [PengajuanCutiController::class, 'reject'])
            ->name('cuti.ditolak');
    });
});
