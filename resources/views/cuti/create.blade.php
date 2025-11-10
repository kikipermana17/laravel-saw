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
                            <h1 class="h3 mb-0 text-primary">Ajukan Cuti/Izin</h1>
                            <p class="text-muted">Form pengajuan cuti, izin, atau sakit</p>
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

        <!-- Form -->
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('cuti.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_mulai">Tanggal Mulai *</label>
                                    <input type="date" class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                           id="tanggal_mulai" name="tanggal_mulai"
                                           value="{{ old('tanggal_mulai') }}"
                                           min="{{ date('Y-m-d') }}" required>
                                    @error('tanggal_mulai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_selesai">Tanggal Selesai *</label>
                                    <input type="date" class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                           id="tanggal_selesai" name="tanggal_selesai"
                                           value="{{ old('tanggal_selesai') }}"
                                           min="{{ date('Y-m-d') }}" required>
                                    @error('tanggal_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="type">Jenis *</label>
                            <select class="form-control @error('type') is-invalid @enderror"
                                    id="type" name="type" required>
                                <option value="">Pilih Jenis</option>
                                <option value="cuti" {{ old('type') == 'cuti' ? 'selected' : '' }}>Cuti</option>
                                <option value="izin" {{ old('type') == 'izin' ? 'selected' : '' }}>Izin</option>
                                <option value="sakit" {{ old('type') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="alasan">Alasan *</label>
                            <textarea class="form-control @error('alasan') is-invalid @enderror"
                                      id="alasan" name="alasan" rows="4"
                                      placeholder="Jelaskan alasan pengajuan cuti/izin/sakit" required>{{ old('alasan') }}</textarea>
                            @error('alasan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- <div class="form-group">
                            <label for="dokumen_pendukung">Dokumen Pendukung</label>
                            <input type="file" class="form-control-file @error('dokumen_pendukung') is-invalid @enderror"
                                   id="dokumen_pendukung" name="dokumen_pendukung">
                            @error('dokumen_pendukung')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Upload dokumen pendukung (opsional). Format: PDF, JPG, PNG. Maks: 2MB
                            </small>
                        </div> --}}

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-send fe-16 mr-2"></i>Ajukan Cuti
                            </button>
                            <a href="{{ route('cuti.index') }}" class="btn btn-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tanggalMulai = document.getElementById('tanggal_mulai');
        const tanggalSelesai = document.getElementById('tanggal_selesai');

        tanggalMulai.addEventListener('change', function() {
            tanggalSelesai.min = this.value;
            if (tanggalSelesai.value && tanggalSelesai.value < this.value) {
                tanggalSelesai.value = this.value;
            }
        });
    });
</script>
@endpush
@endsection
