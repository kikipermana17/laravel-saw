<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Kinerja;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateKinerjaCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:kinerja {--month=} {--year=} {--evaluator=} {--force}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hasilkan data evaluasi kinerja untuk semua staf aktif untuk bulan tertentu (dieksekusi pada tanggal 30)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $month = $this->option('month') ?: now()->month;
        $year = $this->option('year') ?: now()->year;
        $evaluatorId = $this->option('evaluator');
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

        $this->info("Menghasilkan evaluasi kinerja untuk {$month}/{$year}");

        // Tentukan evaluator (admin atau manager)
        $evaluator = null;
        if ($evaluatorId) {
            $evaluator = User::where('id', $evaluatorId)
                ->whereIn('role', 'manager')
                ->first();
            
            if (!$evaluator) {
                $this->error('Evaluator tidak ditemukan atau tidak memiliki akses (harus admin atau manajer)');
                return 1;
            }
        } else {
            // Ambil admin pertama sebagai default evaluator
            $evaluator = User::where('role', 'manager')->first();
            if (!$evaluator) {
                $evaluator = User::where('role', 'admin')->first();
            }
            
            if (!$evaluator) {
                $this->error('Tidak ada admin atau manajer yang ditemukan sebagai evaluator');
                return 1;
            }
        }

        $this->info("Evaluator: {$evaluator->name} ({$evaluator->role})");

        // Tanggal evaluasi selalu tanggal 30 di akhir bulan
        $tanggalEvaluasi = Carbon::createFromDate($year, $month, 30);
        
        // Jika bulan Februari, sesuaikan tanggal
        if ($month == 2) {
            $tanggalEvaluasi = Carbon::createFromDate($year, $month, 1)->endOfMonth();
        }

        // Cek apakah data sudah ada
        if (!$force) {
            $existingData = Kinerja::whereDate('tanggal_evaluasi', $tanggalEvaluasi->format('Y-m-d'))
                ->count();

            if ($existingData > 0) {
                $this->warn("Kinerja data untuk {$tanggalEvaluasi->format('d/m/Y')} sudah tersedia ({$existingData} catatan)");
                if (!$this->confirm('Ingin melanjutkan? Data yang ada akan dilewati.')) {
                    return 0;
                }
            }
        }

        // Ambil semua user dengan role staf yang aktif
        $users = User::where('role', 'staf')
            ->where('status_aktif', true)
            ->get();

        if ($users->isEmpty()) {
            $this->error('Staf aktif tidak ditemukan');
            return 1;
        }

        $this->info("Menemukan {$users->count()} anggota staf yang aktif");

        $progressBar = $this->output->createProgressBar($users->count());
        $progressBar->start();

        $generatedCount = 0;
        $skippedCount = 0;

        DB::beginTransaction();
        
        try {
            foreach ($users as $user) {
                $progressBar->advance();

                // Cek jika data sudah ada
                $existing = Kinerja::where('user_id', $user->id)
                    ->whereDate('tanggal_evaluasi', $tanggalEvaluasi->format('Y-m-d'))
                    ->first();

                if ($existing) {
                    $skippedCount++;
                    continue;
                }

                // Generate random performance data
                $kinerjaData = $this->generateKinerjaData();
                
                Kinerja::create([
                    'user_id' => $user->id,
                    'evaluator_id' => $evaluator->id,
                    'nilai_kinerja' => $kinerjaData['nilai_kinerja'],
                    'nilai_kerjasama' => $kinerjaData['nilai_kerjasama'],
                    'keterangan' => $kinerjaData['keterangan'],
                    'tanggal_evaluasi' => $tanggalEvaluasi->format('Y-m-d')
                ]);

                $generatedCount++;
            }

            DB::commit();
            $progressBar->finish();

            $this->newLine(2);
            $this->info("Pembuatan evaluasi Kinerja telah selesai!");
            $this->info("Tanggal Evaluasi: {$tanggalEvaluasi->format('d/m/Y')}");
            $this->info("Evaluator: {$evaluator->name}");
            $this->info("Generate: {$generatedCount} catatan");
            $this->info("Dilewati: {$skippedCount} catatan sudah ada");

            // Tampilkan summary statistik
            $this->displaySummary($tanggalEvaluasi);

        } catch (\Exception $e) {
            DB::rollback();
            $progressBar->finish();
            $this->newLine();
            $this->error("Error generating data: " . $e->getMessage());
            return 1;
        }

        return 0;
    }

    private function generateKinerjaData()
    {
        // Generate nilai dengan distribusi yang realistis
        // 60% good performance (80-95), 30% average (65-79), 10% poor (50-64)
        $performanceRand = rand(1, 100);
        $teamworkRand = rand(1, 100);

        // Nilai Kinerja
        if ($performanceRand <= 10) {
            $nilaiKinerja = rand(50, 64); // Poor
        } elseif ($performanceRand <= 40) {
            $nilaiKinerja = rand(65, 79); // Average
        } else {
            $nilaiKinerja = rand(80, 95); // Good
        }

        // Nilai Kerjasama (biasanya lebih tinggi dari kinerja)
        if ($teamworkRand <= 5) {
            $nilaiKerjasama = rand(55, 69); // Poor
        } elseif ($teamworkRand <= 25) {
            $nilaiKerjasama = rand(70, 84); // Average
        } else {
            $nilaiKerjasama = rand(85, 98); // Good
        }

        // Generate keterangan berdasarkan nilai
        $avgScore = ($nilaiKinerja + $nilaiKerjasama) / 2;
        
        $keterangan = $this->generateKeterangan($avgScore, $nilaiKinerja, $nilaiKerjasama);

        return [
            'nilai_kinerja' => $nilaiKinerja,
            'nilai_kerjasama' => $nilaiKerjasama,
            'keterangan' => $keterangan
        ];
    }

    private function generateKeterangan($avgScore, $nilaiKinerja, $nilaiKerjasama)
    {
        $komentarPositif = [
            "Menunjukkan dedikasi tinggi dalam menyelesaikan tugas.",
            "Konsisten dalam mencapai target yang ditetapkan.",
            "Memiliki inisiatif baik dalam menyelesaikan masalah.",
            "Menunjukkan profesionalisme dalam bekerja.",
            "Dapat diandalkan dalam menyelesaikan pekerjaan tepat waktu."
        ];

        $komentarKerjasama = [
            "Aktif berpartisipasi dalam kerja tim.",
            "Mampu berkomunikasi dengan baik dengan rekan kerja.",
            "Membantu rekan kerja ketika diperlukan.",
            "Menunjukkan sikap kooperatif dalam tim.",
            "Berkontribusi positif dalam diskusi tim."
        ];

        $komentarPerbaikan = [
            "Perlu meningkatkan konsistensi dalam menyelesaikan tugas.",
            "Diharapkan lebih proaktif dalam mengambil inisiatif.",
            "Perlu memperbaiki komunikasi dengan tim.",
            "Sebaiknya lebih fokus pada detail pekerjaan.",
            "Perlu meningkatkan manajemen waktu."
        ];

        $keterangan = [];

        // Komentar berdasarkan nilai kinerja
        if ($nilaiKinerja >= 80) {
            $keterangan[] = $komentarPositif[array_rand($komentarPositif)];
        } else {
            $keterangan[] = $komentarPerbaikan[array_rand($komentarPerbaikan)];
        }

        // Komentar berdasarkan nilai kerjasama
        if ($nilaiKerjasama >= 85) {
            $keterangan[] = $komentarKerjasama[array_rand($komentarKerjasama)];
        } elseif ($nilaiKerjasama < 70) {
            $keterangan[] = "Perlu meningkatkan kolaborasi dengan tim.";
        }

        // Komentar keseluruhan
        if ($avgScore >= 85) {
            $keterangan[] = "Secara keseluruhan menunjukkan performa yang sangat baik.";
        } elseif ($avgScore >= 75) {
            $keterangan[] = "Performa cukup baik dengan beberapa area yang perlu ditingkatkan.";
        } else {
            $keterangan[] = "Perlu perbaikan signifikan pada beberapa aspek kerja.";
        }

        return implode(' ', $keterangan);
    }

    private function displaySummary($tanggalEvaluasi)
    {
        $this->newLine();
        $this->info("=== PERFORMANCE SUMMARY ===");
        
        $evaluations = Kinerja::whereDate('tanggal_evaluasi', $tanggalEvaluasi->format('Y-m-d'))
            ->selectRaw('AVG(nilai_kinerja) as avg_kinerja, AVG(nilai_kerjasama) as avg_kerjasama, COUNT(*) as total')
            ->first();

        if ($evaluations && $evaluations->total > 0) {
            $this->info("Total Evaluasi: {$evaluations->total}");
            $this->info("Skor Kinerja Rata-rata: " . number_format($evaluations->avg_kinerja, 1));
            $this->info("Skor Kerjasama Rata-rata: " . number_format($evaluations->avg_kerjasama, 1));
            $this->info("Skor Keseluruhan Rata-rata: " . number_format(($evaluations->avg_kinerja + $evaluations->avg_kerjasama) / 2, 1));
        }
    }
}
