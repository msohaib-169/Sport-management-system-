<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentTeamMembership extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'team_id',
        'role',
    ];

    protected $casts = [
        'student_id' => 'integer',
        'team_id' => 'integer',
    ];

    /**
     * Get the student that owns the membership.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the team that owns the membership.
     */
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Check if the membership role is captain.
     */
    public function isCaptain()
    {
        return $this->role === 'captain';
    }

    /**
     * Check if the membership role is vice captain.
     */
    public function isViceCaptain()
    {
        return $this->role === 'vice_captain';
    }

    /**
     * Check if the membership role is manager.
     */
    public function isManager()
    {
        return $this->role === 'manager';
    }

    /**
     * Check if the membership role is member.
     */
    public function isMember()
    {
        return $this->role === 'member';
    }

    /**
     * Scope to get only captain memberships.
     */
    public function scopeCaptains($query)
    {
        return $query->where('role', 'captain');
    }

    /**
     * Scope to get only vice captain memberships.
     */
    public function scopeViceCaptains($query)
    {
        return $query->where('role', 'vice_captain');
    }

    /**
     * Scope to get only manager memberships.
     */
    public function scopeManagers($query)
    {
        return $query->where('role', 'manager');
    }

    /**
     * Scope to get only member memberships.
     */
    public function scopeMembers($query)
    {
        return $query->where('role', 'member');
    }

    /**
     * Scope to get memberships by role.
     */
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope to get memberships for a specific team.
     */
    public function scopeForTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    /**
     * Scope to get memberships for a specific student.
     */
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }
}