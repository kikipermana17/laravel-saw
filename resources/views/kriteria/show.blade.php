@extends('layouts.app')

@section('title', 'Detail Kriteria Penilaian')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Detail Kriteria: {{ $kriteria->nama }}</h5>
            <div>
                <a href="{{ route('kriteria.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('kriteria.edit', $kriteria->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nama Kriteria</dt>
                    <dd class="col-sm-8">{{ $kriteria->nama }}</dd>

                    <dt class="col-sm-4">Bobot</dt>
                    <dd class="col-sm-8">{{ $kriteria->bobot * 100 }}%</dd>

                    <dt class="col-sm-4">Jenis</dt>
                    <dd class="col-sm-8">
                        @if($kriteria->type == 'benefit')
                        <span class="badge bg-success">Benefit</span>
                        @else
                        <span class="badge bg-warning">Cost</span>
                        @endif
                    </dd>
                </dl>
            </div>
            <div class="col-md-6">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Dibuat Pada</dt>
                    <dd class="col-sm-8">{{ $kriteria->created_at->format('d F Y H:i') }}</dd>

                    <dt class="col-sm-4">Diupdate Pada</dt>
                    <dd class="col-sm-8">{{ $kriteria->updated_at->format('d F Y H:i') }}</dd>
                </dl>
            </div>
        </div>

        {{-- @if($kriteria->description)
        <hr>
        <div class="mb-0">
            <h6>Deskripsi</h6>
            <div class="border p-3 rounded bg-light">
                {{ $kriteria->description }}
            </div>
        </div>
        @endif --}}
    </div>
</div>
@endsection