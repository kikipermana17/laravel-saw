@extends('layouts.app')

@section('content')
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Hasil SAW</h4>
                            <div class="ml-auto">
                                <a href="{{ url()->current() }}" class="btn btn-sm btn-light">
                                    <i class="fas fa-sync-alt"></i> Reset
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        {{-- Filter Periode --}}
                        <form method="GET" class="form-row mb-4">
                            @php
                                $bulanList = [
                                    1 => 'Januari',
                                    2 => 'Februari',
                                    3 => 'Maret',
                                    4 => 'April',
                                    5 => 'Mei',
                                    6 => 'Juni',
                                    7 => 'Juli',
                                    8 => 'Agustus',
                                    9 => 'September',
                                    10 => 'Oktober',
                                    11 => 'November',
                                    12 => 'Desember',
                                ];
                                $bulanNow = (int) ($bulan ?? now()->month);
                                $tahunNow = (int) ($tahun ?? now()->year);
                                $tahunRange = range(now()->year - 3, now()->year + 1);
                            @endphp

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="bulan">Bulan</label>
                                    <select name="bulan" class="form-control">
                                        @foreach ($bulanList as $num => $label)
                                            <option value="{{ $num }}" @selected($bulanNow === $num)>
                                                {{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="tahun">Tahun</label>
                                    <select name="tahun" class="form-control">
                                        @foreach ($tahunRange as $th)
                                            <option value="{{ $th }}" @selected($tahunNow === $th)>
                                                {{ $th }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 d-flex align-items-end">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter"></i> Terapkan
                                    </button>
                                </div>
                            </div>
                        </form>

                        {{-- Alerts --}}
                        @if (session('warning'))
                            <div class="alert alert-warning">{{ session('warning') }}</div>
                        @endif
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        {{-- Guard minimal data --}}
                        @if ($kriterias->isEmpty())
                            <div class="alert alert-info">Belum ada kriteria. Tambahkan dulu di menu
                                <strong>Kriteria</strong>.</div>
                        @elseif ($karyawans->isEmpty())
                            <div class="alert alert-info">Belum ada staf untuk periode ini.</div>
                        @else
                            {{-- Ringkasan Bobot Kriteria --}}
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4>Bobot Kriteria</h4>
                                    @php $totalBobot = (float) $kriterias->sum('bobot'); @endphp
                                    <span
                                        class="badge {{ abs($totalBobot - 1.0) <= 1e-6 ? 'badge-success' : 'badge-warning' }}">
                                        Total bobot: {{ number_format($totalBobot * 100, 2) }}%
                                    </span>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th style="width:40px">#</th>
                                                <th>Nama</th>
                                                <th>Tipe</th>
                                                <th class="text-end">Bobot (DB)</th>
                                                <th class="text-end">Bobot (DB %)</th>
                                                <th class="text-end">Bobot Normalisasi</th>
                                                <th class="text-end">Bobot Normalisasi (%)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($kriterias as $i => $k)
                                                @php
                                                    $sum = max(1e-12, (float) $kriterias->sum('bobot'));
                                                    $bNorm = isset($k->bobot_norm)
                                                        ? (float) $k->bobot_norm
                                                        : (float) $k->bobot / $sum;
                                                @endphp
                                                <tr>
                                                    <td>{{ $i + 1 }}</td>
                                                    <td>{{ ucfirst($k->nama) }}</td>
                                                    <td>
                                                        @if (strtolower($k->type) === 'benefit')
                                                            <span class="badge badge-success">Benefit</span>
                                                        @else
                                                            <span class="badge badge-danger">Cost</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end">{{ number_format($k->bobot, 4) }}</td>
                                                    <td class="text-end">{{ number_format($k->bobot * 100, 2) }}</td>
                                                    <td class="text-end">{{ number_format($bNorm, 4) }}</td>
                                                    <td class="text-end">{{ number_format($bNorm * 100, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Nilai Mentah --}}
                            <div class="mb-4">
                                <h4 class="mb-3">Nilai Mentah</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th>Staf</th>
                                                @foreach ($kriterias as $k)
                                                    <th class="text-end">{{ ucfirst($k->nama) }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($karyawans as $u)
                                                <tr>
                                                    <td>{{ $u->name }}</td>
                                                    @foreach ($kriterias as $k)
                                                        <td class="text-end">
                                                            {{ number_format($raw[$u->id][$k->id] ?? 0, 4) }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Nilai Ternormalisasi --}}
                            <div class="mb-4">
                                <h4 class="mb-3">Nilai Ternormalisasi</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th>Staf</th>
                                                @foreach ($kriterias as $k)
                                                    <th class="text-end">{{ ucfirst($k->nama) }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($karyawans as $u)
                                                <tr>
                                                    <td>{{ $u->name }}</td>
                                                    @foreach ($kriterias as $k)
                                                        <td class="text-end">
                                                            {{ number_format($norm[$u->id][$k->id] ?? 0, 4) }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Peringkat Akhir --}}
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4>Peringkat Akhir</h4>
                                    <span class="text-muted small">Periode:
                                        {{ str_pad($bulanNow, 2, '0', STR_PAD_LEFT) }}/{{ $tahunNow }}</span>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th style="width:120px">Peringkat</th>
                                                <th>Staf</th>
                                                <th class="text-end">Skor</th>
                                                <th style="width:220px">Progress</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $rank = 1;
                                                $maxSkor = count($skor) ? max($skor) : 0;
                                            @endphp
                                            @foreach ($skor as $uid => $s)
                                                @php $user = $karyawans->firstWhere('id', $uid); @endphp
                                                <tr>
                                                    <td>
                                                        <span
                                                            class="ranking-badge ranking-{{ $rank <= 3 ? $rank : 'other' }}">
                                                            {{ $rank++ }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $user?->name }}</td>
                                                    <td class="text-end">{{ number_format($s, 6) }}</td>
                                                    <td>
                                                        @php $pct = $maxSkor > 0 ? ($s / $maxSkor) * 100 : 0; @endphp
                                                        <div class="progress" style="height: 10px;">
                                                            <div class="progress-bar" role="progressbar"
                                                                style="width: {{ $pct }}%;"
                                                                aria-valuenow="{{ $pct }}" aria-valuemin="0"
                                                                aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @if (empty($skor))
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">Belum ada skor</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .ranking-badge {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: bold;
        }

        .ranking-1 {
            background-color: #FFD700;
            color: #000;
        }

        .ranking-2 {
            background-color: #C0C0C0;
            color: #000;
        }

        .ranking-3 {
            background-color: #CD7F32;
            color: #000;
        }

        .ranking-other {
            background-color: #f8f9fa;
            color: #000;
        }
    </style>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Inisialisasi tooltip
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush
