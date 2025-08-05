@extends('layouts.app')

@section('title', 'Detail Absensi')

@section('halaman', 'Detail Absensi')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Absensi</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Nama Karyawan</th>
                                    <td>{{ $absensi->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>NIP</th>
                                    <td>{{ $absensi->user->nip }}</td>
                                </tr>
                                <tr>
                                    <th>Jabatan</th>
                                    <td>{{ $absensi->user->jabatan ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Departemen</th>
                                    <td>{{ $absensi->user->departemen ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Waktu Masuk</th>
                                    <td>
                                        @if($absensi->waktu_masuk)
                                            {{ $absensi->waktu_masuk->format('H:i:s') }}
                                            @if($absensi->isTerlambat())
                                                <span class="badge badge-warning ml-2">Terlambat</span>
                                            @endif
                                        @else
                                            <span class="text-muted">Belum absen masuk</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Waktu Keluar</th>
                                    <td>
                                        @if($absensi->waktu_keluar)
                                            {{ $absensi->waktu_keluar->format('H:i:s') }}
                                        @else
                                            <span class="text-muted">Belum absen keluar</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge badge-{{ $absensi->status == 'hadir' ? 'success' : ($absensi->status == 'terlambat' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($absensi->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @if($absensi->keterangan)
                                <tr>
                                    <th>Keterangan</th>
                                    <td>{{ $absensi->keterangan }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            @if($absensi->foto_masuk)
                            <div class="mb-4">
                                <h5>Foto Masuk</h5>
                                <img src="{{ asset('storage/absensi/' . $absensi->foto_masuk) }}" 
                                     alt="Foto Masuk" class="img-thumbnail" style="max-width: 300px;">
                            </div>
                            @endif

                            @if($absensi->foto_keluar)
                            <div>
                                <h5>Foto Keluar</h5>
                                <img src="{{ asset('storage/absensi/' . $absensi->foto_keluar) }}" 
                                     alt="Foto Keluar" class="img-thumbnail" style="max-width: 300px;">
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('absensi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection