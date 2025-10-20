<?php

namespace App\Exports;

use App\Models\Absensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AbsensiExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $absensiAll;
    protected $bulan;
    protected $tahun;

    public function __construct($absensiAll, $bulan, $tahun)
    {
        $this->absensiAll = $absensiAll;
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function collection()
    {
        return $this->absensiAll;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Nama Karyawan',
            'NIP',
            'Jabatan',
            'Jam Masuk',
            'Jam Keluar',
            'Status',
            'Durasi Kerja'
        ];
    }

    public function map($absensi): array
    {
        $durasi = '-';
        if ($absensi->waktu_masuk && $absensi->waktu_keluar) {
            $masuk = \Carbon\Carbon::parse($absensi->waktu_masuk);
            $keluar = \Carbon\Carbon::parse($absensi->waktu_keluar);
            $durasi = $masuk->diff($keluar)->format('%h jam %i menit');
        }

        return [
            $absensi->id,
            $absensi->tanggal->format('d/m/Y'),
            $absensi->user->name,
            $absensi->user->nip,
            $absensi->user->jabatan ?? '-',
            $absensi->waktu_masuk ?? '-',
            $absensi->waktu_keluar ?? '-',
            $this->getStatusText($absensi->status),
            $durasi
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1 => ['font' => ['bold' => true]],

            // Style the header row
            'A1:I1' => [
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'color' => ['argb' => 'FFE6E6FA']
                ]
            ],
        ];
    }

    private function getStatusText($status)
    {
        $statuses = [
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'alpa' => 'Alpa',
            'izin' => 'Izin'
        ];

        return $statuses[$status] ?? $status;
    }
}
