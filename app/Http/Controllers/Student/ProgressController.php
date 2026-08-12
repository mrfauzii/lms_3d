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
            $totalItems = 0;
            $completedItems = 0;
            $meetingsBreakdown = [];

            foreach ($course->meetings as $meeting) {
                $prog = $meeting->getActivityProgressFor($student);
                if ($prog['is_unlocked']) {
                    $unlockedMeetings++;
                }
                $totalItems += $prog['total_items'];
                $completedItems += $prog['completed_items'];

                $meetingsBreakdown[] = [
                    'meeting' => $meeting,
                    'progress' => $prog,
                ];
            }

            $percentage = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;

            return [
                'course' => $course,
                'total_meetings' => $totalMeetings,
                'unlocked_meetings' => $unlockedMeetings,
                'total_items' => $totalItems,
                'completed_items' => $completedItems,
                'percentage' => $percentage,
                'meetings_breakdown' => $meetingsBreakdown,
            ];
        });

        return view('pages.student.progress', [
            'title' => 'Progress Pembelajaran Saya',
            'student' => $student,
            'progressData' => $progressData,
        ]);
    }
}
