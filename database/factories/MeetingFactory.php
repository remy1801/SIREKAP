<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Meeting>
 */
class MeetingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nomor_surat' => 'ND-' . $this->faker->unique()->numerify('###/PTA/' . date('Y')),
            'judul' => $this->faker->sentence(4),
            'sifat' => $this->faker->randomElement(['Biasa', 'Penting', 'Segera']),
            'lampiran' => $this->faker->randomDigitNotNull() . ' berkas',
            'tempat' => $this->faker->randomElement(['Ruang Rapat Utama', 'Aula', 'Zoom Meeting']),
            'tanggal' => $this->faker->dateTimeBetween('-1 month', '+1 month'),
            'waktu_mulai' => $this->faker->time(),
            'created_by' => User::factory(),
        ];
    }
}
