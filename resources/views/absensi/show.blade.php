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
                            <h1 class="h3 mb-0 text-primary">Detail Presensi</h1>
                            <p class="text-muted">Informasi lengkap presensi</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('absensi.index') }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left fe-16 mr-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Absensi Details -->
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="card-title">Informasi Presensi</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Karyawan</th>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm mr-3">
                                                {{-- <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="..." class="avatar-img rounded-circle"> --}}
                                                <img src="{{ $absensi->user->foto_url }}" alt="{{ $absensi->user->name }}"
                                                     class="avatar-img rounded-circle"
                                                     style="width: 56px; height: 56px; object-fit: cover; border: 3px solid #e9ecef;"
                                                     onerror="this.src='{{ asset('assets/avatars/face-1.jpg') }}'">
                                            </div>
                                            <div>
                                                <strong>{{ $absensi->user->name }}</strong>
                                                <br><small class="text-muted">{{ $absensi->user->nip }}</small>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if($absensi->status == 'hadir')
                                            <span class="badge badge-success">Hadir</span>
                                        @elseif($absensi->status == 'terlambat')
                                            <span class="badge badge-warning">Terlambat</span>
                                        @elseif($absensi->status == 'alpa')
                                            <span class="badge badge-danger">Alpa</span>
                                        @elseif($absensi->status == 'izin')
                                            <span class="badge badge-info">Izin</span>
                                        @else
                                            <span class="badge badge-secondary">{{ $absensi->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Jam Masuk</th>
                                    <td>
                                        @if($absensi->waktu_masuk)
                                            <span class="badge badge-light">{{ $absensi->waktu_masuk }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Jam Keluar</th>
                                    <td>
                                        @if($absensi->waktu_keluar)
                                            <span class="badge badge-light">{{ $absensi->waktu_keluar }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Durasi Kerja</th>
                                    <td>
                                        @if($absensi->waktu_masuk && $absensi->waktu_keluar)
                                            @php
                                                $masuk = \Carbon\Carbon::parse($absensi->waktu_masuk);
                                                $keluar = \Carbon\Carbon::parse($absensi->waktu_keluar);
                                                $durasi = $masuk->diff($keluar);
                                            @endphp
                                            <span class="badge badge-info">
                                                {{ $durasi->h }} jam {{ $durasi->i }} menit
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Foto Absensi -->
                    <div class="row mt-4">
                        @if($absensi->foto_masuk)
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Foto Masuk</h5>
                                </div>
                                <div class="card-body text-center">
                                    <img src="{{ Storage::url('absensi/' . $absensi->foto_masuk) }}"
                                         alt="Foto Masuk"
                                         class="img-fluid rounded"
                                         style="max-height: 300px;">
                                    <p class="mt-2 text-muted">Waktu: {{ $absensi->waktu_masuk }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($absensi->foto_keluar)
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Foto Keluar</h5>
                                </div>
                                <div class="card-body text-center">
                                    <img src="{{ Storage::url('absensi/' . $absensi->foto_keluar) }}"
                                         alt="Foto Keluar"
                                         class="img-fluid rounded"
                                         style="max-height: 300px;">
                                    <p class="mt-2 text-muted">Waktu: {{ $absensi->waktu_keluar }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
