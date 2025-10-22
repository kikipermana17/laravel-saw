@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h1 class="h3 mb-2 text-primary">Data Absensi</h1>
                                <p class="text-muted mb-0">Riwayat kehadiran karyawan</p>
                            </div>
                            <div class="col-md-6 text-md-right">
                                <a href="{{ route('absensi.create') }}" class="btn btn-primary mb-2 mb-md-0">
                                    <i class="fe fe-camera mr-2"></i>Absen Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Session Alerts -->
        @if (session('success'))
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Berhasil!</strong> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Filter Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Filter Data</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('absensi.index') }}">
                            <div class="form-row align-items-end">
                                <div class="form-group col-md-2">
                                    <label for="bulan">Bulan</label>
                                    <select name="bulan" id="bulan" class="form-control">
                                        @for ($m = 1; $m <= 12; $m++)
                                            <option value="{{ $m }}"
                                                {{ (int) ($bulan ?? now()->month) === $m ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::create()->month($m)->monthName }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="tahun">Tahun</label>
                                    <select name="tahun" id="tahun" class="form-control">
                                        @foreach ($years ?? [now()->year] as $y)
                                            <option value="{{ $y }}"
                                                {{ (int) ($tahun ?? now()->year) === (int) $y ? 'selected' : '' }}>
                                                {{ $y }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @if (auth()->user()->isAdmin() || auth()->user()->isManager())
                                    <div class="form-group col-md-4">
                                        <label for="staf">Karyawan</label>
                                        <select name="staf" id="staf" class="form-control">
                                            <option value="">Semua Karyawan</option>
                                            @foreach ($stafList ?? collect() as $st)
                                                <option value="{{ $st->id }}"
                                                    {{ (string) ($stafId ?? '') === (string) $st->id ? 'selected' : '' }}>
                                                    {{ $st->name }} @if (!empty($st->nip))
                                                        ({{ $st->nip }})
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                <div class="form-group col-md-auto">
                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="fe fe-filter mr-2"></i> Terapkan Filter
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            @php
                $user = auth()->user();
                if ($user->isAdmin() || $user->isManager()) {
                    $totalHadir = $absensiList->where('status', 'hadir')->count();
                    $totalTerlambat = $absensiList->where('status', 'terlambat')->count();
                    $totalAlpa = $absensiList->where('status', 'alpa')->count();
                    $totalIzin = $absensiList->where('status', 'izin')->count();
                } else {
                    $totalHadir = $absensiList->where('status', 'hadir')->count();
                    $totalTerlambat = $absensiList->where('status', 'terlambat')->count();
                    $totalAlpa = $absensiList->where('status', 'alpa')->count();
                    $totalIzin = $absensiList->where('status', 'izin')->count();
                }
            @endphp

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Hadir</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalHadir }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-check-circle fe-24 text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Terlambat</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalTerlambat }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-clock fe-24 text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Alpa</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAlpa }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-x-circle fe-24 text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $absensiList->count() }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-calendar fe-24 text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Summary (Admin/Manager Only) -->
        @if (
            (auth()->user()->isAdmin() || auth()->user()->isManager()) &&
                isset($ringkasanBulanan) &&
                $ringkasanBulanan->count())
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                Ringkasan Bulanan - {{ \Carbon\Carbon::create()->month($bulan)->monthName }}
                                {{ $tahun }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="summaryTable">
                                    <thead class="thead-light">
                                        <tr>
                                            <th width="5%">#</th>
                                            <th>Karyawan</th>
                                            <th width="10%">Hadir</th>
                                            <th width="10%">Terlambat</th>
                                            <th width="10%">Alpa</th>
                                            <th width="10%">Izin</th>
                                            <th width="10%">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($ringkasanBulanan as $i => $row)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>
                                                    <strong>{{ optional($row->user)->name ?? '-' }}</strong>
                                                    @if (!empty(optional($row->user)->nip))
                                                        <div class="text-muted small">{{ optional($row->user)->nip }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="text-center">{{ (int) $row->hadir }}</td>
                                                <td class="text-center">{{ (int) $row->terlambat }}</td>
                                                <td class="text-center">{{ (int) $row->alpa }}</td>
                                                <td class="text-center">{{ (int) $row->izin }}</td>
                                                <td class="text-center font-weight-bold">{{ (int) $row->total }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Attendance History Table -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Riwayat Absensi</h5>
                    </div>
                    <div class="card-body">
                        @if ($absensiList->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-striped" id="absensiTable">
                                    <thead class="thead-light">
                                        <tr>
                                            <th width="5%">#</th>
                                            @if (auth()->user()->isAdmin() || auth()->user()->isManager())
                                                <th width="25%">Karyawan</th>
                                            @endif
                                            <th width="15%">Tanggal</th>
                                            <th width="15%">Jam Masuk</th>
                                            <th width="15%">Jam Keluar</th>
                                            <th width="15%">Status</th>
                                            <th width="10%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($absensiList as $absensi)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                @if (auth()->user()->isAdmin() || auth()->user()->isManager())
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm mr-3">
                                                                <img src="{{ asset('assets/avatars/face-1.jpg') }}"
                                                                    alt="{{ $absensi->user->name }}"
                                                                    class="avatar-img rounded-circle">
                                                            </div>
                                                            <div>
                                                                <strong>{{ $absensi->user->name }}</strong>
                                                                @if (!empty($absensi->user->nip))
                                                                    <br><small
                                                                        class="text-muted">{{ $absensi->user->nip }}</small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                @endif
                                                <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
                                                <td>
                                                    @if ($absensi->waktu_masuk)
                                                        <span class="badge badge-light">{{ $absensi->waktu_masuk->format('H:i:s') }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($absensi->waktu_keluar)
                                                        <span
                                                            class="badge badge-light">{{ $absensi->waktu_keluar->format('H:i:s') }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @php
                                                        $statusBadge =
                                                            [
                                                                'hadir' => 'badge-success',
                                                                'terlambat' => 'badge-warning',
                                                                'alpa' => 'badge-danger',
                                                                'izin' => 'badge-info',
                                                            ][$absensi->status] ?? 'badge-secondary';
                                                    @endphp
                                                    <span
                                                        class="badge {{ $statusBadge }}">{{ ucfirst($absensi->status) }}</span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('absensi.show', $absensi->id) }}"
                                                        class="btn btn-sm btn-outline-info" title="Detail Absensi">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="mb-4">
                                    <i class="fe fe-calendar fe-48 text-muted"></i>
                                </div>
                                <h4 class="text-muted">Tidak ada data absensi</h4>
                                <p class="text-muted mb-4">Belum ada riwayat absensi untuk periode yang dipilih.</p>
                                <a href="{{ route('absensi.create') }}" class="btn btn-primary">
                                    <i class="fe fe-camera mr-2"></i>Absen Sekarang
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card {
            border: none;
            border-radius: 0.5rem;
        }

        .avatar-img {
            width: 40px;
            height: 40px;
            object-fit: cover;
        }

        .border-left-success {
            border-left: 4px solid #1cc88a !important;
        }

        .border-left-warning {
            border-left: 4px solid #f6c23e !important;
        }

        .border-left-danger {
            border-left: 4px solid #e74a3b !important;
        }

        .border-left-info {
            border-left: 4px solid #36b9cc !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets') }}/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('assets') }}/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize DataTable for attendance history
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
                "order": [
                    [{{ auth()->user()->isAdmin() || auth()->user()->isManager() ? '2' : '1' }},
                        "desc"]
                ],
                "columnDefs": [{
                    "orderable": false,
                    "targets": [
                        {{ auth()->user()->isAdmin() || auth()->user()->isManager() ? '6' : '5' }}
                    ]
                }],
                "drawCallback": function(settings) {
                    // Update badge colors after table redraw
                    $('.badge').each(function() {
                        const text = $(this).text().toLowerCase();
                        const badgeClass = {
                            'hadir': 'badge-success',
                            'terlambat': 'badge-warning',
                            'alpa': 'badge-danger',
                            'izin': 'badge-info'
                        } [text] || 'badge-secondary';

                        $(this).removeClass(
                                'badge-success badge-warning badge-danger badge-info badge-secondary'
                                )
                            .addClass(badgeClass);
                    });
                }
            });

            // Initialize DataTable for summary table if exists
            if ($('#summaryTable').length) {
                $('#summaryTable').DataTable({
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
                    "order": [
                        [0, "asc"]
                    ]
                });
            }
        });
    </script>
@endpush
