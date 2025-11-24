<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            MeetingSeeder::class,
            AudienceSeeder::class,
            AttendanceSeeder::class,
            MeetingInvitationFileSeeder::class,
            AttendanceLinkSeeder::class,
            MinuteSeeder::class,
            MeetingDocumentSeeder::class,
            MeetingReportSeeder::class,
        ]);
    }
}
