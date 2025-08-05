@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('halaman', 'Dashboard Admin')

@section('content')
<div class="container">
    <div class="mt-2 mb-4">
		<h2 class="text-white pb-2"><i class="fas fa-tachometer-alt me-2"></i>&ensp;Dashboard, {{ Auth::user()->name }}!</h2>
	</div>

    <div class="row mb-4">
        <div class="col-md-3">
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
        <div class="col-md-3">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $totalManager }}</h4>
                            <p class="mb-0">Total Manager</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-tie fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $karyawanHadir }}</h4>
                            <p class="mb-0">Hadir Hari Ini</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $absensiHariIni }}</h4>
                            <p class="mb-0">Total Absensi</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clipboard-list fa-2x"></i>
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
                    <h5 class="mb-0 text-white">Menu Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('karyawan.create') }}" class="list-group-item text-white list-group-item-action">
                            <i class="fas fa-user-plus me-2"></i>&ensp;<span>Tambah Karyawan</span>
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
            <div class="card text-white">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Sistem</h5>
                </div>
                <div class="card-body">
                    <p><strong>Tanggal:</strong> {{ now()->format('d F Y') }}</p>
                    <p><strong>Waktu:</strong> <span id="waktu-sekarang">{{ now()->format('H:i:s') }}</span></p>
                    <p><strong>Zona Waktu:</strong> {{ config('app.timezone') }}</p>
                    <p><strong>Versi Laravel:</strong> {{ app()->version() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateWaktu() {
    const now = new Date();
    const waktuString = now.toLocaleTimeString('id-ID');
    document.getElementById('waktu-sekarang').textContent = waktuString;
}

setInterval(updateWaktu, 1000);
</script>
@endsection