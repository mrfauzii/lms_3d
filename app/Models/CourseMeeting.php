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

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'course_meeting_id');
    }

    public function attendanceSession()
    {
        return $this->hasOne(AttendanceSession::class, 'course_meeting_id');
    }
}
