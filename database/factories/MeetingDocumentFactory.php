<?php

namespace Database\Factories;

use App\Models\Meeting;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MeetingDocument>
 */
class MeetingDocumentFactory extends Factory
{
    public function definition(): array
    {
        $fileTypes = ['pdf', 'jpg', 'png', 'docx'];

        return [
            'meeting_id' => Meeting::factory(),
            'file_path' => 'storage/documents/' . $this->faker->uuid() . '.' . $this->faker->randomElement($fileTypes),
            'file_type' => $this->faker->randomElement($fileTypes),
            'uploaded_by' => User::factory(),
            'uploaded_at' => now(),
        ];
    }
}
