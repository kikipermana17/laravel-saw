@extends('layouts.app')

@section('content')
<div class="col-md-12">
    <div class="row">
        <!-- Page header -->
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h1 class="h3 mb-0 text-primary">Karyawan Terbaik</h1>
                            <p class="text-muted">Penilaian karyawan menggunakan metode SAW (Simple Additive Weighting)</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <!-- Filter Form -->
                            <form action="{{ route('saw.index') }}" method="GET" class="form-inline justify-content-end">
                                <div class="form-group mr-2">
                                    <select name="bulan" class="form-control form-control-sm">
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group mr-2">
                                    <select name="tahun" class="form-control form-control-sm">
                                        @for($i = date('Y') - 2; $i <= date('Y') + 1; $i++)
                                            <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fe fe-filter fe-12 mr-1"></i> Filter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Session -->
        @if(session('warning'))
            <div class="col-md-12">
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>Perhatian!</strong> {{ session('warning') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
        @endif

        @if($kriterias->isEmpty())
            <div class="col-md-12">
                <div class="alert alert-warning">
                    <div class="d-flex align-items-center">
                        <i class="fe fe-alert-triangle fe-24 mr-3"></i>
                        <div>
                            <h5 class="alert-heading">Belum ada kriteria penilaian</h5>
                            <p class="mb-0">Silakan setup kriteria penilaian terlebih dahulu sebelum melakukan penilaian karyawan terbaik.</p>
                            <a href="{{ route('kriteria.index') }}" class="btn btn-warning btn-sm mt-2">
                                <i class="fe fe-settings fe-12 mr-1"></i> Kelola Kriteria
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Statistik Cards -->
            <div class="col-md-3">
                <div class="card shadow border-left-primary">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-primary mb-2">Total Karyawan</h6>
                                <h2 class="mb-0">{{ $karyawans->count() }}</h2>
                                <small class="text-muted">Yang dinilai</small>
                            </div>
                            <div class="col-auto">
                                <span class="fe fe-users fe-24 text-primary"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-left-info">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-info mb-2">Kriteria</h6>
                                <h2 class="mb-0">{{ $kriterias->count() }}</h2>
                                <small class="text-muted">Parameter penilaian</small>
                            </div>
                            <div class="col-auto">
                                <span class="fe fe-list fe-24 text-info"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-left-success">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-success mb-2">Periode</h6>
                                <h4 class="mb-0">{{ DateTime::createFromFormat('!m', $bulan)->format('M') }}</h4>
                                <small class="text-muted">{{ $tahun }}</small>
                            </div>
                            <div class="col-auto">
                                <span class="fe fe-calendar fe-24 text-success"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-left-warning">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-warning mb-2">Hari Kerja</h6>
                                <h2 class="mb-0">{{ $hariKerja }}</h2>
                                <small class="text-muted">Hari efektif</small>
                            </div>
                            <div class="col-auto">
                                <span class="fe fe-clock fe-24 text-warning"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Peringkat Karyawan Terbaik -->
            <div class="col-md-12 mt-4">
                <div class="card shadow">
                    <div class="card-header">
                        <h4 class="card-title">Peringkat Karyawan Terbaik</h4>
                        <p class="card-subtitle text-muted">Berdasarkan perhitungan metode SAW</p>
                    </div>
                    <div class="card-body">
                        @if($karyawans->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover" id="rankingTable">
                                    <thead>
                                        <tr>
                                            <th>Peringkat</th>
                                            <th>Karyawan</th>
                                            <th>Skor Akhir</th>
                                            @foreach($kriterias as $kriteria)
                                                <th class="text-center">
                                                    {{ $kriteria->nama }}
                                                    <br>
                                                    <small class="text-muted">({{ number_format($kriteria->bobot_norm * 100, 1) }}%)</small>
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $rank = 1; @endphp
                                        @foreach($skor as $userId => $score)
                                            @php $karyawan = $karyawans->where('id', $userId)->first(); @endphp
                                            @if($karyawan)
                                                <tr class="{{ $rank <= 3 ? 'table-' . ($rank == 1 ? 'success' : ($rank == 2 ? 'info' : 'warning')) : '' }}">
                                                    <td>
                                                        @if($rank == 1)
                                                            <span class="badge badge-success badge-pill p-2">
                                                                <i class="fe fe-award fe-16"></i> {{ $rank }}
                                                            </span>
                                                        @elseif($rank == 2)
                                                            <span class="badge badge-info badge-pill p-2">{{ $rank }}</span>
                                                        @elseif($rank == 3)
                                                            <span class="badge badge-warning badge-pill p-2">{{ $rank }}</span>
                                                        @else
                                                            <span class="badge badge-light badge-pill">{{ $rank }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm mr-3">
                                                                <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="{{ $karyawan->name }}" class="avatar-img rounded-circle">
                                                            </div>
                                                            <div>
                                                                <strong>{{ $karyawan->name }}</strong>
                                                                <br>
                                                                <small class="text-muted">{{ $karyawan->email }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="text-center">
                                                            <h5 class="mb-0 text-primary">{{ number_format($score * 100, 2) }}</h5>
                                                            <div class="progress mt-1" style="height: 6px;">
                                                                <div class="progress-bar bg-primary" role="progressbar"
                                                                     style="width: {{ $score * 100 }}%"
                                                                     aria-valuenow="{{ $score * 100 }}"
                                                                     aria-valuemin="0"
                                                                     aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    @foreach($kriterias as $kriteria)
                                                        <td class="text-center">
                                                            @php
                                                                $nilaiNorm = $norm[$userId][$kriteria->id] ?? 0;
                                                                $nilaiRaw = $raw[$userId][$kriteria->id] ?? 0;
                                                            @endphp
                                                            <div class="mb-1">
                                                                <strong>{{ number_format($nilaiNorm * 100, 1) }}</strong>
                                                            </div>
                                                            <small class="text-muted">
                                                                ({{ number_format($nilaiRaw, 1) }})
                                                            </small>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                                @php $rank++; @endphp
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fe fe-users fe-48 mb-3"></i>
                                    <p>Tidak ada data karyawan untuk dinilai</p>
                                    <small class="text-muted">Pastikan terdapat karyawan dengan role "staf" dalam sistem</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Detail Perhitungan -->
            <div class="col-md-12 mt-4">
                <div class="card shadow">
                    <div class="card-header">
                        <h4 class="card-title">Detail Perhitungan SAW</h4>
                        <p class="card-subtitle text-muted">Nilai mentah dan normalisasi setiap kriteria</p>
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-tabs" id="calculationTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="raw-tab" data-toggle="tab" href="#raw" role="tab">
                                    Nilai Mentah
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="normalized-tab" data-toggle="tab" href="#normalized" role="tab">
                                    Nilai Normalisasi
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="criteria-tab" data-toggle="tab" href="#criteria" role="tab">
                                    Bobot Kriteria
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content mt-3" id="calculationTabsContent">
                            <!-- Tab Nilai Mentah -->
                            <div class="tab-pane fade show active" id="raw" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm" id="rawTable">
                                        <thead>
                                            <tr>
                                                <th>Karyawan</th>
                                                @foreach($kriterias as $kriteria)
                                                    <th class="text-center">
                                                        {{ $kriteria->nama }}
                                                        <br>
                                                        <small class="text-muted text-{{ $kriteria->type == 'benefit' ? 'success' : 'danger' }}">
                                                            ({{ $kriteria->type }})
                                                        </small>
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($karyawans as $karyawan)
                                                <tr>
                                                    <td><strong>{{ $karyawan->name }}</strong></td>
                                                    @foreach($kriterias as $kriteria)
                                                        <td class="text-center">
                                                            {{ number_format($raw[$karyawan->id][$kriteria->id] ?? 0, 2) }}
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Tab Nilai Normalisasi -->
                            <div class="tab-pane fade" id="normalized" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm" id="normalizedTable">
                                        <thead>
                                            <tr>
                                                <th>Karyawan</th>
                                                @foreach($kriterias as $kriteria)
                                                    <th class="text-center">
                                                        {{ $kriteria->nama }}
                                                        <br>
                                                        <small class="text-muted">(0-1)</small>
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($karyawans as $karyawan)
                                                <tr>
                                                    <td><strong>{{ $karyawan->name }}</strong></td>
                                                    @foreach($kriterias as $kriteria)
                                                        <td class="text-center">
                                                            {{ number_format($norm[$karyawan->id][$kriteria->id] ?? 0, 4) }}
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Tab Bobot Kriteria -->
                            <div class="tab-pane fade" id="criteria" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th>Kriteria</th>
                                                <th>Tipe</th>
                                                <th>Bobot Awal</th>
                                                <th>Bobot Normalisasi</th>
                                                <th>Persentase</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($kriterias as $kriteria)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $kriteria->nama }}</strong>
                                                        @if($kriteria->deskripsi)
                                                            <br>
                                                            <small class="text-muted">{{ $kriteria->deskripsi }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-{{ $kriteria->type == 'benefit' ? 'success' : 'danger' }}">
                                                            {{ ucfirst($kriteria->type) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ number_format($kriteria->bobot, 4) }}</td>
                                                    <td>{{ number_format($kriteria->bobot_norm, 4) }}</td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <span class="mr-2">{{ number_format($kriteria->bobot_norm * 100, 2) }}%</span>
                                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                                <div class="progress-bar bg-{{ $kriteria->type == 'benefit' ? 'success' : 'danger' }}"
                                                                     style="width: {{ $kriteria->bobot_norm * 100 }}%">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <tr class="table-light">
                                                <td colspan="2"><strong>Total</strong></td>
                                                <td><strong>{{ number_format($kriterias->sum('bobot'), 4) }}</strong></td>
                                                <td><strong>{{ number_format($kriterias->sum('bobot_norm'), 4) }}</strong></td>
                                                <td><strong>{{ number_format($kriterias->sum('bobot_norm') * 100, 2) }}%</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    .table th {
        border-top: none;
        font-weight: 600;
    }
    .progress {
        background-color: #e9ecef;
    }
    .nav-tabs .nav-link.active {
        font-weight: 600;
        border-bottom: 2px solid #007bff;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // DataTable untuk ranking
        $('#rankingTable').DataTable({
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Tidak ada data yang ditemukan",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(disaring dari _MAX_ total data)",
                "paginate": {
                    "previous": "Sebelumnya",
                    "next": "Selanjutnya"
                }
            },
            "order": [[2, 'desc']], // Urutkan berdasarkan skor tertinggi
            "columnDefs": [
                { "orderable": false, "targets": [0, 1] } // Non-aktifkan sorting untuk kolom peringkat dan nama
            ]
        });

        // DataTable untuk nilai mentah dan normalisasi
        $('#rawTable').DataTable({
            "paging": false,
            "searching": false,
            "info": false,
            "ordering": false
        });

        $('#normalizedTable').DataTable({
            "paging": false,
            "searching": false,
            "info": false,
            "ordering": false
        });

        // Auto-refresh filter setiap perubahan
        $('select[name="bulan"], select[name="tahun"]').change(function() {
            $(this).closest('form').submit();
        });
    });
</script>
@endpush
