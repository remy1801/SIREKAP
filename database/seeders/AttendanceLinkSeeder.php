<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AttendanceLink;
use Illuminate\Support\Str;

class AttendanceLinkSeeder extends Seeder
{
    public function run(): void
    {
        AttendanceLink::create([
            'meeting_id' => 1,
            'token' => Str::random(64),
            'expired_at' => now()->addDays(3),
            'is_active' => true,
        ]);
    }
}
