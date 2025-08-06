@extends('layouts.app')

@section('title', 'Detail Karyawan - ' . $karyawan->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-user-circle mr-2"></i>
                            Detail Karyawan - {{ DateTime::createFromFormat('!m', $bulan)->format('F') }} {{ $tahun }}
                        </h3>
                        <a href="{{ route('saw.index', ['bulan' => $bulan, 'tahun' => $tahun]) }}" 
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-2"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Profile Card -->
                <div class="col-md-4">
                    <div class="card card-dark card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                                <i class="fas fa-user-circle fa-5x text-secondary mb-3"></i>
                                <h3 class="profile-username text-center">{{ $karyawan->name }}</h3>
                                <p class="text-muted text-center">{{ $karyawan->jabatan }}</p>
                                
                                <ul class="list-group list-group-unbordered mb-3">
                                    <li class="list-group-item">
                                        <b>NIP :</b> <span class="float-right">&ensp;{{ $karyawan->nip }}</span>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Email :</b> <span class="float-right">&ensp;{{ $karyawan->email }}</span>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Departemen :</b> <span class="float-right">&ensp;{{ $karyawan->departemen }}</span>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Status :</b> 
                                        <span class="float-right">&ensp;
                                            <span class="badge badge-{{ $karyawan->status_aktif ? 'success' : 'danger' }}">
                                                {{ $karyawan->status_aktif ? 'Aktif' : 'Non-Aktif' }}
                                            </span>
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistik Card -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="fas fa-chart-pie mr-2"></i>
                                Statistik Kehadiran
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 col-sm-6 col-12">
                                    <div class="info-box">
                                        <span class="info-box-icon">
                                            <i class="fas fa-calendar"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total Hari Kerja</span>
                                            <span class="info-box-number">{{ $statistik['total_hari_kerja'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-12">
                                    <div class="info-box">
                                        <span class="info-box-icon">
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Hadir</span>
                                            <span class="info-box-number">{{ $statistik['jumlah_hadir'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-12">
                                    <div class="info-box">
                                        <span class="info-box-icon">
                                            <i class="fas fa-clock"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Terlambat</span>
                                            <span class="info-box-number">{{ $statistik['jumlah_terlambat'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-12">
                                    <div class="info-box">
                                        <span class="info-box-icon">
                                            <i class="fas fa-times-circle"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Alpa</span>
                                            <span class="info-box-number">{{ $statistik['jumlah_alpa'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Progress Bars -->
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="clearfix">
                                        <span class="float-left">Persentase Kehadiran</span>
                                        <small class="float-right text-white">{{ number_format($statistik['persentase_kehadiran'], 1) }}%</small>
                                    </div>
                                    <div class="progress xs bg-dark text-white">
                                        <div class="progress-bar bg-success" style="width: {{ $statistik['persentase_kehadiran'] }}%"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="clearfix">
                                        <span class="float-left">Persentase Kedisiplinan</span>
                                        <small class="float-right text-white">{{ number_format($statistik['persentase_kedisiplinan'], 1) }}%</small>
                                    </div>
                                    <div class="progress xs bg-dark text-white">
                                        <div class="progress-bar bg-info" style="width: {{ $statistik['persentase_kedisiplinan'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Kinerja -->
            @if($kinerjaData)
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-star mr-2"></i>
                        Penilaian Kinerja Bulanan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label>Nilai Kinerja:</label>
                            <div class="d-flex align-items-center">
                                <div class="progress flex-grow-1 mr-3 bg-dark" style="height: 25px;">
                                    <div class="progress-bar bg-primary text-white" role="progressbar"
                                        style="width: {{ $kinerjaData->nilai_kinerja }}%;"
                                        aria-valuenow="{{ $kinerjaData->nilai_kinerja }}" 
                                        aria-valuemin="0" aria-valuemax="100">
                                        {{ $kinerjaData->nilai_kinerja }}%
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label>Nilai Kerjasama:</label>
                            <div class="d-flex align-items-center">
                                <div class="progress flex-grow-1 mr-3 bg-dark" style="height: 25px;">
                                    <div class="progress-bar bg-success text-white" role="progressbar"
                                        style="width: {{ $kinerjaData->nilai_kerjasama }}%;"
                                        aria-valuenow="{{ $kinerjaData->nilai_kerjasama }}" 
                                        aria-valuemin="0" aria-valuemax="100">
                                        {{ $kinerjaData->nilai_kerjasama }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($kinerjaData->keterangan)
                    <div class="form-group">
                        <label>Keterangan:</label>
                        <div class="alert alert-info bg-dark text-white">
                            {{ $kinerjaData->keterangan }}
                        </div>
                    </div>
                    @endif

                    <div class="row mt-3 text-muted">
                        <div class="col-md-6">
                            <i class="fas fa-calendar mr-2"></i>
                            Tanggal Evaluasi: 
                            {{ \Carbon\Carbon::parse($kinerjaData->tanggal_evaluasi)->translatedFormat('d F Y') }}
                        </div>
                        <div class="col-md-6 text-md-right">
                            <i class="fas fa-user-tie mr-2"></i>
                            Evaluator: {{ optional($kinerjaData->evaluator)->name ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Detail Absensi -->
            <div class="card mb-5">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list mr-2"></i>
                        Detail Absensi Harian
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Hari</th>
                                    <th class="text-center">Waktu Masuk</th>
                                    <th class="text-center">Waktu Keluar</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    use Carbon\Carbon;
                                    $startDate = Carbon::create($tahun, $bulan, 1);
                                    $endDate = $startDate->copy()->endOfMonth();
                                @endphp

                                @for($date = $startDate->copy(); $date->lte($endDate); $date->addDay())
                                    @if($date->isWeekday()) {{-- exclude Sabtu/Minggu --}}
                                        @php
                                            $absen = $absensiData->firstWhere('tanggal', $date->format('Y-m-d'));
                                        @endphp
                                        <tr class="{{ $absen ? ($absen->status === 'terlambat' ? 'table-warning' : 'table-success') : '' }}">
                                            <td>{{ $date->format('d/m/Y') }}</td>
                                            <td>{{ $date->translatedFormat('l') }}</td>
                                            <td class="text-center">
                                                {{ $absen && $absen->waktu_masuk ? \Carbon\Carbon::parse($absen->waktu_masuk)->format('H:i:s') : '-' }}
                                            </td>
                                            <td class="text-center">
                                                {{ $absen && $absen->waktu_keluar ? \Carbon\Carbon::parse($absen->waktu_keluar)->format('H:i:s') : '-' }}
                                            </td>
                                            <td class="text-center">
                                                @if($absen)
                                                    <span class="badge badge-{{ $absen->status === 'hadir' ? 'success' : ($absen->status === 'terlambat' ? 'warning' : 'danger') }}">
                                                        {{ ucfirst($absen->status) }}
                                                    </span>
                                                @else
                                                    <span class="badge badge-danger">Alpa</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                {{ $absen && $absen->keterangan ? $absen->keterangan : '-' }}
                                            </td>
                                        </tr>
                                    @endif
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@push('styles')
<style>
.info-box {
    border-radius: 8px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.info-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.progress {
    border-radius: 20px;
}

.progress-bar {
    border-radius: 20px;
    transition: width 0.6s ease;
}

.badge-lg {
    padding: 8px 12px;
    font-size: 0.875rem;
}

.card {
    margin-bottom: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.table-responsive {
    border-radius: 8px;
    overflow: hidden;
}

.table thead th {
    border-top: none;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Animate progress bars on page load
    $('.progress-bar').each(function() {
        var $this = $(this);
        var width = $this.attr('style').match(/width:\s*(\d+)%/);
        if (width) {
            $this.css('width', '0%').animate({
                width: width[0]
            }, 1000);
        }
    });
    
    // Add tooltips to badges
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@endpush

@endsection