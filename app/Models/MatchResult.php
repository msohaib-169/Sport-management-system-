<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'event_id',
        'venue_id',
        'team1_score',
        'team2_score',
        'winning_team',
        'result_status',
        'team1_possession',
        'team1_shots',
        'team1_shots_on_target',
        'team1_passes',
        'team1_pass_accuracy',
        'team2_possession',
        'team2_shots',
        'team2_shots_on_target',
        'team2_passes',
        'team2_pass_accuracy',
        'match_summary',
        'notable_events',
        'spectators_count',
        'recorded_by',
        'recorded_at',
        'sent_to_ml_model',
        'ml_processed_at',
        'ml_feedback',
    ];

    protected $casts = [
        'team1_score' => 'integer',
        'team2_score' => 'integer',
        'winning_team' => 'integer',
        'team1_possession' => 'float',
        'team1_shots' => 'integer',
        'team1_shots_on_target' => 'integer',
        'team1_passes' => 'integer',
        'team1_pass_accuracy' => 'float',
        'team2_possession' => 'float',
        'team2_shots' => 'integer',
        'team2_shots_on_target' => 'integer',
        'team2_passes' => 'integer',
        'team2_pass_accuracy' => 'float',
        'spectators_count' => 'integer',
        'sent_to_ml_model' => 'boolean',
        'recorded_at' => 'datetime',
        'ml_processed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the schedule associated with this match result.
     */
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    /**
     * Get the event associated with this match result.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the venue where the match was played.
     */
    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    /**
     * Get the user who recorded the result.
     */
    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Get the winning team (team1 or team2 from the event).
     */
    public function getWinningTeamAttribute()
    {
        $winnerIndex = (int) ($this->getRawOriginal('winning_team') ?? 0);
        $event = $this->event;

        if (!$event) {
            return null;
        }

        if ($winnerIndex === 1) {
            return $event->team1;
        } elseif ($winnerIndex === 2) {
            return $event->team2;
        }
        return null;
    }

    /**
     * Scope to get results that need to be sent to ML model.
     */
    public function scopePendingMLProcessing($query)
    {
        return $query->where('sent_to_ml_model', false)
                     ->whereNotNull('team1_score')
                     ->whereNotNull('team2_score')
                     ->whereNotNull('winning_team');
    }

    /**
     * Scope to get recently completed matches.
     */
    public function scopeRecentlyCompleted($query)
    {
        return $query->whereBetween('recorded_at', [
            now()->subDays(30),
            now()
        ]);
    }

    /**
     * Determine if the result has complete performance metrics.
     */
    public function hasCompleteMetrics(): bool
    {
        return $this->team1_possession !== null &&
               $this->team1_shots !== null &&
               $this->team2_possession !== null &&
               $this->team2_shots !== null;
    }

    /**
     * Format result data for ML training dataset.
     */
    public function toMLTrainingFormat(): array
    {
        $event = $this->event->load('team1', 'team2');
        $feedback = json_decode($this->ml_feedback ?? '{}', true);
        $modelInputs = is_array($feedback) ? ($feedback['model_inputs'] ?? []) : [];

        $team1Input = $modelInputs['team1'] ?? [];
        $team2Input = $modelInputs['team2'] ?? [];

        $team1Data = [
            'team_name' => $event->team1?->name ?? 'Team 1',
            'win_rate' => (float) ($team1Input['win_rate'] ?? 0.5),
            'recent_performance' => (float) ($team1Input['recent_performance'] ?? 0.5),
            'avg_player_strength' => (float) ($team1Input['avg_player_strength'] ?? 0.5),
            'consistency_score' => (float) ($team1Input['consistency_score'] ?? 0.5),
        ];

        $team2Data = [
            'team_name' => $event->team2?->name ?? 'Team 2',
            'win_rate' => (float) ($team2Input['win_rate'] ?? 0.5),
            'recent_performance' => (float) ($team2Input['recent_performance'] ?? 0.5),
            'avg_player_strength' => (float) ($team2Input['avg_player_strength'] ?? 0.5),
            'consistency_score' => (float) ($team2Input['consistency_score'] ?? 0.5),
        ];

        return [
            'match_id' => $this->id,
            'schedule_id' => $this->schedule_id,
            'event_id' => $this->event_id,
            'venue_id' => $this->venue_id,
            'team1_id' => $event->team1_id ?? null,
            'team2_id' => $event->team2_id ?? null,
            'sport_id' => $event->sport_id ?? null,
            'team1_data' => $team1Data,
            'team2_data' => $team2Data,
            'winner' => $this->winning_team,
            'winner_id' => $this->winning_team,
            'result_status' => $this->result_status ?? 'won',
            'spectators' => $this->spectators_count ?? 0,
            'recorded_at' => $this->recorded_at,
        ];
    }
}
