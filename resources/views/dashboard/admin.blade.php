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
                            <h1 class="h3 mb-0 text-primary">Dashboard Admin</h1>
                            <p class="text-muted">Ringkasan data karyawan dan absensi</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <!-- Filter Form -->
                            <form action="{{ route('home') }}" method="GET" class="form-inline justify-content-end">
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

        <!-- Statistik Cards -->
        <div class="col-md-3">
            <div class="card shadow border-left-primary">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-primary mb-2">Total Karyawan</h6>
                            <h2 class="mb-0">{{ $totalKaryawan }}</h2>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-users fe-24 text-primary"></span>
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
                            <h6 class="text-uppercase text-success mb-2">Total Manager</h6>
                            <h2 class="mb-0">{{ $totalManager }}</h2>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-user-check fe-24 text-success"></span>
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
                            <h6 class="text-uppercase text-info mb-2">Absensi Hari Ini</h6>
                            <h2 class="mb-0">{{ $absensiHariIni }}</h2>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-calendar fe-24 text-info"></span>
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
                            <h6 class="text-uppercase text-warning mb-2">Karyawan Hadir</h6>
                            <h2 class="mb-0">{{ $karyawanHadir }}</h2>
                        </div>
                        <div class="col-auto">
                            <span class="fe fe-check-circle fe-24 text-warning"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="col-md-8 mt-4">
            <div class="card shadow">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="card-title mb-0">Statistik Presensi {{ $statistikAbsensiBulanIni['nama_bulan'] }} {{ $tahun }}</h4>
                        </div>
                        <div class="col-md-6 text-right">
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-primary active" data-chart-type="line">
                                    <i class="fe fe-bar-chart"></i> Line
                                </button>
                                <button type="button" class="btn btn-outline-primary" data-chart-type="bar">
                                    <i class="fe fe-bar-chart-2"></i> Bar
                                </button>
                                <button type="button" class="btn btn-outline-primary" data-chart-type="area">
                                    <i class="fe fe-pie-chart"></i> Area
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div id="absensiChart"></div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Bulanan -->
        <div class="col-md-4 mt-4">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="card-title">Ringkasan {{ $statistikAbsensiBulanIni['nama_bulan'] }}</h4>
                </div>
                <div class="card-body">
                    @if($statistikAbsensiBulanIni['ringkasan_bulanan'])
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-success">
                                    <i class="fe fe-check-circle mr-2"></i>Hadir
                                </span>
                                <span class="badge badge-success badge-pill">
                                    {{ $statistikAbsensiBulanIni['ringkasan_bulanan']->hadir ?? 0 }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-warning">
                                    <i class="fe fe-clock mr-2"></i>Terlambat
                                </span>
                                <span class="badge badge-warning badge-pill">
                                    {{ $statistikAbsensiBulanIni['ringkasan_bulanan']->terlambat ?? 0 }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-info">
                                    <i class="fe fe-info mr-2"></i>Izin
                                </span>
                                <span class="badge badge-info badge-pill">
                                    {{ $statistikAbsensiBulanIni['ringkasan_bulanan']->izin ?? 0 }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-orange">
                                    <i class="fe fe-activity mr-2"></i>Sakit
                                </span>
                                <span class="badge badge-orange badge-pill">
                                    {{ $statistikAbsensiBulanIni['ringkasan_bulanan']->sakit ?? 0 }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-primary">
                                    <i class="fe fe-briefcase mr-2"></i>Cuti
                                </span>
                                <span class="badge badge-primary badge-pill">
                                    {{ $statistikAbsensiBulanIni['ringkasan_bulanan']->cuti ?? 0 }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-danger">
                                    <i class="fe fe-x-circle mr-2"></i>Alpa
                                </span>
                                <span class="badge badge-danger badge-pill">
                                    {{ $statistikAbsensiBulanIni['ringkasan_bulanan']->alpa ?? 0 }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 bg-light">
                                <span class="font-weight-bold">
                                    <i class="fe fe-bar-chart mr-2"></i>Total
                                </span>
                                <span class="badge badge-dark badge-pill">
                                    {{ $statistikAbsensiBulanIni['ringkasan_bulanan']->total_absensi ?? 0 }}
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fe fe-inbox fe-24 mb-2"></i>
                            <p>Belum ada data presensi untuk periode ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Karyawan dengan Kehadiran Terbanyak -->
        @if($statistikAbsensiBulanIni['karyawan_terbanyak_absen']->count() > 0)
        <div class="col-md-6 mt-4">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="card-title">Karyawan Teraktif {{ $statistikAbsensiBulanIni['nama_bulan'] }}</h4>
                    <p class="card-subtitle text-muted">5 karyawan dengan kehadiran terbanyak</p>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($statistikAbsensiBulanIni['karyawan_terbanyak_absen'] as $index => $karyawan)
                            <div class="list-group-item d-flex align-items-center px-0">
                                <div class="mr-3">
                                    @if($index == 0)
                                        <span class="badge badge-success badge-pill">1</span>
                                    @elseif($index == 1)
                                        <span class="badge badge-info badge-pill">2</span>
                                    @elseif($index == 2)
                                        <span class="badge badge-warning badge-pill">3</span>
                                    @else
                                        <span class="badge badge-light badge-pill">{{ $index + 1 }}</span>
                                    @endif
                                </div>
                                <div class="avatar avatar-sm mr-3">
                                    <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="{{ $karyawan->user->name }}" class="avatar-img rounded-circle">
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">{{ $karyawan->user->name }}</h6>
                                    <small class="text-muted">{{ $karyawan->user->email }}</small>
                                </div>
                                <div class="text-right">
                                    <span class="text-success font-weight-bold">{{ $karyawan->total_kehadiran }} hari</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Recent Activity -->
        <div class="col-md-6 mt-4">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="card-title">Aktivitas Terbaru</h4>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex px-0">
                            <div class="mr-3">
                                <span class="fe fe-user-plus fe-16 text-success"></span>
                            </div>
                            <div>
                                <small class="text-muted">Hari ini</small>
                                <p class="mb-0">Total {{ $absensiHariIni }} absensi hari ini</p>
                            </div>
                        </div>
                        <div class="list-group-item d-flex px-0">
                            <div class="mr-3">
                                <span class="fe fe-check-circle fe-16 text-primary"></span>
                            </div>
                            <div>
                                <small class="text-muted">{{ $statistikAbsensiBulanIni['nama_bulan'] }} {{ $tahun }}</small>
                                <p class="mb-0">{{ $statistikAbsensiBulanIni['ringkasan_bulanan']->hadir ?? 0 }} karyawan hadir</p>
                            </div>
                        </div>
                        <div class="list-group-item d-flex px-0">
                            <div class="mr-3">
                                <span class="fe fe-users fe-16 text-info"></span>
                            </div>
                            <div>
                                <small class="text-muted">Sistem</small>
                                <p class="mb-0">{{ $totalKaryawan }} karyawan terdaftar</p>
                            </div>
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
    .text-orange {
        color: #fd7e14 !important;
    }
    .badge-orange {
        background-color: #fd7e14;
        color: white;
    }
    .btn-group .btn.active {
        background-color: #007bff;
        color: white;
        border-color: #007bff;
    }
</style>
@endpush

@push('scripts')
<script>
    // Data untuk chart absensi bulan ini
    var absensiData = @json($statistikAbsensiBulanIni['absensi_harian']);

    // Siapkan data untuk chart
    var categories = [];
    var totalData = [];
    var hadirData = [];
    var terlambatData = [];
    var izinData = [];
    var sakitData = [];
    var cutiData = [];
    var alpaData = [];

    // Isi data dari PHP
    absensiData.forEach(function(item) {
        categories.push('Tgl ' + item.day);
        totalData.push(item.total_absensi);
        hadirData.push(item.hadir);
        terlambatData.push(item.terlambat);
        izinData.push(item.izin);
        sakitData.push(item.sakit);
        cutiData.push(item.cuti);
        alpaData.push(item.alpa);
    });

    // Inisialisasi chart
    var chart;

    function initChart(chartType = 'line') {
        var series = [
            {
                name: 'Total Absensi',
                data: totalData
            },
            {
                name: 'Hadir',
                data: hadirData
            },
            {
                name: 'Terlambat',
                data: terlambatData
            }
        ];

        // Jika chart type area, tambahkan series lainnya
        if (chartType === 'area') {
            series = series.concat([
                {
                    name: 'Izin',
                    data: izinData
                },
                {
                    name: 'Sakit',
                    data: sakitData
                },
                {
                    name: 'Cuti',
                    data: cutiData
                },
                {
                    name: 'Alpa',
                    data: alpaData
                }
            ]);
        }

        var options = {
            chart: {
                type: chartType,
                height: 350,
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        selection: true,
                        zoom: true,
                        zoomin: true,
                        zoomout: true,
                        pan: true,
                        reset: true
                    }
                }
            },
            series: series,
            xaxis: {
                categories: categories,
                title: {
                    text: 'Tanggal'
                }
            },
            yaxis: {
                title: {
                    text: 'Jumlah Absensi'
                },
                min: 0
            },
            stroke: {
                width: 3,
                curve: 'smooth'
            },
            markers: {
                size: 5
            },
            colors: ['#007bff', '#28a745', '#ffc107', '#17a2b8', '#fd7e14', '#6f42c1', '#dc3545'],
            legend: {
                position: 'top',
                horizontalAlign: 'center'
            },
            grid: {
                borderColor: '#e0e6ed',
            },
            tooltip: {
                y: {
                    formatter: function (value) {
                        return value + " absensi"
                    }
                }
            },
            fill: chartType === 'area' ? {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.9,
                    stops: [0, 90, 100]
                }
            } : {}
        }

        // Hancurkan chart sebelumnya jika ada
        if (chart) {
            chart.destroy();
        }

        // Buat chart baru
        chart = new ApexCharts(document.querySelector("#absensiChart"), options);
        chart.render();
    }

    // Inisialisasi chart pertama kali
    document.addEventListener('DOMContentLoaded', function() {
        initChart('line');

        // Event listener untuk tombol change chart type
        document.querySelectorAll('[data-chart-type]').forEach(button => {
            button.addEventListener('click', function() {
                var chartType = this.getAttribute('data-chart-type');

                // Update active button
                document.querySelectorAll('[data-chart-type]').forEach(btn => {
                    btn.classList.remove('active');
                });
                this.classList.add('active');

                // Update chart
                initChart(chartType);
            });
        });

        // Auto-refresh filter setiap perubahan
        $('select[name="bulan"], select[name="tahun"]').change(function() {
            $(this).closest('form').submit();
        });
    });
</script>
@endpush
