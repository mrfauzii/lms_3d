<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseMeeting extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'meeting_number',
        'title',
        'description',
        'is_pretest_required',
    ];

    protected $casts = [
        'is_pretest_required' => 'boolean',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function materials()
    {
        return $this->hasMany(Material::class, 'course_meeting_id');
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'course_meeting_id');
    }

    public function preTest()
    {
        return $this->hasOne(Quiz::class, 'course_meeting_id')->where('type', 'pre_test');
    }

    public function postTest()
    {
        return $this->hasOne(Quiz::class, 'course_meeting_id')->where('type', 'post_test');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'course_meeting_id');
    }

    public function attendanceSession()
    {
        return $this->hasOne(AttendanceSession::class, 'course_meeting_id');
    }

    /**
     * Check if meeting is unlocked for a given student
     */
    public function isUnlockedFor(?User $student): bool
    {
        if (!$student) {
            return false;
        }

        if (!$this->is_pretest_required) {
            return true;
        }

        $preTest = $this->quizzes()->where('type', 'pre_test')->first();

        if (!$preTest) {
            return true;
        }

        return QuizAttempt::where('user_id', $student->id)
            ->where('quiz_id', $preTest->id)
            ->where('status', 'completed')
            ->exists();
    }
}
