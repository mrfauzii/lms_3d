<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'course_meeting_id',
        'parent_quiz_id',
        'title',
        'description',
        'type', // pre_test, modul_test, post_test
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

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function meeting()
    {
        return $this->belongsTo(CourseMeeting::class, 'course_meeting_id');
    }

    public function parentQuiz()
    {
        return $this->belongsTo(Quiz::class, 'parent_quiz_id');
    }

    public function childQuizzes()
    {
        return $this->hasMany(Quiz::class, 'parent_quiz_id');
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class, 'quiz_id');
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class, 'quiz_id');
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'pre_test' => 'Pre-Test',
            'post_test' => 'Post-Test',
            default => 'Modul Test',
        };
    }

    /**
     * Copy questions from parent quiz (e.g. Post-Test replicating Pre-Test questions)
     */
    public function syncQuestionsFromParent(): void
    {
        if (!$this->parent_quiz_id) return;
        $parent = $this->parentQuiz;
        if (!$parent) return;

        // Delete existing questions
        $this->questions()->delete();

        // Copy each question from parent
        foreach ($parent->questions as $q) {
            $this->questions()->create([
                'type' => $q->type ?? 'multiple_choice',
                'question' => $q->question,
                'options' => $q->options,
                'correct_answers' => $q->correct_answers,
                'explanation' => $q->explanation,
                'weight' => $q->weight,
                'option_a' => $q->option_a,
                'option_b' => $q->option_b,
                'option_c' => $q->option_c,
                'option_d' => $q->option_d,
                'correct_answer' => $q->correct_answer,
            ]);
        }
    }

    public function isAvailable(): bool
    {
        return $this->isOpen();
    }

    public function isOpen(): bool
    {
        // 1. Master Kill Switch: Draft status strictly locks the test regardless of dates
        if ($this->status !== 'published') {
            return false;
        }

        // 2. Schedule Execution Window check
        $now = now();
        if ($this->available_at && $now->lt($this->available_at)) {
            return false; // Upcoming
        }
        if ($this->expired_at && $now->gt($this->expired_at)) {
            return false; // Closed
        }

        return true;
    }

    public function getEffectiveStatusAttribute(): string
    {
        if ($this->status !== 'published') {
            return 'draft';
        }

        $now = now();
        if ($this->available_at && $now->lt($this->available_at)) {
            return 'upcoming';
        }
        if ($this->expired_at && $now->gt($this->expired_at)) {
            return 'closed';
        }

        return 'active';
    }

    public function getFinalScoreFor(?User $student): ?float
    {
        if (!$student) return null;

        $attempts = $this->relationLoaded('attempts')
            ? $this->attempts->filter(fn($a) => $a->user_id === $student->id && $a->score !== null)
            : $this->attempts()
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

        $completedCount = $this->relationLoaded('attempts')
            ? $this->attempts->filter(fn($a) => $a->user_id === $student->id && in_array($a->status, ['completed', 'needs_grading']))->count()
            : $this->attempts()
                ->where('user_id', $student->id)
                ->whereIn('status', ['completed', 'needs_grading'])
                ->count();

        if ($this->max_attempts > 0 && $completedCount >= $this->max_attempts) {
            return true;
        }

        return false;
    }
}
