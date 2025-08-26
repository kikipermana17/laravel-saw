@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Laporan Absensi Bulanan</h4>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('absensi.laporan-bulanan') }}" class="form-inline mb-4">
                    <div class="form-group mr-2">
                        <label for="bulan" class="mr-2">Bulan:</label>
                        <select class="form-control" name="bulan">
                            @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ $i == $bulan ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $i, 1)) }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group mr-2">
                        <label for="tahun" class="mr-2">Tahun:</label>
                        <select class="form-control" name="tahun">
                            @for($i = date('Y') - 2; $i <= date('Y') + 1; $i++)
                            <option value="{{ $i }}" {{ $i == $tahun ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary mr-2">Filter</button>
                    <a href="{{ route('absensi.export-excel', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-success mr-2">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </a>
                    <a href="{{ route('absensi.export-pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </form>

                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Karyawan</th>
                                <th>Tanggal</th>
                                <th>Waktu Masuk</th>
                                <th>Waktu Keluar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($absensiAll as $index => $absensi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $absensi->user->name }}</td>
                                <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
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
