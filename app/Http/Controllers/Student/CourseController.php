<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $student = Auth::user();

        $query = $student->enrolledCourses()
            ->where('status', 'published')
            ->with(['teacher', 'meetings']);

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
        $courses->getCollection()->transform(function ($course) use ($student) {
            $totalMeetings = $course->meetings->count();
            $unlockedMeetings = 0;
            $completedMeetings = 0;

            foreach ($course->meetings as $meeting) {
                if ($meeting->isUnlockedFor($student)) {
                    $unlockedMeetings++;
                }
            }

            $course->progress_percentage = $totalMeetings > 0 ? round(($unlockedMeetings / $totalMeetings) * 100) : 0;
            $course->unlocked_count = $unlockedMeetings;
            $course->total_meetings_count = $totalMeetings;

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
                $q->with(['materials.arAssets', 'quizzes', 'assignments']);
            }
        ]);

        $totalMeetings = $course->meetings->count();
        $unlockedMeetings = 0;

        $meetingsStatus = $course->meetings->map(function ($meeting) use ($student, &$unlockedMeetings) {
            $isUnlocked = $meeting->isUnlockedFor($student);
            if ($isUnlocked) {
                $unlockedMeetings++;
            }

            // Determine meeting status:
            // "✓ Selesai" if pre-test done (if required) & materials or assignment submitted
            // "🔓 Tersedia" if unlocked
            // "🔒 Terkunci" if locked
            $statusLabel = 'locked';
            if ($isUnlocked) {
                $statusLabel = 'unlocked';

                // Check if all available activities in meeting are completed
                $preTest = $meeting->quizzes->where('type', 'pre_test')->first();
                $preTestDone = !$preTest || $preTest->isCompletedBy($student);

                if ($preTestDone) {
                    $statusLabel = 'completed';
                }
            }

            return [
                'meeting' => $meeting,
                'is_unlocked' => $isUnlocked,
                'status_label' => $statusLabel,
            ];
        });

        $progressPercentage = $totalMeetings > 0 ? round(($unlockedMeetings / $totalMeetings) * 100) : 0;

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
