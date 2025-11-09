<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MeetingReport;

class MeetingReportSeeder extends Seeder
{
    public function run(): void
    {
        MeetingReport::create([
            'meeting_id' => 1,
            'file_path' => 'reports/laporan_rapat1.pdf',
            'generated_by' => 1,
            'generated_at' => now(),
        ]);
    }
}
