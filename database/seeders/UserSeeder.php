<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();

        // Admin default
        User::firstOrCreate([
            'nip' => '198700112022011001',
            'nama' => 'Admin Utama',
            'jabatan' => 'Administrator Sistem',
            'role_id' => $adminRole?->id,
            'password' => Hash::make('admin123'),
        ]);

        $userRole = Role::where('name', 'user')->first();

        // Contoh user biasa
        User::firstOrCreate([
            'nip' => '200102062025061010',
            'nama' => 'Riza Dianil Iman',
            'jabatan' => 'Penata Kelola Sistem dan TI',
            'role_id' => $userRole?->id,
            'password' => Hash::make('password123'),
        ]);

        User::firstOrCreate([
            'nip' => '199902062012345678',
            'nama' => 'Ahmad Iqbal',
            'jabatan' => 'Dokumentalis Hukum',
            'role_id' => $userRole?->id,
            'password' => Hash::make('password123'),
        ]);

    }
}
