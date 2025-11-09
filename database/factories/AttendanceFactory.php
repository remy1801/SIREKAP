<?php

namespace Database\Factories;

use App\Models\Meeting;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'meeting_id' => Meeting::factory(),
            'user_id' => User::factory(),
            'waktu_hadir' => $this->faker->optional()->dateTimeBetween('-1 hour', '+1 hour'),
            'status' => $this->faker->randomElement(['hadir', 'izin', 'tanpa keterangan']),
            'keterangan' => $this->faker->optional()->sentence(),
        ];
    }
}
