<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MeetingInvitationFile;

class MeetingInvitationFileSeeder extends Seeder
{
    public function run(): void
    {
        MeetingInvitationFile::create([
            'meeting_id' => 1,
            'file_path' => 'invitations/undangan_rapat1.pdf',
            'generated_by' => 1,
            'generated_at' => now(),
        ]);
    }
}
