<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Audience;

class AudienceSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'Ketua PTA Pekanbaru',
            'Waka PTA Pekanbaru',
            'Sekretaris',
            'Panitera',
            'Hakim Tinggi',
            'Pejabat Struktural dan Fungsional',
            'Pelaksana dan PPPK',
            'Bagian Kesekretariatan',
            'Bagian Kepaniteraan',
            'Tim Umum dan Keuangan',
            'Tim Kepegawaian dan TI',
            'Tim Ajudan',
            'Tim IT',
        ];

        foreach ($defaults as $d) {
            Audience::firstOrCreate(['name' => $d]);
        }
    }
}
