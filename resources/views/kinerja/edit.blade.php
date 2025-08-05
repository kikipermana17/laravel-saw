@extends('layouts.app')

@section('title', 'Edit Penilaian Kinerja')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Edit Penilaian Kinerja</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('kinerja.update', $kinerja->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Karyawan</label>
                        <select class="form-control" id="user_id" name="user_id" required>
                            @foreach($user as $employee)
                            <option value="{{ $employee->id }}" 
                                {{ $kinerja->user_id == $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_evaluasi" class="form-label">Tanggal Evaluasi</label>
                        <input type="date" class="form-control" id="tanggal_evaluasi" name="tanggal_evaluasi" 
                            value="{{ $kinerja->tanggal_evaluasi->format('Y-m-d') }}" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nilai_kinerja" class="form-label">Nilai Kinerja (1-100)</label>
                        <input type="number" class="form-control" id="nilai_kinerja" name="nilai_kinerja" 
                            min="1" max="100" value="{{ $kinerja->nilai_kinerja }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nilai_kerjasama" class="form-label">Nilai Kerjasama (1-100)</label>
                        <input type="number" class="form-control" id="nilai_kerjasama" name="nilai_kerjasama" 
                            min="1" max="100" value="{{ $kinerja->nilai_kerjasama }}" required>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="keterangan" class="form-label">Komentar</label>
                <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ $kinerja->keterangan }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('kinerja.show', $kinerja->id) }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection