<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sport_id' => \App\Models\Sport::factory(),
            'venue_id' => \App\Models\Venue::factory(),
            'admin_id' => \App\Models\Admin::factory(),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'start_date' => $this->faker->dateTimeBetween('+1 week', '+2 weeks'),
            'end_date' => $this->faker->dateTimeBetween('+2 weeks', '+3 weeks'),
            'registration_deadline' => $this->faker->dateTimeBetween('now', '+1 week'),
            'status' => 'upcoming',
            'max_participants' => $this->faker->numberBetween(10, 100),
        ];
    }
}
