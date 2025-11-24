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
     * 1 baris = 1 karyawan
     * Row 1–2 = header (hari + tanggal)
     */
    public function collection()
    {
        $rows = new Collection();

        $headerHari = ['', '', '']; // kolom No, NIP, Nama

        for ($day = 1; $day <= $this->hariDalamBulan; $day++) {
            $tanggal   = $this->awalBulan->copy()->day($day);
            $namaHari  = $tanggal->translatedFormat('D');  // Sen, Sel, Rab
            $hurufHari = strtoupper(substr($namaHari, 0, 1));
            $headerHari[] = $hurufHari;
        }

        // Kolom Total kehadiran tidak punya nama hari
        $headerHari[] = '';

        $rows->push($headerHari);

        $headerTanggal = ['No', 'NIP', 'Nama'];

        for ($day = 1; $day <= $this->hariDalamBulan; $day++) {
            $headerTanggal[] = $day;
        }

        $headerTanggal[] = 'Total Kehadiran';

        $rows->push($headerTanggal);

        // Map status: [user_id][hari] = status
        $statusMap = [];
        foreach ($this->absensiAll as $item) {
            $tanggal = $item->tanggal instanceof \Carbon\Carbon
                ? $item->tanggal
                : Carbon::parse($item->tanggal);

            $hari = (int) $tanggal->format('j'); // 1..31
            $statusMap[$item->user_id][$hari] = $item->status;
        }

        // Group per karyawan
        $groupPerKaryawan = $this->absensiAll->groupBy('user_id');

        $no = 1;

        foreach ($groupPerKaryawan as $userId => $items) {
            $karyawan = $items->first()->user ?? null;

            $namaLengkap = $karyawan->name ?? 'Tidak diketahui';

            $row   = [];
            $row[] = $no++;
            $row[] = $karyawan->nip ?? '-';
            $row[] = $namaLengkap;

            $totalHadir = 0;

            for ($day = 1; $day <= $this->hariDalamBulan; $day++) {
                $status = $statusMap[$userId][$day] ?? null;
                $symbol = '';

                // Hadir / Terlambat -> 1 dan masuk total kehadiran
                if ($status === 'hadir' || $status === 'terlambat') {
                    $symbol = '1';
                    $totalHadir++;

                // Izin / Sakit -> I
                } elseif (in_array($status, ['izin', 'sakit'])) {
                    $symbol = 'I';

                // Cuti -> C
                } elseif ($status === 'cuti') {
                    $symbol = 'C';

                // Alpa -> A
                } elseif ($status === 'alpa') {
                    $symbol = 'A';
                }

                $row[] = $symbol;
            }

            // Kolom terakhir: Total Kehadiran
            $row[] = $totalHadir;

            $rows->push($row);
        }

        return $rows;
    }

    /**
     * Styling: dua baris header dibold
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            2 => ['font' => ['bold' => true]],
        ];
    }
}
