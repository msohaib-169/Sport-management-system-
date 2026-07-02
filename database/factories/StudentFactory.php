<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => bcrypt('password'),
            'registration_number' => $this->faker->unique()->numerify('REG-####'),
            'gender' => $this->faker->randomElement(['male', 'female', 'other']),
            'profile_photo' => null,
            'department_id' => \App\Models\Department::factory(),
        ];
    }
}
