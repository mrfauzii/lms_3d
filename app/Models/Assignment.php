<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_meeting_id',
        'title',
        'instructions',
        'file_path',
        'file_name',
        'deadline',
        'max_score',
        'status',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    public function meeting()
    {
        return $this->belongsTo(CourseMeeting::class, 'course_meeting_id');
    }
}
