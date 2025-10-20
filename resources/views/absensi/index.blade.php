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
                            <h1 class="h3 mb-0 text-primary">Data Absensi</h1>
                            <p class="text-muted">Riwayat kehadiran karyawan</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('absensi.create') }}" class="btn btn-primary">
                                <i class="fe fe-camera fe-16 mr-2"></i>Absen Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Session -->
        @if(session('success'))
            <div class="col-md-12">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="col-md-12">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
        @endif

        <!-- Statistics Cards -->
        @php
            $user = auth()->user();
            if($user->isAdmin() || $user->isManager()) {
                $totalHadir = $absensiList->where('status', 'hadir')->count();
                $totalTerlambat = $absensiList->where('status', 'terlambat')->count();
                $totalAlpa = $absensiList->where('status', 'alpa')->count();
            } else {
                $totalHadir = $absensiList->where('status', 'hadir')->count();
                $totalTerlambat = $absensiList->where('status', 'terlambat')->count();
                $totalAlpa = $absensiList->where('status', 'alpa')->count();
            }
        @endphp

        <div class="col-md-3">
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

        <div class="col-md-3">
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

        <div class="col-md-3">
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

        <div class="col-md-3">
            <div class="card shadow border-left-info">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-info mb-2">Total</h6>
                            <h2 class="mb-0">{{ $absensiList->count() }}</h2>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-calendar fe-24 text-info"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Absensi -->
        <div class="col-md-12 mt-4">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="card-title">Riwayat Absensi</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="absensiTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                                        <th>Karyawan</th>
                                    @endif
                                    <th>Tanggal</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($absensiList as $absensi)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        @if(auth()->user()->isAdmin() || auth()->user()->isManager())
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
                                        @endif
                                        <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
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
                                            <a href="{{ route('absensi.show', $absensi->id) }}"
                                               class="btn btn-sm btn-info"
                                               title="Detail">
                                                <i class="fe fe-eye fe-12"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->isAdmin() || auth()->user()->isManager() ? '7' : '6' }}" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fe fe-calendar fe-48 mb-3"></i>
                                                <p>Tidak ada data absensi</p>
                                                <a href="{{ route('absensi.create') }}" class="btn btn-primary">
                                                    Absen Sekarang
                                                </a>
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
        $('#absensiTable').DataTable({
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
            "order": [[ {{ auth()->user()->isAdmin() || auth()->user()->isManager() ? '2' : '1' }}, "desc" ]], // Sort by tanggal descending
            "columnDefs": [
                {
                    "orderable": false,
                    "targets": [
                        {{ auth()->user()->isAdmin() || auth()->user()->isManager() ? '6' : '5' }}
                    ]
                } // Non-aktifkan sorting untuk kolom aksi
            ]
        });
    });
</script>
@endpush
