<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Absensi;
use App\Models\PengajuanCuti;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TandaiAlpa extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'absensi:tandai-alpa {--date=} {--force}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tandai staf sebagai tidak hadir (alpa) jika mereka belum mencatat kehadiran pada hari itu';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $date = $this->option('date') ? Carbon::parse($this->option('date')) : Carbon::today();
        $force = $this->option('force');

        // Validasi waktu eksekusi (hanya setelah jam 17:00 kecuali ada flag force)
        if (!$force && Carbon::now()->format('H:i') < '17:00') {
            $this->error('Perintah ini hanya dapat dijalankan setelah pukul 17:00. Gunakan --force untuk menggantinya.');
            return 1;
        }

        // Skip weekend
        if (in_array($date->dayOfWeek, [0, 6])) { // 0 = Sunday, 6 = Saturday
            $this->info("Lewati weekend ({$date->format('Y-m-d')})");
            return 0;
        }

        $this->info("Menandai staf yang tidak hadir berdasarkan tanggal: {$date->format('Y-m-d')}");

        // Ambil semua user staff yang aktif
        $allStaffIds = User::where('role', 'staf')
            ->where('status_aktif', true)
            ->pluck('id')
            ->toArray();

        if (empty($allStaffIds)) {
            $this->error('Tidak ada staf yang aktif');
            return 1;
        }

        // Ambil user yang sudah absen hari ini
        $attendedStaffIds = Absensi::whereDate('tanggal', $date->format('Y-m-d'))
            ->pluck('user_id')
            ->toArray();

        // User yang belum absen
        $absentStaffIds = array_diff($allStaffIds, $attendedStaffIds);

        if (empty($absentStaffIds)) {
            $this->info('Semua staf telah mencatat kehadiran mereka');
            return 0;
        }

        $this->info("Menandai " . count($absentStaffIds) . " staf tanpa catatan kehadiran");

        $progressBar = $this->output->createProgressBar(count($absentStaffIds));
        $progressBar->start();

        $markedAsAbsent = 0;
        $skippedDueToCuti = 0;

        DB::beginTransaction();

        try {
            foreach ($absentStaffIds as $staffId) {
                $progressBar->advance();

                // Cek apakah staff sedang cuti/izin/sakit
                $cutiAktif = $this->checkActiveCuti($staffId, $date);

                if ($cutiAktif) {
                    // Buat record dengan status sesuai jenis cuti
                    Absensi::create([
                        'user_id' => $staffId,
                        'tanggal' => $date->format('Y-m-d'),
                        'waktu_masuk' => null,
                        'waktu_keluar' => null,
                        'status' => $cutiAktif->type, // cuti, izin, atau sakit
                        'keterangan' => "Ditandai secara otomatis - {$cutiAktif->type} periode (Eksekusi perintah)",
                    ]);
                    $skippedDueToCuti++;
                } else {
                    // Tandai sebagai alpa
                    Absensi::create([
                        'user_id' => $staffId,
                        'tanggal' => $date->format('Y-m-d'),
                        'waktu_masuk' => null,
                        'waktu_keluar' => null,
                        'status' => 'alpa',
                        'keterangan' => 'Otomatis ditandai tidak hadir oleh sistem (Eksekusi perintah)',
                    ]);
                    $markedAsAbsent++;
                }
            }

            DB::commit();
            $progressBar->finish();

            $this->newLine(2);
            $this->info("Penilaian kehadiran selesai!");
            $this->info("Tanggal: {$date->format('Y-m-d')}");
            $this->info("Total staf diperiksa: " . count($allStaffIds));
            $this->info("Sudah hadir: " . count($attendedStaffIds));
            $this->info("Ditandai sebagai alpa: {$markedAsAbsent}");
            $this->info("Cuti/Sakit/Izin: {$skippedDueToCuti}");

            // Tampilkan detail staff yang ditandai alpa jika ada
            if ($markedAsAbsent > 0) {
                $this->displayAbsentStaff($date);
            }

        } catch (\Exception $e) {
            DB::rollback();
            $progressBar->finish();
            $this->newLine();
            $this->error("Error marking attendance: " . $e->getMessage());
            return 1;
        }

        return 0;
    }

    private function checkActiveCuti($userId, $tanggal)
    {
        return PengajuanCuti::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->where('tanggal_mulai', '<=', $tanggal->format('Y-m-d'))
            ->where('tanggal_selesai', '>=', $tanggal->format('Y-m-d'))
            ->first();
    }

    private function displayAbsentStaff($date)
    {
        $this->newLine();
        $this->warn("=== STAFF MARKED AS ABSENT ===");
        
        $absentStaff = Absensi::with('user')
            ->where('status', 'alpa')
            ->whereDate('tanggal', $date->format('Y-m-d'))
            ->where('keterangan', 'like', '%Command execution%')
            ->get();

        foreach ($absentStaff as $absensi) {
            $this->line("- {$absensi->user->name} (NIP: {$absensi->user->nip}) - {$absensi->user->departemen}");
        }
    }
}
