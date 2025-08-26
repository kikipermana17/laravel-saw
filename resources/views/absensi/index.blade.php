@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Daftar Absensi</h4>
                    @if(auth()->user()->isKaryawan())
                    <a href="{{ route('absensi.create') }}" class="btn btn-primary btn-round ml-auto">
                        <i class="fa fa-plus"></i>
                        Absensi Hari Ini
                    </a>
                    @endif
                </div>
            </div>
            <div class="card-body">
                @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                <div class="row mb-3">
                    <div class="col-md-12">
                        <a href="{{ route('absensi.laporan-harian') }}" class="btn btn-info btn-sm">
                            <i class="fas fa-file-alt"></i> Laporan Harian
                        </a>
                        <a href="{{ route('absensi.laporan-bulanan') }}" class="btn btn-info btn-sm">
                            <i class="fas fa-file-alt"></i> Laporan Bulanan
                        </a>
                    </div>
                </div>
                @endif

                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                @if(!auth()->user()->isKaryawan())
                                <th>Nama Karyawan</th>
                                @endif
                                <th>Tanggal</th>
                                <th>Waktu Masuk</th>
                                <th>Waktu Keluar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($absensiList as $index => $absensi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                @if(!auth()->user()->isKaryawan())
                                <td>{{ $absensi->user->name }}</td>
                                @endif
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
                                <td>
                                    <div class="form-button-action">
                                        <a href="{{ route('absensi.show', $absensi->id) }}"
                                           class="btn btn-link btn-primary btn-lg"
                                           data-toggle="tooltip"
                                           title="Lihat Detail">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </div>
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
