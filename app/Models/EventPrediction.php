<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventPrediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'team1_win_probability',
        'team2_win_probability',
        'predicted_winner',
        'confidence_score',
        'model_version',
        'notes',
    ];

    protected $casts = [
        'team1_win_probability' => 'float',
        'team2_win_probability' => 'float',
        'confidence_score' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the event associated with this prediction.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
