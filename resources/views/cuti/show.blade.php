@extends('layouts.app')

@section('content')
<div class="col-md-8">
    <div class="row">
        <!-- Page header -->
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h1 class="h3 mb-0 text-primary">Detail Pengajuan</h1>
                            <p class="text-muted">Informasi lengkap pengajuan cuti/izin</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('cuti.index') }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left fe-16 mr-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Information -->
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Karyawan</th>
                                    <td>{{ $pengajuanCuti->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Mulai</th>
                                    <td>{{ \Carbon\Carbon::parse($pengajuanCuti->tanggal_mulai)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Selesai</th>
                                    <td>{{ \Carbon\Carbon::parse($pengajuanCuti->tanggal_selesai)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Durasi</th>
                                    <td>
                                        @php
                                            $start = \Carbon\Carbon::parse($pengajuanCuti->tanggal_mulai);
                                            $end = \Carbon\Carbon::parse($pengajuanCuti->tanggal_selesai);
                                            $duration = $start->diffInDays($end) + 1;
                                        @endphp
                                        {{ $duration }} hari
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Jenis</th>
                                    <td>
                                        <span class="badge badge-{{
                                            $pengajuanCuti->type == 'cuti' ? 'primary' :
                                            ($pengajuanCuti->type == 'izin' ? 'info' : 'warning')
                                        }}">
                                            {{ ucfirst($pengajuanCuti->type) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge badge-{{
                                            $pengajuanCuti->status == 'disetujui' ? 'success' :
                                            ($pengajuanCuti->status == 'ditolak' ? 'danger' :
                                            ($pengajuanCuti->status == 'menunggu' ? 'warning' : 'secondary'))
                                        }}">
                                            {{ ucfirst($pengajuanCuti->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tanggal Pengajuan</th>
                                    <td>{{ $pengajuanCuti->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                @if($pengajuanCuti->status != 'menunggu')
                                <tr>
                                    <th>Tanggal Persetujuan</th>
                                    <td>{{ $pengajuanCuti->updated_at->format('d M Y H:i') }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <h5>Alasan</h5>
                            <div class="border rounded p-3 bg-light">
                                {{ $pengajuanCuti->alasan }}
                            </div>
                        </div>
                    </div>

                    @if($pengajuanCuti->status == 'ditolak' && $pengajuanCuti->alasan_penolakan)
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <h5 class="text-danger">Alasan Penolakan</h5>
                            <div class="border rounded p-3 bg-light">
                                {{ $pengajuanCuti->alasan_penolakan }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($pengajuanCuti->dokumen_pendukung)
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <h5>Dokumen Pendukung</h5>
                            <a href="{{ asset('storage/' . $pengajuanCuti->dokumen_pendukung) }}"
                               target="_blank" class="btn btn-outline-primary">
                                <i class="fe fe-download fe-16 mr-2"></i>Download Dokumen
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-md-12 text-right">
                            @if($pengajuanCuti->status == 'menunggu' && $pengajuanCuti->user_id == auth()->id())
                            <a href="{{ route('cuti.edit', $pengajuanCuti->id) }}" class="btn btn-warning">
                                <i class="fe fe-edit fe-16 mr-2"></i>Edit
                            </a>
                            @endif

                            @if((Auth::user()->role == 'admin' || Auth::user()->role == 'manager') && $pengajuanCuti->status == 'menunggu')
                            <form action="{{ route('cuti.disetujui', $pengajuanCuti->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="fe fe-check fe-16 mr-2"></i>Setujui
                                </button>
                            </form>

                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#rejectModal">
                                <i class="fe fe-x fe-16 mr-2"></i>Tolak
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
@if((Auth::user()->role == 'admin' || Auth::user()->role == 'manager') && $pengajuanCuti->status == 'menunggu')
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Pengajuan</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form action="{{ route('cuti.ditolak', $pengajuanCuti->id) }}" method="POST">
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
@endsection
