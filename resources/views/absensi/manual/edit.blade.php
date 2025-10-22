@extends('layouts.app')

@section('title', 'Edit Absensi Manual')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Edit Absensi Manual — {{ $staf->name }}</h4>
    <a href="{{ route('absensi.manual.index') }}" class="btn btn-light">Kembali</a>
  </div>

  <div class="card shadow">
    <div class="card-body">
      <form action="{{ route('absensi.manual.update', $absensi->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="form-group">
          <label>Tanggal</label>
          <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($absensi->tanggal)->format('Y-m-d') }}" disabled>
        </div>

        <div class="form-row">
          <div class="form-group col-md-4">
            <label for="waktu_masuk">Waktu Masuk (opsional)</label>
            <input type="time" name="waktu_masuk" id="waktu_masuk" class="form-control @error('waktu_masuk') is-invalid @enderror" value="{{ old('waktu_masuk', $absensi->waktu_masuk) }}">
            @error('waktu_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <small class="text-muted d-block mt-1">Diisi ⇒ status otomatis hadir/terlambat.</small>
          </div>
          <div class="form-group col-md-4">
            <label for="waktu_keluar">Waktu Keluar (opsional)</label>
            <input type="time" name="waktu_keluar" id="waktu_keluar" class="form-control @error('waktu_keluar') is-invalid @enderror" value="{{ old('waktu_keluar', $absensi->waktu_keluar) }}">
            @error('waktu_keluar') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="form-group">
          <label for="status">Status (opsional)</label>
          <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
            <option value="">-- Biarkan Otomatis / Pilih --</option>
            @foreach(['hadir','terlambat','alpa','izin'] as $st)
              <option value="{{ $st }}" {{ old('status', $absensi->status)===$st ? 'selected':'' }}>{{ strtoupper($st) }}</option>
            @endforeach
          </select>
          @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
          <small class="text-muted d-block mt-1">Jika mengisi <strong>Waktu Masuk</strong>, sistem tetap akan menentukan status otomatis (hadir/terlambat).</small>
        </div>

        <button class="btn btn-primary" type="submit"><i class="fe fe-save"></i> Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>
@endsection
