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

        // Build prefetched data in ONE go (4 bulk queries total)
        $prefetchedData = CourseMeeting::buildPrefetchedDataForStudent($student);

        // Enrolled published courses with eager loading
        $courses = $student->enrolledCourses()
            ->where('status', 'published')
            ->with(['teacher', 'meetings' => function ($q) {
                $q->with(['materials.arAssets', 'quizzes', 'assignments']);
            }])
            ->get();

        // Calculate progress per course using prefetchedData
        $coursesWithProgress = $courses->map(function ($course) use ($student, $prefetchedData) {
            $totalMeetings = $course->meetings->count();
            $unlockedMeetings = 0;
            $totalItems = 0;
            $completedItems = 0;

            foreach ($course->meetings as $meeting) {
                $prog = $meeting->getActivityProgressFor($student, $prefetchedData);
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

        // Collect learning activities from enrolled courses using loaded collections
        $allMeetings = $courses->pluck('meetings')->flatten();
        $meetingIds = $allMeetings->pluck('id')->filter()->values();
        $coursesMap = $courses->keyBy('id');

        // Fetch published Quizzes (single query with attempts)
        $allQuizzes = Quiz::whereIn('course_meeting_id', $meetingIds)
            ->where('status', 'published')
            ->with(['meeting', 'attempts' => function ($q) use ($student) {
                $q->where('user_id', $student->id)->where('status', 'completed');
            }])
            ->latest('created_at')
            ->get();

        // Filter Pending Tests & Pending Post-Tests in memory
        $pendingTests = $allQuizzes->filter(function ($quiz) {
            return $quiz->attempts->isEmpty();
        })->take(20)->values();

        $pendingPostTests = $allQuizzes->filter(function ($quiz) {
            return $quiz->type === 'post_test' && $quiz->attempts->isEmpty();
        })->take(5)->values();

        // Fetch published Assignments (single query with submissions)
        $allAssignments = Assignment::whereIn('course_meeting_id', $meetingIds)
            ->where('status', 'published')
            ->with(['meeting', 'submissions' => function ($q) use ($student) {
                $q->where('user_id', $student->id);
            }])
            ->latest('created_at')
            ->get();

        $availableAssignments = $allAssignments->sortBy('deadline')->take(5)->values();
        $unsubmittedAssignmentsCount = $allAssignments->filter(fn($a) => $a->submissions->isEmpty())->count();

        // Recent Meeting accessed / available (from in-memory collection)
        $recentMeeting = $allMeetings->sortBy('meeting_number')->first();

        $pendingTestsCount = $pendingTests->count();
        $totalPendingTasks = $unsubmittedAssignmentsCount + $pendingTestsCount;

        // Calculate Total Progress Percentage Across Courses
        $totalProgressPercentage = $coursesWithProgress->count() > 0 
            ? round($coursesWithProgress->avg('progress_percentage')) 
            : 0;

        // Fetch Recent Materials from enrolled courses (Max 20)
        $recentMaterials = \App\Models\Material::whereIn('course_meeting_id', $meetingIds)
            ->with('meeting')
            ->latest('created_at')
            ->take(20)
            ->get()
            ->map(function ($material) use ($coursesMap) {
                $course = $coursesMap->get($material->meeting->course_id) ?? $material->meeting->course;
                return [
                    'type' => 'materi',
                    'title' => $material->title,
                    'category' => 'Materi Pembelajaran',
                    'course_name' => $course->name ?? 'Course',
                    'meeting_name' => 'Pertemuan ' . ($material->meeting->meeting_number ?? '1'),
                    'created_at' => $material->created_at,
                    'time_formatted' => $material->created_at ? $material->created_at->format('d M Y, H:i') : '-',
                    'diff_time' => $material->created_at ? $material->created_at->diffForHumans() : '',
                    'url' => route('student.courses.show', $course ?? $material->meeting->course_id),
                    'badge_bg' => 'bg-blue-50 text-blue-600 border-blue-200 dark:bg-blue-950/60 dark:text-blue-400 dark:border-blue-800',
                ];
            });

        // Map Recent Assignments List
        $recentAssignmentsList = $allAssignments->take(20)->map(function ($assignment) use ($coursesMap) {
            $course = $coursesMap->get($assignment->meeting->course_id) ?? $assignment->meeting->course;
            $isSubmitted = $assignment->submissions->isNotEmpty();
            return [
                'type' => 'tugas',
                'title' => $assignment->title,
                'category' => 'Tugas Pembelajaran',
                'course_name' => $course->name ?? 'Course',
                'meeting_name' => $assignment->deadline ? 'Deadline: ' . $assignment->deadline->format('d M Y, H:i') : 'Tugas',
                'created_at' => $assignment->created_at,
                'time_formatted' => $assignment->created_at ? $assignment->created_at->format('d M Y, H:i') : '-',
                'diff_time' => $assignment->created_at ? $assignment->created_at->diffForHumans() : '',
                'url' => route('student.assignments.show', $assignment),
                'is_submitted' => $isSubmitted,
                'badge_bg' => 'bg-purple-50 text-purple-600 border-purple-200 dark:bg-purple-950/60 dark:text-purple-400 dark:border-purple-800',
            ];
        });

        // Map Recent Quizzes List
        $recentQuizzes = $allQuizzes->take(20)->map(function ($quiz) use ($coursesMap) {
            $course = $coursesMap->get($quiz->meeting->course_id) ?? $quiz->meeting->course;
            $typeLabel = match($quiz->type) {
                'pre_test' => 'Pre-Test',
                'modul_test' => 'Modul Test',
                'post_test' => 'Post-Test',
                default => strtoupper(str_replace('_', ' ', $quiz->type))
            };
            return [
                'type' => 'kuis',
                'title' => $quiz->title,
                'category' => $typeLabel,
                'course_name' => $course->name ?? 'Course',
                'meeting_name' => 'Pertemuan ' . ($quiz->meeting->meeting_number ?? '1'),
                'created_at' => $quiz->created_at,
                'time_formatted' => $quiz->created_at ? $quiz->created_at->format('d M Y, H:i') : '-',
                'diff_time' => $quiz->created_at ? $quiz->created_at->diffForHumans() : '',
                'url' => route('student.quizzes.show', $quiz),
                'badge_bg' => 'bg-amber-50 text-amber-600 border-amber-200 dark:bg-amber-950/60 dark:text-amber-400 dark:border-amber-800',
            ];
        });

        // Merge and sort all activities by created_at DESC (Max 20 items total)
        $recentActivities = $recentMaterials
            ->concat($recentAssignmentsList)
            ->concat($recentQuizzes)
            ->sortByDesc('created_at')
            ->values()
            ->take(20);

        return view('pages.student.dashboard', [
            'title' => 'Dashboard Mahasiswa',
            'student' => $student,
            'coursesWithProgress' => $coursesWithProgress,
            'pendingTests' => $pendingTests,
            'pendingPreTests' => $pendingTests,
            'availableAssignments' => $availableAssignments,
            'pendingPostTests' => $pendingPostTests,
            'recentMeeting' => $recentMeeting,
            'unsubmittedAssignmentsCount' => $unsubmittedAssignmentsCount,
            'totalPendingTasks' => $totalPendingTasks,
            'totalProgressPercentage' => $totalProgressPercentage,
            'recentActivities' => $recentActivities,
        ]);
    }
}
