@extends('layouts.app')

@section('title', 'Absensi Face Recognition')

@section('halaman', 'Absensi')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>
                        <i class="fas fa-calendar-check me-2"></i>&ensp;Data Absensi
                    </h2>
                    @if (auth()->user()->isKaryawan())
                        <a href="{{ route('absensi.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>&ensp;Absen Sekarang
                        </a>
                    @endif
                </div>
            </div>
        </div>

        @if (auth()->user()->isAdmin() || auth()->user()->isManager())
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="{{ route('absensi.laporan-harian') }}" class="btn btn-info">
                                        <i class="fas fa-chart-line me-2"></i>Laporan Harian
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="{{ route('absensi.laporan-bulanan') }}" class="btn btn-warning">
                                        <i class="fas fa-chart-bar me-2"></i>Laporan Bulanan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="basic-datatables" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        @if (auth()->user()->isAdmin() || auth()->user()->isManager())
                                            <th>Nama Karyawan</th>
                                        @endif
                                        <th>Tanggal</th>
                                        <th>Waktu Masuk</th>
                                        <th>Waktu Keluar</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($absensiList as $absensi)
                                        <tr>
                                            <td>{{ $loop->iteration + ($absensiList->currentPage() - 1) * $absensiList->perPage() }}
                                            </td>
                                            @if (auth()->user()->isAdmin() || auth()->user()->isManager())
                                                <td>{{ $absensi->user->nama }}</td>
                                            @endif
                                            <td class="text-white">{{ $absensi->tanggal->format('d/m/Y') }}</td>
                                            <td>
                                                @if ($absensi->waktu_masuk)
                                                    <span
                                                        class="badge bg-success text-white">{{ $absensi->waktu_masuk->format('H:i:s') }}</span>
                                                @else
                                                    <span class="badge bg-secondary text-white">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($absensi->waktu_keluar)
                                                    <span
                                                        class="badge bg-primary text-white">{{ $absensi->waktu_keluar->format('H:i:s') }}</span>
                                                @else
                                                    <span class="badge bg-secondary text-white">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @switch($absensi->status)
                                                    @case('hadir')
                                                        <span class="badge bg-success text-white">Hadir</span>
                                                    @break

                                                    @case('terlambat')
                                                        <span class="badge bg-warning text-white">Terlambat</span>
                                                    @break

                                                    @case('izin')
                                                        <span class="badge bg-info text-white">Izin</span>
                                                    @break

                                                    @case('sakit')
                                                        <span class="badge bg-secondary text-white">Sakit</span>
                                                    @break

                                                    @case('alfa')
                                                        <span class="badge bg-danger text-white">Alfa</span>
                                                    @break
                                                @endswitch
                                            </td>
                                            <td>
                                                <a href="{{ route('absensi.show', $absensi->id) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ auth()->user()->isKaryawan() ? '6' : '7' }}"
                                                    class="text-center">
                                                    <div class="py-4">
                                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                        <p class="text-muted">Belum ada data absensi</p>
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
        <script>
            $(document).ready(function() {
                $('#basic-datatables').DataTable({});

                $('#multi-filter-select').DataTable({
                    "pageLength": 5,
                    initComplete: function() {
                        this.api().columns().every(function() {
                            var column = this;
                            var select = $(
                                    '<select class="form-control"><option value=""></option></select>'
                                )
                                .appendTo($(column.footer()).empty())
                                .on('change', function() {
                                    var val = $.fn.dataTable.util.escapeRegex(
                                        $(this).val()
                                    );

                                    column
                                        .search(val ? '^' + val + '$' : '', true, false)
                                        .draw();
                                });

                            column.data().unique().sort().each(function(d, j) {
                                select.append('<option value="' + d + '">' + d +
                                    '</option>')
                            });
                        });
                    }
                });

                // Add Row
                $('#add-row').DataTable({
                    "pageLength": 5,
                });

                var action =
                    '<td> <div class="form-button-action"> <button type="button" data-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

                $('#addRowButton').click(function() {
                    $('#add-row').dataTable().fnAddData([
                        $("#addName").val(),
                        $("#addPosition").val(),
                        $("#addOffice").val(),
                        action
                    ]);
                    $('#addRowModal').modal('hide');

                });
            });
        </script>
    @endpush
