<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sport;

class SportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sports = [
            ['name' => 'Football', 'type' => 'team', 'description' => 'Association football, commonly known as football or soccer', 'max_players' => 11, 'min_players' => 7],
            ['name' => 'Basketball', 'type' => 'team', 'description' => 'A team sport in which two teams of five players compete', 'max_players' => 5, 'min_players' => 5],
            ['name' => 'Cricket', 'type' => 'team', 'description' => 'A bat-and-ball game played between two teams of eleven players', 'max_players' => 11, 'min_players' => 11],
            ['name' => 'Tennis', 'type' => 'individual', 'description' => 'A racket sport that can be played individually or between two teams', 'max_players' => 1, 'min_players' => 1],
            ['name' => 'Volleyball', 'type' => 'team', 'description' => 'A team sport in which two teams of six players are separated by a net', 'max_players' => 6, 'min_players' => 6],
            ['name' => 'Badminton', 'type' => 'individual', 'description' => 'A racquet sport played using racquets to hit a shuttlecock across a net', 'max_players' => 1, 'min_players' => 1],
            ['name' => 'Table Tennis', 'type' => 'individual', 'description' => 'A sport in which two or four players hit a lightweight ball back and forth across a table', 'max_players' => 1, 'min_players' => 1],
            ['name' => 'Running (100m)', 'type' => 'individual', 'description' => 'Sprint race over 100 meters', 'max_players' => 1, 'min_players' => 1],
            ['name' => 'Running (200m)', 'type' => 'individual', 'description' => 'Sprint race over 200 meters', 'max_players' => 1, 'min_players' => 1],
            ['name' => 'Running (400m)', 'type' => 'individual', 'description' => 'Sprint race over 400 meters', 'max_players' => 1, 'min_players' => 1],
            ['name' => 'Javelin Throw', 'type' => 'individual', 'description' => 'Throwing a javelin spear for distance', 'max_players' => 1, 'min_players' => 1],
            ['name' => 'Discus Throw', 'type' => 'individual', 'description' => 'Throwing a heavy disk for distance', 'max_players' => 1, 'min_players' => 1],
            ['name' => 'Shot Put', 'type' => 'individual', 'description' => 'Throwing a heavy ball (shot) for distance', 'max_players' => 1, 'min_players' => 1],
        ];

        foreach ($sports as $sport) {
            Sport::create($sport);
        }
    }
}