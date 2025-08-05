@extends('layouts.app')

@section('title', 'Dashboard Karyawan')

@section('halaman', 'Dashboard Karyawan')

@section('content')
<div class="container">
    <div class="mt-2 mb-4">
		<h2 class="text-white pb-2"><i class="fas fa-tachometer-alt me-2"></i>&ensp;Dashboard, {{ Auth::user()->role }}!</h2>
	</div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h5>Status Absensi Hari Ini</h5>
                    @if($absensiHariIni)
                        @if($absensiHariIni->waktu_masuk && $absensiHariIni->waktu_keluar)
                            <i class="fas fa-check-circle fa-3x mb-2"></i>
                            <p class="mb-0">Sudah Lengkap</p>
                        @elseif($absensiHariIni->waktu_masuk)
                            <i class="fas fa-clock fa-3x mb-2"></i>
                            <p class="mb-0">Sudah Masuk</p>
                        @else
                            <i class="fas fa-times-circle fa-3x mb-2"></i>
                            <p class="mb-0">Belum Absen</p>
                        @endif
                    @else
                        <i class="fas fa-times-circle fa-3x mb-2"></i>
                        <p class="mb-0">Belum Absen</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5>Absensi Bulan Ini</h5>
                    <i class="fas fa-calendar-alt fa-3x mb-2"></i>
                    <h3>{{ $totalAbseniBulanIni }}</h3>
                    <p class="mb-0">Hari</p>
                </div>
            </div>
        </div>
        {{-- <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h5>Ranking Terakhir</h5>
                    @if($rankingBulanLalu)
                        <i class="fas fa-medal fa-3x mb-2"></i>
                        <h3>#{{ $rankingBulanLalu->ranking }}</h3>
                        <p class="mb-0">Bulan Lalu</p>
                    @else
                        <i class="fas fa-question-circle fa-3x mb-2"></i>
                        <p class="mb-0">Belum Ada Data</p>
                    @endif
                </div>
            </div>
        </div> --}}
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Absensi Cepat</h5>
                </div>
                <div class="card-body text-center">
                    @if($absensiHariIni)
                        @if(!$absensiHariIni->waktu_masuk)
                            <a href="{{ route('absensi.create') }}" class="btn btn-success btn-lg mb-2">
                                <i class="fas fa-sign-in-alt me-2"></i>&ensp;Absen Masuk
                            </a>
                        @elseif(!$absensiHariIni->waktu_keluar)
                            <a href="{{ route('absensi.create') }}" class="btn btn-warning btn-lg mb-2">
                                <i class="fas fa-sign-out-alt me-2"></i>&ensp;Absen Keluar
                            </a>
                        @else
                            <div class="alert alert-success bg-dark text-white">
                                <i class="fas fa-check-circle me-2"></i>
                                &ensp;Absensi hari ini sudah lengkap
                            </div>
                        @endif
                    @else
                        <a href="{{ route('absensi.create') }}" class="btn btn-success btn-lg mb-2">
                            <i class="fas fa-sign-in-alt me-2"></i>&ensp;Absen Masuk
                        </a>
                    @endif
                    
                    @if($absensiHariIni && $absensiHariIni->waktu_masuk)
                        <div class="mt-3 ml-4">
                            <small class="text-white">
                                Masuk: {{ $absensiHariIni->waktu_masuk->format('H:i') }}
                                @if($absensiHariIni->status === 'terlambat')
                                    <span class="badge bg-warning text-dark">Terlambat</span>
                                @endif
                            </small>
                        </div>
                    @endif
                    
                    @if($absensiHariIni && $absensiHariIni->waktu_keluar)
                        <div class="mr-5">
                            <small class="text-white">
                                Keluar: {{ $absensiHariIni->waktu_keluar->format('H:i') }}
                            </small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Menu Karyawan</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('absensi.index') }}" class="list-group-item text-white list-group-item-action">
                            <i class="fas fa-history me-2"></i>&ensp;Riwayat Absensi
                        </a>
                        {{-- <a href="{{ route('penilaian.index') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-star me-2"></i>Penilaian Kinerja
                        </a>
                        <a href="{{ route('saw.index') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-trophy me-2"></i>Ranking Karyawan
                        </a> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection