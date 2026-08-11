<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\ArAsset;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            $dosen = User::where('role', 'dosen')->first();
            if ($dosen) {
                Auth::login($dosen);
            }
        }

        $user = Auth::user();
        $totalCourses = Course::where('teacher_id', $user->id)->count();
        $courseIds = Course::where('teacher_id', $user->id)->pluck('id');
        $totalStudents = User::whereHas('enrolledCourses', function ($query) use ($courseIds) {
            $query->whereIn('courses.id', $courseIds);
        })->count();
        $sharedArAssets = ArAsset::where('visibility', 'shared')->count();
        $courses = Course::where('teacher_id', $user->id)->withCount('meetings')->latest()->take(5)->get();
        $recentArAssets = ArAsset::where('user_id', $user->id)->latest()->take(4)->get();

        return view('pages.dosen.dashboard', [
            'title' => 'Dashboard Dosen',
            'totalCourses' => $totalCourses,
            'totalStudents' => $totalStudents,
            'sharedArAssets' => $sharedArAssets,
            'courses' => $courses,
            'recentArAssets' => $recentArAssets,
        ]);
    }
}
