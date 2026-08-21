<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArAssetView;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\MaterialView;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'quizzes'); // quizzes, assignments, ar_logs, students

        // 1. Quizzes Report
        $quizAttempts = QuizAttempt::with(['student', 'quiz.meeting.course'])
            ->latest('completed_at')
            ->paginate(15, ['*'], 'quiz_page');

        // 2. Assignment Submissions Report
        $submissions = AssignmentSubmission::with(['student', 'assignment.meeting.course'])
            ->latest('submitted_at')
            ->paginate(15, ['*'], 'assign_page');

        // 3. AR Interaction Logs
        $arViews = ArAssetView::with(['user', 'arAsset'])
            ->latest()
            ->paginate(15, ['*'], 'ar_page');

        // 4. Material Views Logs
        $materialViews = MaterialView::with(['user', 'material.meeting.course'])
            ->latest()
            ->paginate(15, ['*'], 'mat_page');

        // 5. Student Summary
        $students = User::where('role', 'mahasiswa')
            ->withCount(['enrolledCourses', 'quizAttempts', 'submissions'])
            ->latest()
            ->paginate(15, ['*'], 'student_page');

        // Overall stats
        $stats = [
            'total_quiz_attempts' => QuizAttempt::count(),
            'avg_quiz_score' => round(QuizAttempt::whereNotNull('score')->avg('score') ?? 0, 1),
            'total_submissions' => AssignmentSubmission::count(),
            'total_ar_interactions' => ArAssetView::count(),
            'total_material_views' => MaterialView::count(),
        ];

        return view('pages.admin.reports.index', compact(
            'tab',
            'quizAttempts',
            'submissions',
            'arViews',
            'materialViews',
            'students',
            'stats'
        ));
    }
}
