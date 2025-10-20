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
                            <h1 class="h3 mb-0 text-primary">Tambah Karyawan</h1>
                            <p class="text-muted">Tambahkan karyawan baru ke sistem</p>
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

        <!-- Form -->
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('karyawan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control @error('name') is-invalid @enderror"
                                           id="name"
                                           name="name"
                                           value="{{ old('name') }}"
                                           placeholder="Masukkan nama lengkap"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           id="email"
                                           name="email"
                                           value="{{ old('email') }}"
                                           placeholder="Masukkan email"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           id="password"
                                           name="password"
                                           placeholder="Masukkan password"
                                           required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                    <input type="password"
                                           class="form-control"
                                           id="password_confirmation"
                                           name="password_confirmation"
                                           placeholder="Konfirmasi password"
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nip" class="form-label">NIP <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control @error('nip') is-invalid @enderror"
                                           id="nip"
                                           name="nip"
                                           value="{{ old('nip') }}"
                                           placeholder="Masukkan NIP"
                                           required>
                                    @error('nip')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                                    <select class="form-control @error('role') is-invalid @enderror"
                                            id="role"
                                            name="role"
                                            required>
                                        <option value="">Pilih Role</option>
                                        <option value="staf" {{ old('role') == 'staf' ? 'selected' : '' }}>Staf</option>
                                        <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jabatan" class="form-label">Jabatan</label>
                                    <input type="text"
                                           class="form-control @error('jabatan') is-invalid @enderror"
                                           id="jabatan"
                                           name="jabatan"
                                           value="{{ old('jabatan') }}"
                                           placeholder="Masukkan jabatan">
                                    @error('jabatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="departemen" class="form-label">Departemen</label>
                                    <input type="text"
                                           class="form-control @error('departemen') is-invalid @enderror"
                                           id="departemen"
                                           name="departemen"
                                           value="{{ old('departemen') }}"
                                           placeholder="Masukkan departemen">
                                    @error('departemen')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="foto_wajah" class="form-label">Foto Wajah <span class="text-danger">*</span></label>
                            <input type="file"
                                   class="form-control-file @error('foto_wajah') is-invalid @enderror"
                                   id="foto_wajah"
                                   name="foto_wajah"
                                   accept="image/jpeg,image/png,image/jpg"
                                   required>
                            <small class="form-text text-muted">
                                Format: JPEG, PNG, JPG | Maksimal: 2MB | Pastikan wajah jelas dan menghadap kamera
                            </small>
                            @error('foto_wajah')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-save fe-16 mr-2"></i>Simpan Karyawan
                            </button>
                            <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">
                                <i class="fe fe-x fe-16 mr-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
