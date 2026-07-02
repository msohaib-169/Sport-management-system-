<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchDataCollection extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'team1_name',
        'team2_name',
        'winner_id',
        'event_date',
        'sport',
        'team1_win_rate',
        'team1_recent_performance',
        'team1_avg_player_strength',
        'team1_consistency_score',
        'team2_win_rate',
        'team2_recent_performance',
        'team2_avg_player_strength',
        'team2_consistency_score',
    ];

    protected $casts = [
        'event_date' => 'date',
        'team1_win_rate' => 'float',
        'team1_recent_performance' => 'float',
        'team1_avg_player_strength' => 'float',
        'team1_consistency_score' => 'float',
        'team2_win_rate' => 'float',
        'team2_recent_performance' => 'float',
        'team2_avg_player_strength' => 'float',
        'team2_consistency_score' => 'float',
    ];

    /**
     * Get the event associated with this match data collection.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the player performance data for this match.
     */
    public function playerPerformance()
    {
        return $this->hasMany(PlayerPerformanceData::class, 'event_id', 'event_id');
    }
}
