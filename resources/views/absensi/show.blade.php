@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Detail Absensi</h4>
                    <a href="{{ route('absensi.index') }}" class="btn btn-primary btn-round ml-auto">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Karyawan</label>
                            <input type="text" class="form-control" value="{{ $absensi->user->name }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="text" class="form-control" value="{{ $absensi->tanggal->format('d/m/Y') }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Waktu Masuk</label>
                            <input type="text" class="form-control" value="{{ $absensi->waktu_masuk ? \Carbon\Carbon::parse($absensi->waktu_masuk)->format('H:i:s') : '-' }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Waktu Keluar</label>
                            <input type="text" class="form-control" value="{{ $absensi->waktu_keluar ? \Carbon\Carbon::parse($absensi->waktu_keluar)->format('H:i:s') : '-' }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status</label>
                            <input type="text" class="form-control" value="{{ ucfirst($absensi->status) }}" readonly>
                        </div>
                    </div>
                </div>

                @if($absensi->foto_masuk || $absensi->foto_keluar)
                <div class="row">
                    <div class="col-md-12">
                        <h5>Foto Absensi</h5>
                    </div>
                    @if($absensi->foto_masuk)
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Foto Masuk</label>
                            <img src="{{ asset('storage/absensi/' . $absensi->foto_masuk) }}" class="img-fluid rounded" alt="Foto Masuk">
                        </div>
                    </div>
                    @endif
                    @if($absensi->foto_keluar)
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Foto Keluar</label>
                            <img src="{{ asset('storage/absensi/' . $absensi->foto_keluar) }}" class="img-fluid rounded" alt="Foto Keluar">
                        </div>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
