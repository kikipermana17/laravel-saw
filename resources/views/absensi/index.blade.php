@extends('layouts.app')

@section('title', 'Absensi Face Recognition')

@section('halaman', 'Absensi')

@section('content')
<div class="container">
    <!-- Alert notifications -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Cuti aktif notification -->
    @if(auth()->user()->isKaryawan())
        @php
            $cutiAktif = App\Models\PengajuanCuti::where('user_id', auth()->id())
                ->where('status', 'disetujui')
                ->where('tanggal_mulai', '<=', now()->format('Y-m-d'))
                ->where('tanggal_selesai', '>=', now()->format('Y-m-d'))
                ->first();
        @endphp
        @if($cutiAktif)
        <div class="alert alert-info">
            Anda sedang dalam masa cuti sampai {{ $cutiAktif->tanggal_selesai->format('d/m/Y') }}
        </div>
        @endif
    @endif

    <!-- Header and create button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-calendar-check mr-2"></i>Data Absensi</h2>
        @if(auth()->user()->isKaryawan() && !isset($cutiAktif))
            <a href="{{ route('absensi.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Absen Sekarang
            </a>
        @endif
    </div>

    <!-- Admin tools -->
    @if(auth()->user()->isAdmin() || auth()->user()->isManager())
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-2 mb-md-0">
                    <a href="{{ route('absensi.laporan-harian') }}" class="btn btn-secondary btn-block">
                        <i class="fas fa-chart-line mr-1"></i> Laporan Harian
                    </a>
                </div>
                <div class="col-md-4 mb-2 mb-md-0">
                    <a href="{{ route('absensi.laporan-bulanan') }}" class="btn btn-info btn-block">
                        <i class="fas fa-chart-bar mr-1"></i> Laporan Bulanan
                    </a>
                </div>
                <div class="col-md-4">
                    <form action="{{ route('absensi.tandaiAlpaManual') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Yakin ingin tandai alpa?')">
                            <i class="fas fa-user-slash mr-1"></i> Tandai Alpa
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Main table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="absensiTable" class="table table-striped" style="width:100%">
                    <thead class="thead-dark">
                        <tr>
                            <th width="5%">No</th>
                            @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                                <th>Nama Karyawan</th>
                            @endif
                            <th>Tanggal</th>
                            <th>Masuk</th>
                            <th>Keluar</th>
                            <th>Status</th>
                            <th width="8%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($absensiList as $absensi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                                <td>{{ $absensi->user->name }}</td>
                            @endif
                            <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
                            <td>
                                @if($absensi->waktu_masuk)
                                    <span class="badge badge-success">{{ $absensi->waktu_masuk->format('H:i') }}</span>
                                @else
                                    <span class="badge badge-secondary">-</span>
                                @endif
                            </td>
                            <td>
                                @if($absensi->waktu_keluar)
                                    <span class="badge badge-primary">{{ $absensi->waktu_keluar->format('H:i') }}</span>
                                @else
                                    <span class="badge badge-secondary">-</span>
                                @endif
                            </td>
                            <td>
                                @switch($absensi->status)
                                    @case('hadir') <span class="badge badge-success">Hadir</span> @break
                                    @case('terlambat') <span class="badge badge-warning">Terlambat</span> @break
                                    @case('izin') <span class="badge badge-info">Izin</span> @break
                                    @case('sakit') <span class="badge badge-secondary">Sakit</span> @break
                                    @case('cuti') <span class="badge badge-dark">Cuti</span> @break
                                    @case('alpa') <span class="badge badge-danger">Alpa</span> @break
                                @endswitch
                            </td>
                            <td class="text-center">
                                <a href="{{ route('absensi.show', $absensi->id) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
<style>
    /* Custom pagination styling */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.10rem 0.1rem !important;
        margin-left: 0 !important;
        display: inline-block;
        min-width: 1.5em;
        text-align: center;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #007bff !important;
        color: white !important;
        border-color: #007bff !important;
    }
    
    .dataTables_wrapper .dataTables_paginate .ellipsis {
        padding: 0.25rem 0.5rem;
    }
    
    .dataTables_wrapper .dataTables_paginate {
        padding-top: 0.5rem;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js"></script>
<script>
$(document).ready(function() {
    var table = $('#absensiTable').DataTable({
        "order": [[2, "desc"]],
        "columnDefs": [
            { "orderable": false, "targets": [0, {{ auth()->user()->isAdmin() || auth()->user()->isManager() ? 6 : 5 }}] },
            { "className": "text-center", "targets": [0, 3, 4, 5, 6] }
        ],
        "language": {
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Tidak ada data yang ditemukan",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "infoEmpty": "Tidak ada data",
            "infoFiltered": "(difilter dari _MAX_ total data)",
            "search": "Cari:",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        },
        "drawCallback": function(settings) {
            var api = this.api();
            var startIndex = api.page.info().start;
            
            api.column(0, {page:'current'}).nodes().each(function(cell, i) {
                cell.innerHTML = startIndex + i + 1;
            });

            // Custom pagination dengan spacing yang lebih rapat
            var pagination = $(this).closest('.dataTables_wrapper').find('.dataTables_paginate');
            pagination.find('ul.pagination').addClass('pagination-sm').css({
                'margin': '0',
                'flex-wrap': 'nowrap'
            });
            
            pagination.find('.paginate_button').css({
                'padding': '0.25rem 0.5rem',
                'margin': '0 1px',
                'min-width': 'auto'
            });
        }
    });
});
</script>
@endpush