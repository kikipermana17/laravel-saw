@extends('layouts.app')

@section('title', 'Laporan Absensi Harian')

@section('halaman', 'Laporan Absensi Harian')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Laporan Absensi Harian</h3>
        </div>
        <div class="card-body">
            <!-- Filter Form -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form method="GET" action="{{ route('absensi.laporan-harian') }}">
                        <div class="input-group">
                            <input type="date" name="tanggal" class="form-control" 
                                   value="{{ request('tanggal', $tanggal) }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-6">
                    <button onclick="window.print()" class="btn btn-success">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>
                </div>
            </div>

            <!-- Info Tanggal -->
            <div class="alert alert-info text-white bg-dark">
                <h5><i class="icon fas fa-calendar"></i> Laporan Tanggal: {{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}</h5>
                <p>Total Karyawan Hadir: {{ $absensiList->where('status', 'hadir')->count() }}</p>
                <p>Total Karyawan Terlambat: {{ $absensiList->where('status', 'terlambat')->count() }}</p>
                <p>Total Karyawan Belum Absen: {{ \App\Models\User::where('role', 'staf')->where('status_aktif', true)->count() - $absensiList->count() }}</p>
            </div>

            <!-- Tabel Laporan -->
            <div class="table-responsive text-white">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Waktu Masuk</th>
                            <th>Waktu Keluar</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($absensiList as $index => $absensi)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $absensi->user->name }}</td>
                            <td>{{ $absensi->user->nip }}</td>
                            <td>{{ $absensi->user->jabatan ?? '-' }}</td>
                            <td>
                                @if($absensi->waktu_masuk)
                                    {{ $absensi->waktu_masuk->format('H:i') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($absensi->waktu_keluar)
                                    {{ $absensi->waktu_keluar->format('H:i') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $absensi->status == 'hadir' ? 'success' : ($absensi->status == 'terlambat' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($absensi->status) }}
                                </span>
                            </td>
                            <td>{{ $absensi->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data absensi untuk tanggal ini</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Karyawan yang Belum Absen -->
            @php
                $karyawanBelumAbsen = \App\Models\User::where('role', 'staf')
                    ->where('status_aktif', true)
                    ->whereNotIn('id', $absensiList->pluck('user_id'))
                    ->get();
            @endphp

            @if($karyawanBelumAbsen->count() > 0)
            <div class="mt-4">
                <h5>Karyawan yang Belum Absen:</h5>
                <div class="table-responsive text-white">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Jabatan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($karyawanBelumAbsen as $index => $karyawan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $karyawan->name }}</td>
                                <td>{{ $karyawan->nip }}</td>
                                <td>{{ $karyawan->jabatan ?? '-' }}</td>
                                <td><span class="badge badge-danger">Belum Absen</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <div class="mt-3">
                <a href="{{ route('absensi.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
@media print {
    .btn, .card-header, .input-group {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endpush
@endsection