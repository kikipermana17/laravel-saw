@extends('layouts.app')

@section('title', 'Penilaian Kinerja')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Penilaian Kinerja Karyawan</h5>
    </div>
    <div class="card-body">
        @if(Auth::user()->role == 'manager')
        <div class="mb-4">
            <h6>Tambah Penilaian Baru</h6>
            <form action="{{ route('kinerja.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="user_id" class="form-label mb-1">Karyawan</label>
                            <select class="form-control" id="user_id" name="user_id" required>
                                <option value="">Pilih Karyawan</option>
                                @foreach($user as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="nilai_kinerja" class="form-label mb-1">Kinerja (1-100)</label>
                            <input type="number" class="form-control" id="nilai_kinerja" name="nilai_kinerja" min="1" max="100" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="nilai_kerjasama" class="form-label mb-1">Kerjasama (1-100)</label>
                            <input type="number" class="form-control" id="nilai_kerjasama" name="nilai_kerjasama" min="1" max="100" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="tanggal_evaluasi" class="form-label mb-1">Tanggal Evaluasi</label>
                            <input type="date" class="form-control" id="tanggal_evaluasi" name="tanggal_evaluasi" required>
                        </div>
                    </div>
                    <div class="col-md-12 form-group">
                        <div class="mb-3">
                            <label for="keterangan" class="form-label mb-1">Komentar</label>
                            <textarea name="keterangan" id="keterangan" rows="5" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Penilaian</button>
            </form>
        </div>
        @endif

        <h6>Riwayat Penilaian</h6>
        <div class="table-responsive">
            <table id="riwayat-kinerja" class="table table-striped" style="width:100%">
                <thead class="thead-dark">
                    <tr>
                        <th>Tanggal</th>
                        <th>Karyawan</th>
                        <th>Kinerja</th>
                        <th>Kerjasama</th>
                        <th>Evaluator</th>
                        <th>Komentar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kinerja as $score)
                    <tr>
                        <td>{{ $score->tanggal_evaluasi->format('d F Y') }}</td>
                        <td>
                            <a href="{{ route('kinerja.show', $score->id) }}">{{ $score->user->name }}</a>
                        </td>
                        <td>
                            <div class="progress">
                                <div class="progress-bar bg-success text-white" role="progressbar" style="width: {{ $score->nilai_kinerja }}%" 
                                    aria-valuenow="{{ $score->nilai_kinerja }}" aria-valuemin="0" aria-valuemax="100">
                                    {{ $score->nilai_kinerja }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="progress">
                                <div class="progress-bar bg-info text-white" role="progressbar" style="width: {{ $score->nilai_kerjasama }}%" 
                                    aria-valuenow="{{ $score->nilai_kerjasama }}" aria-valuemin="0" aria-valuemax="100">
                                    {{ $score->nilai_kerjasama }}
                                </div>
                            </div>
                        </td>
                        <td>{{ $score->evaluator->name }}</td>
                        <td>{{ $score->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data penilaian</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">
<style>
    .progress {
        background-color: #e9ecef;
        border-radius: 4px;
    }
    .progress-bar {
        font-size: 12px;
        line-height: 20px;
    }
    .table-responsive {
        margin-bottom: 20px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script>
$(document).ready(function() {
    $('#riwayat-kinerja').DataTable({
        responsive: true,
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        lengthChange: true,
        pageLength: 10,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });
});
</script>
@endpush