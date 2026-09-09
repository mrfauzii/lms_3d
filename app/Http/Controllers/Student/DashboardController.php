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

        // Collect learning activities from enrolled courses completely in memory
        $allMeetings = $courses->pluck('meetings')->flatten();
        $meetingsMap = $allMeetings->keyBy('id');
        $coursesMap = $courses->keyBy('id');

        $completedQuizSet = $prefetchedData['completed_quiz_ids'] ?? [];
        $submittedAssignmentSet = $prefetchedData['submitted_assignment_ids'] ?? [];

        // All published Quizzes in memory
        $allQuizzes = $allMeetings->pluck('quizzes')->flatten()
            ->filter(fn($q) => $q->status === 'published')
            ->sortByDesc('created_at')
            ->values();

        // Filter Pending Tests & Pending Post-Tests in memory using prefetchedData
        $pendingTests = $allQuizzes->filter(function ($quiz) use ($completedQuizSet) {
            return !isset($completedQuizSet[$quiz->id]);
        })->take(20)->values();

        $pendingPostTests = $allQuizzes->filter(function ($quiz) use ($completedQuizSet) {
            return $quiz->type === 'post_test' && !isset($completedQuizSet[$quiz->id]);
        })->take(5)->values();

        // All published Assignments in memory
        $allAssignments = $allMeetings->pluck('assignments')->flatten()
            ->filter(fn($a) => $a->status === 'published')
            ->sortByDesc('created_at')
            ->values();

        $availableAssignments = $allAssignments->sortBy('deadline')->take(5)->values();
        $unsubmittedAssignmentsCount = $allAssignments->filter(fn($a) => !isset($submittedAssignmentSet[$a->id]))->count();

        // Recent Meeting accessed / available (from in-memory collection)
        $recentMeeting = $allMeetings->sortBy('meeting_number')->first();

        $pendingTestsCount = $pendingTests->count();
        $totalPendingTasks = $unsubmittedAssignmentsCount + $pendingTestsCount;

        // Calculate Total Progress Percentage Across Courses
        $totalProgressPercentage = $coursesWithProgress->count() > 0 
            ? round($coursesWithProgress->avg('progress_percentage')) 
            : 0;

        // Extract Recent Materials from in-memory collection (Max 20)
        $recentMaterials = $allMeetings->pluck('materials')->flatten()
            ->sortByDesc('created_at')
            ->take(20)
            ->map(function ($material) use ($coursesMap, $meetingsMap) {
                $meeting = $meetingsMap->get($material->course_meeting_id);
                $course = $meeting ? $coursesMap->get($meeting->course_id) : null;
                return [
                    'type' => 'materi',
                    'title' => $material->title,
                    'category' => 'Materi Pembelajaran',
                    'course_name' => $course->name ?? 'Course',
                    'meeting_name' => 'Pertemuan ' . ($meeting->meeting_number ?? '1'),
                    'created_at' => $material->created_at,
                    'time_formatted' => $material->created_at ? $material->created_at->format('d M Y, H:i') : '-',
                    'diff_time' => $material->created_at ? $material->created_at->diffForHumans() : '',
                    'url' => route('student.courses.show', $course->id ?? ($meeting->course_id ?? 1)),
                    'badge_bg' => 'bg-blue-50 text-blue-600 border-blue-200 dark:bg-blue-950/60 dark:text-blue-400 dark:border-blue-800',
                ];
            });

        // Map Recent Assignments List in memory
        $recentAssignmentsList = $allAssignments->take(20)->map(function ($assignment) use ($coursesMap, $meetingsMap, $submittedAssignmentSet) {
            $meeting = $meetingsMap->get($assignment->course_meeting_id);
            $course = $meeting ? $coursesMap->get($meeting->course_id) : null;
            $isSubmitted = isset($submittedAssignmentSet[$assignment->id]);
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

        // Map Recent Quizzes List in memory
        $recentQuizzes = $allQuizzes->take(20)->map(function ($quiz) use ($coursesMap, $meetingsMap) {
            $meeting = $meetingsMap->get($quiz->course_meeting_id);
            $course = $meeting ? $coursesMap->get($meeting->course_id) : null;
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
                'meeting_name' => 'Pertemuan ' . ($meeting->meeting_number ?? '1'),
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
