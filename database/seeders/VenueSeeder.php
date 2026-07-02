<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Venue;

class VenueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $venues = [
            [
                'name' => 'University Main Stadium',
                'location' => 'Main Gate Entrance',
                'is_active' => true
            ],
            [
                'name' => 'Indoor Sports Complex',
                'location' => 'Main Gate Entrance',
                'is_active' => true
            ],
            [
                'name' => 'Tennis Courts',
                'location' => 'D Block Ground Floor',
                'is_active' => true
            ],
            [
                'name' => 'Basketball Court',
                'location' => 'A Bloc Ground Floor',
                'is_active' => true
            ]
        ];

        foreach ($venues as $venue) {
            Venue::create($venue);
        }
    }
}
