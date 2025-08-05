@extends('layouts.app')

@section('title', 'Detail Penilaian Kinerja')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Detail Penilaian Kinerja</h5>
            <div>
                <a href="{{ route('kinerja.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
                <a href="{{ route('kinerja.edit', $kinerja->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-pencil"></i> Edit
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <dl class="row mb-4 text-white">
                    {{-- <dt class="col-sm-4">ID Penilaian</dt>
                    <dd class="col-sm-8">{{ $kinerja->id }}</dd> --}}

                    <dt class="col-sm-4">Tanggal Evaluasi</dt>
                    <dd class="col-sm-8">{{ $kinerja->tanggal_evaluasi->format('d F Y') }}</dd>

                    <dt class="col-sm-4">Karyawan</dt>
                    <dd class="col-sm-8">
                        @if (Auth::user()->role == 'manager')    
                            {{ $kinerja->user->name }}
                        @endif
                        @if (Auth::user()->role == 'admin')    
                            <a href="{{ route('karyawan.show', $kinerja->user_id) }}">
                            {{ $kinerja->user->name }}
                        </a>
                        @endif
                    </dd>

                    <dt class="col-sm-4">Posisi</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-secondary">{{ ucfirst($kinerja->user->role) }}</span>
                    </dd>
                </dl>
            </div>
            <div class="col-md-6">
                <dl class="row mb-4 text-white">
                    <dt class="col-sm-4">Evaluator</dt>
                    <dd class="col-sm-8">
                        @if (Auth::user()->role == 'manager')    
                            {{ $kinerja->evaluator->name }}
                        @endif
                        @if (Auth::user()->role == 'admin')    
                        <a href="{{ route('karyawan.show', $kinerja->evaluator_id) }}">
                            {{ $kinerja->evaluator->name }}
                        </a>
                        @endif
                        
                    </dd>

                    <dt class="col-sm-4">Tanggal Input</dt>
                    <dd class="col-sm-8">{{ $kinerja->created_at->format('d F Y H:i') }}</dd>

                    <dt class="col-sm-4">Terakhir Diupdate</dt>
                    <dd class="col-sm-8">{{ $kinerja->updated_at->format('d F Y H:i') }}</dd>
                </dl>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0 text-center">Nilai Kinerja</h6>
                    </div>
                    <div class="card-body">
                        <div class="progress" style="height: 30px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                style="width: {{ $kinerja->nilai_kinerja }}%" 
                                aria-valuenow="{{ $kinerja->nilai_kinerja }}" 
                                aria-valuemin="0" aria-valuemax="100">
                                {{ $kinerja->nilai_kinerja }}
                            </div>
                        </div>
                        <div class="mt-2 text-center">
                            @if($kinerja->nilai_kinerja >= 85)
                                <span class="badge bg-success text-white">Sangat Baik</span>
                            @elseif($kinerja->nilai_kinerja >= 70)
                                <span class="badge bg-primary text-white">Baik</span>
                            @elseif($kinerja->nilai_kinerja >= 60)
                                <span class="badge bg-warning text-white">Cukup</span>
                            @else
                                <span class="badge bg-danger text-white">Perlu Perbaikan</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0 text-center">Nilai Kerjasama</h6>
                    </div>
                    <div class="card-body">
                        <div class="progress" style="height: 30px;">
                            <div class="progress-bar bg-info" role="progressbar" 
                                style="width: {{ $kinerja->nilai_kerjasama }}%" 
                                aria-valuenow="{{ $kinerja->nilai_kerjasama }}" 
                                aria-valuemin="0" aria-valuemax="100">
                                {{ $kinerja->nilai_kerjasama }}
                            </div>
                        </div>
                        <div class="mt-2 text-center">
                            @if($kinerja->nilai_kerjasama >= 85)
                                <span class="badge bg-success text-white">Sangat Baik</span>
                            @elseif($kinerja->nilai_kerjasama >= 70)
                                <span class="badge bg-primary text-white">Baik</span>
                            @elseif($kinerja->nilai_kerjasama >= 60)
                                <span class="badge bg-warning text-white">Cukup</span>
                            @else
                                <span class="badge bg-danger text-white">Perlu Perbaikan</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0 text-white">Komentar Evaluator</h6>
            </div>
            <div class="card-body">
                @if($kinerja->keterangan)
                    <div class="border p-3 rounded bg-dark text-white">
                        {{ $kinerja->keterangan }}
                    </div>
                @else
                    <div class="text-muted">Tidak ada komentar</div>
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            @if($previousId)
                <a href="{{ route('kinerja.show', $previousId) }}" class="btn btn-outline-primary text-white">
                    <i class="fas fa-chevron-left"></i> Sebelumnya
                </a>
            @else
                <span class="btn btn-outline-secondary disabled text-white">
                    <i class="fas fa-chevron-left"></i> Sebelumnya
                </span>
            @endif

            @if($nextId)
                <a href="{{ route('kinerja.show', $nextId) }}" class="btn btn-outline-primary text-white">
                    Selanjutnya <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <span class="btn btn-outline-secondary disabled text-white">
                    Selanjutnya <i class="fas fa-chevron-right"></i>
                </span>
            @endif
        </div>
    </div>
</div>
@endsection