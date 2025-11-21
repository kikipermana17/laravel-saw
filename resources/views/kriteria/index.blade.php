@extends('layouts.app')

@section('content')
    <div class="col-md-12">

        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> {{ session('error') }}
            @if ($errors->has('error'))
                {{ $errors->first('error') }}
            @else
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            @endif
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <div class="row">
            <!-- Page header -->
            <div class="col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h1 class="h3 mb-0 text-primary">Data Kriteria</h1>
                                <p class="text-muted">Kelola kriteria penilaian karyawan</p>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="{{ route('kriteria.create') }}" class="btn btn-primary">
                                    <i class="fe fe-plus fe-16 mr-2"></i>Tambah Kriteria
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Bobot Card -->
            <div class="col-md-4">
                <div class="card shadow border-left-primary">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-primary mb-2">Total Bobot</h6>
                                <h2 class="mb-0">{{ number_format($total * 100, 1) }}%</h2>
                                <small class="text-muted">{{ number_format($total, 3) }} dari 1.000</small>
                            </div>
                            <div class="col-auto">
                                <span class="fe fe-percent fe-24 text-primary"></span>
                            </div>
                        </div>
                        <div class="progress mt-2" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $total * 100 }}%"
                                aria-valuenow="{{ $total * 100 }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Card -->
            <div class="col-md-4">
                <div class="card shadow border-left-{{ $total == 1.0 ? 'success' : 'warning' }}">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-{{ $total == 1.0 ? 'success' : 'warning' }} mb-2">Status</h6>
                                <h4 class="mb-0 text-{{ $total == 1.0 ? 'success' : 'warning' }}">
                                    {{ $total == 1.0 ? 'Optimal' : 'Belum Optimal' }}
                                </h4>
                                <small class="text-muted">
                                    {{ $total == 1.0 ? 'Total bobot sudah 100%' : 'Total bobot belum 100%' }}
                                </small>
                            </div>
                            <div class="col-auto">
                                <span
                                    class="fe fe-{{ $total == 1.0 ? 'check-circle' : 'alert-circle' }} fe-24 text-{{ $total == 1.0 ? 'success' : 'warning' }}"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jumlah Kriteria Card -->
            <div class="col-md-4">
                <div class="card shadow border-left-info">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-info mb-2">Jumlah Kriteria</h6>
                                <h2 class="mb-0">{{ $kriteria->count() }}</h2>
                                <small class="text-muted">Kriteria aktif</small>
                            </div>
                            <div class="col-auto">
                                <span class="fe fe-list fe-24 text-info"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Kriteria -->
            <div class="col-md-12 mt-4">
                <div class="card shadow">
                    <div class="card-header">
                        <h4 class="card-title">Daftar Kriteria</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="kriteriaTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Kriteria</th>
                                        <th>Bobot</th>
                                        <th>Persentase</th>
                                        <th>Tipe</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($kriteria as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->nama }}</td>
                                            <td>{{ number_format($item->bobot, 3) }}</td>
                                            <td>
                                                <span class="badge badge-light">
                                                    {{ number_format($item->bobot * 100, 1) }}%
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge badge-{{ $item->type == 'benefit' ? 'success' : 'danger' }}">
                                                    {{ ucfirst($item->type) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('kriteria.show', $item->id) }}"
                                                        class="btn btn-sm btn-info" title="Detail">
                                                        <i class="fe fe-eye fe-12"></i>
                                                    </a>
                                                    <a href="{{ route('kriteria.edit', $item->id) }}"
                                                        class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fe fe-edit fe-12"></i>
                                                    </a>
                                                    <form action="{{ route('kriteria.destroy', $item->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kriteria ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                            <i class="fe fe-trash-2 fe-12"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="fe fe-inbox fe-48 mb-3"></i>
                                                    <p>Tidak ada data kriteria</p>
                                                    <a href="{{ route('kriteria.create') }}" class="btn btn-primary">
                                                        Tambah Kriteria Pertama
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
            $('#kriteriaTable').DataTable({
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
                "columnDefs": [{
                        "orderable": false,
                        "targets": [5]
                    } // Non-aktifkan sorting untuk kolom aksi
                ]
            });
        });
    </script>
@endpush
