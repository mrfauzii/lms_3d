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
        'layout', // all_in_one, one_per_page
        'grading_method', // highest, average, latest
        'passcode',
        'available_at',
        'expired_at',
        'shuffle_questions',
        'shuffle_options',
        'feedback_visibility', // after_submit, after_close, hidden
        'status',
    ];

    protected $casts = [
        'available_at' => 'datetime',
        'expired_at' => 'datetime',
        'shuffle_questions' => 'boolean',
        'shuffle_options' => 'boolean',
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

    public function isAvailable(): bool
    {
        $now = now();
        if ($this->available_at && $now->lt($this->available_at)) {
            return false;
        }
        if ($this->expired_at && $now->gt($this->expired_at)) {
            return false;
        }
        return true;
    }

    public function getFinalScoreFor(?User $student): ?float
    {
        if (!$student) return null;

        $attempts = $this->attempts()
            ->where('user_id', $student->id)
            ->whereNotNull('score')
            ->get();

        if ($attempts->isEmpty()) return null;

        switch ($this->grading_method) {
            case 'average':
                return round($attempts->avg('score'), 1);
            case 'latest':
                return $attempts->last()->score;
            case 'highest':
            default:
                return $attempts->max('score');
        }
    }

    public function isCompletedBy(?User $student): bool
    {
        if (!$student) {
            return false;
        }

        $completedCount = $this->attempts()
            ->where('user_id', $student->id)
            ->whereIn('status', ['completed', 'needs_grading'])
            ->count();

        if ($this->max_attempts > 0 && $completedCount >= $this->max_attempts) {
            return true;
        }

        return false;
    }
}
