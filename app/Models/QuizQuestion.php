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
     * Auto-evaluate user answer.
     * Returns true if correct, false if wrong, null if requires manual grading (essay).
     */
    public function evaluateAnswer($userAnswer): ?bool
    {
        $type = $this->type ?? 'single_choice';

        if ($type === 'essay') {
            return null; // Needs manual teacher grading
        }

        $corrects = array_map(fn($v) => strtolower(trim((string)$v)), $this->formatted_correct_answers);

        if (empty($userAnswer) && $userAnswer !== '0') {
            return false;
        }

        switch ($type) {
            case 'single_choice':
            case 'true_false':
                $ans = strtolower(trim((string)$userAnswer));
                return in_array($ans, $corrects, true);

            case 'multiple_choice':
                $ansList = is_array($userAnswer) ? array_map(fn($v) => strtolower(trim((string)$v)), $userAnswer) : [strtolower(trim((string)$userAnswer))];
                sort($ansList);
                sort($corrects);
                return $ansList === $corrects;

            case 'short_answer':
                $ans = strtolower(trim((string)$userAnswer));
                foreach ($corrects as $correct) {
                    if ($ans === $correct) {
                        return true;
                    }
                }
                return false;

            default:
                $ans = strtolower(trim((string)$userAnswer));
                return in_array($ans, $corrects, true);
        }
    }
}
