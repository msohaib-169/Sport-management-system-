<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class EventRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'event_id',
        'team_id',
        'status',
        'registered_at',
        'registration_type',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
    ];

    /**
     * Get the student that owns the registration.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the event that owns the registration.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the team associated with the registration.
     */
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Scope to get approved registrations.
     */
    public function scopeApproved(Builder $query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope to get pending registrations.
     */
    public function scopePending(Builder $query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get rejected registrations.
     */
    public function scopeRejected(Builder $query)
    {
        return $query->where('status', 'rejected');
    }
}
