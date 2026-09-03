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

        $meeting->load(['materials.arAssets', 'quizzes.questions', 'assignments.submissions']);

        $prefetchedData = CourseMeeting::buildPrefetchedDataForStudent($student);

        $isUnlocked = $meeting->isUnlockedFor($student, $prefetchedData);
        $preTest = $meeting->quizzes->where('type', 'pre_test')->first();
        $postTest = $meeting->quizzes->where('type', 'post_test')->first();
        $preTestCompleted = $preTest ? isset($prefetchedData['completed_quiz_ids'][$preTest->id]) : false;
        $postTestCompleted = $postTest ? isset($prefetchedData['completed_quiz_ids'][$postTest->id]) : false;

        // Map assignments with student submission status
        $assignmentsWithStatus = $meeting->assignments->where('status', 'published')->map(function ($assignment) use ($student) {
            $submission = $assignment->submissionFor($student);

            return [
                'assignment' => $assignment,
                'is_submitted' => $submission !== null,
                'submission' => $submission,
            ];
        });

        // Auto mark text-only materials (without file_path) as viewed when opening unlocked meeting
        if ($isUnlocked) {
            foreach ($meeting->materials as $mat) {
                if (!$mat->file_path && !isset($prefetchedData['material_view_ids'][$mat->id])) {
                    \App\Models\MaterialView::firstOrCreate([
                        'user_id' => $student->id,
                        'material_id' => $mat->id,
                    ]);
                }
            }
        }

        $activityProgress = $meeting->getActivityProgressFor($student, $prefetchedData);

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
            'activityProgress' => $activityProgress,
        ]);
    }

    public function downloadMaterial(\App\Models\Material $material)
    {
        $student = Auth::user();
        $meeting = $material->meeting;
        $course = $meeting->course;

        if (!$student->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'Anda belum terdaftar pada mata kuliah ini.');
        }

        if (!$material->file_path || !\Illuminate\Support\Facades\Storage::disk('public')->exists($material->file_path)) {
            abort(404, 'File materi tidak ditemukan.');
        }

        // Record material view
        \App\Models\MaterialView::firstOrCreate([
            'user_id' => $student->id,
            'material_id' => $material->id,
        ]);

        $fullPath = \Illuminate\Support\Facades\Storage::disk('public')->path($material->file_path);
        $mimeType = \Illuminate\Support\Facades\Storage::disk('public')->mimeType($material->file_path) ?: 'application/pdf';

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . ($material->file_name ?? basename($material->file_path)) . '"',
        ]);
    }
}
