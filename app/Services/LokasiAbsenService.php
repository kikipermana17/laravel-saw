<?php

namespace App\Services;

use App\Models\LokasiAbsen;

class LokasiAbsenService
{
    /**
     * Cek apakah koordinat user berada di dalam salah satu zona aktif.
     * @return array{boleh: bool, jarak: float|null, lokasi: \App\Models\LokasiAbsen|null, pesan: string|null}
     */
    public function cekDiDalamZona(?float $lat, ?float $lng): array
    {
        if ($lat === null || $lng === null) {
            return ['boleh' => false, 'jarak' => null, 'lokasi' => null, 'pesan' => 'Koordinat tidak ditemukan. Izinkan akses lokasi di browser.'];
        }

        $lokasis = LokasiAbsen::where('aktif', true)->get();
        if ($lokasis->isEmpty()) {
            // Jika belum ada konfigurasi zona, arahkan admin untuk membuatnya
            return ['boleh' => false, 'jarak' => null, 'lokasi' => null, 'pesan' => 'Belum ada zona lokasi aktif. Hubungi admin untuk mengatur lokasi absensi.'];
        }

        $terdekat = null;
        $jarakMin = null;

        foreach ($lokasis as $lok) {
            $jarak = $this->haversine($lat, $lng, $lok->latitude, $lok->longitude); // meter
            if ($jarakMin === null || $jarak < $jarakMin) {
                $jarakMin = $jarak;
                $terdekat = $lok;
            }
        }

        if ($terdekat && $jarakMin !== null) {
            if ($jarakMin <= (int) $terdekat->radius_meter) {
                return ['boleh' => true, 'jarak' => $jarakMin, 'lokasi' => $terdekat, 'pesan' => null];
            }
            return [
                'boleh' => false,
                'jarak' => $jarakMin,
                'lokasi' => $terdekat,
                'pesan' => "Di luar zona absensi. Jarak ke '{$terdekat->nama}' sekitar " . number_format($jarakMin, 0, ',', '.') . " m (batas {$terdekat->radius_meter} m)."
            ];
        }

        return ['boleh' => false, 'jarak' => null, 'lokasi' => null, 'pesan' => 'Tidak dapat memvalidasi lokasi.'];
    }

    /** Haversine distance dalam meter */
    private function haversine(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earth = 6371000; // meter
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earth * $c;
    }
}
