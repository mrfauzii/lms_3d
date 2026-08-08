<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_meeting_id',
        'title',
        'description',
        'type',
        'duration_minutes',
        'max_attempts',
        'status',
    ];

    public function meeting()
    {
        return $this->belongsTo(CourseMeeting::class, 'course_meeting_id');
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class, 'quiz_id');
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class, 'quiz_id');
    }

    public function isCompletedBy(?User $student): bool
    {
        if (!$student) {
            return false;
        }

        return $this->attempts()
            ->where('user_id', $student->id)
            ->where('status', 'completed')
            ->exists();
    }
}
