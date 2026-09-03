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
        $user = Auth::user();
        if (!$user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        $myCourseIds = $user->getAllTeachingCourseIds();
        $myCoursesQuery = Course::whereIn('id', $myCourseIds);

        $totalCourses = (clone $myCoursesQuery)->count();
        $totalStudents = !empty($myCourseIds) 
            ? \Illuminate\Support\Facades\DB::table('course_user')->whereIn('course_id', $myCourseIds)->distinct()->count('user_id') 
            : 0;

        $sharedArAssets = ArAsset::where('visibility', 'shared')->count();
        $courses = (clone $myCoursesQuery)->withCount('meetings')->latest()->take(5)->get();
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
