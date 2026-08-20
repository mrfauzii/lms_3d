<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionBankCollection extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'name',
        'description',
        'owner_id',
        'visibility', // private, shared
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function questions()
    {
        return $this->hasMany(QuestionBank::class, 'collection_id');
    }

    /**
     * Get count of approved questions in this collection.
     */
    public function getApprovedCountAttribute(): int
    {
        return $this->questions()->where('status', 'approved')->count();
    }

    /**
     * Get count of questions needing review.
     */
    public function getNeedsReviewCountAttribute(): int
    {
        return $this->questions()->where('status', 'needs_review')->count();
    }

    /**
     * Get count of draft questions.
     */
    public function getDraftCountAttribute(): int
    {
        return $this->questions()->where('status', 'draft')->count();
    }

    /**
     * Check if this collection is shared (visible to co-teachers).
     */
    public function isShared(): bool
    {
        return $this->visibility === 'shared';
    }

    /**
     * Check if this collection is private (only visible to owner).
     */
    public function isPrivate(): bool
    {
        return $this->visibility === 'private';
    }

    /**
     * Get difficulty distribution summary.
     */
    public function getDifficultyDistributionAttribute(): array
    {
        $questions = $this->questions();
        return [
            'mudah' => $questions->clone()->where('difficulty', 'mudah')->count(),
            'sedang' => $questions->clone()->where('difficulty', 'sedang')->count(),
            'sulit' => $questions->clone()->where('difficulty', 'sulit')->count(),
        ];
    }

    /**
     * Get type distribution summary.
     */
    public function getTypeDistributionAttribute(): array
    {
        $questions = $this->questions();
        return [
            'single_choice' => $questions->clone()->where('type', 'single_choice')->count(),
            'multiple_choice' => $questions->clone()->where('type', 'multiple_choice')->count(),
            'true_false' => $questions->clone()->where('type', 'true_false')->count(),
            'short_answer' => $questions->clone()->where('type', 'short_answer')->count(),
            'essay' => $questions->clone()->where('type', 'essay')->count(),
        ];
    }
}
