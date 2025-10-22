@extends('layouts.app')

@section('title', 'Tambah Absensi Manual')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Tambah Absensi Manual</h4>
    <a href="{{ route('absensi.manual.index') }}" class="btn btn-light">Kembali</a>
  </div>

  <div class="card shadow">
    <div class="card-body">
      <form action="{{ route('absensi.manual.store') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="user_id">Staf</label>
          <select name="user_id" id="user_id" class="form-control @error('user_id') is-invalid @enderror" required>
            <option value="">-- Pilih Staf --</option>
            @foreach($stafs as $s)
              <option value="{{ $s->id }}" {{ old('user_id')==$s->id ? 'selected':'' }}>
                {{ $s->name }} @if($s->nip) ({{ $s->nip }}) @endif
              </option>
            @endforeach
          </select>
          @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="tanggal">Tanggal</label>
          <input type="date" name="tanggal" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', now()->toDateString()) }}" required>
          @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-row">
          <div class="form-group col-md-4">
            <label for="waktu_masuk">Waktu Masuk (opsional)</label>
            <input type="time" name="waktu_masuk" id="waktu_masuk" class="form-control @error('waktu_masuk') is-invalid @enderror" value="{{ old('waktu_masuk') }}" placeholder="08:00">
            @error('waktu_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <small class="text-muted d-block mt-1">Jika diisi, status akan otomatis menjadi <em>hadir</em> (≤ 08:00) atau <em>terlambat</em> (&gt; 08:00).</small>
          </div>
          <div class="form-group col-md-4">
            <label for="waktu_keluar">Waktu Keluar (opsional)</label>
            <input type="time" name="waktu_keluar" id="waktu_keluar" class="form-control @error('waktu_keluar') is-invalid @enderror" value="{{ old('waktu_keluar') }}" placeholder="17:00">
            @error('waktu_keluar') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="form-group">
          <label for="status">Status (opsional)</label>
          <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
            <option value="">-- Pilih Status --</option>
            @foreach(['hadir','terlambat','alpa','izin'] as $st)
              <option value="{{ $st }}" {{ old('status')===$st ? 'selected':'' }}>{{ strtoupper($st) }}</option>
            @endforeach
          </select>
          @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
          <small class="text-muted d-block mt-1">Jika mengisi <strong>Waktu Masuk</strong>, sistem akan mengabaikan pilihan status dan menentukannya otomatis (hadir/terlambat).</small>
        </div>

        <button class="btn btn-primary" type="submit"><i class="fe fe-save"></i> Simpan</button>
      </form>
    </div>
  </div>
</div>
@endsection
