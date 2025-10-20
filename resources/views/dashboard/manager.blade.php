@extends('layouts.app')

@section('content')
<div class="col-md-12">
    <div class="row">
        <!-- Header -->
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header">
                    <strong class="card-title">Dashboard Manager</strong>
                    <form class="form-inline float-right">
                        <div class="form-group mr-2">
                            <select class="form-control form-control-sm" name="bulan" id="bulan">
                                @for($i=1; $i<=12; $i++)
                                    <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group mr-2">
                            <select class="form-control form-control-sm" name="tahun" id="tahun">
                                @for($i=date('Y')-2; $i<=date('Y'); $i++)
                                    <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Statistik Cards -->
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="mb-0">{{ $totalKaryawan }}</h4>
                            <p class="text-muted mb-0">Total Karyawan</p>
                        </div>
                        <div class="col-auto">
                            <div class="bg-primary text-white rounded-circle p-3">
                                <i class="fe fe-users fe-16"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="mb-0">{{ $absensiHariIni }}</h4>
                            <p class="text-muted mb-0">Absensi Hari Ini</p>
                        </div>
                        <div class="col-auto">
                            <div class="bg-info text-white rounded-circle p-3">
                                <i class="fe fe-calendar fe-16"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="mb-0">{{ $karyawanTerlambat }}</h4>
                            <p class="text-muted mb-0">Karyawan Terlambat</p>
                        </div>
                        <div class="col-auto">
                            <div class="bg-warning text-white rounded-circle p-3">
                                <i class="fe fe-clock fe-16"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Absensi -->
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header">
                    <strong class="card-title">Statistik Absensi Bulan {{ $statistikAbsensiBulanIni['nama_bulan'] }} {{ $tahun }}</strong>
                </div>
                <div class="card-body">
                    <canvas id="absensiChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Ringkasan Bulanan -->
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header">
                    <strong class="card-title">Ringkasan Bulanan</strong>
                </div>
                <div class="card-body">
                    @if($statistikAbsensiBulanIni['ringkasan_bulanan'])
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Total Absensi
                            <span class="badge badge-primary badge-pill">{{ $statistikAbsensiBulanIni['ringkasan_bulanan']->total_absensi }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Hadir
                            <span class="badge badge-success badge-pill">{{ $statistikAbsensiBulanIni['ringkasan_bulanan']->hadir }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Terlambat
                            <span class="badge badge-warning badge-pill">{{ $statistikAbsensiBulanIni['ringkasan_bulanan']->terlambat }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Izin
                            <span class="badge badge-info badge-pill">{{ $statistikAbsensiBulanIni['ringkasan_bulanan']->izin }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Sakit
                            <span class="badge badge-secondary badge-pill">{{ $statistikAbsensiBulanIni['ringkasan_bulanan']->sakit }}</span>
                        </div>
                    </div>
                    @else
                    <p class="text-muted">Tidak ada data absensi untuk bulan ini.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Data untuk chart
        var absensiData = @json($statistikAbsensiBulanIni['absensi_harian']);

        var days = [];
        var hadirData = [];
        var terlambatData = [];
        var izinData = [];
        var sakitData = [];

        absensiData.forEach(function(item) {
            days.push('Hari ' + item.day);
            hadirData.push(item.hadir);
            terlambatData.push(item.terlambat);
            izinData.push(item.izin);
            sakitData.push(item.sakit);
        });

        var ctx = document.getElementById('absensiChart').getContext('2d');
        var absensiChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: days,
                datasets: [{
                    label: 'Hadir',
                    data: hadirData,
                    backgroundColor: '#28a745'
                }, {
                    label: 'Terlambat',
                    data: terlambatData,
                    backgroundColor: '#ffc107'
                }, {
                    label: 'Izin',
                    data: izinData,
                    backgroundColor: '#17a2b8'
                }, {
                    label: 'Sakit',
                    data: sakitData,
                    backgroundColor: '#6c757d'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    x: {
                        stacked: true,
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
