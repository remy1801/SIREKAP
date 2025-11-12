<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        $role = Role::inRandomOrder()->first();

        return [
            'nip' => $this->faker->unique()->numerify('1978#######'),
            'nama' => $this->faker->name(),
            'jabatan' => $this->faker->jobTitle(),
            'role_id' => $role ? $role->id : null,
            'password' => Hash::make('password'), // default password
        ];
    }
}
