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
                            <h1 class="h3 mb-0 text-primary">Edit Kriteria</h1>
                            <p class="text-muted">Ubah data kriteria</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left fe-16 mr-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bobot Info -->
        <div class="col-md-12">
            <div class="card shadow border-left-warning">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-warning mb-2">Informasi Bobot</h6>
                            <p class="mb-0">
                                Total bobot kriteria lain: <strong>{{ number_format($totalTanpaIni * 100, 1) }}%</strong>
                                ({{ number_format($totalTanpaIni, 3) }})
                            </p>
                            <small class="text-muted">
                                Maksimal bobot untuk kriteria ini: <strong>{{ number_format((1.0 - $totalTanpaIni) * 100, 1) }}%</strong>
                            </small>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-alert-circle fe-24 text-warning"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="nama" class="form-label">Nama Kriteria <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   id="nama"
                                   name="nama"
                                   value="{{ old('nama', $kriteria->nama) }}"
                                   placeholder="Masukkan nama kriteria"
                                   required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="bobot" class="form-label">Bobot <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control @error('bobot') is-invalid @enderror"
                                   id="bobot"
                                   name="bobot"
                                   value="{{ old('bobot', $kriteria->bobot) }}"
                                   step="0.001"
                                   min="0.001"
                                   max="{{ 1.0 - $totalTanpaIni + $kriteria->bobot }}"
                                   placeholder="0.000"
                                   required>
                            <small class="form-text text-muted">
                                Nilai antara 0.001 hingga {{ number_format(1.0 - $totalTanpaIni + $kriteria->bobot, 3) }}
                            </small>
                            @error('bobot')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="type" class="form-label">Tipe Kriteria <span class="text-danger">*</span></label>
                            <select class="form-control @error('type') is-invalid @enderror"
                                    id="type"
                                    name="type"
                                    required>
                                <option value="">Pilih Tipe</option>
                                <option value="benefit" {{ old('type', $kriteria->type) == 'benefit' ? 'selected' : '' }}>Benefit</option>
                                <option value="cost" {{ old('type', $kriteria->type) == 'cost' ? 'selected' : '' }}>Cost</option>
                            </select>
                            <small class="form-text text-muted">
                                <strong>Benefit:</strong> Semakin tinggi nilai semakin baik |
                                <strong>Cost:</strong> Semakin rendah nilai semakin baik
                            </small>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-save fe-16 mr-2"></i>Update Kriteria
                            </button>
                            <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">
                                <i class="fe fe-x fe-16 mr-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Real-time bobot validation
    document.getElementById('bobot').addEventListener('input', function() {
        const bobot = parseFloat(this.value) || 0;
        const totalTanpaIni = {{ $totalTanpaIni }};
        const maxBobot = {{ 1.0 - $totalTanpaIni + $kriteria->bobot }};

        if (bobot > maxBobot) {
            this.classList.add('is-invalid');
        } else {
            this.classList.remove('is-invalid');
        }
    });
</script>
@endpush
