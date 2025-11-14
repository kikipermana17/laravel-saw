@extends('layouts.app')

@section('title', 'Perhitungan SAW — Karyawan Terbaik')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="h3 mb-1 text-primary">Perhitungan SAW</h1>
                        <p class="text-muted mb-0">Penilaian Karyawan Terbaik Periode
                            {{ \Carbon\Carbon::create()->month($bulan ?? now()->month)->monthName }}
                            {{ $tahun ?? now()->year }}</p>
                    </div>

                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('saw.index') }}" class="bg-light p-3 rounded">
                        <div class="form-row align-items-end">
                            <div class="form-group col-md-4 mb-2">
                                <label for="bulan" class="form-label small text-muted mb-1">Bulan</label>
                                <select name="bulan" id="bulan" class="form-control form-control-sm">
                                    @for ($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}"
                                            {{ (int) ($bulan ?? now()->month) === $m ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($m)->monthName }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="form-group col-md-4 mb-2">
                                <label for="tahun" class="form-label small text-muted mb-1">Tahun</label>
                                <select name="tahun" id="tahun" class="form-control form-control-sm">
                                    @php
                                        $tahunNow = (int) now()->year;
                                    @endphp
                                    @for ($y = $tahunNow; $y >= $tahunNow - 5; $y--)
                                        <option value="{{ $y }}"
                                            {{ (int) ($tahun ?? now()->year) === $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="form-group col-md-4 mb-2">
                                <button class="btn btn-primary btn-sm btn-block" type="submit">
                                    <i class="fe fe-filter mr-1"></i> Terapkan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        @if (session('warning'))
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fe fe-alert-triangle mr-2"></i>
                        {{ session('warning') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Navigation Tabs -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light py-3">
                        <ul class="nav nav-tabs card-header-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="tab-mentah" data-toggle="tab" href="#mentah" role="tab">
                                    <i class="fe fe-database mr-2"></i>Nilai Mentah
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-normal" data-toggle="tab" href="#normalized" role="tab">
                                    <i class="fe fe-calculator mr-2"></i>Nilai Normalisasi
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-bobot" data-toggle="tab" href="#weights" role="tab">
                                    <i class="fe fe-scale mr-2"></i>Bobot Kriteria
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-rank" data-toggle="tab" href="#rank" role="tab">
                                    <i class="fe fe-award mr-2"></i>Peringkat Akhir
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body">
                        <div class="tab-content">
                            <!-- Tab 1: Nilai Mentah -->
                            <div class="tab-pane fade show active" id="mentah" role="tabpanel">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">Matriks Nilai Mentah (X<sub>ij</sub>)</h5>
                                    <small class="text-muted">
                                        X<sub>ij</sub> = nilai mentah staf i pada kriteria j (rerata per periode terpilih)
                                    </small>
                                </div>

                                @if (($karyawans ?? collect())->isEmpty() || ($kriterias ?? collect())->isEmpty())
                                    <div class="text-center py-5">
                                        <i class="fe fe-database fe-48 text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum ada data untuk periode ini</h5>
                                        <p class="text-muted">Tidak ada data karyawan atau kriteria yang tersedia.</p>
                                    </div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover table-sm" id="rawMatrixTable">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th width="25%" class="align-middle">Karyawan</th>
                                                    @foreach ($kriterias as $k)
                                                        <th class="text-center align-middle" style="min-width: 120px;">
                                                            <div class="font-weight-bold">{{ $k->kode ?? 'K' . $k->id }}
                                                            </div>
                                                            <small class="text-light">{{ $k->nama }}</small>
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($karyawans as $s)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar avatar-sm mr-3">
                                                                    <img src="{{ $s->foto_url }}" alt="{{ $s->name }}"
                                                                    class="avatar-img rounded-circle"
                                                                    style="width: 56px; height: 56px; object-fit: cover; border: 3px solid #e9ecef;"
                                                                    onerror="this.src='{{ asset('assets/avatars/face-1.jpg') }}'">
                                                                </div>
                                                                <div>
                                                                    <strong class="d-block">{{ $s->name }}</strong>
                                                                    @if (!empty($s->nip))
                                                                        <small
                                                                            class="text-muted">{{ $s->nip }}</small>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </td>
                                                        @foreach ($kriterias as $k)
                                                            <td class="text-center font-weight-bold text-primary">
                                                                {{ number_format($raw[$s->id][$k->id] ?? 0, 4) }}
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>

                            <!-- Tab 2: Nilai Normalisasi -->
                            <div class="tab-pane fade" id="normalized" role="tabpanel">
                                @if (($karyawans ?? collect())->isEmpty() || ($kriterias ?? collect())->isEmpty())
                                    <div class="text-center py-5">
                                        <i class="fe fe-calculator fe-48 text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum ada data untuk periode ini</h5>
                                        <p class="text-muted">Tidak ada data karyawan atau kriteria yang tersedia.</p>
                                    </div>
                                @else
                                    <div class="row mb-4">
                                        <div class="col-12">
                                            <div class="card bg-light">
                                                <div class="card-body py-3">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="mb-0">Pembagi Normalisasi</h6>
                                                        <small class="text-muted">
                                                            <span class="badge badge-success">Benefit: r<sub>ij</sub> =
                                                                x<sub>ij</sub>/max(x<sub>·j</sub>)</span>
                                                            <span class="badge badge-warning ml-2">Cost: r<sub>ij</sub> =
                                                                min(x<sub>·j</sub>)/x<sub>ij</sub></span>
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pembagi Normalisasi -->
                                    <div class="table-responsive mb-4">
                                        <table class="table table-bordered table-sm">
                                            <thead class="thead-light">
                                                <tr>
                                                    @foreach ($kriterias as $k)
                                                        <th class="text-center align-middle">
                                                            <div class="font-weight-bold">{{ $k->kode ?? 'K' . $k->id }}
                                                            </div>
                                                            <div>
                                                                <small class="text-muted">{{ $k->nama }}</small>
                                                            </div>
                                                            <div>
                                                                <span
                                                                    class="badge badge-{{ ($k->type ?? 'benefit') === 'benefit' ? 'success' : 'warning' }} badge-sm">
                                                                    {{ strtoupper($k->type ?? 'benefit') }}
                                                                </span>
                                                                <small
                                                                    class="text-muted">w={{ number_format($k->bobot_norm ?? 0, 3) }}</small>
                                                            </div>
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    @foreach ($kriterias as $k)
                                                        @php
                                                            $divType =
                                                                $divTypes[$k->id] ??
                                                                (($k->type ?? 'benefit') === 'cost' ? 'min' : 'max');
                                                            $divVal = $dividers[$k->id] ?? 0;
                                                        @endphp
                                                        <td class="text-center">
                                                            <span
                                                                class="badge badge-{{ $divType === 'max' ? 'primary' : 'warning' }}">
                                                                {{ strtoupper($divType) }} =
                                                                {{ number_format($divVal, 4) }}
                                                            </span>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    {{-- Ringkasan Rumus Normalisasi --}}
                                    <div class="card mt-3 mb-3">
                                        <div class="card-body py-3">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <h6 class="mb-0">Ringkasan Perhitungan Normalisasi</h6>
                                                {{-- Toggle untuk sembunyikan/lihat detail agar tabel tidak kepanjangan --}}
                                                <a class="small" data-toggle="collapse" href="#collapseRumus"
                                                    role="button" aria-expanded="false" aria-controls="collapseRumus">
                                                    Lihat / Sembunyikan detail
                                                </a>
                                            </div>

                                            <div class="collapse show mt-3" id="collapseRumus">
                                                @foreach ($kriterias as $k)
                                                    @php
                                                        $namaLower = strtolower($k->nama ?? '');
                                                        // Abbr 2 huruf untuk superscript: kh, kd, ct (fallback 2 huruf pertama tanpa spasi)
                                                        $abbrMap = [
                                                            'kehadiran' => 'kh',
                                                            'kedisiplinan' => 'kd',
                                                            'cuti' => 'ct',
                                                        ];
                                                        $abbr =
                                                            $abbrMap[$namaLower] ??
                                                            substr(preg_replace('/[^a-z]/', '', $namaLower), 0, 2);
                                                        $type = strtolower($k->type ?? 'benefit');
                                                        $div = $dividers[$k->id] ?? 0;
                                                    @endphp

                                                    <div class="mb-2">
                                                        <strong class="d-block">{{ $k->nama }}</strong>
                                                        <div class="small text-muted mb-1">
                                                            @if ($type === 'benefit')
                                                                Benefit (pakai <code>MAX</code>): max({{ $namaLower }})
                                                                = <strong>{{ number_format($div, 3) }}</strong>.
                                                                Rumus: <em>r<sub>ij</sub> = x<sub>ij</sub> / max(x)</em>
                                                            @else
                                                                Cost (pakai <code>MIN</code>): min({{ $namaLower }}) =
                                                                <strong>{{ number_format($div, 3) }}</strong>.
                                                                Rumus: <em>r<sub>ij</sub> = min(x) / x<sub>ij</sub></em>
                                                                (fallback <em>1/(1+x)</em> jika min=0 atau x=0)
                                                            @endif
                                                            &nbsp;|&nbsp; bobot w =
                                                            {{ number_format($k->bobot_norm ?? 0, 3) }}
                                                        </div>

                                                        <ul class="mb-2 pl-3">
                                                            @foreach ($karyawans as $kar)
                                                                @php
                                                                    $x = (float) ($raw[$kar->id][$k->id] ?? 0);
                                                                    $r = (float) ($norm[$kar->id][$k->id] ?? 0);
                                                                @endphp
                                                                <li class="small">
                                                                    @if ($type === 'benefit')
                                                                        r<sup>{{ $abbr }}</sup><sub>{{ $kar->name }}</sub>
                                                                        = {{ number_format($x, 3) }} /
                                                                        {{ number_format(max(1e-12, $div), 3) }}
                                                                        = <strong>{{ number_format($r, 3) }}</strong>
                                                                    @else
                                                                        @if (($div ?? 0) > 0 && $x > 0)
                                                                            r<sup>{{ $abbr }}</sup><sub>{{ $kar->name }}</sub>
                                                                            = {{ number_format($div, 3) }} /
                                                                            {{ number_format($x, 3) }}
                                                                            = <strong>{{ number_format($r, 3) }}</strong>
                                                                        @else
                                                                            r<sup>{{ $abbr }}</sup><sub>{{ $kar->name }}</sub>
                                                                            = 1 / (1 + {{ number_format($x, 3) }})
                                                                            = <strong>{{ number_format($r, 3) }}</strong>
                                                                            <span
                                                                                class="badge badge-warning">fallback</span>
                                                                        @endif
                                                                    @endif
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                    @if (!$loop->last)
                                                        <hr class="my-2">
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Matriks Normalisasi -->
                                    <h6 class="card-title mb-3">Matriks Nilai Normalisasi (r<sub>ij</sub>)</h6>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover table-sm" id="normMatrixTable">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th width="25%" class="align-middle">Karyawan</th>
                                                    @foreach ($kriterias as $k)
                                                        <th class="text-center align-middle" style="min-width: 120px;">
                                                            <div class="font-weight-bold">{{ $k->kode ?? 'K' . $k->id }}
                                                            </div>
                                                            <div>
                                                                <span
                                                                    class="badge badge-{{ ($k->type ?? 'benefit') === 'benefit' ? 'success' : 'warning' }} badge-sm">
                                                                    {{ strtoupper($k->type ?? 'benefit') }}
                                                                </span>
                                                            </div>
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($karyawans as $s)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar avatar-sm mr-3">
                                                                    <img src="{{ $s->foto_url }}" alt="{{ $s->name }}"
                                                                    class="avatar-img rounded-circle"
                                                                    style="width: 56px; height: 56px; object-fit: cover; border: 3px solid #e9ecef;"
                                                                    onerror="this.src='{{ asset('assets/avatars/face-1.jpg') }}'">
                                                                </div>
                                                                <div>
                                                                    <strong class="d-block">{{ $s->name }}</strong>
                                                                    @if (!empty($s->nip))
                                                                        <small
                                                                            class="text-muted">{{ $s->nip }}</small>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </td>
                                                        @foreach ($kriterias as $k)
                                                            <td class="text-center font-weight-bold text-info">
                                                                {{ number_format($norm[$s->id][$k->id] ?? 0, 4) }}
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <small class="text-muted mt-2 d-block">
                                        w<sub>j</sub> digunakan pada perhitungan skor akhir di tab "Peringkat Akhir"
                                    </small>
                                @endif
                            </div>

                            <!-- Tab 3: Bobot Kriteria -->
                            <div class="tab-pane fade" id="weights" role="tabpanel">
                                <h5 class="card-title mb-3">Bobot Kriteria</h5>

                                @if (($kriterias ?? collect())->isEmpty())
                                    <div class="text-center py-5">
                                        <i class="fe fe-scale fe-48 text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum ada kriteria</h5>
                                        <p class="text-muted">Tidak ada data kriteria yang tersedia.</p>
                                    </div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover table-sm" id="weightsTable">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th width="10%">Kode</th>
                                                    <th width="40%">Nama Kriteria</th>
                                                    <th width="15%" class="text-center">Tipe</th>
                                                    <th width="15%" class="text-right">Bobot Asli</th>
                                                    <th width="20%" class="text-right">Bobot Normalisasi
                                                        (w<sub>j</sub>)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($kriterias as $k)
                                                    <tr>
                                                        <td class="font-weight-bold text-primary">
                                                            {{ $k->kode ?? 'K' . $k->id }}</td>
                                                        <td>{{ $k->nama }}</td>
                                                        <td class="text-center">
                                                            <span
                                                                class="badge badge-{{ ($k->type ?? 'benefit') === 'benefit' ? 'success' : 'warning' }}">
                                                                {{ strtoupper($k->type ?? 'benefit') }}
                                                            </span>
                                                        </td>
                                                        <td class="text-right font-weight-bold">
                                                            {{ number_format($k->bobot, 4) }}</td>
                                                        <td class="text-right font-weight-bold text-success">
                                                            {{ number_format($k->bobot_norm ?? 0, 4) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot class="thead-dark">
                                                <tr>
                                                    <th colspan="3" class="text-right">Total</th>
                                                    <th class="text-right">
                                                        {{ number_format($kriterias->sum('bobot'), 4) }}</th>
                                                    <th class="text-right">
                                                        {{ number_format($kriterias->sum('bobot_norm'), 4) }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                @endif
                            </div>

                            <!-- Tab 4: Peringkat Akhir -->
                            <div class="tab-pane fade" id="rank" role="tabpanel">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">Peringkat Akhir Karyawan Terbaik</h5>
                                    <small class="text-muted">
                                        V<sub>i</sub> = Σ w<sub>j</sub>·r<sub>ij</sub>
                                    </small>
                                </div>

                                @php
                                    $rankOf = [];
                                    foreach ($ranking ?? collect() as $idx => $row) {
                                        $rankOf[$row['user']->id] = $idx + 1;
                                    }
                                @endphp

                                @if (($karyawans ?? collect())->isEmpty())
                                    <div class="text-center py-5">
                                        <i class="fe fe-award fe-48 text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum ada data karyawan</h5>
                                        <p class="text-muted">Tidak ada data karyawan yang tersedia.</p>
                                    </div>
                                @else
                                    <!-- Top 3 Ranking Cards -->
                                    @if (($ranking ?? collect())->count() >= 3)
                                        <div class="row mb-4">
                                            @foreach (($ranking ?? collect())->take(3) as $i => $row)
                                                <div class="col-md-4 mb-3">
                                                    <div
                                                        class="card ranking-card border-{{ $i === 0 ? 'warning' : ($i === 1 ? 'secondary' : 'info') }} shadow-sm">
                                                        <div class="card-body text-center py-4">
                                                            <div
                                                                class="ranking-badge badge-{{ $i === 0 ? 'gold' : ($i === 1 ? 'silver' : 'bronze') }} mb-3">
                                                                @if ($i === 0)
                                                                    <i class="fe fe-award"></i>
                                                                @elseif($i === 1)
                                                                    <i class="fe fe-award"></i>
                                                                @else
                                                                    <i class="fe fe-award"></i>
                                                                @endif
                                                            </div>
                                                            <h5 class="card-title mb-1">{{ $row['user']->name }}</h5>
                                                            @if (!empty($row['user']->nip))
                                                                <p class="text-muted small mb-2">{{ $row['user']->nip }}
                                                                </p>
                                                            @endif
                                                            <div class="score-display h4 text-primary mb-0">
                                                                {{ number_format($row['score'], 4) }}
                                                            </div>
                                                            <small class="text-muted">Skor Akhir</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <!-- Full Ranking Table -->
                                    <div class="table-responsive">
                                        <table class="table table-hover table-sm" id="rankTable">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th width="10%" class="text-center">Peringkat</th>
                                                    <th width="50%">Karyawan</th>
                                                    <th width="20%" class="text-right">Skor Akhir</th>
                                                    <th width="20%" class="text-center">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($ranking ?? collect() as $i => $row)
                                                    <tr
                                                        class="{{ $i < 3 ? 'table-' . ($i === 0 ? 'warning' : ($i === 1 ? 'secondary' : 'info')) : '' }}">
                                                        <td class="text-center">
                                                            @if ($i < 3)
                                                                <span
                                                                    class="badge badge-{{ $i === 0 ? 'warning' : ($i === 1 ? 'secondary' : 'info') }} ranking-badge">
                                                                    {{ $i + 1 }}
                                                                </span>
                                                            @else
                                                                <span class="badge badge-light">{{ $i + 1 }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar avatar-sm mr-3">
                                                                        <img src="{{ $row['user']->foto_url }}" alt="{{ $row['user']->name }}"
                                                                        class="avatar-img rounded-circle"
                                                                        style="width: 56px; height: 56px; object-fit: cover; border: 3px solid #e9ecef;"
                                                                        onerror="this.src='{{ asset('assets/avatars/face-1.jpg') }}'">
                                                                </div>
                                                                <div>
                                                                    <strong
                                                                        class="d-block">{{ $row['user']->name }}</strong>
                                                                    @if (!empty($row['user']->nip))
                                                                        <small
                                                                            class="text-muted">{{ $row['user']->nip }}</small>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right font-weight-bold text-primary">
                                                            {{ number_format($row['score'], 6) }}
                                                        </td>
                                                        <td class="text-center">
                                                            @if ($i === 0)
                                                                <span class="badge badge-success">Terbaik</span>
                                                            @elseif($i < 3)
                                                                <span class="badge badge-info">Top 3</span>
                                                            @else
                                                                <span class="badge badge-light">Kandidat</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <small class="text-muted mt-2 d-block">Semakin besar skor, semakin tinggi
                                        peringkat.</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .ranking-badge {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto;
        }

        .badge-gold {
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: white;
        }

        .badge-silver {
            background: linear-gradient(45deg, #C0C0C0, #A0A0A0);
            color: white;
        }

        .badge-bronze {
            background: linear-gradient(45deg, #CD7F32, #A56C2C);
            color: white;
        }

        .ranking-card {
            transition: transform 0.2s;
        }

        .ranking-card:hover {
            transform: translateY(-5px);
        }

        .avatar-img {
            width: 32px;
            height: 32px;
            object-fit: cover;
        }

        .table th {
            border-top: none;
        }

        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
        }

        .nav-tabs .nav-link.active {
            color: #495057;
            font-weight: 600;
        }

        .card-header-tabs {
            margin-bottom: -1.25rem;
            border-bottom: 0;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize DataTables with consistent settings
            const dataTableOptions = {
                pageLength: 10,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_–_END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0–0 dari 0 data",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Selanjutnya"
                    },
                    zeroRecords: "Tidak ada data yang cocok"
                },
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                    '<"row"<"col-sm-12"tr>>' +
                    '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
            };

            // Initialize tables if they exist
            if ($('#rawMatrixTable').length) {
                $('#rawMatrixTable').DataTable({
                    ...dataTableOptions,
                    ordering: false
                });
            }

            if ($('#normMatrixTable').length) {
                $('#normMatrixTable').DataTable({
                    ...dataTableOptions,
                    ordering: false
                });
            }

            if ($('#weightsTable').length) {
                $('#weightsTable').DataTable({
                    ...dataTableOptions,
                    order: [
                        [0, 'asc']
                    ]
                });
            }

            if ($('#rankTable').length) {
                $('#rankTable').DataTable({
                    ...dataTableOptions,
                    order: [
                        [2, 'desc']
                    ] // Sort by score descending
                });
            }

            // Store active tab in session storage
            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                localStorage.setItem('activeSawTab', $(e.target).attr('href'));
            });

            // Retrieve active tab from session storage
            var activeTab = localStorage.getItem('activeSawTab');
            if (activeTab) {
                $('.nav-tabs a[href="' + activeTab + '"]').tab('show');
            }
        });
    </script>
@endpush
