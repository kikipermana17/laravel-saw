@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Laporan Absensi Harian</h4>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('absensi.laporan-harian') }}" class="form-inline mb-4">
                    <div class="form-group mr-2">
                        <label for="tanggal" class="mr-2">Tanggal:</label>
                        <input type="date" class="form-control" name="tanggal" value="{{ $tanggal }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>

                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Karyawan</th>
                                <th>Waktu Masuk</th>
                                <th>Waktu Keluar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($absensiList as $index => $absensi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $absensi->user->name }}</td>
                                <td>{{ $absensi->waktu_masuk ? \Carbon\Carbon::parse($absensi->waktu_masuk)->format('H:i:s') : '-' }}</td>
                                <td>{{ $absensi->waktu_keluar ? \Carbon\Carbon::parse($absensi->waktu_keluar)->format('H:i:s') : '-' }}</td>
                                <td>
                                    @if($absensi->status == 'hadir')
                                        <span class="badge badge-success">Hadir</span>
                                    @elseif($absensi->status == 'terlambat')
                                        <span class="badge badge-warning">Terlambat</span>
                                    @elseif($absensi->status == 'alpa')
                                        <span class="badge badge-danger">Alpa</span>
                                    @else
                                        <span class="badge badge-info">{{ $absensi->status }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#basic-datatables').DataTable({
            "pageLength": 10,
            "language": {
                "paginate": {
                    "previous": "‹",
                    "next": "›"
                }
            }
        });
    });
</script>
@endpush
