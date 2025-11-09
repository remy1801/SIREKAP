<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        Attendance::create([
            'meeting_id' => 1,
            'user_id' => 2,
            'waktu_hadir' => now(),
            'status' => 'hadir',
            'keterangan' => 'Hadir tepat waktu',
        ]);

        Attendance::create([
            'meeting_id' => 1,
            'user_id' => 3,
            'waktu_hadir' => now(),
            'status' => 'izin',
            'keterangan' => 'Izin dinas luar',
        ]);
    }
}
