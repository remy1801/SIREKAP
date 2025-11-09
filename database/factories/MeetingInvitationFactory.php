<?php

namespace Database\Factories;

use App\Models\Meeting;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MeetingInvitationFile>
 */
class MeetingInvitationFileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'meeting_id' => Meeting::factory(),
            'file_path' => 'storage/invitations/' . $this->faker->uuid() . '.pdf',
            'generated_by' => User::factory(),
            'generated_at' => now(),
        ];
    }
}
