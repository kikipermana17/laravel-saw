<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Absensi;
use App\Models\Kinerja;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating demo users...');

        // Create Staff members
        $staffData = [
            [
                'name' => 'Asep Saputra',
                'email' => 'asep@app.com',
                'nip' => 'STF001',
                'jabatan' => 'Software Developer',
                'departemen' => 'IT'
            ],
            [
                'name' => 'Rakah Lestari',
                'email' => 'rakah@app.com',
                'nip' => 'STF002',
                'jabatan' => 'UI/UX Designer',
                'departemen' => 'IT'
            ],
            [
                'name' => 'Robi Wijaya',
                'email' => 'robi@app.com',
                'nip' => 'STF003',
                'jabatan' => 'Marketing Specialist',
                'departemen' => 'Marketing'
            ],
            [
                'name' => 'Agung Kurniawan',
                'email' => 'agung@app.com',
                'nip' => 'STF004',
                'jabatan' => 'Accountant',
                'departemen' => 'Finance'
            ],
            [
                'name' => 'Christiana',
                'email' => 'christiana@app.com',
                'nip' => 'STF005',
                'jabatan' => 'Sales Representative',
                'departemen' => 'Sales'
            ],
            [
                'name' => 'Diana Amelia',
                'email' => 'diana@app.com',
                'nip' => 'STF006',
                'jabatan' => 'HR Specialist',
                'departemen' => 'Human Resources'
            ],
        ];

        $staffUsers = [];
        foreach ($staffData as $data) {
            $staff = User::firstOrCreate([
                'email' => $data['email']
            ], [
                'name' => $data['name'],
                'password' => Hash::make('password'),
                'role' => 'staf',
                'nip' => $data['nip'],
                'jabatan' => $data['jabatan'],
                'departemen' => $data['departemen'],
                'status_aktif' => true
            ]);
            $staffUsers[] = $staff;
        }

        $this->command->info('Users demo berhasil dibuat!');

        // Generate sample absensi data for last 3 months
        $this->command->info('Generating sample attendance data...');
        $this->generateSampleAbsensi($staffUsers);

        $this->command->info('Penyamaan data demo selesai!');
        $this->displayLoginInfo();
    }

    private function generateSampleAbsensi($staffUsers)
    {
        $months = [
            Carbon::now()->subMonths(2),
            Carbon::now()->subMonths(1),
            Carbon::now()
        ];

        foreach ($months as $month) {
            $startDate = $month->copy()->startOfMonth();
            $endDate = $month->copy()->endOfMonth();

            // Generate work days (skip weekends)
            $workDays = [];
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                if (!in_array($date->dayOfWeek, [0, 6])) { // Skip Sunday & Saturday
                    $workDays[] = $date->copy();
                }
            }

            foreach ($staffUsers as $user) {
                foreach ($workDays as $workDay) {
                    // Skip if already exists
                    if (Absensi::where('user_id', $user->id)
                        ->whereDate('tanggal', $workDay->format('Y-m-d'))
                        ->exists()) {
                        continue;
                    }

                    $attendanceData = $this->generateRealisticAttendance();
                    
                    Absensi::create([
                        'user_id' => $user->id,
                        'tanggal' => $workDay->format('Y-m-d'),
                        'waktu_masuk' => $attendanceData['waktu_masuk'],
                        'waktu_keluar' => $attendanceData['waktu_keluar'],
                        'status' => $attendanceData['status'],
                        'keterangan' => $attendanceData['keterangan']
                    ]);
                }
            }
        }
    }

    private function generateSampleKinerja($staffUsers, $evaluators)
    {
        $months = [
            Carbon::now()->subMonths(2),
            Carbon::now()->subMonths(1)
        ];

        foreach ($months as $month) {
            $evaluationDate = $month->copy()->endOfMonth()->day(30);
            
            // If February, adjust to last day of month
            if ($month->month == 2) {
                $evaluationDate = $month->copy()->endOfMonth();
            }

            foreach ($staffUsers as $user) {
                // Skip if already exists
                if (Kinerja::where('user_id', $user->id)
                    ->whereDate('tanggal_evaluasi', $evaluationDate->format('Y-m-d'))
                    ->exists()) {
                    continue;
                }

                $evaluator = $evaluators[array_rand($evaluators)];
                $performanceData = $this->generateRealisticPerformance();

                Kinerja::create([
                    'user_id' => $user->id,
                    'evaluator_id' => $evaluator->id,
                    'nilai_kinerja' => $performanceData['nilai_kinerja'],
                    'nilai_kerjasama' => $performanceData['nilai_kerjasama'],
                    'keterangan' => $performanceData['keterangan'],
                    'tanggal_evaluasi' => $evaluationDate->format('Y-m-d')
                ]);
            }
        }
    }

    private function generateRealisticAttendance()
    {
        $scenarios = [
            'perfect' => 75, // 75% perfect attendance
            'late' => 15,    // 15% late
            'absent' => 10   // 10% absent
        ];

        $rand = rand(1, 100);
        $cumulative = 0;

        foreach ($scenarios as $type => $percentage) {
            $cumulative += $percentage;
            if ($rand <= $cumulative) {
                return $this->getAttendanceByType($type);
            }
        }

        return $this->getAttendanceByType('perfect');
    }

    private function getAttendanceByType($type)
    {
        switch ($type) {
            case 'perfect':
                return [
                    'waktu_masuk' => $this->randomTime('07:30:00', '08:00:00'),
                    'waktu_keluar' => $this->randomTime('17:00:00', '17:30:00'),
                    'status' => 'hadir',
                    'keterangan' => 'Demo data - on time'
                ];
            
            case 'late':
                return [
                    'waktu_masuk' => $this->randomTime('08:15:00', '09:30:00'),
                    'waktu_keluar' => $this->randomTime('17:00:00', '18:00:00'),
                    'status' => 'terlambat',
                    'keterangan' => 'Demo data - late arrival'
                ];
            
            case 'absent':
                return [
                    'waktu_masuk' => null,
                    'waktu_keluar' => null,
                    'status' => 'alpa',
                    'keterangan' => 'Demo data - absent'
                ];
            
            default:
                return $this->getAttendanceByType('perfect');
        }
    }

    private function generateRealisticPerformance()
    {
        $performanceLevel = $this->getPerformanceLevel();
        
        switch ($performanceLevel) {
            case 'excellent':
                return [
                    'nilai_kinerja' => rand(85, 95),
                    'nilai_kerjasama' => rand(88, 98),
                    'keterangan' => 'Demo data - Excellent performance. Consistently exceeds expectations and demonstrates strong leadership qualities. Actively contributes to team success.'
                ];
            
            case 'good':
                return [
                    'nilai_kinerja' => rand(75, 84),
                    'nilai_kerjasama' => rand(78, 87),
                    'keterangan' => 'Demo data - Good performance. Meets expectations regularly and shows good collaboration skills. Room for minor improvements.'
                ];
            
            case 'average':
                return [
                    'nilai_kinerja' => rand(65, 74),
                    'nilai_kerjasama' => rand(68, 77),
                    'keterangan' => 'Demo data - Average performance. Meets basic requirements but needs improvement in consistency and proactive approach.'
                ];
            
            case 'poor':
                return [
                    'nilai_kinerja' => rand(50, 64),
                    'nilai_kerjasama' => rand(55, 67),
                    'keterangan' => 'Demo data - Below expectations. Requires significant improvement in work quality and team collaboration. Additional training recommended.'
                ];
        }
    }

    private function getPerformanceLevel()
    {
        $rand = rand(1, 100);
        
        if ($rand <= 5) return 'poor';        // 5%
        if ($rand <= 25) return 'average';    // 20%
        if ($rand <= 70) return 'good';       // 45%
        return 'excellent';                   // 30%
    }

    private function randomTime($start, $end)
    {
        $startTime = Carbon::createFromFormat('H:i:s', $start);
        $endTime = Carbon::createFromFormat('H:i:s', $end);
        
        $randomTimestamp = rand($startTime->timestamp, $endTime->timestamp);
        
        return Carbon::createFromTimestamp($randomTimestamp)->format('H:i:s');
    }

    private function displayLoginInfo()
    {
        $this->command->newLine();
        $this->command->info('=== LOGIN INFORMATION ===');
        $this->command->info('Admin Account:');
        $this->command->info('  Email: admin@app.com');
        $this->command->info('  Password: password');
        $this->command->newLine();
        $this->command->info('Manager Account:');
        $this->command->info('  Email: manager@app.com');
        $this->command->info('  Password: password');
        $this->command->newLine();
        $this->command->info('Staff Accounts:');
        $this->command->info('  Email: john@app.com, jane@app.com, etc.');
        $this->command->info('  Password: password (same for all demo accounts)');
        $this->command->newLine();
    }
}
