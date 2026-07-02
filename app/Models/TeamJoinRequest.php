<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TeamJoinRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'student_id',
        'message',
        'status',
        'response_message',
        'responded_by',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    public function getAdminResponseAttribute()
    {
        return $this->response_message;
    }

    public function setAdminResponseAttribute($value): void
    {
        $this->attributes['response_message'] = $value;
    }

    /**
     * Approve this join request, attach student to team and record response.
     */
    public function approve(int $adminId, ?string $response = null): void
    {
        if (!$this->isPending()) {
            throw new \Exception('Only pending requests can be approved.');
        }

        $team = $this->team()->lockForUpdate()->first();
        if ($team->isFull()) {
            throw new \Exception('Team is full.');
        }

        // Attach member
        if (!$team->members()->where('student_id', $this->student_id)->exists()) {
            $team->members()->attach($this->student_id, ['role' => 'member']);
        }

        $this->update([
            'status' => 'approved',
            'response_message' => $response,
            'responded_by' => $adminId,
            'responded_at' => now(),
        ]);
    }

    /**
     * Reject this join request and record response.
     */
    public function reject(int $adminId, string $response): void
    {
        if (!$this->isPending()) {
            throw new \Exception('Only pending requests can be rejected.');
        }

        $this->update([
            'status' => 'rejected',
            'response_message' => $response,
            'responded_by' => $adminId,
            'responded_at' => now(),
        ]);
    }
}
