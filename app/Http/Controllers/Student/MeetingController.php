<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CourseMeeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MeetingController extends Controller
{
    public function show(CourseMeeting $meeting)
    {
        $student = Auth::user();
        $course = $meeting->course;

        // Check if student is enrolled in course
        if (!$student->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'Anda belum terdaftar pada course ini.');
        }

        $meeting->load(['materials.arAssets', 'quizzes.questions', 'assignments']);

        $isUnlocked = $meeting->isUnlockedFor($student);
        $preTest = $meeting->quizzes->where('type', 'pre_test')->first();
        $postTest = $meeting->quizzes->where('type', 'post_test')->first();
        $preTestCompleted = $preTest ? $preTest->isCompletedBy($student) : false;
        $postTestCompleted = $postTest ? $postTest->isCompletedBy($student) : false;

        // Map assignments with student submission status
        $assignmentsWithStatus = $meeting->assignments->where('status', 'published')->map(function ($assignment) use ($student) {
            $submission = $assignment->submissionFor($student);

            return [
                'assignment' => $assignment,
                'is_submitted' => $submission !== null,
                'submission' => $submission,
            ];
        });

        return view('pages.student.meetings.show', [
            'title' => "{$meeting->title} - {$course->name}",
            'meeting' => $meeting,
            'course' => $course,
            'isUnlocked' => $isUnlocked,
            'preTest' => $preTest,
            'postTest' => $postTest,
            'preTestCompleted' => $preTestCompleted,
            'postTestCompleted' => $postTestCompleted,
            'assignmentsWithStatus' => $assignmentsWithStatus,
        ]);
    }
}
