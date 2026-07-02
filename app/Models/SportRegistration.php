<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SportRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'sport_id',
        'sport_type',
        'individual_details',
        'team_name',
        'captain_id',
        'team_members',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'individual_details' => 'array',
        'team_members' => 'array',
        'reviewed_at' => 'datetime',
    ];

    /**
     * Get the student that owns the registration.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the sport for this registration.
     */
    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }

    /**
     * Get the captain for team registrations.
     */
    public function captain()
    {
        return $this->belongsTo(Student::class, 'captain_id');
    }

    /**
     * Get the admin who reviewed this registration.
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Scope to get pending registrations.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get approved registrations.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope to get rejected registrations.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope to get individual sport registrations.
     */
    public function scopeIndividual($query)
    {
        return $query->where('sport_type', 'individual');
    }

    /**
     * Scope to get team sport registrations.
     */
    public function scopeTeam($query)
    {
        return $query->where('sport_type', 'team');
    }

    /**
     * Check if registration is pending.
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if registration is approved.
     */
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    /**
     * Check if registration is rejected.
     */
    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    /**
     * Approve the registration.
     */
    public function approve($adminId)
    {
        $this->update([
            'status' => 'approved',
            'reviewed_by' => $adminId,
            'reviewed_at' => now(),
            'rejection_reason' => null,
        ]);

        // Create notification for the student
        $notification = \App\Models\Notification::create([
            'title' => 'Sport Registration Approved',
            'message' => 'Congratulations! Your registration for ' . $this->sport->name . ' has been approved.',
            'type' => 'info',
            'start_date' => now(),
            'end_date' => now()->addDays(7), // Notification visible for 7 days
            'is_active' => true,
            'is_for_all_students' => false,
        ]);

        // Attach student to notification pivot table
        $notification->students()->attach($this->student_id, [
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    /**
     * Reject the registration.
     */
    public function reject($adminId, $reason = null)
    {
        $this->update([
            'status' => 'rejected',
            'reviewed_by' => $adminId,
            'reviewed_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }
}
