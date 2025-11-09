<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Meeting;

class MeetingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Meeting::create([
            'nomor_surat' => '001/SIREKAP/PTA/2025',
            'judul' => 'Rapat Evaluasi Kinerja Bulanan',
            'sifat' => 'Penting',
            'lampiran' => 'lampiran_rapat1.pdf',
            'tempat' => 'Ruang Rapat Utama',
            'tanggal' => '2025-11-10',
            'waktu_mulai' => '09:00:00',
            'created_by' => 1, // admin
        ]);

        Meeting::create([
            'nomor_surat' => '002/SIREKAP/PTA/2025',
            'judul' => 'Koordinasi Pengembangan Aplikasi',
            'sifat' => 'Biasa',
            'lampiran' => null,
            'tempat' => 'Zoom Meeting',
            'tanggal' => '2025-11-12',
            'waktu_mulai' => '13:30:00',
            'created_by' => 1,
        ]);
    }
}
