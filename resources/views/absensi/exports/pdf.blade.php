<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Bulanan {{ $bulan }}/{{ $tahun }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        /* Kertas legal landscape, margin tipis */
        @page {
            size: legal landscape;
            margin: 5mm 5mm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 8px; /* font dasar */
            margin: 0;
        }

        /* ===== HEADER UTAMA ===== */
        .header-main {
            text-align: center;
            margin-bottom: 6px;
        }

        .header-main-logo img {
            max-height: 50px;
            margin-bottom: 4px;
        }

        .header-main-title {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .header-main-sub {
            margin: 0;
            font-size: 9px;
        }

        .header-divider {
            border-top: 1px solid #000;
            margin: 6px 0 6px;
        }

        /* ===== RINGKASAN STATISTIK ===== */
        .summary-box {
            border: 1px solid #dddddd;
            background-color: #f8f9fa;
            padding: 6px 8px;
            margin-bottom: 6px;
        }

        .summary-title {
            font-weight: bold;
            margin-bottom: 3px;
            font-size: 8px;
        }

        table.summary-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
            font-size: 7px;
        }

        table.summary-table td {
            border: none !important;
            padding: 2px 4px;
            white-space: nowrap;
        }

        .summary-label {
            font-weight: bold;
        }

        .keterangan {
            margin-bottom: 4px;
            font-size: 7px;
        }

        .keterangan span {
            margin-right: 8px;
        }

        /* ===== TABEL MATRIKS PRESENSI ===== */

        table.data-table {
            border-collapse: collapse;
            border-spacing: 0;
            width: 100%;
            table-layout: fixed;
        }

        /* Default semua sel data: rapat, font kecil, nowrap */
        table.data-table th,
        table.data-table td {
            border: 1px solid #000;
            padding: 0;
            text-align: center;
            vertical-align: middle;
            font-size: 6px;
            line-height: 1.0;
            white-space: nowrap;
        }

        /* Header huruf hari + tanggal sedikit lebih besar */
        table.data-table thead tr:first-child th,
        table.data-table thead tr:nth-child(2) th {
            font-size: 6.5px;
        }

        table.data-table thead tr:first-child th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        table.data-table thead tr:nth-child(2) th {
            background-color: #e6e6e6;
            font-weight: bold;
        }

        /* Kolom yang boleh wrap: NIP, Nama, Total Kehadiran */
        table.data-table th.nama,
        table.data-table td.nama,
        table.data-table th.col-nip,
        table.data-table td.nip,
        table.data-table th.col-total,
        table.data-table td.total-kehadiran {
            text-align: left;
            font-size: 7px;
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
            vertical-align: top;
            padding: 1px 2px;
        }

        /* LEBAR KOLOM */
        table.data-table th.col-no {
            width: 12px;   /* No. */
        }

        table.data-table th.col-nip {
            width: 60px;   /* NIP */
        }

        table.data-table th.col-nama {
            width: 130px;  /* Nama */
        }

        table.data-table th.col-total {
            width: 40px;   /* Total Kehadiran */
        }

        /* Hari & tanggal: rapat */
        table.data-table th.col-hari,
        table.data-table td.col-hari {
            width: 11px;
        }

        /* Warna status */
        .cell-izin {
            background-color: #fff3cd; /* kuning */
        }

        .cell-sakit {
            background-color: #e2d9f3; /* ungu muda */
        }

        .cell-cuti {
            background-color: #d1ecf1; /* biru muda */
        }

        .cell-alpa {
            background-color: #f8d7da; /* merah muda */
        }

        .footer-ttd {
            margin-top: 24px;
            width: 100%;
            font-size: 8px;
        }

        .footer-ttd td {
            border: none;
        }
    </style>
</head>
<body>

@php
    use Carbon\Carbon;

    // Awal bulan & jumlah hari
    $awalBulan      = Carbon::create($tahun, $bulan, 1);
    $hariDalamBulan = $awalBulan->daysInMonth;

    // Tanggal cetak
    $tanggalCetak = Carbon::now();

    // Map status: [user_id][hari] = status
    $statusMap = [];
    foreach ($absensiAll as $item) {
        $tgl = $item->tanggal instanceof \Carbon\Carbon
            ? $item->tanggal
            : Carbon::parse($item->tanggal);

        $hari = (int) $tgl->format('j'); // 1..31
        $statusMap[$item->user_id][$hari] = $item->status;
    }

    // Group per karyawan
    $groupPerKaryawan = $absensiAll->groupBy('user_id');

    // Ringkasan statistik
    $totalRecords   = $absensiAll->count();
    $totalHadir     = $absensiAll->where('status', 'hadir')->count();
    $totalTerlambat = $absensiAll->where('status', 'terlambat')->count();
    $totalIzin      = $absensiAll->where('status', 'izin')->count();
    $totalCuti      = $absensiAll->where('status', 'cuti')->count();
    $totalSakit     = $absensiAll->where('status', 'sakit')->count();
    $totalAlpa      = $absensiAll->where('status', 'alpa')->count();

    $persentaseHadir = $totalRecords > 0
        ? ($totalHadir / $totalRecords) * 100
        : 0;
@endphp

<div class="header-main">
    <div class="header-main-logo">
        <img src="{{ public_path('assets/images/logo.png') }}" alt="Logo">
    </div>
    <h1 class="header-main-title">LAPORAN PRESENSI BULANAN</h1>
    <p class="header-main-sub">
        Periode: {{ $awalBulan->translatedFormat('F Y') }}
    </p>
    <p class="header-main-sub">
        Dibuat pada: {{ $tanggalCetak->format('d/m/Y H:i') }}
    </p>
</div>
<div class="header-divider"></div>

<div class="summary-box">
    <div class="summary-title">Ringkasan Statistik</div>
    <table class="summary-table">
        <tr>
            <td class="summary-label">Total Record:</td>
            <td>{{ $totalRecords }}</td>

            <td class="summary-label">Hadir:</td>
            <td>
                {{ $totalHadir }}
                ({{ number_format($persentaseHadir, 1) }}%)
            </td>

            <td class="summary-label">Terlambat:</td>
            <td>{{ $totalTerlambat }}</td>

            <td class="summary-label">Izin:</td>
            <td>{{ $totalIzin }}</td>
        </tr>
        <tr>
            <td class="summary-label">Cuti:</td>
            <td>{{ $totalCuti }}</td>

            <td class="summary-label">Sakit:</td>
            <td>{{ $totalSakit }}</td>

            <td class="summary-label">Alpa:</td>
            <td>{{ $totalAlpa }}</td>

            <td></td>
            <td></td>
        </tr>
    </table>
</div>

<div class="keterangan">
    <strong>Keterangan:</strong>
    <span>1 = Hadir / Terlambat</span>
    <span>I = Izin</span>
    <span>S = Sakit</span>
    <span>C = Cuti</span>
    <span>A = Alpa</span>
</div>

<table class="data-table">
    <thead>
        {{-- Baris 1: huruf hari (S, R, K, ...) --}}
        <tr>
            <th rowspan="2" class="col-no">No.</th>
            <th rowspan="2" class="col-nip">NIP</th>
            <th rowspan="2" class="nama col-nama">Nama</th>
            @for($day = 1; $day <= $hariDalamBulan; $day++)
                @php
                    $tanggal   = $awalBulan->copy()->day($day);
                    $namaHari  = $tanggal->translatedFormat('D'); // Sen, Sel, Rab, ...
                    $hurufHari = strtoupper(substr($namaHari, 0, 1));
                @endphp
                <th class="col-hari">{{ $hurufHari }}</th>
            @endfor
            <th rowspan="2" class="col-total">Total</th>
        </tr>

        {{-- Baris 2: angka tanggal --}}
        <tr>
            @for($day = 1; $day <= $hariDalamBulan; $day++)
                <th class="col-hari">{{ $day }}</th>
            @endfor
        </tr>
    </thead>
    <tbody>
        @forelse($groupPerKaryawan as $userId => $items)
            @php
                $karyawan = $items->first()->user ?? null;
                $totalHadirKaryawan = 0;
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="nip">{{ $karyawan->nip ?? '-' }}</td>

                @php
                    // nama depan saja
                    $namaLengkap = $karyawan->name ?? 'Tidak diketahui';
                    $parts       = explode(' ', trim($namaLengkap));
                    $namaDepan   = $parts[0] ?? $namaLengkap;
                @endphp

                <td class="nama">{{ $namaDepan }}</td>

                @for($day = 1; $day <= $hariDalamBulan; $day++)
                    @php
                        $status    = $statusMap[$userId][$day] ?? null;
                        $symbol    = '';
                        $cellClass = '';

                        // Hadir / Terlambat -> 1 dan masuk total kehadiran
                        if ($status === 'hadir' || $status === 'terlambat') {
                            $symbol = '1';
                            $cellClass = '';
                            $totalHadirKaryawan++;

                        // Izin -> I
                        } elseif ($status === 'izin') {
                            $symbol    = 'I';
                            $cellClass = 'cell-izin';

                        // Sakit -> S
                        } elseif ($status === 'sakit') {
                            $symbol    = 'S';
                            $cellClass = 'cell-sakit';

                        // Cuti -> C
                        } elseif ($status === 'cuti') {
                            $symbol    = 'C';
                            $cellClass = 'cell-cuti';

                        // Alpa -> A
                        } elseif ($status === 'alpa') {
                            $symbol    = 'A';
                            $cellClass = 'cell-alpa';
                        }
                    @endphp
                    <td class="col-hari {{ $cellClass }}">{{ $symbol }}</td>
                @endfor

                <td class="total-kehadiran"><strong>{{ $totalHadirKaryawan }}</strong></td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ 3 + $hariDalamBulan + 1 }}" style="text-align: center;">
                    Tidak ada data absensi pada bulan ini.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<table class="footer-ttd">
    <tr>
        <td style="width: 60%;"></td>
        <td style="width: 40%; text-align: center;">
            <p>Mengetahui,</p>
            <p>Pimpinan</p>
            <br><br><br>
            <p><strong>(____________________)</strong></p>
        </td>
    </tr>
</table>

</body>
</html>
