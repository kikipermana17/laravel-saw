@extends('layouts.app')

@section('content')
<div class="col-md-12">
    <div class="row">
        <!-- Header -->
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header">
                    <strong class="card-title">Dashboard Karyawan</strong>
                </div>
            </div>
        </div>

        <!-- Statistik Cards -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fe fe-calendar fe-32 text-primary"></i>
                    </div>
                    <h3 class="card-title">{{ $totalAbseniBulanIni }}</h3>
                    <p class="text-muted">Total Absensi Bulan Ini</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                        @if($absensiHariIni)
                            @if($absensiHariIni->status == 'hadir')
                                <i class="fe fe-check-circle fe-32 text-success"></i>
                            @elseif($absensiHariIni->status == 'terlambat')
                                <i class="fe fe-clock fe-32 text-warning"></i>
                            @else
                                <i class="fe fe-x-circle fe-32 text-danger"></i>
                            @endif
                        @else
                            <i class="fe fe-help-circle fe-32 text-secondary"></i>
                        @endif
                    </div>
                    <h4 class="card-title">
                        @if($absensiHariIni)
                            {{ ucfirst($absensiHariIni->status) }}
                        @else
                            Belum Absen
                        @endif
                    </h4>
                    <p class="text-muted">Status Hari Ini</p>
                </div>
            </div>
        </div>

        <!-- Detail Absensi Hari Ini -->
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header">
                    <strong class="card-title">Detail Absensi Hari Ini</strong>
                </div>
                <div class="card-body">
                    @if($absensiHariIni)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <tbody>
                                <tr>
                                    <td><strong>Tanggal</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($absensiHariIni->tanggal)->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status</strong></td>
                                    <td>
                                        @if($absensiHariIni->status == 'hadir')
                                            <span class="badge badge-success">Hadir</span>
                                        @elseif($absensiHariIni->status == 'terlambat')
                                            <span class="badge badge-warning">Terlambat</span>
                                        @elseif($absensiHariIni->status == 'izin')
                                            <span class="badge badge-info">Izin</span>
                                        @elseif($absensiHariIni->status == 'sakit')
                                            <span class="badge badge-secondary">Sakit</span>
                                        @else
                                            <span class="badge badge-danger">Alpa</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($absensiHariIni->jam_masuk)
                                <tr>
                                    <td><strong>Jam Masuk</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($absensiHariIni->jam_masuk)->format('H:i') }}</td>
                                </tr>
                                @endif
                                @if($absensiHariIni->jam_keluar)
                                <tr>
                                    <td><strong>Jam Keluar</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($absensiHariIni->jam_keluar)->format('H:i') }}</td>
                                </tr>
                                @endif
                                @if($absensiHariIni->keterangan)
                                <tr>
                                    <td><strong>Keterangan</strong></td>
                                    <td>{{ $absensiHariIni->keterangan }}</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fe fe-clock fe-48 text-muted mb-3"></i>
                        <h4 class="text-muted">Belum Melakukan Absensi Hari Ini</h4>
                        <p class="text-muted">Silakan lakukan absensi melalui menu Absensi</p>
                        <a href="{{ route('absensi.create') }}" class="btn btn-primary mt-2">
                            <i class="fe fe-user-check mr-2"></i>Absen Sekarang
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-md-12 mt-4">
            <div class="card shadow">
                <div class="card-header">
                    <strong class="card-title">Quick Actions</strong>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('absensi.create') }}" class="btn btn-primary btn-block">
                                <i class="fe fe-user-check mr-2"></i>Absensi
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('absensi.index') }}" class="btn btn-info btn-block">
                                <i class="fe fe-list mr-2"></i>Riwayat Absensi
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('cuti.create') }}" class="btn btn-warning btn-block">
                                <i class="fe fe-calendar mr-2"></i>Ajukan Cuti
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
