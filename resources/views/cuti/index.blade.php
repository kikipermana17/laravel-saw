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
                            <h1 class="h3 mb-0 text-primary">Pengajuan Cuti/Izin</h1>
                            <p class="text-muted">Kelola pengajuan cuti, izin, dan sakit</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('cuti.create') }}" class="btn btn-primary">
                                <i class="fe fe-plus fe-16 mr-2"></i>Ajukan Cuti/Izin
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
        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'manager')
        <div class="col-md-3">
            <div class="card shadow border-left-primary">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-primary mb-2">Total Pengajuan</h6>
                            <h2 class="mb-0">{{ $pengajuanCutis->count() }}</h2>
                            <small class="text-muted">Semua pengajuan</small>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-file-text fe-24 text-primary"></span>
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
                            <h6 class="text-uppercase text-warning mb-2">Menunggu</h6>
                            <h2 class="mb-0">{{ $pengajuanCutis->where('status', 'menunggu')->count() }}</h2>
                            <small class="text-muted">Perlu persetujuan</small>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-clock fe-24 text-warning"></span>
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
                            <h6 class="text-uppercase text-success mb-2">Disetujui</h6>
                            <h2 class="mb-0">{{ $pengajuanCutis->where('status', 'disetujui')->count() }}</h2>
                            <small class="text-muted">Pengajuan diterima</small>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-check-circle fe-24 text-success"></span>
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
                            <h6 class="text-uppercase text-danger mb-2">Ditolak</h6>
                            <h2 class="mb-0">{{ $pengajuanCutis->where('status', 'ditolak')->count() }}</h2>
                            <small class="text-muted">Pengajuan ditolak</small>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-x-circle fe-24 text-danger"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Table Pengajuan Cuti -->
        <div class="col-md-12 mt-4">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="card-title">Daftar Pengajuan</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="cutiTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'manager')
                                    <th>Karyawan</th>
                                    @endif
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                    <th>Alasan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pengajuanCutis as $pengajuan)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'manager')
                                        <td>{{ $pengajuan->user->name }}</td>
                                        @endif
                                        <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d M Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->format('d M Y') }}</td>
                                        <td>
                                            @php
                                                $typeColors = [
                                                    'cuti' => 'primary',
                                                    'izin' => 'info',
                                                    'sakit' => 'warning'
                                                ];
                                            @endphp
                                            <span class="badge badge-{{ $typeColors[$pengajuan->type] ?? 'secondary' }}">
                                                {{ ucfirst($pengajuan->type) }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'menunggu' => 'warning',
                                                    'disetujui' => 'success',
                                                    'ditolak' => 'danger',
                                                    'dibatalkan' => 'secondary'
                                                ];
                                            @endphp
                                            <span class="badge badge-{{ $statusColors[$pengajuan->status] ?? 'secondary' }}">
                                                {{ ucfirst($pengajuan->status) }}
                                            </span>
                                        </td>
                                        <td>{{ Str::limit($pengajuan->alasan, 50) }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('cuti.show', $pengajuan->id) }}"
                                                   class="btn btn-sm btn-info"
                                                   title="Detail">
                                                    <i class="fe fe-eye fe-12"></i>
                                                </a>

                                                @if($pengajuan->status == 'menunggu' && $pengajuan->user_id == auth()->id())
                                                <a href="{{ route('cuti.edit', $pengajuan->id) }}"
                                                   class="btn btn-sm btn-warning"
                                                   title="Edit">
                                                    <i class="fe fe-edit fe-12"></i>
                                                </a>
                                                @endif

                                                @if((Auth::user()->role == 'admin' || Auth::user()->role == 'manager') && $pengajuan->status == 'menunggu')
                                                <button type="button" class="btn btn-sm btn-success"
                                                        data-toggle="modal" data-target="#approveModal{{ $pengajuan->id }}"
                                                        title="Setujui">
                                                    <i class="fe fe-check fe-12"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger"
                                                        data-toggle="modal" data-target="#rejectModal{{ $pengajuan->id }}"
                                                        title="Tolak">
                                                    <i class="fe fe-x fe-12"></i>
                                                </button>
                                                @endif

                                                @if($pengajuan->user_id == auth()->id() || Auth::user()->role == 'admin')
                                                <form action="{{ route('cuti.destroy', $pengajuan->id) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengajuan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                        <i class="fe fe-trash-2 fe-12"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            </div>

                                            <!-- Modal Approve -->
                                            @if((Auth::user()->role == 'admin' || Auth::user()->role == 'manager') && $pengajuan->status == 'menunggu')
                                            <div class="modal fade" id="approveModal{{ $pengajuan->id }}" tabindex="-1" role="dialog">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Setujui Pengajuan</h5>
                                                            <button type="button" class="close" data-dismiss="modal">
                                                                <span>&times;</span>
                                                            </button>
                                                        </div>
                                                        <form action="{{ route('cuti.disetujui', $pengajuan->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-body">
                                                                <p>Apakah Anda yakin ingin menyetujui pengajuan ini?</p>
                                                                <p><strong>Karyawan:</strong> {{ $pengajuan->user->name }}</p>
                                                                <p><strong>Periode:</strong> {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->format('d M Y') }}</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-success">Setujui</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif

                                            <!-- Modal Reject -->
                                            @if((Auth::user()->role == 'admin' || Auth::user()->role == 'manager') && $pengajuan->status == 'menunggu')
                                            <div class="modal fade" id="rejectModal{{ $pengajuan->id }}" tabindex="-1" role="dialog">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Tolak Pengajuan</h5>
                                                            <button type="button" class="close" data-dismiss="modal">
                                                                <span>&times;</span>
                                                            </button>
                                                        </div>
                                                        <form action="{{ route('cuti.ditolak', $pengajuan->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="alasan_penolakan">Alasan Penolakan *</label>
                                                                    <textarea class="form-control" id="alasan_penolakan" name="alasan_penolakan" rows="3" required placeholder="Masukkan alasan penolakan"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-danger">Tolak</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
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
<script>
    $(document).ready(function() {
        $('#cutiTable').DataTable({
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
                { "orderable": false, "targets": [{{ Auth::user()->role == 'admin' || Auth::user()->role == 'manager' ? 7 : 6 }}] }
            ],
            "order": [[0, 'asc']]
        });
    });
</script>
@endpush
