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
use App\Http\Controllers\Dosen\QuestionBankController;
use App\Http\Controllers\Dosen\QuestionBankCollectionController;
use App\Http\Controllers\Dosen\CourseTeacherController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\MeetingController as StudentMeetingController;
use App\Http\Controllers\Student\QuizController as StudentQuizController;
use App\Http\Controllers\Student\AssignmentController as StudentAssignmentController;
use App\Http\Controllers\Student\ArViewerController as StudentArViewerController;
use App\Http\Controllers\Student\ProgressController as StudentProgressController;
use App\Http\Controllers\Student\ProfileController as StudentProfileController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\ArAssetController as AdminArAssetController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;

// Route untuk meng-import data asli dari localhost (lms_database.sql) ke Aiven
Route::get('/import-sql', function () {
    try {
        $sqlPath = base_path('lms_database.sql');
        if (!file_exists($sqlPath)) {
            return response()->json(['status' => 'error', 'message' => 'File lms_database.sql tidak ditemukan.'], 404);
        }
        $sql = file_get_contents($sqlPath);
        \Illuminate\Support\Facades\DB::unprepared($sql);
        return response()->json([
            'status' => 'success',
            'message' => 'Database lokal asli (lms_database.sql) berhasil di-import sempurna ke Aiven.io!'
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'error_message' => $e->getMessage()
        ], 200);
    }
});

// Redirect root to dashboard based on role or to signin
Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('signin');
    }
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    if (Auth::user()->isMahasiswa()) {
        return redirect()->route('student.dashboard');
    }
    return redirect()->route('dosen.dashboard');
})->name('dashboard');

// Auth routes
Route::get('/signin', [AuthController::class, 'showSignin'])->name('signin');
Route::post('/signin', [AuthController::class, 'signin']);
Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route group for Admin LMS
Route::middleware(['web', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Users Management
    Route::resource('users', AdminUserController::class)->except(['create', 'edit', 'show']);
    Route::post('/users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');

    // Courses & Enrollment Management
    Route::resource('courses', AdminCourseController::class);
    Route::get('/courses/{course}/enrollment', [AdminCourseController::class, 'enrollment'])->name('courses.enrollment');
    Route::post('/courses/{course}/enrollment', [AdminCourseController::class, 'storeEnrollment'])->name('courses.enrollment.store');
    Route::delete('/courses/{course}/enrollment/{student}', [AdminCourseController::class, 'destroyEnrollment'])->name('courses.enrollment.destroy');

    // Global AR Assets Library
    Route::get('/ar-assets', [AdminArAssetController::class, 'index'])->name('ar-assets.index');
    Route::post('/ar-assets/{arAsset}/toggle-visibility', [AdminArAssetController::class, 'toggleVisibility'])->name('ar-assets.toggle-visibility');
    Route::get('/ar-assets/{arAsset}/download/{type}', [AdminArAssetController::class, 'download'])->name('ar-assets.download');
    Route::delete('/ar-assets/{arAsset}', [AdminArAssetController::class, 'destroy'])->name('ar-assets.destroy');

    // Reports & Activity Logs
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
});

// Route group for Mahasiswa LMS
Route::middleware(['web', 'role:mahasiswa'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

    // Course & Meetings
    Route::get('/courses', [StudentCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [StudentCourseController::class, 'show'])->name('courses.show');
    Route::get('/meetings/{meeting}', [StudentMeetingController::class, 'show'])->name('meetings.show');
    Route::get('/materials/{material}/download', [StudentMeetingController::class, 'downloadMaterial'])->name('materials.download');

    // Quizzes (Pre-Test & Post-Test, UTS, UAS, Quiz)
    Route::get('/quizzes/{quiz}', [StudentQuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/passcode', [StudentQuizController::class, 'verifyPasscode'])->name('quizzes.verify-passcode');
    Route::post('/quizzes/{quiz}/auto-save', [StudentQuizController::class, 'autoSave'])->name('quizzes.auto-save');
    Route::post('/quizzes/{quiz}/submit', [StudentQuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/{quiz}/review/{attempt?}', [StudentQuizController::class, 'review'])->name('quizzes.review');

    // Assignments
    Route::get('/assignments', [StudentAssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/{assignment}', [StudentAssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/assignments/{assignment}/submit', [StudentAssignmentController::class, 'submit'])->name('assignments.submit');
    Route::get('/assignments/{assignment}/download', [StudentAssignmentController::class, 'downloadAttachment'])->name('assignments.download');

    // AR Learning
    Route::get('/ar-camera-frame', [StudentArViewerController::class, 'cameraFrame'])->name('ar.camera-frame');
    Route::get('/ar/{arAsset}', [StudentArViewerController::class, 'show'])->name('ar.show');
    Route::post('/ar/{arAsset}/log-interaction', [StudentArViewerController::class, 'logInteraction'])->name('ar.log-interaction');
    Route::get('/ar/{arAsset}/download/{type}', [StudentArViewerController::class, 'downloadFile'])->name('ar.download');

    // Progress & Profile
    Route::get('/progress', [StudentProgressController::class, 'index'])->name('progress');
    Route::get('/profile', [StudentProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [StudentProfileController::class, 'update'])->name('profile.update');
});

// Route group for Dosen LMS
Route::middleware(['web', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {

    // Dosen Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Modul 1 & 2: Course & Course Detail
    Route::resource('courses', CourseController::class);
    Route::post('/courses/{course}/generate-pre-post-test', [CourseController::class, 'generatePrePostTest'])->name('courses.generate-pre-post-test');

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
    Route::get('/quizzes/{quiz}/export', [QuizController::class, 'exportResults'])->name('quizzes.export');
    Route::get('/courses/{course}/research-matrix/export', [QuizController::class, 'exportResearchMatrix'])->name('courses.research-matrix.export');
    Route::post('/courses/{course}/enrollments/{student}/toggle-group', [CourseController::class, 'toggleStudentGroup'])->name('courses.enrollments.toggle-group');
    Route::post('/quizzes/{quiz}/import-questions', [QuizController::class, 'importQuestions'])->name('quizzes.import-questions');
    Route::post('/quizzes/{quiz}/equalize-weights', [QuizController::class, 'equalizeWeights'])->name('quizzes.equalize-weights');
    Route::post('/quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::post('/quizzes/{quiz}/sync-questions', [QuizController::class, 'syncQuestions'])->name('quizzes.sync-questions');
    Route::put('/questions/{question}', [QuizController::class, 'updateQuestion'])->name('questions.update');
    Route::delete('/questions/{question}', [QuizController::class, 'destroyQuestion'])->name('questions.destroy');
    Route::post('/attempts/{attempt}/grade', [QuizController::class, 'gradeAttempt'])->name('attempts.grade');

    // Assignments
    Route::post('/meetings/{meeting}/assignments', [AssignmentController::class, 'store'])->name('meetings.assignments.store');
    Route::put('/assignments/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('/assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::get('/assignments/{assignment}/download', [AssignmentController::class, 'download'])->name('assignments.download');
    Route::post('/submissions/{submission}/grade', [AssignmentController::class, 'gradeSubmission'])->name('submissions.grade');
    Route::get('/submissions/{submission}/download', [AssignmentController::class, 'downloadSubmission'])->name('submissions.download');

    // Attendance
    Route::post('/meetings/{meeting}/attendance', [AttendanceController::class, 'store'])->name('meetings.attendance.store');
    Route::post('/attendance/{session}/toggle', [AttendanceController::class, 'toggle'])->name('attendance.toggle');
    Route::put('/attendance/records/{record}', [AttendanceController::class, 'updateRecord'])->name('attendance.records.update');

    // Modul 3: AR Assets Library
    Route::resource('ar-assets', ArAssetController::class);
    Route::get('/ar-assets/{arAsset}/download/{type}', [ArAssetController::class, 'downloadFile'])->name('ar-assets.download');

    // Modul 4: Question Bank (Bank Soal) & Collections
    Route::resource('question-banks', QuestionBankController::class)->except(['create', 'edit', 'show']);
    Route::post('/question-banks/copy-to-quiz', [QuestionBankController::class, 'copyToQuiz'])->name('question-banks.copy-to-quiz');
    Route::post('/question-banks/import-file', [QuestionBankController::class, 'importFile'])->name('question-banks.import-file');
    Route::get('/question-banks/download-template', [QuestionBankController::class, 'downloadTemplate'])->name('question-banks.download-template');
    Route::post('/question-banks/{questionBank}/review', [QuestionBankController::class, 'review'])->name('question-banks.review');
    Route::post('/question-banks/bulk-action', [QuestionBankController::class, 'bulkAction'])->name('question-banks.bulk-action');
    Route::post('/question-banks/{questionBank}/duplicate', [QuestionBankController::class, 'duplicate'])->name('question-banks.duplicate');
    Route::post('/question-banks/random-sample', [QuestionBankController::class, 'randomSample'])->name('question-banks.random-sample');
    Route::get('/question-banks/{questionBank}/item-analysis', [QuestionBankController::class, 'itemAnalysis'])->name('question-banks.item-analysis');

    // Team Teaching
    Route::get('/courses/{course}/team', [CourseTeacherController::class, 'index'])->name('courses.team.index');
    Route::post('/courses/{course}/team', [CourseTeacherController::class, 'store'])->name('courses.team.store');
    Route::put('/course-teachers/{courseTeacher}', [CourseTeacherController::class, 'update'])->name('course-teachers.update');
    Route::delete('/course-teachers/{courseTeacher}', [CourseTeacherController::class, 'destroy'])->name('course-teachers.destroy');
});

// Profile routes (All roles)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
