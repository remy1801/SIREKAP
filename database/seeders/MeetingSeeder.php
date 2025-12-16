<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Meeting;
use App\Models\User;

class MeetingSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil admin berdasarkan role
        $admin = User::whereHas('role', function ($q) {
            $q->where('name', 'admin');
        })->first();

        if (!$admin) {
            throw new \Exception('Admin user tidak ditemukan. Jalankan RoleSeeder & UserSeeder terlebih dahulu.');
        }

        Meeting::create([
            'nomor_surat' => '001/SIREKAP/PTA/2025',
            'judul' => 'Rapat Evaluasi Kinerja Bulanan',
            'sifat' => 'Penting',
            'lampiran' => 'lampiran_rapat1.pdf',
            'tempat' => 'Ruang Rapat Utama',
            'tanggal' => '2025-11-10',
            'waktu_mulai' => '09:00:00',
            'created_by' => $admin->id,
        ]);

        Meeting::create([
            'nomor_surat' => '002/SIREKAP/PTA/2025',
            'judul' => 'Koordinasi Pengembangan Aplikasi',
            'sifat' => 'Biasa',
            'lampiran' => null,
            'tempat' => 'Zoom Meeting',
            'tanggal' => '2025-11-12',
            'waktu_mulai' => '13:30:00',
            'created_by' => $admin->id,
        ]);
    }
}
