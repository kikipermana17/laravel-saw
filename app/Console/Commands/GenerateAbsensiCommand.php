<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Absensi;
use App\Models\PengajuanCuti;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateAbsensiCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:absensi {--month=} {--year=} {--force}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate dumy data absensi untuk semua staf aktif';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $month = $this->option('month') ?: now()->month;
        $year = $this->option('year') ?: now()->year;
        $force = $this->option('force');

        // Validasi bulan dan tahun
        if ($month < 1 || $month > 12) {
            $this->error('Bulan harus antara 1-12');
            return 1;
        }

        if ($year < 2020 || $year > now()->year) {
            $this->error('Tahun harus antara 2020-' . now()->year);
            return 1;
        }

        $this->info("Generate data absensi untuk {$month}/{$year}");

        // Cek apakah data sudah ada
        if (!$force) {
            $existingData = Absensi::whereMonth('tanggal', $month)
                ->whereYear('tanggal', $year)
                ->count();

            if ($existingData > 0) {
                $this->warn("Data absensi untuk {$month}/{$year} sudah tersedia ({$existingData} yang ada)");
                if (!$this->confirm('Ingin melanjutkan? Ini akan melewati rekaman yang ada.')) {
                    return 0;
                }
            }
        }

        // Ambil semua user dengan role staf yang aktif
        $users = User::where('role', 'staf')
            ->where('status_aktif', true)
            ->get();

        if ($users->isEmpty()) {
            $this->error('Tidak ditemukan staf aktif');
            return 1;
        }

        // Generate tanggal kerja (skip weekend)
        $startDate = Carbon::createFromDate($year, $month, 1);
        $endDate = $startDate->copy()->endOfMonth();
        $workDays = [];

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            // Skip weekend (Sabtu = 6, Minggu = 0)
            if (!in_array($date->dayOfWeek, [0, 6])) {
                $workDays[] = $date->copy();
            }
        }

        $this->info("Ditemukan " . count($workDays) . " hari kerja masuk {$month}/{$year}");

        $progressBar = $this->output->createProgressBar($users->count() * count($workDays));
        $progressBar->start();

        $generatedCount = 0;
        $skippedCount = 0;

        DB::beginTransaction();
        
        try {
            foreach ($users as $user) {
                foreach ($workDays as $workDay) {
                    $progressBar->advance();

                    // Cek jika data sudah ada
                    $existing = Absensi::where('user_id', $user->id)
                        ->whereDate('tanggal', $workDay->format('Y-m-d'))
                        ->first();

                    if ($existing) {
                        $skippedCount++;
                        continue;
                    }

                    // Cek apakah user sedang cuti
                    $cutiAktif = $this->checkActiveCuti($user->id, $workDay);
                    
                    if ($cutiAktif) {
                        // Buat record absensi dengan status cuti/izin/sakit
                        Absensi::create([
                            'user_id' => $user->id,
                            'tanggal' => $workDay->format('Y-m-d'),
                            'waktu_masuk' => null,
                            'waktu_keluar' => null,
                            'status' => $cutiAktif->type,
                            'keterangan' => "Dibuat secara otomatis - {$cutiAktif->type} periode"
                        ]);
                    } else {
                        // Generate data absensi secara random
                        $attendanceData = $this->generateAttendanceData();
                        
                        Absensi::create([
                            'user_id' => $user->id,
                            'tanggal' => $workDay->format('Y-m-d'),
                            'waktu_masuk' => $attendanceData['waktu_masuk'],
                            'waktu_keluar' => $attendanceData['waktu_keluar'],
                            'status' => $attendanceData['status'],
                            'keterangan' => $attendanceData['keterangan']
                        ]);
                    }

                    $generatedCount++;
                }
            }

            DB::commit();
            $progressBar->finish();

            $this->newLine(2);
            $this->info("Pembuatan data Absensi selesai!");
            $this->info("Menghasilkan: {$generatedCount} catatan");
            $this->info("Dilewatkan: {$skippedCount} Catatan yang ada");

        } catch (\Exception $e) {
            DB::rollback();
            $progressBar->finish();
            $this->newLine();
            $this->error("Error generating data: " . $e->getMessage());
            return 1;
        }

        return 0;
    }

    private function generateAttendanceData()
    {
        // 85% hadir tepat waktu, 10% terlambat, 5% alpa
        $rand = rand(1, 100);

        if ($rand <= 5) {
            // 5% Alpa
            return [
                'waktu_masuk' => null,
                'waktu_keluar' => null,
                'status' => 'alpa',
                'keterangan' => 'Tidak ada keterangan'
            ];
        } elseif ($rand <= 15) {
            // 10% Terlambat
            $waktu_masuk = $this->randomTime('08:15:00', '09:30:00');
            $waktu_keluar = $this->randomTime('17:00:00', '18:00:00');
            
            return [
                'waktu_masuk' => $waktu_masuk,
                'waktu_keluar' => $waktu_keluar,
                'status' => 'terlambat',
                'keterangan' => 'Otomatis terlambat'
            ];
        } else {
            // 85% Hadir tepat waktu
            $waktu_masuk = $this->randomTime('07:30:00', '08:00:00');
            $waktu_keluar = $this->randomTime('17:00:00', '17:30:00');
            
            return [
                'waktu_masuk' => $waktu_masuk,
                'waktu_keluar' => $waktu_keluar,
                'status' => 'hadir',
                'keterangan' => 'Hadir tepat waktu'
            ];
        }
    }

    private function randomTime($start, $end)
    {
        $startTime = Carbon::createFromFormat('H:i:s', $start);
        $endTime = Carbon::createFromFormat('H:i:s', $end);
        
        $randomTimestamp = rand($startTime->timestamp, $endTime->timestamp);
        
        return Carbon::createFromTimestamp($randomTimestamp)->format('H:i:s');
    }

    private function checkActiveCuti($userId, $tanggal)
    {
        return PengajuanCuti::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->where('tanggal_mulai', '<=', $tanggal->format('Y-m-d'))
            ->where('tanggal_selesai', '>=', $tanggal->format('Y-m-d'))
            ->first();
    }
}
