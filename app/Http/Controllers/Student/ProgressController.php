<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        $courses = $student->enrolledCourses()
            ->where('status', 'published')
            ->with(['teacher', 'meetings'])
            ->get();

        $progressData = $courses->map(function ($course) use ($student) {
            $totalMeetings = $course->meetings->count();
            $unlockedMeetings = 0;

            foreach ($course->meetings as $meeting) {
                if ($meeting->isUnlockedFor($student)) {
                    $unlockedMeetings++;
                }
            }

            $percentage = $totalMeetings > 0 ? round(($unlockedMeetings / $totalMeetings) * 100) : 0;

            return [
                'course' => $course,
                'total_meetings' => $totalMeetings,
                'unlocked_meetings' => $unlockedMeetings,
                'percentage' => $percentage,
            ];
        });

        return view('pages.student.progress', [
            'title' => 'Progress Pembelajaran Saya',
            'student' => $student,
            'progressData' => $progressData,
        ]);
    }
}
