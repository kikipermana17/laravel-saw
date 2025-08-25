@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Tambah Kriteria</h3>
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

        @php($total = $total ?? \App\Models\Kriteria::sum('bobot'))
        @if ($total >= 1)
            <div class="alert alert-danger">
                Total bobot sudah 1.0 (100%). Ubah bobot yang sudah ada sebelum menambah kriteria baru.
            </div>
        @else
            <div class="alert alert-info">
                Sisa kapasitas bobot: <strong>{{ number_format((1 - $total) * 100, 2) }}%</strong>.
            </div>
        @endif

        <form method="POST" action="{{ route('kriteria.store') }}">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" placeholder="mis. kehadiran" required>
                        <div class="form-text">Gunakan nama yang konsisten dengan SAWController (kehadiran, kedisiplinan,
                            ...).</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select name="type" class="form-select" required>
                            <option value="benefit">Benefit</option>
                            <option value="cost">Cost</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bobot (0–1)</label>
                        <input type="number" name="bobot" step="0.0001" min="0.0001" max="1"
                            class="form-control" required>
                    </div>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
@endsection
