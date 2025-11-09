<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Minute;

class MinuteSeeder extends Seeder
{
    public function run(): void
    {
        Minute::create([
            'meeting_id' => 1,
            'ringkasan' => 'Rapat membahas evaluasi kinerja dan tindak lanjut minggu depan.',
            'file_path' => 'minutes/notulen_rapat1.pdf',
            'uploaded_by' => 1,
            'uploaded_at' => now(),
        ]);
    }
}
