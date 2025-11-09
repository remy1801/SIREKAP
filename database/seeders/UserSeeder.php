<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin default
        User::create([
            'nip' => '198700112022011001',
            'nama' => 'Admin Utama',
            'jabatan' => 'Administrator Sistem',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // Contoh user biasa
        User::create([
            'nip' => '200102062025061010',
            'nama' => 'Riza Dianil Iman',
            'jabatan' => 'Penata Kelola Sistem dan TI',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'nip' => '199000112022011003',
            'nama' => 'Ahmad Iqbal',
            'jabatan' => 'Dokumentalis Hukum',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);
    }
}
