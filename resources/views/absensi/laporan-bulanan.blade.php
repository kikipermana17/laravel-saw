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
                <div class="col-md-6">
                    <form method="GET" action="{{ route('absensi.laporan-bulanan') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <select name="bulan" class="form-control">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select name="tahun" class="form-control">
                                    @for($y = date('Y'); $y >= 2020; $y--)
                                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-6">
                    {{-- <a href="{{ route('absensi.laporan-bulanan.excel', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-outline-success mr-2">
                        <i class="fas fa-file-excel"></i> Download Excel
                    </a>

                    <a href="{{ route('absensi.laporan-bulanan.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-outline-danger" target="_blank">
                        <i class="fas fa-file-pdf"></i> Download PDF
                    </a> --}}
                </div>
            </div>

            <!-- Info Periode -->
            <div class="alert alert-info text-white bg-dark">
                <h5><i class="icon fas fa-calendar"></i> Laporan Periode: {{ \Carbon\Carbon::create()->month($bulan)->format('F') }} {{ $tahun }}</h5>
                <div class="row">
                    <div class="col-md-3">
                        <p><strong>Total Hadir:</strong> {{ $absensiAll->where('status', 'hadir')->count() }}</p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Total Terlambat:</strong> {{ $absensiAll->where('status', 'terlambat')->count() }}</p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Total Alpha:</strong> {{ $absensiAll->where('status', 'alpa')->count() }}</p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Total Record:</strong> {{ $absensiAll->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Tabel Laporan -->
            <div class="table-responsive text-white">
                <table id="laporan-absensi" class="table table-striped">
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
                        @forelse($absensiAll as $index => $absensi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $absensi->tanggal->format('d F Y') }}</td>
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
                                <span class="badge badge-{{ match($absensi->status) {
                                    'hadir' => 'success',
                                    'terlambat' => 'info',
                                    'alpa' => 'danger',
                                    default => 'secondary',
                                } }}">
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

            {{-- <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $absensiList->withQueryString()->links() }}
            </div> --}}

            <!-- Statistik per Karyawan -->
            @if($absensiAll->count() > 0)
            <div class="mt-4 text-white">
                <h5>Ringkasan per Karyawan:</h5>
                @php
                    $statistik = $absensiAll->groupBy('user_id')->map(function($group) {
                        return [
                            'user' => $group->first()->user,
                            'total' => $group->count(),
                            'hadir' => $group->where('status', 'hadir')->count(),
                            'terlambat' => $group->where('status', 'terlambat')->count(),
                            'alpa' => $group->where('status', 'alpa')->count(),
                        ];
                    });
                @endphp
                
                <div class="table-responsive text-white mt-2">
                    <table class="table table-bordered table-striped">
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
                                <td class="text-center"><span class="badge badge-success">{{ $stat['hadir'] }}</span></td>
                                <td class="text-center"><span class="badge badge-info">{{ $stat['terlambat'] }}</span></td>
                                <td class="text-center"><span class="badge badge-danger">{{ $stat['alpa'] }}</span></td>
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
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<style>
    @media print {
        .btn, .card-header, .row:first-child, .pagination, .dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script>
$(document).ready(function() {
    $('#laporan-absensi').DataTable({
        responsive: true,
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        lengthChange: true,
        pageLength: 10,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });
});
</script>
@endpush
@endsection