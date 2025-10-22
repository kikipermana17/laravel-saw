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
                            <h1 class="h3 mb-0 text-primary">Laporan Absensi Bulanan</h1>
                            <p class="text-muted">Rekap kehadiran per bulan</p>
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
                    <form action="{{ route('absensi.laporan-bulanan') }}" method="GET" class="form-inline">
                        <div class="form-group mr-3">
                            <label for="bulan" class="mr-2">Bulan:</label>
                            <select class="form-control" id="bulan" name="bulan" required>
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group mr-3">
                            <label for="tahun" class="mr-2">Tahun:</label>
                            <select class="form-control" id="tahun" name="tahun" required>
                                @for($i = date('Y') - 2; $i <= date('Y') + 1; $i++)
                                    <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fe fe-filter fe-16 mr-2"></i>Filter
                        </button>

                        @if($absensiAll->count() > 0)
                        <a href="{{ route('absensi.export-excel', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                           class="btn btn-success mr-2">
                            <i class="fe fe-download fe-16 mr-2"></i>Export Excel
                        </a>
                        <a href="{{ route('absensi.export-pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                           class="btn btn-danger">
                            <i class="fe fe-file fe-16 mr-2"></i>Export PDF
                        </a>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        @php
            $totalRecords = $absensiAll->count();
            $totalHadir = $absensiAll->where('status', 'hadir')->count();
            $totalTerlambat = $absensiAll->where('status', 'terlambat')->count();
            $totalAlpa = $absensiAll->where('status', 'alpa')->count();
            $totalIzin = $absensiAll->where('status', 'izin')->count();

            $persentaseHadir = $totalRecords > 0 ? ($totalHadir / $totalRecords) * 100 : 0;
        @endphp

        <div class="col-md-3 mt-4">
            <div class="card shadow border-left-primary">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-primary mb-2">Total Record</h6>
                            <h2 class="mb-0">{{ $totalRecords }}</h2>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-calendar fe-24 text-primary"></span>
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
                            <small class="text-muted">{{ number_format($persentaseHadir, 1) }}%</small>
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
                            <h4 class="card-title">
                                Rekap Absensi Bulan {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}
                            </h4>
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
                        <table class="table table-hover" id="laporanBulananTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tanggal</th>
                                    <th>Nama Karyawan</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Status</th>
                                    <th>Durasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($absensiAll as $absensi)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm mr-3">
                                                    <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="..." class="avatar-img rounded-circle">
                                                </div>
                                                <div>
                                                    <strong>{{ $absensi->user->name }}</strong>
                                                    <br><small class="text-muted">{{ $absensi->user->nip }}</small>
                                                </div>
                                            </div>
                                        </td>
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
                                            @if($absensi->waktu_masuk && $absensi->waktu_keluar)
                                                @php
                                                    $masuk = \Carbon\Carbon::parse($absensi->waktu_masuk);
                                                    $keluar = \Carbon\Carbon::parse($absensi->waktu_keluar);
                                                    $durasi = $masuk->diff($keluar);
                                                @endphp
                                                <span class="badge badge-info">
                                                    {{ $durasi->h }}j {{ $durasi->i }}m
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fe fe-calendar fe-48 mb-3"></i>
                                                <p>Tidak ada data absensi untuk periode ini</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets') }}/js/dataTables.bootstrap4.min.min.js"></script>
<script src="{{ asset('assets') }}/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#laporanBulananTable').DataTable({
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Tidak ada data yang ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(disaring dari _MAX_ total data)",
                "paginate": {
                    "previous": "Sebelumnya",
                    "next": "Selanjutnya"
                }
            },
            "order": [[1, "asc"]], // Sort by tanggal ascending
            "dom": '<"row"<"col-md-6"l><"col-md-6"f>>rt<"row"<"col-md-6"i><"col-md-6"p>>'
        });
    });
</script>
@endpush
