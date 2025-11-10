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
                                <h1 class="h3 mb-0 text-primary">Data Karyawan</h1>
                                <p class="text-muted">Kelola data karyawan perusahaan</p>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="{{ route('karyawan.create') }}" class="btn btn-primary">
                                    <i class="fe fe-user-plus fe-16 mr-2"></i>Tambah Karyawan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alert Session -->
            @if (session('success'))
                <div class="col-md-12">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            @endif

            @if (session('error'))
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
            <div class="col-md-3">
                <div class="card shadow border-left-primary">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-primary mb-2">Total Karyawan</h6>
                                <h2 class="mb-0">{{ $karyawanList->count() }}</h2>
                            </div>
                            <div class="col-auto">
                                <span class="fe fe-users fe-24 text-primary"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-left-success">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-success mb-2">Aktif</h6>
                                <h2 class="mb-0">{{ $karyawanList->where('status_aktif', true)->count() }}</h2>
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
                                <h6 class="text-uppercase text-warning mb-2">Manager</h6>
                                <h2 class="mb-0">{{ $karyawanList->where('role', 'manager')->count() }}</h2>
                            </div>
                            <div class="col-auto">
                                <span class="fe fe-user-check fe-24 text-warning"></span>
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
                                <h6 class="text-uppercase text-info mb-2">Staf</h6>
                                <h2 class="mb-0">{{ $karyawanList->where('role', 'staf')->count() }}</h2>
                            </div>
                            <div class="col-auto">
                                <span class="fe fe-user fe-24 text-info"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Karyawan -->
            <div class="col-md-12 mt-4">
                <div class="card shadow">
                    <div class="card-header">
                        <h4 class="card-title">Daftar Karyawan</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="karyawanTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>NIP</th>
                                        <th>Jabatan</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($karyawanList as $karyawan)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm mr-3">
                                                        <img src="{{ $karyawan->foto_url }}" alt="{{ $karyawan->name }}"
                                                            class="avatar-img rounded-circle"
                                                            style="width: 56px; height: 56px; object-fit: cover; border: 3px solid #e9ecef;"
                                                            onerror="this.src='{{ asset('assets/avatars/face-1.jpg') }}'">
                                                    </div>
                                                    <div>
                                                        <strong>{{ $karyawan->name }}</strong>
                                                        @if ($karyawan->departemen)
                                                            <br><small
                                                                class="text-muted">{{ $karyawan->departemen }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $karyawan->email }}</td>
                                            <td>{{ $karyawan->nip }}</td>
                                            <td>{{ $karyawan->jabatan ?? '-' }}</td>
                                            <td>
                                                <span
                                                    class="badge badge-{{ $karyawan->role == 'admin' ? 'danger' : ($karyawan->role == 'manager' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($karyawan->role) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge badge-{{ $karyawan->status_aktif ? 'success' : 'secondary' }}">
                                                    {{ $karyawan->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('karyawan.show', $karyawan->id) }}"
                                                        class="btn btn-sm btn-info" title="Detail">
                                                        <i class="fe fe-eye fe-12"></i>
                                                    </a>
                                                    <a href="{{ route('karyawan.edit', $karyawan->id) }}"
                                                        class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fe fe-edit fe-12"></i>
                                                    </a>
                                                    <form action="{{ route('karyawan.destroy', $karyawan->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus karyawan ini?')">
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
                                            <td colspan="8" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="fe fe-users fe-48 mb-3"></i>
                                                    <p>Tidak ada data karyawan</p>
                                                    <a href="{{ route('karyawan.create') }}" class="btn btn-primary">
                                                        Tambah Karyawan Pertama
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
            $('#karyawanTable').DataTable({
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
                        "targets": [7]
                    } // Non-aktifkan sorting untuk kolom aksi
                ]
            });
        });
    </script>
@endpush
