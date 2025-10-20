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
                            <h1 class="h3 mb-0 text-primary">Edit Pengajuan Cuti/Izin</h1>
                            <p class="text-muted">Edit data pengajuan cuti, izin, atau sakit</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('cuti.index') }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left fe-16 mr-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Session -->
        @if(session('error'))
            <div class="col-md-12">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
        @endif

        <!-- Form -->
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('cuti.update', $pengajuanCuti->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Informasi Status -->
                        <div class="alert alert-info">
                            <div class="d-flex align-items-center">
                                <i class="fe fe-info fe-16 mr-2"></i>
                                <div>
                                    <strong>Status Saat Ini:</strong>
                                    <span class="badge badge-{{
                                        $pengajuanCuti->status == 'menunggu' ? 'warning' :
                                        ($pengajuanCuti->status == 'disetujui' ? 'success' :
                                        ($pengajuanCuti->status == 'ditolak' ? 'danger' : 'secondary'))
                                    }}">
                                        {{ ucfirst($pengajuanCuti->status) }}
                                    </span>
                                    <br>
                                    <small>Hanya pengajuan dengan status "menunggu" yang dapat diedit.</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_mulai">Tanggal Mulai *</label>
                                    <input type="date" class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                           id="tanggal_mulai" name="tanggal_mulai"
                                           value="{{ old('tanggal_mulai', $pengajuanCuti->tanggal_mulai->format('Y-m-d')) }}"
                                           min="{{ date('Y-m-d') }}" required
                                           {{ $pengajuanCuti->status != 'menunggu' ? 'disabled' : '' }}>
                                    @error('tanggal_mulai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_selesai">Tanggal Selesai *</label>
                                    <input type="date" class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                           id="tanggal_selesai" name="tanggal_selesai"
                                           value="{{ old('tanggal_selesai', $pengajuanCuti->tanggal_selesai->format('Y-m-d')) }}"
                                           min="{{ date('Y-m-d') }}" required
                                           {{ $pengajuanCuti->status != 'menunggu' ? 'disabled' : '' }}>
                                    @error('tanggal_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="type">Jenis *</label>
                            <select class="form-control @error('type') is-invalid @enderror"
                                    id="type" name="type" required
                                    {{ $pengajuanCuti->status != 'menunggu' ? 'disabled' : '' }}>
                                <option value="">Pilih Jenis</option>
                                <option value="cuti" {{ old('type', $pengajuanCuti->type) == 'cuti' ? 'selected' : '' }}>Cuti</option>
                                <option value="izin" {{ old('type', $pengajuanCuti->type) == 'izin' ? 'selected' : '' }}>Izin</option>
                                <option value="sakit" {{ old('type', $pengajuanCuti->type) == 'sakit' ? 'selected' : '' }}>Sakit</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="alasan">Alasan *</label>
                            <textarea class="form-control @error('alasan') is-invalid @enderror"
                                      id="alasan" name="alasan" rows="4"
                                      placeholder="Jelaskan alasan pengajuan cuti/izin/sakit" required
                                      {{ $pengajuanCuti->status != 'menunggu' ? 'disabled' : '' }}>{{ old('alasan', $pengajuanCuti->alasan) }}</textarea>
                            @error('alasan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Informasi Durasi -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body py-2">
                                        <small class="text-muted">
                                            <strong>Durasi:</strong>
                                            @php
                                                $start = \Carbon\Carbon::parse($pengajuanCuti->tanggal_mulai);
                                                $end = \Carbon\Carbon::parse($pengajuanCuti->tanggal_selesai);
                                                $duration = $start->diffInDays($end) + 1;
                                            @endphp
                                            {{ $duration }} hari
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body py-2">
                                        <small class="text-muted">
                                            <strong>Tanggal Pengajuan:</strong>
                                            {{ $pengajuanCuti->created_at->format('d M Y H:i') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($pengajuanCuti->status == 'menunggu')
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-save fe-16 mr-2"></i>Update Pengajuan
                            </button>
                            <a href="{{ route('cuti.index') }}" class="btn btn-secondary">
                                Batal
                            </a>

                            <!-- Tombol Hapus -->
                            <button type="button" class="btn btn-danger float-right" data-toggle="modal" data-target="#deleteModal">
                                <i class="fe fe-trash-2 fe-16 mr-2"></i>Hapus Pengajuan
                            </button>
                        </div>
                        @else
                        <div class="alert alert-warning mt-4">
                            <div class="d-flex align-items-center">
                                <i class="fe fe-alert-triangle fe-16 mr-2"></i>
                                <div>
                                    <strong>Pengajuan tidak dapat diedit</strong><br>
                                    <small>Hanya pengajuan dengan status "menunggu" yang dapat diedit.
                                    Status pengajuan ini sudah "{{ ucfirst($pengajuanCuti->status) }}".</small>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-4">
                            <a href="{{ route('cuti.index') }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left fe-16 mr-2"></i>Kembali ke Daftar
                            </a>
                            <a href="{{ route('cuti.show', $pengajuanCuti->id) }}" class="btn btn-info">
                                <i class="fe fe-eye fe-16 mr-2"></i>Lihat Detail
                            </a>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
@if($pengajuanCuti->status == 'menunggu')
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Pengajuan</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus pengajuan ini?</p>
                <div class="alert alert-warning">
                    <small>
                        <i class="fe fe-alert-triangle fe-12 mr-1"></i>
                        Tindakan ini tidak dapat dibatalkan. Data pengajuan akan dihapus secara permanen.
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <form action="{{ route('cuti.destroy', $pengajuanCuti->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fe fe-trash-2 fe-16 mr-2"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tanggalMulai = document.getElementById('tanggal_mulai');
        const tanggalSelesai = document.getElementById('tanggal_selesai');

        // Update min date for tanggal_selesai when tanggal_mulai changes
        tanggalMulai.addEventListener('change', function() {
            tanggalSelesai.min = this.value;
            if (tanggalSelesai.value && tanggalSelesai.value < this.value) {
                tanggalSelesai.value = this.value;
            }
            updateDuration();
        });

        // Update duration when either date changes
        tanggalSelesai.addEventListener('change', updateDuration);

        function updateDuration() {
            if (tanggalMulai.value && tanggalSelesai.value) {
                const start = new Date(tanggalMulai.value);
                const end = new Date(tanggalSelesai.value);
                const duration = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;

                // Find or create duration display
                let durationDisplay = document.querySelector('.duration-display');
                if (!durationDisplay) {
                    durationDisplay = document.createElement('small');
                    durationDisplay.className = 'form-text text-info duration-display';
                    tanggalSelesai.parentNode.appendChild(durationDisplay);
                }
                durationDisplay.textContent = `Durasi: ${duration} hari`;
            }
        }

        // Initial duration calculation
        updateDuration();
    });
</script>
@endpush
