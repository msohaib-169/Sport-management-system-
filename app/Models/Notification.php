<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Notification extends Model
{
    use HasFactory;

    // Notification types
    const TYPE_INFO = 'info';
    const TYPE_WARNING = 'warning';
    const TYPE_URGENT = 'urgent';

    // Available notification types
    const TYPES = [
        self::TYPE_INFO => 'Information',
        self::TYPE_WARNING => 'Warning',
        self::TYPE_URGENT => 'Urgent',
    ];

    // Priority levels
    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';

    // Available priority levels
    const PRIORITIES = [
        self::PRIORITY_LOW => 'Low',
        self::PRIORITY_MEDIUM => 'Medium',
        self::PRIORITY_HIGH => 'High',
    ];

    protected $fillable = [
        'title',
        'message',
        'type',
        'priority',
        'start_date',
        'end_date',
        'is_active',
        'is_for_all_students',
        'student_id'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_for_all_students' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    protected $appends = [
        'priority_color',
        'type_color',
        'is_currently_active'
    ];

    // Relationships
    


public function students()
{
    return $this->belongsToMany(Student::class, 'notification_student', 'notification_id', 'student_id')
        ->withPivot('is_read')
        ->withTimestamps();
}

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where(function($q) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', now());
            });
    }

    public function scopeVisibleToStudent($query, $studentId)
    {
        return $query->where(function ($q) use ($studentId) {
            $q->where('student_id', $studentId)
              ->orWhere('is_for_all_students', true)
              ->orWhereHas('students', function ($studentQuery) use ($studentId) {
                  $studentQuery->where('students.id', $studentId);
              });
        });
    }


    public function scopeForStudent($query, $studentId)
    {
        return $query->visibleToStudent($studentId);
    }

    // Validation rules
    public static function rules($isUpdate = false)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:' . implode(',', array_keys(self::TYPES)),
            'priority' => 'required|in:' . implode(',', array_keys(self::PRIORITIES)),
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean',
            'is_for_all_users' => 'boolean',
            'is_for_all_students' => 'boolean',
            'student_id' => 'nullable|exists:students,id',
        ];

        // Only enforce future date validation for new notifications
        // Add a 1-minute buffer to handle timezone/processing delays
        if (!$isUpdate) {
            $rules['start_date'] = [
                'required',
                'date',
                'after_or_equal:' . now()->subMinute()->toDateTimeString()
            ];
        }

        return $rules;
    }

    // Accessors
    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            self::PRIORITY_HIGH => 'red',
            self::PRIORITY_MEDIUM => 'yellow',
            self::PRIORITY_LOW => 'green',
            default => 'gray'
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            self::TYPE_URGENT => 'red',
            self::TYPE_WARNING => 'yellow',
            self::TYPE_INFO => 'blue',
            default => 'gray'
        };
    }

    public function getIsCurrentlyActiveAttribute(): bool
    {
        return $this->is_active &&
               $this->start_date <= now() &&
               ($this->end_date === null || $this->end_date >= now());
    }

    // Methods
    

    public function addStudentRecipients(array $studentIds): void
    {
        $this->students()->syncWithoutDetaching($studentIds);
    }

    public function markAsReadForUser($userId): void
    {
        $this->users()->updateExistingPivot($userId, ['is_read' => true]);
    }

    public function markAsReadForStudent($studentId): void
    {
        $this->students()->updateExistingPivot($studentId, ['is_read' => true]);
    }

    public function sendToAllUsers(): void
    {
        $this->update(['is_for_all_users' => true]);
        $userIds = User::pluck('id');
        $this->users()->syncWithoutDetaching($userIds);
    }

    public function sendToAllStudents(): void
    {
        $this->update(['is_for_all_students' => true]);
        $studentIds = Student::pluck('id');
        $this->students()->syncWithoutDetaching($studentIds);
    }
    
    /**
     * Get students who have read this notification
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function studentsWhoRead()
    {
        return $this->belongsToMany(Student::class, 'notification_student', 'notification_id', 'student_id')
            ->wherePivot('is_read', true)
            ->withPivot('is_read', 'updated_at')
            ->withTimestamps();
    }
}