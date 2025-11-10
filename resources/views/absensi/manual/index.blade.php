@extends('layouts.app')

@section('title', 'Absensi Manual')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Absensi Manual</h4>
            <a href="{{ route('absensi.manual.create') }}" class="btn btn-primary">
                <i class="fe fe-plus"></i> Tambah Absensi Manual
            </a>
        </div>

        {{-- Filter periode --}}
        <form method="GET" class="form-inline mb-3" action="{{ route('absensi.manual.index') }}">
            <div class="form-group mr-2 mb-2">
                <label for="bulan" class="mr-2">Bulan</label>
                <select name="bulan" id="bulan" class="form-control">
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ (int) ($bulan ?? now()->month) === $m ? 'selected' : '' }}>
                            {{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="form-group mr-2 mb-2">
                <label for="tahun" class="mr-2">Tahun</label>
                @php $tahunNow = (int) now()->year; @endphp
                <select name="tahun" id="tahun" class="form-control">
                    @for ($y = $tahunNow; $y >= $tahunNow - 5; $y--)
                        <option value="{{ $y }}" {{ (int) ($tahun ?? now()->year) === $y ? 'selected' : '' }}>
                            {{ $y }}</option>
                    @endfor
                </select>
            </div>
            <button class="btn btn-outline-primary mb-2" type="submit"><i class="fe fe-filter"></i> Terapkan</button>
        </form>

        <div class="card shadow">
            <div class="card-body">
                @if (($list ?? collect())->isEmpty())
                    <div class="alert alert-info mb-0">Belum ada data pada periode ini.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm" id="manualTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Staf</th>
                                    <th>Status</th>
                                    <th>Masuk</th>
                                    <th>Keluar</th>
                                    <th width="80">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list as $row)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('Y-m-d') }}</td>
                                        <td>
                                            <strong>{{ $row->user->name ?? '-' }}</strong>
                                            @if (!empty($row->user->nip))
                                                <div class="small text-muted">{{ $row->user->nip }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @php $badge = ['hadir'=>'success','terlambat'=>'warning','alpa'=>'secondary','izin'=>'info'][$row->status] ?? 'light'; @endphp
                                            <span
                                                class="badge badge-{{ $badge }}">{{ strtoupper($row->status ?? '-') }}</span>
                                        </td>
                                        <td>{{ $row->waktu_masuk ?? '-' }}</td>
                                        <td>{{ $row->waktu_keluar ?? '-' }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('absensi.manual.edit', $row->id) }}"
                                                class="btn btn-sm btn-warning">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            if ($('#manualTable').length) {
                $('#manualTable').DataTable({
                    pageLength: 10,
                    order: [
                        [0, 'desc']
                    ],
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data",
                        info: "Menampilkan _START_–_END_ dari _TOTAL_ data",
                        paginate: {
                            previous: "Sebelumnya",
                            next: "Selanjutnya"
                        },
                        zeroRecords: "Tidak ada data"
                    }
                });
            }
        });
    </script>
@endpush
