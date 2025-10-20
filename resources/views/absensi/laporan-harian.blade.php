@extends('layouts.app')

@section('content')
<div class="col-md-12">
    <div class="row">
        <!-- Page header -->
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h1 class="h3 mb-0 text-primary">Laporan Absensi Harian</h1>
                            <p class="text-muted">Rekap kehadiran per tanggal</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('absensi.index') }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left fe-16 mr-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('absensi.laporan-harian') }}" method="GET" class="form-inline">
                        <div class="form-group mr-3">
                            <label for="tanggal" class="mr-2">Tanggal:</label>
                            <input type="date"
                                   class="form-control"
                                   id="tanggal"
                                   name="tanggal"
                                   value="{{ $tanggal }}"
                                   required>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-filter fe-16 mr-2"></i>Filter
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        @php
            $totalKaryawan = $absensiList->count();
            $totalHadir = $absensiList->where('status', 'hadir')->count();
            $totalTerlambat = $absensiList->where('status', 'terlambat')->count();
            $totalAlpa = $absensiList->where('status', 'alpa')->count();
            $totalIzin = $absensiList->where('status', 'izin')->count();
        @endphp

        <div class="col-md-3 mt-4">
            <div class="card shadow border-left-primary">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-primary mb-2">Total</h6>
                            <h2 class="mb-0">{{ $totalKaryawan }}</h2>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-users fe-24 text-primary"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mt-4">
            <div class="card shadow border-left-success">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-success mb-2">Hadir</h6>
                            <h2 class="mb-0">{{ $totalHadir }}</h2>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-check-circle fe-24 text-success"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mt-4">
            <div class="card shadow border-left-warning">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-warning mb-2">Terlambat</h6>
                            <h2 class="mb-0">{{ $totalTerlambat }}</h2>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-clock fe-24 text-warning"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mt-4">
            <div class="card shadow border-left-danger">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-danger mb-2">Alpa</h6>
                            <h2 class="mb-0">{{ $totalAlpa }}</h2>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-x-circle fe-24 text-danger"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Laporan -->
        <div class="col-md-12 mt-4">
            <div class="card shadow">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="card-title">Rekap Absensi Tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</h4>
                        </div>
                        <div class="col-md-6 text-right">
                            <button onclick="window.print()" class="btn btn-secondary btn-sm">
                                <i class="fe fe-printer fe-16 mr-2"></i>Print
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Karyawan</th>
                                    <th>NIP</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($absensiList as $absensi)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm mr-3">
                                                    <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="..." class="avatar-img rounded-circle">
                                                </div>
                                                <div>
                                                    <strong>{{ $absensi->user->name }}</strong>
                                                    <br><small class="text-muted">{{ $absensi->user->jabatan ?? '-' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $absensi->user->nip }}</td>
                                        <td>
                                            @if($absensi->waktu_masuk)
                                                <span class="badge badge-light">{{ $absensi->waktu_masuk }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($absensi->waktu_keluar)
                                                <span class="badge badge-light">{{ $absensi->waktu_keluar }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($absensi->status == 'hadir')
                                                <span class="badge badge-success">Hadir</span>
                                            @elseif($absensi->status == 'terlambat')
                                                <span class="badge badge-warning">Terlambat</span>
                                            @elseif($absensi->status == 'alpa')
                                                <span class="badge badge-danger">Alpa</span>
                                            @elseif($absensi->status == 'izin')
                                                <span class="badge badge-info">Izin</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $absensi->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($absensi->status == 'terlambat')
                                                <small class="text-warning">Terlambat masuk</small>
                                            @elseif($absensi->status == 'alpa')
                                                <small class="text-danger">Tidak hadir</small>
                                            @else
                                                <small class="text-success">Hadir tepat waktu</small>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fe fe-calendar fe-48 mb-3"></i>
                                                <p>Tidak ada data absensi untuk tanggal ini</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary -->
                    @if($absensiList->count() > 0)
                    <div class="mt-4 p-3 bg-light rounded">
                        <h5>Ringkasan:</h5>
                        <div class="row">
                            <div class="col-md-3">
                                <strong>Hadir:</strong> {{ $totalHadir }} orang
                            </div>
                            <div class="col-md-3">
                                <strong>Terlambat:</strong> {{ $totalTerlambat }} orang
                            </div>
                            <div class="col-md-3">
                                <strong>Alpa:</strong> {{ $totalAlpa }} orang
                            </div>
                            <div class="col-md-3">
                                <strong>Izin:</strong> {{ $totalIzin }} orang
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
