<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sport>
 */
class SportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Football', 'Basketball', 'Cricket', 'Tennis', 'Volleyball', 'Badminton']),
            'description' => $this->faker->paragraph(),
            'rules' => $this->faker->text(500),
            'equipment_needed' => $this->faker->sentence(),
            'max_players' => $this->faker->numberBetween(5, 15),
            'min_players' => $this->faker->numberBetween(2, 5),
        ];
    }
}
