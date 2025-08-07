<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Absensi;
use Illuminate\Console\Command;

class TandaiAlpa extends Command
{
    protected $signature = 'absensi:tandai-alpa';
    protected $description = 'Tandai karyawan yang belum absen sampai jam 17:00 sebagai alpa';

    public function handle()
    {
        $hariIni = Carbon::today()->toDateString();
        $waktuSekarang = Carbon::now()->format('H:i:s');

        // Jalankan hanya setelah jam 17:00
        if ($waktuSekarang < '17:00:00') {
            $this->info("Belum waktunya menandai alpa (sekarang $waktuSekarang)");
            return;
        }

        $userIdsYangSudahAbsen = Absensi::whereDate('tanggal', $hariIni)->pluck('user_id')->toArray();

        $userIdsSemua = User::where('role', 'karyawan')->pluck('id')->toArray();
        $userIdsYangBelumAbsen = array_diff($userIdsSemua, $userIdsYangSudahAbsen);

        foreach ($userIdsYangBelumAbsen as $userId) {
            Absensi::create([
                'user_id' => $userId,
                'tanggal' => $hariIni,
                'jam_masuk' => null,
                'jam_keluar' => null,
                'status' => 'alpa',
            ]);
        }

        $this->info("Total karyawan yang ditandai alpa: " . count($userIdsYangBelumAbsen));
    }
}
