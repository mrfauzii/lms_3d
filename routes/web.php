<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dosen\DashboardController;
use App\Http\Controllers\Dosen\CourseController;
use App\Http\Controllers\Dosen\CourseMeetingController;
use App\Http\Controllers\Dosen\MaterialController;
use App\Http\Controllers\Dosen\QuizController;
use App\Http\Controllers\Dosen\AssignmentController;
use App\Http\Controllers\Dosen\AttendanceController;
use App\Http\Controllers\Dosen\ArAssetController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

// Redirect root to dosen dashboard or signin
Route::get('/', function () {
    if (!Auth::check()) {
        $dosen = User::where('role', 'dosen')->first();
        if ($dosen) {
            Auth::login($dosen);
        }
    }
    return redirect()->route('dosen.dashboard');
})->name('dashboard');

// Auth routes
Route::get('/signin', [AuthController::class, 'showSignin'])->name('signin');
Route::post('/signin', [AuthController::class, 'signin']);
Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route group for Dosen LMS
Route::middleware(['web'])->prefix('dosen')->name('dosen.')->group(function () {

    // Dosen Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Modul 1 & 2: Course & Course Detail
    Route::resource('courses', CourseController::class);

    // Meetings update
    Route::put('/courses/{course}/meetings/{meeting}', [CourseMeetingController::class, 'update'])->name('courses.meetings.update');

    // Materials
    Route::post('/meetings/{meeting}/materials', [MaterialController::class, 'store'])->name('meetings.materials.store');
    Route::put('/materials/{material}', [MaterialController::class, 'update'])->name('materials.update');
    Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');
    Route::post('/materials/{material}/attach-ar', [MaterialController::class, 'attachAr'])->name('materials.attach-ar');
    Route::delete('/materials/{material}/detach-ar/{arAsset}', [MaterialController::class, 'detachAr'])->name('materials.detach-ar');
    Route::get('/materials/{material}/download', [MaterialController::class, 'download'])->name('materials.download');

    // Quizzes & Questions
    Route::post('/meetings/{meeting}/quizzes', [QuizController::class, 'store'])->name('meetings.quizzes.store');
    Route::put('/quizzes/{quiz}', [QuizController::class, 'update'])->name('quizzes.update');
    Route::delete('/quizzes/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::post('/quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::put('/questions/{question}', [QuizController::class, 'updateQuestion'])->name('questions.update');
    Route::delete('/questions/{question}', [QuizController::class, 'destroyQuestion'])->name('questions.destroy');

    // Assignments
    Route::post('/meetings/{meeting}/assignments', [AssignmentController::class, 'store'])->name('meetings.assignments.store');
    Route::put('/assignments/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('/assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::get('/assignments/{assignment}/download', [AssignmentController::class, 'download'])->name('assignments.download');

    // Attendance
    Route::post('/meetings/{meeting}/attendance', [AttendanceController::class, 'store'])->name('meetings.attendance.store');
    Route::post('/attendance/{session}/toggle', [AttendanceController::class, 'toggle'])->name('attendance.toggle');
    Route::put('/attendance/records/{record}', [AttendanceController::class, 'updateRecord'])->name('attendance.records.update');

    // Modul 3: AR Assets Library
    Route::resource('ar-assets', ArAssetController::class);
    Route::get('/ar-assets/{arAsset}/download/{type}', [ArAssetController::class, 'downloadFile'])->name('ar-assets.download');
});

// Extra template routes
Route::get('/calendar', fn () => view('pages.calender', ['title' => 'Calendar']))->name('calendar');
Route::get('/profile', fn () => view('pages.profile', ['title' => 'Profile']))->name('profile');
