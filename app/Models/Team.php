<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'sport_id',
        'event_id',
        'league_id',
        'name',
        'max_players',
        'captain_id',
        'vice_captain_id',
        'status',
        'notes',
        'team_type'
    ];

    protected $casts = [
        'max_players' => 'integer',
    ];

    /**
     * Get the event that owns the team.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the league that the team belongs to.
     */
    public function league()
    {
        return $this->belongsTo(League::class);
    }

    /**
     * Get the captain of the team.
     */
    public function captain()
    {
        return $this->belongsTo(Student::class, 'captain_id');
    }

    /**
     * Get the creator of the team (typically the captain).
     */
    public function creator()
    {
        return $this->belongsTo(Student::class, 'captain_id');
    }

    /**
     * Get the vice captain of the team.
     */
    public function viceCaptain()
    {
        return $this->belongsTo(Student::class, 'vice_captain_id');
    }

    /**
     * Get the team members.
     */
    public function members()
    {
        return $this->belongsToMany(Student::class, 'student_team_memberships', 'team_id', 'student_id')
            ->with('user', 'department')
            ->withPivot('role')
            ->withTimestamps();
    }
    
    /**
     * Get the sport that owns the team.
     */
    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }

    /**
     * Get the join requests for this team.
     */
    public function joinRequests()
    {
        return $this->hasMany(TeamJoinRequest::class);
    }

    /**
     * Get pending join requests for this team.
     */
    public function pendingJoinRequests()
    {
        return $this->hasMany(TeamJoinRequest::class)->where('status', 'pending');
    }

    /**
     * Get team members with their roles.
     */
    public function membersWithRoles()
    {
        return $this->belongsToMany(Student::class, 'student_team_memberships', 'team_id', 'student_id')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Get current player count
     */
    public function getCurrentPlayerCount()
    {
        return $this->members()->count();
    }

    /**
     * Check if team has space for more players
     */
    public function hasSpace()
    {
        return $this->getCurrentPlayerCount() < $this->max_players;
    }

    /**
     * Check if team is full
     */
    public function isFull()
    {
        return $this->getCurrentPlayerCount() >= $this->max_players;
    }

    /**
     * Add a player to the team
     */
    public function addPlayer($studentId, $role = 'member')
    {
        if ($this->isFull()) {
            throw new \Exception('Team is full. Cannot add more players.');
        }

        if ($this->members()->where('student_id', $studentId)->exists()) {
            throw new \Exception('Student is already a member of this team.');
        }

        // Check if student exists
        $student = Student::find($studentId);
        if (!$student) {
            throw new \Exception('Student not found.');
        }

        $this->members()->attach($studentId, ['role' => $role]);

        // Create notification for the student
        $notification = \App\Models\Notification::create([
            'title' => 'Team Assignment',
            'message' => 'Congratulations! You have been selected for the team "' . $this->name . '" for ' . $this->sport->name . '.',
            'type' => 'info',
            'start_date' => now(),
            'end_date' => now()->addDays(7), // Notification visible for 7 days
            'is_active' => true,
            'is_for_all_students' => false,
        ]);

        // Attach student to notification pivot table
        $notification->students()->attach($studentId, [
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        return true;
    }

    /**
     * Remove a player from the team
     */
    public function removePlayer($studentId)
    {
        if ($this->members()->where('student_id', $studentId)->exists()) {
            // If removing captain or vice captain, clear the respective field
            if ($this->captain_id == $studentId) {
                $this->update(['captain_id' => null]);
            }
            if ($this->vice_captain_id == $studentId) {
                $this->update(['vice_captain_id' => null]);
            }
            
            $this->members()->detach($studentId);
            return true;
        }
        
        return false;
    }

    /**
     * Get eligible students for this team (verified students not in this team)
     */
    public function getEligibleStudents()
    {
        return Student::verified()
            ->whereDoesntHave('teams', function ($query) {
                $query->where('team_id', $this->id);
            })
            ->get();
    }

    /**
     * Assign captain from existing team members
     */
    public function assignCaptain($studentId)
    {
        // Check if student is a team member
        if (!$this->members()->where('student_id', $studentId)->exists()) {
            throw new \Exception('Captain must be selected from existing team members.');
        }

        $this->update(['captain_id' => $studentId]);
        return true;
    }

    /**
     * Assign vice captain from existing team members
     */
    public function assignViceCaptain($studentId)
    {
        // Check if student is a team member
        if (!$this->members()->where('student_id', $studentId)->exists()) {
            throw new \Exception('Vice Captain must be selected from existing team members.');
        }

        // Cannot be the same as captain
        if ($this->captain_id == $studentId) {
            throw new \Exception('Captain and Vice Captain cannot be the same person.');
        }

        $this->update(['vice_captain_id' => $studentId]);
        return true;
    }

    /**
     * Check if student can create teams (is verified)
     */
    public static function canStudentCreateTeam($studentId)
    {
        $student = Student::find($studentId);
        return $student && $student->isVerified();
    }

    /**
     * Scope to get teams created by verified students only
     */
    public function scopeByVerifiedStudents($query)
    {
        return $query->whereHas('creator', function ($q) {
            $q->where('is_verified', true);
        });
    }

    /**
     * Scope to filter teams by sport
     */
    public function scopeBySport(Builder $query, $sportId)
    {
        return $query->where('sport_id', $sportId);
    }

    /**
     * Scope to get only approved teams
     */
    public function scopeApproved(Builder $query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope to get teams by status
     */
    public function scopeByStatus(Builder $query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Get teams grouped by sport
     */
    public static function getTeamsBySport()
    {
        return self::with(['sport', 'captain', 'members'])
            ->get()
            ->groupBy('sport.name');
    }


}