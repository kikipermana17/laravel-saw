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
                            <h1 class="h3 mb-0 text-primary">Detail Kriteria</h1>
                            <p class="text-muted">Informasi lengkap kriteria</p>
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

        <!-- Kriteria Details -->
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="card-title">{{ $kriteria->nama }}</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Nama Kriteria</th>
                                    <td>{{ $kriteria->nama }}</td>
                                </tr>
                                <tr>
                                    <th>Bobot</th>
                                    <td>
                                        <span class="badge badge-primary badge-pill">
                                            {{ number_format($kriteria->bobot, 3) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Persentase</th>
                                    <td>
                                        <span class="badge badge-light">
                                            {{ number_format($kriteria->bobot * 100, 1) }}%
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tipe</th>
                                    <td>
                                        <span class="badge badge-{{ $kriteria->type == 'benefit' ? 'success' : 'danger' }}">
                                            {{ ucfirst($kriteria->type) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mt-4">
                        <label class="form-label">Kontribusi Bobot</label>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-primary"
                                 role="progressbar"
                                 style="width: {{ $kriteria->bobot * 100 }}%"
                                 aria-valuenow="{{ $kriteria->bobot * 100 }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100">
                                {{ number_format($kriteria->bobot * 100, 1) }}%
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-4 pt-3 border-top">
                        <a href="{{ route('kriteria.edit', $kriteria->id) }}" class="btn btn-warning">
                            <i class="fe fe-edit fe-16 mr-2"></i>Edit Kriteria
                        </a>
                        <form action="{{ route('kriteria.destroy', $kriteria->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus kriteria ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fe fe-trash-2 fe-16 mr-2"></i>Hapus Kriteria
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
