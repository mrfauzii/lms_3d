<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionBank extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'course_meeting_id',
        'collection_id',
        'category',
        'difficulty',
        'type',
        'question',
        'options',
        'correct_answers',
        'explanation',
        'weight',
        'created_by',
        'reviewed_by',
        'status',
        'review_notes',
        'usage_count',
        'difficulty_index',
        'discrimination_index',
        'tags',
        'version',
        'last_used_at',
    ];

    protected $casts = [
        'options' => 'array',
        'correct_answers' => 'array',
        'tags' => 'array',
        'weight' => 'integer',
        'usage_count' => 'integer',
        'version' => 'integer',
        'difficulty_index' => 'float',
        'discrimination_index' => 'float',
        'last_used_at' => 'datetime',
    ];

    // ── Relations ──────────────────────────────────────

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function meeting()
    {
        return $this->belongsTo(CourseMeeting::class, 'course_meeting_id');
    }

    public function collection()
    {
        return $this->belongsTo(QuestionBankCollection::class, 'collection_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // ── Scopes ─────────────────────────────────────────

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeNeedsReview($query)
    {
        return $query->where('status', 'needs_review');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeArchived($query)
    {
        return $query->where('status', 'archived');
    }

    public function scopeByDifficulty($query, string $difficulty)
    {
        return $query->where('difficulty', $difficulty);
    }

    public function scopeUnused($query)
    {
        return $query->where('usage_count', 0);
    }

    // ── Accessors ──────────────────────────────────────

    public function getFormattedOptionsAttribute(): array
    {
        return is_array($this->options) ? $this->options : [];
    }

    public function getFormattedCorrectAnswersAttribute(): array
    {
        return is_array($this->correct_answers) ? $this->correct_answers : [];
    }

    /**
     * Get human-readable difficulty index quality label.
     * P-value: 0.3-0.7 = Baik, <0.3 = Terlalu Sulit, >0.7 = Terlalu Mudah
     */
    public function getDifficultyQualityAttribute(): ?string
    {
        if ($this->difficulty_index === null) return null;

        $p = $this->difficulty_index;
        if ($p >= 0.3 && $p <= 0.7) return 'baik';
        if ($p < 0.3) return 'terlalu_sulit';
        return 'terlalu_mudah';
    }

    /**
     * Get human-readable discrimination index quality label.
     * D > 0.4 = Sangat Baik, 0.3-0.4 = Baik, 0.2-0.3 = Cukup, <0.2 = Buruk
     */
    public function getDiscriminationQualityAttribute(): ?string
    {
        if ($this->discrimination_index === null) return null;

        $d = $this->discrimination_index;
        if ($d >= 0.4) return 'sangat_baik';
        if ($d >= 0.3) return 'baik';
        if ($d >= 0.2) return 'cukup';
        return 'buruk';
    }

    /**
     * Get status label in Indonesian.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Draf',
            'needs_review' => 'Perlu Review',
            'approved' => 'Disetujui',
            'archived' => 'Diarsipkan',
            default => ucfirst($this->status ?? 'approved'),
        };
    }
}
