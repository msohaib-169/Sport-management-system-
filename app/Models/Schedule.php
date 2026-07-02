<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'venue_id',
        'scheduled_date',
        'scheduled_time',
        'duration_minutes',
        'confidence_score',
        'status',
        'notes',
    ];

    protected static function booted()
    {
        static::retrieved(function (Schedule $schedule) {
            $schedule->syncCompletionStatus();
        });
    }

    /**
     * Sync schedule status if the scheduled match has passed.
     */
    public function syncCompletionStatus()
    {
        if (!in_array($this->status, ['pending', 'confirmed'], true)) {
            return;
        }

        if (!$this->scheduled_date || empty($this->scheduled_time)) {
            return;
        }

        try {
            $scheduledDate = Carbon::parse($this->scheduled_date);
            $scheduledTime = $this->scheduled_time ?? '00:00:00';
            $scheduledStart = Carbon::parse($scheduledDate->format('Y-m-d') . ' ' . $scheduledTime);
            $scheduledEnd = $scheduledStart->addMinutes($this->duration_minutes ?? 60);

            if ($scheduledEnd->isPast()) {
                $this->update(['status' => 'completed']);

                if ($this->event && $this->event->status !== 'completed') {
                    $this->event->update(['status' => 'completed']);
                }
            }
        } catch (\Exception $e) {
            // Ignore invalid dates/times and preserve current schedule status.
        }
    }

    protected $casts = [
        'scheduled_date' => 'date',
        'duration_minutes' => 'integer',
        'confidence_score' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the event associated with this schedule.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the venue associated with this schedule.
     */
    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    /**
     * Get the match result (if completed).
     */
    public function matchResult()
    {
        return $this->hasOne(MatchResult::class);
    }

    /**
     * Scope for confirmed schedules.
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope for pending schedules.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for upcoming schedules.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_date', '>=', now()->toDateString());
    }
}
