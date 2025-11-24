<?php

namespace App\Exports;

use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AbsensiExport implements FromCollection, WithStyles
{
    protected $absensiAll;
    protected $bulan;
    protected $tahun;
    protected $awalBulan;
    protected $hariDalamBulan;

    public function __construct($absensiAll, $bulan, $tahun)
    {
        $this->absensiAll = $absensiAll;
        $this->bulan      = $bulan;
        $this->tahun      = $tahun;

        $this->awalBulan      = Carbon::create($tahun, $bulan, 1);
        $this->hariDalamBulan = $this->awalBulan->daysInMonth;
    }

    /**
     * Row 1–2: header hari + tanggal
     * Row 3++ : 1 baris = 1 karyawan
     */
    public function collection()
    {
        $rows = new Collection();

        // ===== HEADER ROW 1: HURUF HARI =====
        $headerHari = ['', '', '']; // No, NIP, Nama
        for ($day = 1; $day <= $this->hariDalamBulan; $day++) {
            $tanggal   = $this->awalBulan->copy()->day($day);
            $namaHari  = $tanggal->translatedFormat('D');
            $hurufHari = strtoupper(substr($namaHari, 0, 1));
            $headerHari[] = $hurufHari;
        }
        $headerHari[] = ''; // kolom Total
        $rows->push($headerHari);

        // ===== HEADER ROW 2: TANGGAL =====
        $headerTanggal = ['No', 'NIP', 'Nama'];
        for ($day = 1; $day <= $this->hariDalamBulan; $day++) {
            $headerTanggal[] = $day;
        }
        $headerTanggal[] = 'Total Kehadiran';
        $rows->push($headerTanggal);

        // ===== DATA: MAP STATUS & GROUP PER KARYAWAN =====
        $statusMap = [];
        foreach ($this->absensiAll as $item) {
            $tanggal = $item->tanggal instanceof \Carbon\Carbon
                ? $item->tanggal
                : Carbon::parse($item->tanggal);

            $hari = (int) $tanggal->format('j');
            $statusMap[$item->user_id][$hari] = $item->status;
        }

        $groupPerKaryawan = $this->absensiAll->groupBy('user_id');
        $no = 1;

        foreach ($groupPerKaryawan as $userId => $items) {
            $karyawan = $items->first()->user ?? null;
            $namaLengkap = $karyawan->name ?? 'Tidak diketahui';

            $row   = [];
            $row[] = $no++;
            $row[] = $karyawan->nip ?? '-';
            $row[] = $namaLengkap; // Excel: nama full

            $totalHadir = 0;

            for ($day = 1; $day <= $this->hariDalamBulan; $day++) {
                $status = $statusMap[$userId][$day] ?? null;
                $symbol = '';

                if ($status === 'hadir' || $status === 'terlambat') {
                    $symbol = '1';
                    $totalHadir++;

                } elseif ($status === 'izin') {
                    $symbol = 'I';

                } elseif ($status === 'sakit') {
                    $symbol = 'S';

                } elseif ($status === 'cuti') {
                    $symbol = 'C';

                } elseif ($status === 'alpa') {
                    $symbol = 'A';
                }

                $row[] = $symbol;
            }

            $row[] = $totalHadir; // kolom Total Kehadiran
            $rows->push($row);
        }

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            2 => ['font' => ['bold' => true]],
        ];
    }
}
