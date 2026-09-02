<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'type', // single_choice, multiple_choice, true_false, short_answer, essay
        'question',
        'options',
        'correct_answers',
        'explanation',
        'weight',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
    ];

    protected $casts = [
        'options' => 'array',
        'correct_answers' => 'array',
        'weight' => 'integer',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    /**
     * Get options normalized as array of ['id' => '...', 'text' => '...']
     */
    public function getFormattedOptionsAttribute(): array
    {
        if (!empty($this->options) && is_array($this->options)) {
            return $this->options;
        }

        // Backward compatibility for legacy single_choice columns
        $formatted = [];
        foreach (['a' => $this->option_a, 'b' => $this->option_b, 'c' => $this->option_c, 'd' => $this->option_d] as $key => $val) {
            if ($val !== null && $val !== '') {
                $formatted[] = ['id' => $key, 'text' => $val];
            }
        }

        return $formatted;
    }

    /**
     * Get correct answers normalized as array
     */
    public function getFormattedCorrectAnswersAttribute(): array
    {
        if (!empty($this->correct_answers) && is_array($this->correct_answers)) {
            return $this->correct_answers;
        }

        if ($this->correct_answer) {
            return [$this->correct_answer];
        }

        return [];
    }

    /**
     * Auto-evaluate user answer (Strictly single_choice / pilihan ganda).
     * Returns true if correct, false if wrong.
     */
    public function evaluateAnswer($userAnswer): bool
    {
        $corrects = array_map(fn($v) => strtolower(trim((string)$v)), $this->formatted_correct_answers);

        if (empty($userAnswer) && $userAnswer !== '0') {
            return false;
        }

        $ans = strtolower(trim((string) (is_array($userAnswer) ? ($userAnswer[0] ?? '') : $userAnswer)));
        return in_array($ans, $corrects, true);
    }
}
