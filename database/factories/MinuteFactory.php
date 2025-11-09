<?php

namespace Database\Factories;

use App\Models\Meeting;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Minute>
 */
class MinuteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'meeting_id' => Meeting::factory(),
            'ringkasan' => $this->faker->paragraph(),
            'file_path' => 'storage/minutes/' . $this->faker->uuid() . '.docx',
            'uploaded_by' => User::factory(),
            'uploaded_at' => now(),
        ];
    }
}
