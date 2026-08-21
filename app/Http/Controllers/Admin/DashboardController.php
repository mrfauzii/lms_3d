<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArAsset;
use App\Models\ArAssetView;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\MaterialView;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalDosen = User::where('role', 'dosen')->count();
        $totalStudents = User::where('role', 'mahasiswa')->count();

        $totalCourses = Course::count();
        $totalArAssets = ArAsset::count();
        $sharedArAssets = ArAsset::where('visibility', 'shared')->count();
        $privateArAssets = ArAsset::where('visibility', 'private')->count();

        $totalQuizzes = Quiz::count();
        $totalQuizAttempts = QuizAttempt::count();
        $totalAssignments = Assignment::count();
        $totalSubmissions = AssignmentSubmission::count();
        $totalArViews = ArAssetView::count();
        $totalMaterialViews = MaterialView::count();

        // Recent users
        $recentUsers = User::latest()->take(6)->get();

        // Recent courses with teacher and student count
        $recentCourses = Course::with(['teacher'])
            ->withCount('enrolledStudents')
            ->latest()
            ->take(5)
            ->get();

        // Recent AR assets
        $recentArAssets = ArAsset::with('owner')
            ->latest()
            ->take(5)
            ->get();

        // Recent student activities (quiz attempts, submissions, AR interactions)
        $recentAttempts = QuizAttempt::with(['student', 'quiz'])
            ->latest('completed_at')
            ->take(4)
            ->get();

        $recentSubmissions = AssignmentSubmission::with(['student', 'assignment'])
            ->latest('submitted_at')
            ->take(4)
            ->get();

        return view('pages.admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalDosen',
            'totalStudents',
            'totalCourses',
            'totalArAssets',
            'sharedArAssets',
            'privateArAssets',
            'totalQuizzes',
            'totalQuizAttempts',
            'totalAssignments',
            'totalSubmissions',
            'totalArViews',
            'totalMaterialViews',
            'recentUsers',
            'recentCourses',
            'recentArAssets',
            'recentAttempts',
            'recentSubmissions'
        ));
    }
}
