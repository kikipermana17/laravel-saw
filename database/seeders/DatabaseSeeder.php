<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat admin default
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@app.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status_aktif' => true,
            'nip' => 'ADM001',
            'jabatan' => 'Administrator',
            'departemen' => 'IT',
        ]);

        // Buat manager default
        User::create([
            'name' => 'Manager HRD',
            'email' => 'manager@app.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'status_aktif' => true,
            'nip' => 'MGR001',
            'jabatan' => 'Manager',
            'departemen' => 'HRD',
        ]);
    }
}
