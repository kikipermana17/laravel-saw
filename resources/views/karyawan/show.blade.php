@extends('layouts.app')

@section('content')
<div class="col-md-10">
    <div class="row">
        <!-- Page header -->
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h1 class="h3 mb-0 text-primary">Detail Karyawan</h1>
                            <p class="text-muted">Informasi lengkap karyawan</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left fe-16 mr-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Card -->
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <div class="avatar avatar-xxl mb-3">
                        <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="..." class="avatar-img rounded-circle">
                    </div>
                    <h3>{{ $karyawan->name }}</h3>
                    <p class="text-muted">{{ $karyawan->jabatan ?? '-' }}</p>

                    <div class="mb-3">
                        <span class="badge badge-{{ $karyawan->role == 'admin' ? 'danger' : ($karyawan->role == 'manager' ? 'warning' : 'info') }} badge-pill">
                            {{ ucfirst($karyawan->role) }}
                        </span>
                        <span class="badge badge-{{ $karyawan->status_aktif ? 'success' : 'secondary' }} badge-pill">
                            {{ $karyawan->status_aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="btn btn-warning btn-sm">
                            <i class="fe fe-edit fe-12 mr-1"></i>Edit
                        </a>
                        <form action="{{ route('karyawan.destroy', $karyawan->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus karyawan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fe fe-trash-2 fe-12 mr-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details Card -->
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="card-title">Informasi Pribadi</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">NIP</th>
                                    <td>{{ $karyawan->nip }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $karyawan->email }}</td>
                                </tr>
                                <tr>
                                    <th>Departemen</th>
                                    <td>{{ $karyawan->departemen ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Jabatan</th>
                                    <td>{{ $karyawan->jabatan ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Role</th>
                                    <td>
                                        <span class="badge badge-{{ $karyawan->role == 'admin' ? 'danger' : ($karyawan->role == 'manager' ? 'warning' : 'info') }}">
                                            {{ ucfirst($karyawan->role) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge badge-{{ $karyawan->status_aktif ? 'success' : 'secondary' }}">
                                            {{ $karyawan->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kehadiran Stats -->
            <div class="card shadow mt-4">
                <div class="card-header">
                    <h4 class="card-title">Statistik Kehadiran</h4>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-3">
                            <h3 class="text-primary">{{ $kehadiran['hadir'] ?? 0 }}</h3>
                            <small class="text-muted">Hadir</small>
                        </div>
                        <div class="col-3">
                            <h3 class="text-warning">{{ $kehadiran['terlambat'] ?? 0 }}</h3>
                            <small class="text-muted">Terlambat</small>
                        </div>
                        <div class="col-3">
                            <h3 class="text-info">{{ $kehadiran['izin'] ?? 0 }}</h3>
                            <small class="text-muted">Izin</small>
                        </div>
                        <div class="col-3">
                            <h3 class="text-danger">{{ $kehadiran['alpa'] ?? 0 }}</h3>
                            <small class="text-muted">Alpa</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Performance -->
            @if($kinerja->count() > 0)
            <div class="card shadow mt-4">
                <div class="card-header">
                    <h4 class="card-title">Kinerja Terbaru</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nilai</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kinerja as $item)
                                    <tr>
                                        <td>{{ $item->tanggal_evaluasi->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge badge-{{ $item->nilai >= 80 ? 'success' : ($item->nilai >= 60 ? 'warning' : 'danger') }}">
                                                {{ $item->nilai }}
                                            </span>
                                        </td>
                                        <td>{{ $item->keterangan ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
