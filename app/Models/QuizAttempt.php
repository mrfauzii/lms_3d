<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'quiz_id',
        'score',
        'status', // in_progress, completed, needs_grading
        'user_answers',
        'feedback',
        'needs_manual_grading',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'user_answers' => 'array',
        'feedback' => 'array',
        'needs_manual_grading' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'score' => 'float',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }
}
