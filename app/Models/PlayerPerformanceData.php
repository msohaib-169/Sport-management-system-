<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayerPerformanceData extends Model
{
    use HasFactory;

    protected $table = 'player_performance_data';

    protected $fillable = [
        'event_id',
        'student_id',
        'player_id',
        'name',
        'team_number',
        'recent_form_score',
        'career_rating',
        'fitness_score',
        'consistency_score',
    ];

    protected $casts = [
        'player_id' => 'integer',
        'team_number' => 'integer',
        'recent_form_score' => 'float',
        'career_rating' => 'float',
        'fitness_score' => 'float',
        'consistency_score' => 'float',
    ];

    /**
     * Get the event associated with this player performance data.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the student associated with this player performance data.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the match data collection for this event.
     */
    public function matchData()
    {
        return $this->belongsTo(MatchDataCollection::class, 'event_id', 'event_id');
    }
}
