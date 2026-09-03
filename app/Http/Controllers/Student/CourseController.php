<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseMeeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $student = Auth::user();
        $prefetchedData = CourseMeeting::buildPrefetchedDataForStudent($student);

        $query = $student->enrolledCourses()
            ->where('status', 'published')
            ->with(['teacher', 'meetings' => function ($q) {
                $q->with(['materials.arAssets', 'quizzes', 'assignments']);
            }]);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('academic_term') && $request->input('academic_term') !== 'semua') {
            $query->where('academic_term', $request->input('academic_term'));
        }

        if ($request->filled('academic_year') && $request->input('academic_year') !== 'semua') {
            $query->where('academic_year', $request->input('academic_year'));
        }

        $courses = $query->paginate(9)->withQueryString();

        // Map progress for paginated courses
        $courses->getCollection()->transform(function ($course) use ($student, $prefetchedData) {
            $totalItems = 0;
            $completedItems = 0;
            $unlockedMeetings = 0;

            foreach ($course->meetings as $meeting) {
                $activityProgress = $meeting->getActivityProgressFor($student, $prefetchedData);
                $totalItems += $activityProgress['total_items'];
                $completedItems += $activityProgress['completed_items'];

                if ($activityProgress['is_unlocked']) {
                    $unlockedMeetings++;
                }
            }

            $course->progress_percentage = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;
            $course->unlocked_count = $unlockedMeetings;
            $course->total_meetings_count = $course->meetings->count();

            return $course;
        });

        // Filter dropdown options
        $academicYears = Course::select('academic_year')->distinct()->pluck('academic_year');

        return view('pages.student.courses.index', [
            'title' => 'Course Saya',
            'courses' => $courses,
            'filters' => $request->all(),
            'academicYears' => $academicYears,
        ]);
    }

    public function show(Course $course)
    {
        $student = Auth::user();

        // Check if student is enrolled in this course
        if (!$student->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'Anda belum terdaftar pada course ini.');
        }

        $course->load([
            'teacher',
            'meetings' => function ($q) {
                $q->with(['materials.arAssets', 'quizzes.questions', 'assignments.submissions', 'attendanceSession']);
            }
        ]);

        $prefetchedData = CourseMeeting::buildPrefetchedDataForStudent($student);

        $totalMeetings = $course->meetings->count();
        $unlockedMeetings = 0;
        $totalCourseItems = 0;
        $completedCourseItems = 0;

        $meetingsStatus = $course->meetings->map(function ($meeting) use ($student, $prefetchedData, &$unlockedMeetings, &$totalCourseItems, &$completedCourseItems) {
            $isUnlocked = $meeting->isUnlockedFor($student, $prefetchedData);
            $activityProgress = $meeting->getActivityProgressFor($student, $prefetchedData);

            if ($isUnlocked) {
                $unlockedMeetings++;
                // Auto-mark text-only materials (without file_path) as viewed for unlocked meetings
                foreach ($meeting->materials as $mat) {
                    if (!$mat->file_path && !isset($prefetchedData['material_view_ids'][$mat->id])) {
                        \App\Models\MaterialView::firstOrCreate([
                            'user_id' => $student->id,
                            'material_id' => $mat->id,
                        ]);
                    }
                }
            }

            $totalCourseItems += $activityProgress['total_items'];
            $completedCourseItems += $activityProgress['completed_items'];

            $preTest = $meeting->quizzes->where('type', 'pre_test')->first();
            $postTest = $meeting->quizzes->where('type', 'post_test')->first();

            $assignmentsWithStatus = $meeting->assignments->where('status', 'published')->map(function ($assignment) use ($student) {
                $submission = $assignment->submissionFor($student);

                return [
                    'assignment' => $assignment,
                    'is_submitted' => $submission !== null,
                    'submission' => $submission,
                ];
            });

            return [
                'meeting' => $meeting,
                'is_unlocked' => $isUnlocked,
                'status_label' => $activityProgress['status_label'],
                'activity_progress' => $activityProgress,
                'preTest' => $preTest,
                'postTest' => $postTest,
                'assignmentsWithStatus' => $assignmentsWithStatus,
            ];
        });

        $progressPercentage = $totalCourseItems > 0 ? round(($completedCourseItems / $totalCourseItems) * 100) : 0;

        return view('pages.student.courses.show', [
            'title' => "Detail Course: {$course->name}",
            'course' => $course,
            'meetingsStatus' => $meetingsStatus,
            'progressPercentage' => $progressPercentage,
            'unlockedMeetings' => $unlockedMeetings,
            'totalMeetings' => $totalMeetings,
        ]);
    }
}
