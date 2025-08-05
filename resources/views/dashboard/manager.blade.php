@extends('layouts.app')

@section('title', 'Dashboard Manager')

@section('halaman', 'Dashboard Manager')


@section('content')
<div class="container">
    <div class="mt-2 mb-4">
		<h2 class="text-white pb-2"><i class="fas fa-tachometer-alt me-2"></i>&ensp;Dashboard, {{ Auth::user()->name }}!</h2>
	</div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $totalKaryawan }}</h4>
                            <p class="mb-0">Total Karyawan</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $absensiHariIni }}</h4>
                            <p class="mb-0">Absensi Hari Ini</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $karyawanTerlambat }}</h4>
                            <p class="mb-0">Terlambat Hari Ini</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 text-white">Menu Manager</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('kinerja.index') }}" class="list-group-item text-white list-group-item-action">
                            <i class="fas fa-star me-2"></i>&ensp;Input Penilaian Kinerja
                        </a>
                        <a href="{{ route('absensi.laporan-harian') }}" class="list-group-item text-white list-group-item-action">
                            <i class="fas fa-chart-line me-2"></i>&ensp;<span>Laporan Absensi Harian</span>
                        </a>
                        {{-- <a href="{{ route('saw.form-hitung') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-calculator me-2"></i>Hitung Karyawan Terbaik
                        </a>
                        <a href="{{ route('saw.karyawan-terbaik') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-trophy me-2"></i>Lihat Karyawan Terbaik
                        </a> --}}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 text-white">Reminder</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info text-dark">
                        <i class="fas fa-info-circle me-2"></i>
                        Jangan lupa untuk melakukan penilaian kinerja karyawan setiap akhir bulan.
                    </div>
                    <div class="alert alert-warning text-dark">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Perhitungan karyawan terbaik hanya bisa dilakukan setelah semua penilaian selesai.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection