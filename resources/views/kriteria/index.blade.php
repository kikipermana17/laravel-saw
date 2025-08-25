@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Kriteria</h3>
            <a href="{{ route('kriteria.create') }}" class="btn btn-primary">Tambah</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success bg-grey text-dark">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger bg-grey text-dark">{{ session('error') }}</div>
        @endif

        @if (abs($total - 1.0) > 1e-6)
            <div class="alert alert-warning">
                Total bobot saat ini: <strong>{{ number_format($total * 100, 2) }}%</strong>. Mohon sesuaikan agar tepat
                <strong>100%</strong>.
            </div>
        @endif

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Tipe</th>
                            <th class="text-end">Bobot</th>
                            <th class="text-end">Bobot (%)</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kriteria as $i => $k)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ ucfirst($k->nama) }}</td>
                                <td>{{ strtoupper($k->type) }}</td>
                                <td class="text-end">{{ number_format($k->bobot, 4) }}</td>
                                <td class="text-end">{{ number_format($k->bobot * 100, 2) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('kriteria.edit', $k) }}"
                                        class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('kriteria.destroy', $k) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Hapus kriteria?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data kriteria</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th class="text-end">{{ number_format($total, 4) }}</th>
                            <th class="text-end">{{ number_format($total * 100, 2) }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
