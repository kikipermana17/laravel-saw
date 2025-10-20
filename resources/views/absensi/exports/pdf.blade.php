<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi {{ $bulan }}/{{ $tahun }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #333; }
        .header p { margin: 5px 0; color: #666; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #f8f9fa; font-weight: bold; }
        .summary { background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .badge-success { background-color: #28a745; color: white; }
        .badge-warning { background-color: #ffc107; color: black; }
        .badge-danger { background-color: #dc3545; color: white; }
        .badge-info { background-color: #17a2b8; color: white; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ABSENSI BULANAN</h1>
        <p>Periode: {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</p>
        <p>Dibuat pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <!-- Summary Statistics -->
    @php
        $totalRecords = $absensiAll->count();
        $totalHadir = $absensiAll->where('status', 'hadir')->count();
        $totalTerlambat = $absensiAll->where('status', 'terlambat')->count();
        $totalAlpa = $absensiAll->where('status', 'alpa')->count();
        $totalIzin = $absensiAll->where('status', 'izin')->count();
        $persentaseHadir = $totalRecords > 0 ? ($totalHadir / $totalRecords) * 100 : 0;
    @endphp

    <div class="summary">
        <h3>Ringkasan Statistik</h3>
        <table width="100%">
            <tr>
                <td width="25%"><strong>Total Record:</strong> {{ $totalRecords }}</td>
                <td width="25%"><strong>Hadir:</strong> {{ $totalHadir }} ({{ number_format($persentaseHadir, 1) }}%)</td>
                <td width="25%"><strong>Terlambat:</strong> {{ $totalTerlambat }}</td>
                <td width="25%"><strong>Alpa:</strong> {{ $totalAlpa }}</td>
            </tr>
        </table>
    </div>

    <!-- Absensi Table -->
    <table class="table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Tanggal</th>
                <th width="20%">Nama Karyawan</th>
                <th width="15%">NIP</th>
                <th width="10%">Jam Masuk</th>
                <th width="10%">Jam Keluar</th>
                <th width="10%">Status</th>
                <th width="10%">Durasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absensiAll as $absensi)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
                <td>{{ $absensi->user->name }}</td>
                <td>{{ $absensi->user->nip }}</td>
                <td class="text-center">{{ $absensi->waktu_masuk ?? '-' }}</td>
                <td class="text-center">{{ $absensi->waktu_keluar ?? '-' }}</td>
                <td class="text-center">
                    @if($absensi->status == 'hadir')
                        <span class="badge badge-success">Hadir</span>
                    @elseif($absensi->status == 'terlambat')
                        <span class="badge badge-warning">Terlambat</span>
                    @elseif($absensi->status == 'alpa')
                        <span class="badge badge-danger">Alpa</span>
                    @elseif($absensi->status == 'izin')
                        <span class="badge badge-info">Izin</span>
                    @else
                        {{ $absensi->status }}
                    @endif
                </td>
                <td class="text-center">
                    @if($absensi->waktu_masuk && $absensi->waktu_keluar)
                        @php
                            $masuk = \Carbon\Carbon::parse($absensi->waktu_masuk);
                            $keluar = \Carbon\Carbon::parse($absensi->waktu_keluar);
                            $durasi = $masuk->diff($keluar);
                        @endphp
                        {{ $durasi->h }}j {{ $durasi->i }}m
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Footer -->
    <div style="margin-top: 50px;">
        <table width="100%">
            <tr>
                <td width="50%"></td>
                <td width="50%" class="text-center">
                    <p>Mengetahui,</p>
                    <br><br><br>
                    <p><strong>Manager</strong></p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
