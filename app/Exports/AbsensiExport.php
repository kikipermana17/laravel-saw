<?php

namespace App\Exports;

use App\Models\Absensi;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class AbsensiExport implements FromVIew
{
    protected $absensi, $bulan, $tahun;

    public function __construct($absensi, $bulan, $tahun)
    {
        $this->absensi = $absensi;
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function view(): View
    {
        return view('absensi.exports.excel', [
            'absensiAll' => $this->absensi,
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
        ]);
    }
}
