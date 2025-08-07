@extends('layouts.app')

@section('title', 'Pengajuan Cuti/Izin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Daftar Pengajuan Cuti/Izin</h5>
        @if(Auth::user()->role == 'staf')
        <div class="card-tools">
            <a href="{{ route('cuti.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Ajukan Cuti/Izin
            </a>
        </div>
        @endif
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark text-white">
                    <tr>
                        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'manager')
                        <th>Nama Karyawan</th>
                        @endif
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Jenis</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        {{-- @if(Auth::user()->role == 'admin' || Auth::user()->role == 'manager') --}}
                        <th>Aksi</th>
                        {{-- @endif --}}
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0 text-white">
                    @forelse($pengajuanCutis as $request)
                    <tr>
                        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'manager')
                        <td>{{ $request->user->name }}</td>
                        @endif
                        <td>{{ $request->tanggal_mulai->format('d/m/Y') }}</td>
                        <td>{{ $request->tanggal_selesai->format('d/m/Y') }}</td>
                        <td>
                            @if($request->type == 'cuti')
                            <span class="badge bg-info">Cuti</span>
                            @elseif($request->type == 'izin')
                            <span class="badge bg-primary">Izin</span>
                            @else
                            <span class="badge bg-warning">Sakit</span>
                            @endif
                        </td>
                        <td>{{ Str::limit($request->alasan, 50) }}</td>
                        <td>
                            @if($request->status == 'menunggu')
                            <span class="badge bg-secondary">Menunggu</span>
                            @elseif($request->status == 'disetujui')
                            <span class="badge bg-success">Disetujui</span>
                            @else
                            <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('cuti.show', $request->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($request->status == 'menunggu' && $request->user_id == auth()->id())
                            <a href="{{ route('cuti.edit', $request->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('cuti.destroy', $request->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengajuan ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'manager')
                        <td>
                            @if($request->status == 'menunggu' && Auth::user()->role == 'manager')
                            <div class="btn-group">
                                <form action="{{ route('cuti.disetujui', $request->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success mr-2">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                </form>
                                <button type="button" class="btn btn-sm btn-danger ml-1" data-toggle="modal" data-target="#rejectModal{{ $request->id }}">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            </div>

                            <!-- Modal Tolak -->
                            <div class="modal fade" id="rejectModal{{ $request->id }}" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel{{ $request->id }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content bg-dark text-white">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="rejectModalLabel{{ $request->id }}">Tolak Pengajuan</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form action="{{ route('cuti.ditolak', $request->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label for="alasan_penolakan">Alasan Penolakan</label>
                                                    <textarea class="form-control" id="alasan_penolakan" name="alasan_penolakan" required></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Tolak Pengajuan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ Auth::user()->role == 'admin' || Auth::user()->role == 'manager' ? 7 : 6 }}" class="text-center">Tidak ada data pengajuan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection