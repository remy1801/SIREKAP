<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        $roles = ['admin', 'pegawai'];

        return [
            'nip' => $this->faker->unique()->numerify('1978#######'),
            'nama' => $this->faker->name(),
            'jabatan' => $this->faker->jobTitle(),
            'role' => $this->faker->randomElement($roles),
            'password' => Hash::make('password'), // default password
        ];
    }
}
