<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaptainChangeLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'previous_captain_id',
        'new_captain_id',
        'changed_by',
        'action',
        'notes'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the team that this log entry belongs to.
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Get the previous captain.
     */
    public function previousCaptain(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'previous_captain_id');
    }

    /**
     * Get the new captain.
     */
    public function newCaptain(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'new_captain_id');
    }

    /**
     * Get the user who made the change.
     */
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    /**
     * Scope to get logs for a specific team.
     */
    public function scopeForTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    /**
     * Scope to get recent logs.
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}
