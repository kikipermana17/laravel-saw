<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Bulanan {{ $bulan }}/{{ $tahun }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
            margin: 10px 15px;
        }

        .header-row {
            width: 100%;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .header-logo {
            float: left;
            width: 15%;
            text-align: left;
        }

        .header-logo img {
            max-height: 70px;
        }

        .header-title {
            float: left;
            width: 70%;
            text-align: center;
        }

        .header-title h3 {
            margin: 0;
            text-transform: uppercase;
            font-weight: bold;
            font-size: 12px;
        }

        .header-title p {
            margin: 2px 0;
            font-size: 10px;
        }

        .header-empty {
            float: left;
            width: 15%;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        .keterangan {
            margin-bottom: 6px;
            font-size: 8.5px;
        }

        .keterangan span {
            margin-right: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            table-layout: fixed;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 1.5px 2px;
            text-align: center;
            vertical-align: middle;
            font-size: 7.5px;
            line-height: 1.1;
            white-space: nowrap;
        }

        /* Header sedikit lebih besar dari isi */
        thead tr:first-child th,
        thead tr:nth-child(2) th {
            font-size: 8.5px;
        }

        th.nama,
        td.nama,
        th.col-nip,
        td.nip,
        th.col-total,
        td.total-kehadiran {
            text-align: left;
            font-size: 8.5px;

            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
            vertical-align: top;
        }

        thead tr:first-child th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        thead tr:nth-child(2) th {
            background-color: #e6e6e6;
            font-weight: bold;
        }

        /* LEBAR KOLOM:
           - No: agak kecil
           - NIP: dilebarkan
           - Nama: dilebarkan
           - Total: dilebarkan
           - Hari (tanggal): dipersempit
        */
        th.col-no {
            width: 10px;
        }

        /* kecil */
        th.col-nip {
            width: 80px;
        }

        /* lebih lebar */
        th.col-nama {
            min-width: 190px;
        }

        /* lebih lebar */
        th.col-total {
            width: 55px;
        }

        /* lebih lebar */
        th.col-hari {
            width: 17px;
        }

        /* sedikit lebih sempit */

        .cell-izin {
            background-color: #fff3cd;
            /* kuning */
        }

        .cell-alpa {
            background-color: #f8d7da;
            /* merah muda */
        }

        .cell-cuti {
            background-color: #d1ecf1;
            /* biru muda */
        }

        .footer-ttd {
            margin-top: 30px;
            width: 100%;
            font-size: 9px;
        }

        .footer-ttd td {
            border: none;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>

    @php
        use Carbon\Carbon;

        // Awal bulan & jumlah hari
        $awalBulan = Carbon::create($tahun, $bulan, 1);
        $hariDalamBulan = $awalBulan->daysInMonth;

        // Map status: [user_id][hari] = status
        $statusMap = [];
        foreach ($absensiAll as $item) {
            $tgl = $item->tanggal instanceof \Carbon\Carbon ? $item->tanggal : Carbon::parse($item->tanggal);

            $hari = (int) $tgl->format('j'); // 1..31
            $statusMap[$item->user_id][$hari] = $item->status;
        }

        // Group per karyawan
        $groupPerKaryawan = $absensiAll->groupBy('user_id');
    @endphp

    <div class="header-row clearfix">
        <div class="header-logo">
            <img src="{{ public_path('assets/images/logo.png') }}" alt="Logo">
        </div>
        <div class="header-title">
            <h3>LAPORAN ABSENSI BULANAN</h3>
            <p>Periode: {{ $awalBulan->translatedFormat('F Y') }}</p>
        </div>
        <div class="header-empty">

        </div>
    </div>

    {{-- ==================== KETERANGAN SIMBOL ==================== --}}
    <div class="keterangan">
        <strong>Keterangan:</strong>
        <span>1 = Hadir / Terlambat</span>
        <span>I = Izin / Sakit</span>
        <span>C = Cuti</span>
        <span>A = Alpa</span>
    </div>

    {{-- ==================== TABEL MATRIKS ABSENSI ==================== --}}
    <table>
        <thead>
            {{-- Baris 1: Hari (S, R, K, J, S, S, M ) --}}
            <tr>
                <th rowspan="2" class="col-no">No.</th>
                <th rowspan="2" class="col-nip">NIP</th>
                <th rowspan="2" class="nama col-nama">Nama</th>
                @for ($day = 1; $day <= $hariDalamBulan; $day++)
                    @php
                        $tanggal = $awalBulan->copy()->day($day);
                        $namaHari = $tanggal->translatedFormat('D'); // Sen, Sel, Rab
                        $hurufHari = strtoupper(substr($namaHari, 0, 1));
                    @endphp
                    <th class="col-hari">{{ $hurufHari }}</th>
                @endfor
                <th rowspan="2" class="col-total">Total</th>
            </tr>

            {{-- Baris 2: Tanggal 1..N --}}
            <tr>
                @for ($day = 1; $day <= $hariDalamBulan; $day++)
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
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="nip">{{ $karyawan->nip ?? '-' }}</td>
                    @php
                        $namaLengkap = $karyawan->name ?? 'Tidak diketahui';
                        $parts = explode(' ', trim($namaLengkap));
                        $namaDepan = $parts[0] ?? $namaLengkap;
                    @endphp
                    <td class="nama">{{ $namaDepan }}</td>

                    @for ($day = 1; $day <= $hariDalamBulan; $day++)
                        @php
                            $status = $statusMap[$userId][$day] ?? null;
                            $symbol = '';
                            $cellClass = '';

                            if ($status === 'hadir' || $status === 'terlambat') {
                                $symbol = '1';
                                $cellClass = '';
                                $totalHadirKaryawan++;
                            } elseif (in_array($status, ['izin', 'sakit'])) {
                                $symbol = 'I';
                                $cellClass = 'cell-izin';
                            } elseif ($status === 'cuti') {
                                $symbol = 'C';
                                $cellClass = 'cell-cuti';
                            } elseif ($status === 'alpa') {
                                $symbol = 'A';
                                $cellClass = 'cell-alpa';
                            }
                        @endphp
                        <td class="{{ $cellClass }}">{{ $symbol }}</td>
                    @endfor

                    <td class="total-kehadiran"><strong>{{ $totalHadirKaryawan }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 3 + $hariDalamBulan + 1 }}" class="text-center">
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
