@extends('layouts.app')

@section('title', 'Pemilihan Karyawan Terbaik')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-2"></i>
                        Sistem Pendukung Keputusan - Karyawan Terbaik (Metode SAW)
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('saw.index') }}" class="form-inline">
                                <div class="form-group mr-3">
                                    <label for="bulan" class="mr-2">Bulan:</label>
                                    <select name="bulan" id="bulan" class="form-control">
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group mr-3">
                                    <label for="tahun" class="mr-2">Tahun:</label>
                                    <select name="tahun" id="tahun" class="form-control">
                                        @for($i = now()->year; $i >= 2020; $i--)
                                            <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search mr-1"></i> Proses
                                </button>
                            </form>
                        </div>
                    </div>

                    @if(isset($error))
                        <div class="alert alert-warning bg-dark text-white">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            {{ $error }}
                        </div>
                    @else
                        <!-- Informasi Kriteria -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card card-info">
                                    <div class="card-header bg-dark text-white">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            Informasi Kriteria
                                        </h5>
                                    </div>
                                    <div class="card-body bg-dark text-white">
                                        <div class="row">
                                            @foreach($kriteria as $k)
                                            <div class="col-md-3 col-sm-6">
                                                <div class="small-box {{ $k->type === 'benefit' ? 'bg-dark' : 'bg-warning' }}">
                                                    <div class="inner text-center">
                                                        <h4>{{ number_format($k->bobot * 100, 1) }}%</h4>
                                                        <p>{{ ucfirst($k->nama) }}</p>
                                                        <small class="text-xs">
                                                            ({{ $k->type === 'benefit' ? 'Benefit' : 'Cost' }})
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                        <div class="text-muted small mt-2">
                                            <strong>Keterangan:</strong><br>
                                            • <strong>Kehadiran:</strong> Persentase kehadiran dari total hari kerja<br>
                                            • <strong>Kedisiplinan:</strong> Persentase ketepatan waktu dari total kehadiran<br>
                                            • <strong>Kinerja:</strong> Nilai kinerja yang diberikan manager (1-100)<br>
                                            • <strong>Kerjasama:</strong> Nilai kerjasama yang diberikan manager (1-100)
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(isset($hasilSAW) && count($hasilSAW) > 0)
                            <!-- Hasil Ranking -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h4 class="text-center mb-3">
                                        <i class="fas fa-chart-bar mr-2"></i>
                                        Hasil Ranking Karyawan Terbaik - 
                                        {{ DateTime::createFromFormat('!m', $bulan)->format('F') }} {{ $tahun }}
                                    </h4>
                                </div>
                            </div>

                            <!-- Top 3 Karyawan -->
                            <div class="row mb-4">
                                @foreach(array_slice($hasilSAW, 0, 3) as $index => $hasil)
                                <div class="col-md-4">
                                    <div class="card {{ $index == 0 ? 'border-warning' : ($index == 1 ? 'border-info' : 'border-success') }}">
                                        <div class="card-header text-center {{ $index == 0 ? 'bg-dark' : ($index == 1 ? 'bg-dark' : 'bg-dark') }}">
                                            <h5 class="mb-0">
                                                @if($index == 0)
                                                    <i class="fas fa-crown"></i> Juara 1
                                                @elseif($index == 1)
                                                    <i class="fas fa-medal"></i> Juara 2
                                                @else
                                                    <i class="fas fa-award"></i> Juara 3
                                                @endif
                                            </h5>
                                        </div>
                                        <div class="card-body text-center">
                                            <div class="user-profile mb-3">
                                                <div class="avatar mb-2">
                                                    <i class="fas fa-user-circle fa-4x text-secondary"></i>
                                                </div>
                                                <h5 class="mb-1">{{ $hasil['user']->name }}</h5>
                                                <p class="text-muted small mb-2">
                                                    {{ $hasil['user']->jabatan }} - {{ $hasil['user']->departemen }}
                                                </p>
                                            </div>
                                            
                                            <div class="score-display mb-3">
                                                <div class="score-circle mx-auto" style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                                                    <span class="text-white font-weight-bold" style="font-size: 1.1rem;">
                                                        {{ number_format($hasil['skor_akhir'], 3) }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="performance-summary">
                                                <div class="row text-center small">
                                                    <div class="col-6">
                                                        <div class="border-right">
                                                            <strong>{{ number_format($hasil['nilai_asli']['kehadiran'], 1) }}%</strong><br>
                                                            <span class="text-muted">Kehadiran</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="border-left">
                                                        <strong>{{ number_format($hasil['nilai_asli']['kedisiplinan'], 1) }}%</strong><br>
                                                        <span class="text-muted">Disiplin</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row text-center small mt-2">
                                                    <div class="col-6">
                                                        <div class="border-right">
                                                            <strong>{{ $hasil['nilai_asli']['kinerja'] }}</strong><br>
                                                            <span class="text-muted">Kinerja</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="border-left">
                                                        <strong>{{ $hasil['nilai_asli']['kerjasama'] }}</strong><br>
                                                        <span class="text-muted">Kerjasama</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <a href="{{ route('saw.show', ['userId' => $hasil['user']->id, 'bulan' => $bulan, 'tahun' => $tahun]) }}" 
                                               class="btn btn-sm btn-outline-primary mt-3">
                                                <i class="fas fa-eye mr-1"></i> Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <!-- Tabel Lengkap -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-table mr-2"></i>
                                        Tabel Lengkap Hasil Perhitungan SAW
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover">
                                            <thead class="bg-dark text-white">
                                                <tr>
                                                    <th class="text-center">Ranking</th>
                                                    <th>Nama Karyawan</th>
                                                    <th>Jabatan</th>
                                                    <th class="text-center">Kehadiran (%)</th>
                                                    <th class="text-center">Kedisiplinan (%)</th>
                                                    <th class="text-center">Kinerja</th>
                                                    <th class="text-center">Kerjasama</th>
                                                    <th class="text-center">Skor SAW</th>
                                                    <th class="text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($hasilSAW as $index => $hasil)
                                                <tr class="{{ $index < 3 ? 'table-warning' : '' }}">
                                                    <td class="text-center font-weight-bold">
                                                        @if($index == 0)
                                                            <span class="badge badge-warning">1 <i class="fas fa-crown ml-1"></i></span>
                                                        @elseif($index == 1)
                                                            <span class="badge badge-info">2 <i class="fas fa-medal ml-1"></i></span>
                                                        @elseif($index == 2)
                                                            <span class="badge badge-success">3 <i class="fas fa-award ml-1"></i></span>
                                                        @else
                                                            <span class="badge badge-secondary">{{ $index + 1 }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong>{{ $hasil['user']->name }}</strong><br>
                                                        <small class="text-muted">NIP: {{ $hasil['user']->nip }}</small>
                                                    </td>
                                                    <td>
                                                        {{ $hasil['user']->jabatan }}<br>
                                                        <small class="text-muted">{{ $hasil['user']->departemen }}</small>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge badge-{{ $hasil['nilai_asli']['kehadiran'] >= 80 ? 'success' : ($hasil['nilai_asli']['kehadiran'] >= 60 ? 'warning' : 'danger') }}">
                                                            {{ number_format($hasil['nilai_asli']['kehadiran'], 1) }}%
                                                        </span>
                                                        <br><small class="text-muted">({{ number_format($hasil['nilai_normalisasi']['kehadiran'], 3) }})</small>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge badge-{{ $hasil['nilai_asli']['kedisiplinan'] >= 80 ? 'success' : ($hasil['nilai_asli']['kedisiplinan'] >= 60 ? 'warning' : 'danger') }}">
                                                            {{ number_format($hasil['nilai_asli']['kedisiplinan'], 1) }}%
                                                        </span>
                                                        <br><small class="text-muted">({{ number_format($hasil['nilai_normalisasi']['kedisiplinan'], 3) }})</small>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge badge-{{ $hasil['nilai_asli']['kinerja'] >= 80 ? 'success' : ($hasil['nilai_asli']['kinerja'] >= 60 ? 'warning' : 'danger') }}">
                                                            {{ $hasil['nilai_asli']['kinerja'] }}
                                                        </span>
                                                        <br><small class="text-muted">({{ number_format($hasil['nilai_normalisasi']['kinerja'], 3) }})</small>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge badge-{{ $hasil['nilai_asli']['kerjasama'] >= 80 ? 'success' : ($hasil['nilai_asli']['kerjasama'] >= 60 ? 'warning' : 'danger') }}">
                                                            {{ $hasil['nilai_asli']['kerjasama'] }}
                                                        </span>
                                                        <br><small class="text-muted">({{ number_format($hasil['nilai_normalisasi']['kerjasama'], 3) }})</small>
                                                    </td>
                                                    <td class="text-center">
                                                        <strong class="text-primary" style="font-size: 1.1rem;">
                                                            {{ number_format($hasil['skor_akhir'], 3) }}
                                                        </strong>
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ route('saw.show', ['userId' => $hasil['user']->id, 'bulan' => $bulan, 'tahun' => $tahun]) }}" 
                                                           class="btn btn-sm btn-outline-info">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Penjelasan Metode SAW -->
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-calculator mr-2"></i>
                                        Penjelasan Metode SAW (Simple Additive Weighting)
                                    </h5>
                                </div>
                                <div class="card-body">
                                     <p>
                                        Metode <strong>Simple Additive Weighting (SAW)</strong> merupakan salah satu metode dalam Sistem Pendukung Keputusan yang digunakan untuk mencari alternatif terbaik dari sejumlah alternatif berdasarkan kriteria tertentu.
                                    </p>
                                    <p><strong>Langkah-langkah yang dilakukan:</strong></p>
                                    <ol>
                                        <li>Menentukan kriteria yang digunakan (Kehadiran, Kedisiplinan, Kinerja, Kerjasama).</li>
                                        <li>Menentukan jenis kriteria (Benefit atau Cost) dan bobot setiap kriteria.</li>
                                        <li>Mengumpulkan data nilai untuk setiap karyawan berdasarkan kriteria.</li>
                                        <li>Melakukan normalisasi nilai:
                                            <ul>
                                                <li>Jika kriteria adalah <strong>benefit</strong>: nilai / nilai maksimal</li>
                                                <li>Jika kriteria adalah <strong>cost</strong>: nilai minimal / nilai</li>
                                            </ul>
                                        </li>
                                        <li>Menghitung skor akhir:
                                            <ul>
                                                <li>Skor = Σ (nilai normalisasi × bobot)</li>
                                            </ul>
                                        </li>
                                        <li>Mengurutkan skor untuk menentukan peringkat terbaik.</li>
                                    </ol>
                                    <p>
                                        Semakin tinggi skor akhir, maka semakin baik performa karyawan secara keseluruhan untuk periode tersebut.
                                    </p>
                                    <p>
                                        Data perhitungan diambil dari absensi harian dan penilaian yang diberikan oleh atasan pada akhir bulan.
                                    </p>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                Belum ada data yang bisa ditampilkan untuk periode ini.
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection