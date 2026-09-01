<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'teacher_id',
        'code',
        'name',
        'semester_level',
        'sks',
        'academic_year',
        'academic_term',
        'description',
        'status',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function meetings()
    {
        return $this->hasMany(CourseMeeting::class, 'course_id')->orderBy('meeting_number');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'course_user', 'course_id', 'user_id')
            ->withPivot('group')
            ->withTimestamps();
    }

    public function enrolledStudents()
    {
        return $this->students();
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'course_id');
    }

    public function preTest()
    {
        return $this->hasOne(Quiz::class, 'course_id')->where('type', 'pre_test');
    }

    public function postTest()
    {
        return $this->hasOne(Quiz::class, 'course_id')->where('type', 'post_test');
    }

    /**
     * Ensure that paired Pre-Test (Meeting 1) and Post-Test (Meeting 16) exist for this course.
     */
    public function ensurePrePostTestExists()
    {
        $m1 = $this->meetings()->where('meeting_number', 1)->first();
        $m16 = $this->meetings()->where('meeting_number', 16)->first();

        $preTest = Quiz::where('course_id', $this->id)
            ->where('type', 'pre_test')
            ->first();

        if (!$preTest) {
            $preTest = Quiz::create([
                'course_id' => $this->id,
                'course_meeting_id' => $m1?->id,
                'title' => 'Pre-Test: Evaluasi Pembelajaran ' . $this->name,
                'description' => 'Pre-test terpadu untuk mengukur pemahaman awal mahasiswa sebelum pembelajaran.',
                'type' => 'pre_test',
                'duration_minutes' => 30,
                'max_attempts' => 1,
                'status' => 'draft',
            ]);
        } elseif ($m1 && !$preTest->course_meeting_id) {
            $preTest->update(['course_meeting_id' => $m1->id]);
        }

        $postTest = Quiz::where('course_id', $this->id)
            ->where('type', 'post_test')
            ->first();

        if (!$postTest) {
            $postTest = Quiz::create([
                'course_id' => $this->id,
                'course_meeting_id' => $m16?->id,
                'parent_quiz_id' => $preTest->id,
                'title' => 'Post-Test: Evaluasi Pembelajaran ' . $this->name,
                'description' => 'Post-test terpadu untuk mengukur hasil akhir pembelajaran mahasiswa.',
                'type' => 'post_test',
                'duration_minutes' => $preTest->duration_minutes ?? 30,
                'max_attempts' => $preTest->max_attempts ?? 1,
                'status' => 'draft',
            ]);
        } elseif ($m16 && !$postTest->course_meeting_id) {
            $postTest->update(['course_meeting_id' => $m16->id]);
        }

        return [$preTest, $postTest];
    }

    // ── Team Teaching Relations ─────────────────────────

    /**
     * Get all course teacher entries (pivot records).
     */
    public function courseTeachers()
    {
        return $this->hasMany(CourseTeacher::class, 'course_id');
    }

    /**
     * Get co-teachers through the course_teachers pivot.
     */
    public function coTeachers()
    {
        return $this->belongsToMany(User::class, 'course_teachers', 'course_id', 'user_id')
            ->withPivot('role', 'permissions')
            ->withTimestamps();
    }

    /**
     * Get all question bank items for this course.
     */
    public function questionBanks()
    {
        return $this->hasMany(QuestionBank::class, 'course_id');
    }

    // ── Team Teaching Helpers ───────────────────────────

    /**
     * Get all teachers (owner + co-teachers) as a combined collection.
     */
    public function allTeachers(): \Illuminate\Support\Collection
    {
        $owner = $this->teacher;
        $coTeachers = $this->coTeachers;

        $all = collect();
        if ($owner) {
            $all->push($owner);
        }
        foreach ($coTeachers as $ct) {
            if (!$all->contains('id', $ct->id)) {
                $all->push($ct);
            }
        }

        return $all;
    }

    /**
     * Check if a user is part of this course's teaching team (owner or co-teacher).
     */
    public function isTeacher(User $user): bool
    {
        if ($this->teacher_id === $user->id) {
            return true;
        }

        return $this->courseTeachers()->where('user_id', $user->id)->exists();
    }

    /**
     * Check if this course has team teaching enabled (has co-teachers).
     */
    public function isTeamTeaching(): bool
    {
        return $this->courseTeachers()->count() > 0;
    }

    /**
     * Get CourseTeacher record for a specific user.
     */
    public function getCourseTeacherFor(User $user): ?CourseTeacher
    {
        return $this->courseTeachers()->where('user_id', $user->id)->first();
    }
}
