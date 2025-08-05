@extends('layouts.app')

@section('title', 'Tambah Kriteria Penilaian')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Form Tambah Kriteria</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('kriteria.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Kriteria</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                            id="nama" name="nama" value="{{ old('nama') }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="bobot" class="form-label">Bobot (0-1)</label>
                        <input type="number" step="0.01" min="0.01" max="1" 
                            class="form-control @error('bobot') is-invalid @enderror" 
                            id="bobot" name="bobot" value="{{ old('bobot') }}" required>
                        @error('bobot')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="type" class="form-label">Jenis Kriteria</label>
                        <select class="form-control form-control @error('type') is-invalid @enderror" 
                            id="type" name="type" required>
                            <option value="benefit" {{ old('type') == 'benefit' ? 'selected' : '' }}>Benefit</option>
                            <option value="cost" {{ old('type') == 'cost' ? 'selected' : '' }}>Cost</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            {{-- <div class="mb-3">
                <label for="description" class="form-label">Deskripsi (Opsional)</label>
                <textarea class="form-control" id="description" name="description" rows="2">{{ old('description') }}</textarea>
            </div> --}}
            <div class="d-flex justify-content-between">
                <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection