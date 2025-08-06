@extends('layouts.app')

@section('title', 'Edit Pengajuan Cuti/Izin')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Edit Pengajuan Cuti/Izin</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('cuti.update', $pengajuanCuti->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" 
                            value="{{ $pengajuanCuti->tanggal_mulai->format('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" 
                            value="{{ $pengajuanCuti->tanggal_selesai->format('Y-m-d') }}" required>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Jenis</label>
                <select class="form-control" id="type" name="type" required>
                    <option value="cuti" {{ $pengajuanCuti->type == 'cuti' ? 'selected' : '' }}>Cuti</option>
                    <option value="izin" {{ $pengajuanCuti->type == 'izin' ? 'selected' : '' }}>Izin</option>
                    <option value="sakit" {{ $pengajuanCuti->type == 'sakit' ? 'selected' : '' }}>Sakit</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="alasan" class="form-label">Alasan</label>
                <textarea class="form-control" id="alasan" name="alasan" rows="3" required>{{ $pengajuanCuti->alasan }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('cuti.show', $pengajuanCuti->id) }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection