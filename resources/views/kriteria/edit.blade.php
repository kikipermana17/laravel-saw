@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Edit Kriteria</h3>
            <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php($maks = max(0, 1 - $totalTanpaIni))
        <div class="alert alert-info">
            Batas maksimum bobot untuk kriteria ini agar total ≤ 1.0: <strong>{{ number_format($maks, 4) }}</strong> (≈
            {{ number_format($maks * 100, 2) }}%).
        </div>

        <form method="POST" action="{{ route('kriteria.update', $kriteria) }}">
            @csrf @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="{{ $kriteria->nama }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select name="type" class="form-select" required>
                            <option value="benefit" @selected($kriteria->type === 'benefit')>Benefit</option>
                            <option value="cost" @selected($kriteria->type === 'cost')>Cost</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bobot (0–1)</label>
                        <input type="number" name="bobot" step="0.0001" min="0.0001"
                            max="{{ $maks ?: $kriteria->bobot }}" value="{{ $kriteria->bobot }}" class="form-control"
                            required>
                    </div>
                    <button class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
@endsection
