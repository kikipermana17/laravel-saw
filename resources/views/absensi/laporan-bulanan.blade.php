@extends('layouts.app')

@section('title', 'Laporan Absensi Bulanan')

@section('halaman', 'Laporan Absensi Bulanan')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Laporan Absensi Bulanan</h3>
        </div>
        <div class="card-body">
            <!-- Filter Form -->
            <div class="row mb-3">
                <div class="col-md-8">
                    <form method="GET" action="{{ route('absensi.laporan-bulanan') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <select name="bulan" class="form-control">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select name="tahun" class="form-control">
                                    @for($y = date('Y'); $y >= 2020; $y--)
                                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-4">
                    <button onclick="window.print()" class="btn btn-success">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>
                </div>
            </div>

            <!-- Info Periode -->
            <div class="alert alert-info text-white bg-dark">
                <h5><i class="icon fas fa-calendar"></i> Laporan Periode: {{ \Carbon\Carbon::create()->month($bulan)->format('F') }} {{ $tahun }}</h5>
                <div class="row">
                    <div class="col-md-3">
                        <p><strong>Total Hadir:</strong> {{ $absensiList->where('status', 'hadir')->count() }}</p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Total Terlambat:</strong> {{ $absensiList->where('status', 'terlambat')->count() }}</p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Total Alpha:</strong> {{ $absensiList->where('status', 'alpha')->count() }}</p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Total Record:</strong> {{ $absensiList->total() }}</p>
                    </div>
                </div>
            </div>

            <!-- Tabel Laporan -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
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
                            <td>{{ ($absensiList->currentPage() - 1) * $absensiList->perPage() + $index + 1 }}</td>
                            <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $absensi->user->name }}</td>
                            <td>{{ $absensi->user->nip }}</td>
                            <td>{{ $absensi->user->jabatan ?? '-' }}</td>
                            <td>
                                @if($absensi->waktu_masuk)
                                    {{ $absensi->waktu_masuk->format('H:i:s') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($absensi->waktu_keluar)
                                    {{ $absensi->waktu_keluar->format('H:i:s') }}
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
                            <td colspan="9" class="text-center">Tidak ada data absensi untuk periode ini</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $absensiList->withQueryString()->links() }}
            </div>

            <!-- Statistik per Karyawan -->
            @if($absensiList->count() > 0)
            <div class="mt-4">
                <h5>Ringkasan per Karyawan:</h5>
                @php
                    $statistik = $absensiList->groupBy('user_id')->map(function($group) {
                        return [
                            'user' => $group->first()->user,
                            'total' => $group->count(),
                            'hadir' => $group->where('status', 'hadir')->count(),
                            'terlambat' => $group->where('status', 'terlambat')->count(),
                            'alpha' => $group->where('status', 'alpha')->count(),
                        ];
                    });
                @endphp
                
                <div class="table-responsive mt-2">
                    <table class="table table-bordered">
                         <thead class="thead-dark">
                            <tr>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Total Absen</th>
                                <th>Hadir</th>
                                <th>Terlambat</th>
                                <th>Alpha</th>
                                <th>Persentase Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($statistik as $stat)
                            <tr>
                                <td>{{ $stat['user']->name }}</td>
                                <td>{{ $stat['user']->nip }}</td>
                                <td>{{ $stat['total'] }}</td>
                                <td><span class="badge badge-success">{{ $stat['hadir'] }}</span></td>
                                <td><span class="badge badge-warning">{{ $stat['terlambat'] }}</span></td>
                                <td><span class="badge badge-danger">{{ $stat['alpha'] }}</span></td>
                                <td>
                                    @php
                                        $persentase = $stat['total'] > 0 ? round(($stat['hadir'] + $stat['terlambat']) / $stat['total'] * 100, 1) : 0;
                                    @endphp
                                    {{ $persentase }}%
                                </td>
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
    .btn, .card-header, .row:first-child, .pagination {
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