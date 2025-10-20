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
                            <h1 class="h3 mb-0 text-primary">Data Lokasi Absen</h1>
                            <p class="text-muted">Kelola zona lokasi untuk absensi karyawan</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('lokasi-absen.create') }}" class="btn btn-primary">
                                <i class="fe fe-plus fe-16 mr-2"></i>Tambah Lokasi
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

        <!-- Statistik Cards -->
        <div class="col-md-4">
            <div class="card shadow border-left-primary">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-primary mb-2">Total Lokasi</h6>
                            <h2 class="mb-0">{{ $items->count() }}</h2>
                            <small class="text-muted">Semua lokasi</small>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-map-pin fe-24 text-primary"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-left-success">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-success mb-2">Lokasi Aktif</h6>
                            <h2 class="mb-0">{{ $items->where('aktif', true)->count() }}</h2>
                            <small class="text-muted">Zona aktif</small>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-check-circle fe-24 text-success"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-left-warning">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-warning mb-2">Lokasi Nonaktif</h6>
                            <h2 class="mb-0">{{ $items->where('aktif', false)->count() }}</h2>
                            <small class="text-muted">Zona dinonaktifkan</small>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-x-circle fe-24 text-warning"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Lokasi -->
        <div class="col-md-12 mt-4">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="card-title">Daftar Lokasi Absen</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="lokasiTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Lokasi</th>
                                    <th>Latitude</th>
                                    <th>Longitude</th>
                                    <th>Radius (m)</th>
                                    <th>Status</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ number_format($item->latitude, 6) }}</td>
                                        <td>{{ number_format($item->longitude, 6) }}</td>
                                        <td>{{ $item->radius_meter }} m</td>
                                        <td>
                                            <span class="badge badge-{{ $item->aktif ? 'success' : 'secondary' }}">
                                                {{ $item->aktif ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td>{{ Str::limit($item->deskripsi, 50) }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('lokasi-absen.edit', $item->id) }}"
                                                   class="btn btn-sm btn-warning"
                                                   title="Edit">
                                                    <i class="fe fe-edit fe-12"></i>
                                                </a>
                                                <form action="{{ route('lokasi-absen.destroy', $item->id) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus lokasi ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                        <i class="fe fe-trash-2 fe-12"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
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
        $('#lokasiTable').DataTable({
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Tidak ada data yang ditemukan",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(disaring dari _MAX_ total data)",
                "paginate": {
                    "previous": "Sebelumnya",
                    "next": "Selanjutnya"
                }
            },
            "columnDefs": [
                { "orderable": false, "targets": [7] } // Non-aktifkan sorting untuk kolom aksi
            ],
            "order": [[0, 'asc']] // Urutkan berdasarkan kolom pertama
        });
    });
</script>
@endpush
