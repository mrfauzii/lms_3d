<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseTeacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'user_id',
        'role', // koordinator, anggota
        'permissions',
    ];

    protected $casts = [
        'permissions' => 'array',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if this teacher has a specific permission.
     */
    public function hasPermission(string $key): bool
    {
        // Koordinator always has full permissions
        if ($this->role === 'koordinator') {
            return true;
        }

        $permissions = $this->permissions ?? [];
        return !empty($permissions[$key]);
    }

    /**
     * Check if this teacher is the course coordinator.
     */
    public function isKoordinator(): bool
    {
        return $this->role === 'koordinator';
    }

    /**
     * Check if this teacher is a team member (anggota).
     */
    public function isAnggota(): bool
    {
        return $this->role === 'anggota' || $this->role === 'co_teacher' || $this->role === 'asisten';
    }

    /**
     * Legacy alias for backward compatibility.
     */
    public function isCoTeacher(): bool
    {
        return $this->isAnggota();
    }

    /**
     * Check if this teacher is an assistant.
     */
    public function isAsisten(): bool
    {
        return $this->role === 'asisten';
    }

    /**
     * Get default permissions based on role.
     */
    public static function getDefaultPermissions(string $role): array
    {
        return match ($role) {
            'koordinator' => [
                'manage_bank' => true,
                'manage_quiz' => true,
                'grade_quiz' => true,
                'review_questions' => true,
            ],
            'anggota', 'co_teacher', 'asisten' => [
                'manage_bank' => true,
                'manage_quiz' => true,
                'grade_quiz' => true,
                'review_questions' => true,
            ],
            default => [
                'manage_bank' => true,
                'manage_quiz' => true,
                'grade_quiz' => true,
                'review_questions' => true,
            ],
        };
    }
}
