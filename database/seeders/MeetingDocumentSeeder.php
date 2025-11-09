<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MeetingDocument;

class MeetingDocumentSeeder extends Seeder
{
    public function run(): void
    {
        MeetingDocument::create([
            'meeting_id' => 1,
            'file_path' => 'documents/materi_rapat1.pdf',
            'file_type' => 'pdf',
            'uploaded_by' => 1,
            'uploaded_at' => now(),
        ]);
    }
}
