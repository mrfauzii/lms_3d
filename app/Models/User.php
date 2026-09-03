<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'nim',
        'study_program',
        'class_name',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDosen(): bool
    {
        return $this->role === 'dosen';
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'course_user', 'user_id', 'course_id')->withTimestamps();
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class, 'user_id');
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class, 'user_id');
    }

    public function arAssets()
    {
        return $this->hasMany(ArAsset::class, 'user_id');
    }

    public function materialViews()
    {
        return $this->hasMany(MaterialView::class, 'user_id');
    }

    public function arAssetViews()
    {
        return $this->hasMany(ArAssetView::class, 'user_id');
    }

    // ── Team Teaching Relations ─────────────────────────

    /**
     * Get courses where this user is a co-teacher (via course_teachers pivot).
     */
    public function coTeachingCourses()
    {
        return $this->belongsToMany(Course::class, 'course_teachers', 'user_id', 'course_id')
            ->withPivot('role', 'permissions')
            ->withTimestamps();
    }

    private ?array $teachingCourseIdsCache = null;

    /**
     * Get all course IDs where this user is either owner or co-teacher.
     */
    public function getAllTeachingCourseIds(): array
    {
        if ($this->teachingCourseIdsCache !== null) {
            return $this->teachingCourseIdsCache;
        }

        $coTeachingIds = $this->coTeachingCourses()->pluck('courses.id')->toArray();
        $ownedIds = Course::where('teacher_id', $this->id)->pluck('id')->toArray();
        $this->teachingCourseIdsCache = array_values(array_unique(array_merge($ownedIds, $coTeachingIds)));

        return $this->teachingCourseIdsCache;
    }

    /**
     * Get questions created by this user in the question bank.
     */
    public function createdQuestions()
    {
        return $this->hasMany(QuestionBank::class, 'created_by');
    }

    /**
     * Get all courses this user teaches (owned + co-teaching).
     */
    public function allTeachingCourses(): \Illuminate\Support\Collection
    {
        $owned = $this->courses()->get();
        $coTeaching = $this->coTeachingCourses()->get();

        return $owned->merge($coTeaching)->unique('id');
    }
}
