@extends('layouts.app')

@section('title', 'Ajukan Cuti/Izin/Sakit')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Form Pengajuan Cuti/Izin/Sakit</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('cuti.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" 
                            min="{{ now()->format('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" 
                            min="{{ now()->format('Y-m-d') }}" required>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Jenis</label>
                <select class="form-control" id="type" name="type" required>
                    <option value="cuti">Cuti</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="alasan" class="form-label">Alasan</label>
                <textarea class="form-control" id="alasan" name="alasan" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Ajukan</button>
            <a href="{{ route('cuti.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tanggalMulai = document.getElementById('tanggal_mulai');
        const tanggalSelesai = document.getElementById('tanggal_selesai');
        
        tanggalMulai.addEventListener('change', function() {
            tanggalSelesai.min = this.value;
            if (tanggalSelesai.value < this.value) {
                tanggalSelesai.value = this.value;
            }
        });
    });
</script>
@endpush
@endsection