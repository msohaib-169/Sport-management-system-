<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'registration_number',
        'gender',
        'profile_photo',
        'department_id',
        'preferences', // Added preferences to fillable
        'is_verified',
        'verified_at',
        'verified_by',
        'verification_notes',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'preferences' => 'array', // Added preferences casting
    ];

    protected $appends = ['full_name'];

    /**
     * Get the student's full name from the user relationship
     */
    public function getFullNameAttribute()
    {
        return $this->user->name ?? 'Unknown Student';
    }

    /**
     * Get the user that owns the student.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the department that the student belongs to.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the admin who verified this student.
     */
    public function verifiedBy()
    {
        return $this->belongsTo(Admin::class, 'verified_by');
    }

    /**
     * Get the teams that the student is a member of.
     */
    public function teams()
    {
        return $this->belongsToMany(Team::class, 'student_team_memberships', 'student_id', 'team_id')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Get the teams that the student is a captain of.
     */
    public function captainedTeams()
    {
        return $this->hasMany(Team::class, 'captain_id');
    }

    /**
     * Get the teams that the student is a vice captain of.
     */
    public function viceCaptainedTeams()
    {
        return $this->hasMany(Team::class, 'vice_captain_id');
    }

    /**
     * Get the team memberships for the student.
     */
    public function teamMemberships()
    {
        return $this->hasMany(StudentTeamMembership::class, 'student_id');
    }

    /**
     * Get the sport preferences for the student.
     */
    public function sportPreferences()
    {
        return $this->belongsToMany(Sport::class, 'student_sport_preferences', 'student_id', 'sport_id')
            ->withTimestamps();
    }
    /**
     * Get the event registrations for the student.
     */
    public function eventRegistrations()
    {
        return $this->hasMany(EventRegistration::class, 'student_id');
    }

    /**
     * Get the sport registrations for the student.
     */
    public function sportRegistrations()
    {
        return $this->hasMany(SportRegistration::class, 'student_id');
    }

    /**
     * Get the notifications for the student.
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'student_id');
    }

    /**
     * Get the feedback submitted by the student.
     */
    public function feedback()
    {
        return $this->hasMany(Feedback::class, 'student_id');
    }

    /**
     * Get the team join requests made by this student.
     */
    public function teamJoinRequests()
    {
        return $this->hasMany(TeamJoinRequest::class);
    }

    /**
     * Get the preferred sports for the student.
     */
    public function preferredSports()
    {
        return $this->belongsToMany(Sport::class, 'student_sport_preferences', 'student_id', 'sport_id')
            ->withTimestamps();
    }

    /**
     * Get the events the student is registered for.
     */
    public function events()
    {
        return $this->belongsToMany(Event::class, 'event_registrations', 'student_id', 'event_id')
            ->withPivot('team_id', 'status', 'registered_at')
            ->withTimestamps();
    }

    /**
     * Get unread notifications count.
     */
    public function unreadNotificationsCount()
    {
        return $this->notifications()->where('is_read', false)->count();
    }

    /**
     * Mark all notifications as read.
     */
    public function markNotificationsAsRead()
    {
        return $this->notifications()->where('is_read', false)->update(['is_read' => true]);
    }

    /**
     * Check if student is captain of any team.
     */
    public function isCaptain()
    {
        return $this->captainedTeams()->exists();
    }

    /**
     * Check if student is member of a specific team.
     */
    public function isMemberOf($teamId)
    {
        return $this->teams()->where('team_id', $teamId)->exists();
    }

    /**
     * Get student's role in a specific team.
     */
    public function getRoleInTeam($teamId)
    {
        $membership = $this->teams()->where('team_id', $teamId)->first();
        return $membership ? $membership->pivot->role : null;
    }

    /**
     * Check if student is verified.
     */
    public function isVerified()
    {
        return $this->is_verified;
    }

    /**
     * Verify the student.
     */
    public function verify($adminId, $notes = null)
    {
        $this->update([
            'is_verified' => true,
            'verified_at' => now(),
            'verified_by' => $adminId,
            'verification_notes' => $notes,
        ]);
    }

    /**
     * Unverify the student.
     */
    public function unverify($notes = null)
    {
        $this->update([
            'is_verified' => false,
            'verified_at' => null,
            'verified_by' => null,
            'verification_notes' => $notes,
        ]);
    }

    /**
     * Check if student is vice captain of any team.
     */
    public function isViceCaptain()
    {
        return $this->viceCaptainedTeams()->exists();
    }

    /**
     * Scope to get only verified students.
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    /**
     * Scope to get only unverified students.
     */
    public function scopeUnverified($query)
    {
        return $query->where('is_verified', false);
    }

    /**
     * Get sport preferences from JSON field (if using JSON storage)
     */
    public function getSportPreferencesAttribute()
    {
        return $this->preferences ?? [];
    }

    /**
     * Add a sport preference to JSON field
     */
    public function addSportPreference(Sport $sport)
    {
        $preferences = $this->preferences ?? [];
        
        // Check if sport already exists in preferences
        $exists = collect($preferences)->contains('id', $sport->id);
        
        if (!$exists) {
            $preferences[] = [
                'id' => $sport->id,
                'name' => $sport->name,
                'selected_at' => now()->toDateTimeString()
            ];
            $this->preferences = $preferences;
            $this->save();
        }
        
        return $this;
    }

    /**
     * Remove a sport preference from JSON field
     */
    public function removeSportPreference($sportId)
    {
        $preferences = $this->preferences ?? [];
        
        $preferences = array_filter($preferences, function($pref) use ($sportId) {
            return $pref['id'] != $sportId;
        });
        
        $this->preferences = array_values($preferences); // Reindex array
        $this->save();
        
        return $this;
    }

    /**
     * Check if student has a specific sport preference
     */
    public function hasSportPreference($sportId)
    {
        $preferences = $this->preferences ?? [];
        return collect($preferences)->contains('id', $sportId);
    }

    /**
     * Sync sport preferences (replace all existing ones)
     */
    public function syncSportPreferences(array $sportIds)
    {
        $sports = Sport::whereIn('id', $sportIds)->get();
        $preferences = [];
        
        foreach ($sports as $sport) {
            $preferences[] = [
                'id' => $sport->id,
                'name' => $sport->name,
                'selected_at' => now()->toDateTimeString()
            ];
        }
        
        $this->preferences = $preferences;
        $this->save();
        
        return $this;
    }
}