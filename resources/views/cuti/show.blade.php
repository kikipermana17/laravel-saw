@extends('layouts.app')

@section('title', 'Detail Pengajuan Cuti/Izin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Detail Pengajuan Cuti/Izin</h5>
        <div class="card-tools">
            <a href="{{ route('cuti.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <dl class="row text-white">
                    <dt class="col-sm-4">Nama Karyawan</dt>
                    <dd class="col-sm-8">:&ensp;{{ $pengajuanCuti->user->name}}</dd>

                    <dt class="col-sm-4">Tanggal Mulai</dt>
                    {{-- <dd class="col-sm-8">{{ $pengajuanCuti->tanggal_mulai->format('d/m/Y') }}</dd> --}}
                    <dd class="col-sm-8">:&ensp;{{ \Carbon\Carbon::parse($pengajuanCuti->tanggal_mulai)->format('d/m/Y') }}</dd>
                    {{-- {{ \Carbon\Carbon::parse($user->from_date)->format('d/m/Y')}} --}}

                    <dt class="col-sm-4">Tanggal Selesai</dt>
                    {{-- <dd class="col-sm-8">{{ $pengajuanCuti->tanggal_selesai }}</dd> --}}
                    <dd class="col-sm-8">:&ensp;{{ \Carbon\Carbon::parse($pengajuanCuti->tanggal_selesai)->format('d/m/Y') }}</dd>

                    <dt class="col-sm-4">Jumlah Hari</dt>
                    <dd class="col-sm-8">:&ensp;{{ \Carbon\Carbon::parse($pengajuanCuti->tanggal_mulai)->diffInDays($pengajuanCuti->tanggal_selesai) + 1 }} hari</dd>
                    {{-- <dd class="col-sm-8">{{ $pengajuanCuti->tanggal_mulai + 1 }} hari</dd> --}}

                    <dt class="col-sm-4">Jenis</dt>
                    <dd class="col-sm-8">
                        @if($pengajuanCuti->type == 'cuti')
                        :&ensp;<span class="badge bg-info">Cuti</span>
                        @elseif($pengajuanCuti->type == 'izin')
                        :&ensp;<span class="badge bg-primary">Izin</span>
                        @else
                        :&ensp;<span class="badge bg-warning">Sakit</span>
                        @endif
                    </dd>
                </dl>
            </div>
            <div class="col-md-6">
                <dl class="row text-white">
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        @if($pengajuanCuti->status == 'menunggu')
                        :&ensp;<span class="badge bg-secondary">Menunggu</span>
                        @elseif($pengajuanCuti->status == 'disetujui')
                        :&ensp;<span class="badge bg-success">Disetujui</span>
                        @else
                        :&ensp;<span class="badge bg-danger">Ditolak</span>
                        @endif
                    </dd>

                    @if($pengajuanCuti->status != 'menunggu')
                    <dt class="col-sm-4">Disetujui Oleh</dt>
                    <dd class="col-sm-8">:&ensp;{{ $pengajuanCuti->disetujui->name }}</dd>

                    <dt class="col-sm-4">Tanggal Persetujuan</dt>
                    {{-- <dd class="col-sm-8">{{ $pengajuanCuti->updated_at }}</dd> --}}
                    <dd class="col-sm-8">:&ensp;{{ \Carbon\Carbon::parse($pengajuanCuti->updated_at)->format('d/m/Y H:i') }}</dd>
                    @endif

                    @if($pengajuanCuti->status == 'ditolak')
                    <dt class="col-sm-4">Alasan Penolakan</dt>
                    <dd class="col-sm-8">:&ensp;{{ $pengajuanCuti->alasan_penolakan ?? '-' }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        <div class="mt-4 text-white">
            <h6>Alasan Pengajuan</h6>
            <div class="p-3 rounded bg-dark text-white">
                {{ $pengajuanCuti->alasan }}
            </div>
        </div>

        @if($pengajuanCuti->status == 'menunggu' && $pengajuanCuti->user_id == auth()->id())
        <div class="mt-4">
            <a href="{{ route('cuti.edit', $pengajuanCuti->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('cuti.destroy', $pengajuanCuti->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengajuan ini?')">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection