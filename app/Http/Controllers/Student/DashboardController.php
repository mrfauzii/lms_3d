<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\CourseMeeting;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\AssignmentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        // Enrolled published courses
        $courses = $student->enrolledCourses()
            ->where('status', 'published')
            ->with(['teacher', 'meetings'])
            ->get();

        // Calculate progress per course
        $coursesWithProgress = $courses->map(function ($course) use ($student) {
            $totalMeetings = $course->meetings->count();
            $unlockedMeetings = 0;
            $totalItems = 0;
            $completedItems = 0;

            foreach ($course->meetings as $meeting) {
                $prog = $meeting->getActivityProgressFor($student);
                if ($prog['is_unlocked']) {
                    $unlockedMeetings++;
                }
                $totalItems += $prog['total_items'];
                $completedItems += $prog['completed_items'];
            }

            $progressPercentage = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;

            return [
                'course' => $course,
                'total_meetings' => $totalMeetings,
                'unlocked_meetings' => $unlockedMeetings,
                'progress_percentage' => $progressPercentage,
            ];
        });

        // Collect learning activities (Pre-Tests, Post-Tests, Assignments) from enrolled courses
        $enrolledCourseIds = $courses->pluck('id');
        $meetingIds = CourseMeeting::whereIn('course_id', $enrolledCourseIds)->pluck('id');

        // Pending / Available Pre-Tests
        $pendingPreTests = Quiz::whereIn('course_meeting_id', $meetingIds)
            ->where('type', 'pre_test')
            ->where('status', 'published')
            ->whereDoesntHave('attempts', function ($q) use ($student) {
                $q->where('user_id', $student->id)->where('status', 'completed');
            })
            ->with('meeting.course')
            ->take(5)
            ->get();

        // Available Assignments
        $availableAssignments = Assignment::whereIn('course_meeting_id', $meetingIds)
            ->where('status', 'published')
            ->with(['meeting.course', 'submissions' => function ($q) use ($student) {
                $q->where('user_id', $student->id);
            }])
            ->orderBy('deadline', 'asc')
            ->take(5)
            ->get();

        // Pending / Available Post-Tests
        $pendingPostTests = Quiz::whereIn('course_meeting_id', $meetingIds)
            ->where('type', 'post_test')
            ->where('status', 'published')
            ->whereDoesntHave('attempts', function ($q) use ($student) {
                $q->where('user_id', $student->id)->where('status', 'completed');
            })
            ->with('meeting.course')
            ->take(5)
            ->get();

        // Recent Meeting accessed / available
        $recentMeeting = CourseMeeting::whereIn('course_id', $enrolledCourseIds)
            ->with('course')
            ->orderBy('meeting_number', 'asc')
            ->first();

        return view('pages.student.dashboard', [
            'title' => 'Dashboard Mahasiswa',
            'student' => $student,
            'coursesWithProgress' => $coursesWithProgress,
            'pendingPreTests' => $pendingPreTests,
            'availableAssignments' => $availableAssignments,
            'pendingPostTests' => $pendingPostTests,
            'recentMeeting' => $recentMeeting,
        ]);
    }
}
