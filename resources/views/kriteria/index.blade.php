@extends('layouts.app')

@section('title', 'Kelola Kriteria Penilaian')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Daftar Kriteria Penilaian</h5>
            <a href="{{ route('kriteria.create') }}" class="btn btn-primary">
                <i class="nav-icon bi bi-plus"></i> Tambah Kriteria
            </a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success bg-dark text-white">
            {{ session('success') }}
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot</th>
                        <th>Jenis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriteria as $index => $criterion)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $criterion->nama }}</td>
                        <td>{{ $criterion->bobot * 100 }}%</td>
                        <td>
                            @if($criterion->type == 'benefit')
                            <span class="badge bg-success text-white">Benefit</span>
                            @else
                            <span class="badge bg-warning text-white">Cost</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('kriteria.edit', $criterion->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('kriteria.destroy', $criterion->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger ml-2" 
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus kriteria ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data kriteria</td>
                    </tr>
                    @endforelse
                </tbody>
                @if($kriteria->count() > 0)
                <tfoot class="table-dark">
                    <tr>
                        <th colspan="2">Total Bobot</th>
                        <th>{{ $kriteria->sum('bobot') * 100 }}%</th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection