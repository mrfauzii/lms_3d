<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionBank extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'category',
        'difficulty',
        'type',
        'question',
        'options',
        'correct_answers',
        'explanation',
        'weight',
    ];

    protected $casts = [
        'options' => 'array',
        'correct_answers' => 'array',
        'weight' => 'integer',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function getFormattedOptionsAttribute(): array
    {
        return is_array($this->options) ? $this->options : [];
    }

    public function getFormattedCorrectAnswersAttribute(): array
    {
        return is_array($this->correct_answers) ? $this->correct_answers : [];
    }
}
