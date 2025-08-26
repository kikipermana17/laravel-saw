@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Edit Lokasi Absen</h4>
                </div>
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('lokasi-absen.update', $lokasi->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group form-group-default">
                                <label>Nama Lokasi</label>
                                <input type="text" class="form-control" name="nama" value="{{ old('nama', $lokasi->nama) }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group form-group-default">
                                <label>Deskripsi (Opsional)</label>
                                <textarea class="form-control" name="deskripsi" rows="3">{{ old('deskripsi', $lokasi->deskripsi) }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group form-group-default">
                                <label>Latitude</label>
                                <input type="number" step="any" class="form-control" name="latitude" value="{{ old('latitude', $lokasi->latitude) }}" required>
                                <small class="form-text text-muted">Contoh: -6.946534041561845</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group form-group-default">
                                <label>Longitude</label>
                                <input type="number" step="any" class="form-control" name="longitude" value="{{ old('longitude', $lokasi->longitude) }}" required>
                                <small class="form-text text-muted">Contoh: 107.59384425246257</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group form-group-default">
                                <label>Radius (meter)</label>
                                <input type="number" class="form-control" name="radius_meter" value="{{ old('radius_meter', $lokasi->radius_meter) }}" min="10" max="10000" required>
                                <small class="form-text text-muted">Min: 10m, Max: 10000m</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group form-group-default">
                                <div class="form-check mt-3">
                                    <label class="form-check-label">
                                        <input class="form-check-input" type="checkbox" name="aktif" value="1" {{ old('aktif', $lokasi->aktif) ? 'checked' : '' }}>
                                        <span class="form-check-sign">Aktif</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-right mt-3">
                        <a href="{{ route('lokasi-absen.index') }}" class="btn btn-danger">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Informasi</h4>
            </div>
            <div class="card-body">
                <p>Pastikan koordinat lokasi yang dimasukkan sudah tepat. Anda dapat menggunakan Google Maps untuk mendapatkan nilai latitude dan longitude yang akurat.</p>
                <p>Radius menentukan seberapa jauh karyawan dapat melakukan absen dari titik pusat lokasi.</p>
            </div>
        </div>
    </div>
</div>
@endsection
