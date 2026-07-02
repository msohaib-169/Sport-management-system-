<?php
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the user's name from the name column
     */
    public function getNameAttribute()
    {
        return $this->attributes['name'] ?? 'Unknown User';
    }

    public function isAdmin()
    {
        return $this->admin()->exists();
    }

    public function isStudent()
    {
        return $this->student()->exists();
    }

    public function department()
    {
        // Get department through student or admin relationship
        if ($this->student) {
            return $this->student->department();
        }
        return null;
    }
    
    /**
     * Get the teams that the user is a member of.
     */
    public function teams()
    {
        if ($this->student) {
            return $this->student->teams();
        }
        return collect();
    }
    
    /**
     * Get the teams that the user is a captain of.
     */
    public function captainedTeams()
    {
        if ($this->student) {
            return $this->student->captainedTeams();
        }
        return collect();
    }
    
    /**
     * Get the team memberships for the user.
     */
    public function teamMemberships()
    {
        if ($this->student) {
            return $this->student->teamMemberships();
        }
        return collect();
    }

    /**
     * Get the event registrations for the user.
     */
    public function eventRegistrations()
    {
        if ($this->student) {
            return $this->student->eventRegistrations();
        }
        return collect();
    }

    /**
     * Get the notifications for the user.
     */
    public function notifications()
    {
        if ($this->student) {
            return $this->student->notifications();
        }
        return collect();
    }

    /**
     * Get the feedback submitted by the user.
     */
    public function feedback()
    {
        if ($this->student) {
            return $this->student->feedback();
        }
        return collect();
    }

    /**
     * Get the events the user is registered for.
     */
    public function events()
    {
        if ($this->student) {
            return $this->student->events();
        }
        return collect();
    }

    /**
     * Get unread notifications count.
     */
    public function unreadNotificationsCount()
    {
        if ($this->student) {
            return $this->student->notifications()->where('is_read', false)->count();
        }
        return 0;
    }

    /**
     * Mark all notifications as read.
     */
    public function markNotificationsAsRead()
    {
        if ($this->student) {
            return $this->student->notifications()->where('is_read', false)->update(['is_read' => true]);
        }
        return false;
    }

    /**
     * Get the student record associated with the user.
     */
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Get the admin record associated with the user.
     */
    public function admin()
    {
        return $this->hasOne(Admin::class);
    }
}