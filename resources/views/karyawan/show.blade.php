@extends('layouts.app')

@section('title', 'Detail Karyawan')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Detail Karyawan: {{ $karyawan->name }}</h5>
            <div>
                <a href="{{ route('karyawan.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nama Lengkap</dt>
                    <dd class="col-sm-8">{{ $karyawan->name }}</dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $karyawan->email }}</dd>

                    <dt class="col-sm-4">Role</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-secondary">{{ ucfirst($karyawan->role) }}</span>
                    </dd>

                    <dt class="col-sm-4">Tanggal Bergabung</dt>
                    <dd class="col-sm-8">{{ $karyawan->created_at }}</dd>
                </dl>
            </div>
            <div class="col-md-6">
                <div class="mb-4">
                    <h6>Statistik Kehadiran (30 Hari Terakhir)</h6>
                    <div class="progress bg-dark text-white" style="height: 20px;">
                        @php
                            $totalHari = 30;
                            $absenHarian = $kehadiran['hadir'] ?? 0;
                            $persentase = ($absenHarian / $totalHari) * 100;
                        @endphp
                        <div class="progress-bar bg-success text-white" role="progressbar" 
                            style="width: {{ $persentase }}%" 
                            aria-valuenow="{{ $persentase }}" 
                            aria-valuemin="0" aria-valuemax="100">
                            {{ round($persentase) }}% ({{ $absenHarian }}/{{ $totalHari }})
                        </div>
                    </div>
                    <div class="mt-2">
                        <span class="badge bg-success text-white">Hadir: {{ $kehadiran['hadir'] ?? 0 }}</span>
                        <span class="badge bg-info text-white">Izin: {{ $kehadiran['izin'] ?? 0 }}</span>
                        <span class="badge bg-warning text-white">Sakit: {{ $kehadiran['sakit'] ?? 0 }}</span>
                        <span class="badge bg-primary text-white">Cuti: {{ $kehadiran['cuti'] ?? 0 }}</span>
                        <span class="badge bg-danger text-white">Alpha: {{ $kehadiran['alpha'] ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>

        <hr>

        <h6>Penilaian Kinerja Terakhir</h6>
        @if($kinerja->count() > 0)
        <div class="table-responsive">
            <table class="table table-dark">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kinerja</th>
                        <th>Kerjasama</th>
                        <th>Evaluator</th>
                        <th>Komentar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kinerja as $score)
                    <tr>
                        <td>{{ $score->tanggal_evaluasi->format('d/m/Y') }}</td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                    style="width: {{ $score->nilai_kinerja }}%" 
                                    aria-valuenow="{{ $score->nilai_kinerja }}" 
                                    aria-valuemin="0" aria-valuemax="100">
                                    {{ $score->nilai_kinerja }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-info" role="progressbar" 
                                    style="width: {{ $score->nilai_kerjasama }}%" 
                                    aria-valuenow="{{ $score->nilai_kerjasama }}" 
                                    aria-valuemin="0" aria-valuemax="100">
                                    {{ $score->nilai_kerjasama }}
                                </div>
                            </div>
                        </td>
                        <td>{{ $score->evaluator->name }}</td>
                        <td>{{ $score->keterangan ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info bg-dark text-white">Belum ada data penilaian kinerja.</div>
        @endif
    </div>
</div>
@endsection