<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\ArAsset;
use App\Models\Course;
use App\Models\CourseMeeting;
use App\Models\QuestionBank;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    private function ensureAuth()
    {
        if (!Auth::check()) {
            abort(401, 'Silakan login terlebih dahulu.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureAuth();

        $user = Auth::user();

        // Get IDs of courses this dosen owns OR co-teaches
        $allCourseIds = $user->getAllTeachingCourseIds();

        $query = Course::whereIn('id', $allCourseIds);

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

        $courses = $query->with(['teacher'])->withCount('meetings')->orderBy('created_at', 'desc')->paginate(9)->withQueryString();

        return view('pages.dosen.courses.index', [
            'title' => 'Daftar Mata Kuliah',
            'courses' => $courses,
            'filters' => $request->all(),
        ]);
    }

    public function create()
    {
        $this->ensureAuth();

        return view('pages.dosen.courses.create', [
            'title' => 'Buat Course Baru',
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureAuth();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:courses,code'],
            'semester_level' => ['required', 'integer', 'min:1', 'max:8'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'academic_year' => ['required', 'string', 'max:20'],
            'academic_term' => ['required', 'in:ganjil,genap'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $validated['teacher_id'] = Auth::id();

        $course = Course::create($validated);

        for ($i = 1; $i <= 16; $i++) {
            CourseMeeting::create([
                'course_id' => $course->id,
                'meeting_number' => $i,
                'title' => "Pertemuan {$i}",
                'description' => "Materi dan topik pembelajaran untuk Pertemuan {$i}.",
            ]);
        }

        $course->ensurePrePostTestExists();

        return redirect()->route('dosen.courses.show', $course)->with('success', "Course '{$course->name}' berhasil dibuat dengan 16 pertemuan!");
    }

    public function show(Course $course)
    {
        $this->ensureAuth();
        $this->authorizeCourse($course);

        $course->ensurePrePostTestExists();

        $course->load([
            'teacher',
            'students',
            'questionBanks',
            'courseTeachers.user',
            'meetings' => function ($q) {
                $q->with(['materials.arAssets', 'quizzes.questions', 'quizzes.attempts.student', 'assignments.submissions.student', 'attendanceSession.records.student', 'questionBanks']);
            }
        ]);

        $availableArAssets = ArAsset::where('user_id', Auth::id())
            ->orWhere('visibility', 'shared')
            ->orderBy('title')
            ->get();

        $allCourseQuestionBanks = QuestionBank::where('course_id', $course->id)->with('meeting')->latest()->get();

        return view('pages.dosen.courses.show', [
            'title' => "Detail Course: {$course->name}",
            'course' => $course,
            'availableArAssets' => $availableArAssets,
            'allCourseQuestionBanks' => $allCourseQuestionBanks,
        ]);
    }

    public function edit(Course $course)
    {
        $this->ensureAuth();
        $this->authorizeCourse($course);

        return view('pages.dosen.courses.edit', [
            'title' => "Edit Course: {$course->name}",
            'course' => $course,
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $this->ensureAuth();
        $this->authorizeCourse($course);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:courses,code,' . $course->id],
            'semester_level' => ['required', 'integer', 'min:1', 'max:8'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'academic_year' => ['required', 'string', 'max:20'],
            'academic_term' => ['required', 'in:ganjil,genap'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $course->update($validated);

        return redirect()->route('dosen.courses.show', $course)->with('success', 'Data course berhasil diperbarui!');
    }

    public function destroy(Course $course)
    {
        $this->ensureAuth();
        $this->authorizeCourse($course);

        if ($course->teacher_id !== Auth::id()) {
            return back()->with('error', 'Hanya koordinator/pemilik mata kuliah yang dapat menghapus mata kuliah ini.');
        }

        $course->delete();

        return redirect()->route('dosen.courses.index')->with('success', "Course '{$course->name}' berhasil dihapus.");
    }

    public function toggleStudentGroup(Request $request, Course $course, User $student)
    {
        $this->ensureAuth();
        $this->authorizeCourse($course);

        $currentGroup = $course->students()->where('user_id', $student->id)->first()?->pivot->group ?? 'eksperimen';
        $newGroup = $currentGroup === 'kontrol' ? 'eksperimen' : 'kontrol';

        $course->students()->updateExistingPivot($student->id, ['group' => $newGroup]);

        return back()->with('success', "Kelompok riset {$student->name} berhasil diubah menjadi Kelas " . ucfirst($newGroup));
    }

    /**
     * Generate paired Pre-Test and Post-Test with identical question set from Bank Soal.
     * This is a one-time operation — once generated, it cannot be regenerated.
     */
    public function generatePrePostTest(Request $request, Course $course)
    {
        $this->ensureAuth();
        $this->authorizeCourse($course);

        // Guard: only allow one-time generation
        $existingPreTest = Quiz::where('course_id', $course->id)->where('type', 'pre_test')->first();
        $existingPostTest = Quiz::where('course_id', $course->id)->where('type', 'post_test')->first();

        if ($existingPreTest || $existingPostTest) {
            return back()->with('error', 'Pre-Test & Post-Test untuk mata kuliah ini sudah pernah di-generate. Fitur ini hanya bisa digunakan 1 kali per mata kuliah.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:180'],
            'questions_per_module' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $course->load('meetings');
        $questionsPerModule = (int) $validated['questions_per_module'];

        // Sample questions proportionally from each meeting/module
        $selectedQuestions = collect();

        foreach ($course->meetings as $meeting) {
            $meetingQuestions = QuestionBank::where('course_id', $course->id)
                ->where('course_meeting_id', $meeting->id)
                ->inRandomOrder()
                ->take($questionsPerModule)
                ->get();

            // Fallback if not enough questions bound to specific meeting
            if ($meetingQuestions->count() < $questionsPerModule) {
                $additional = QuestionBank::where('course_id', $course->id)
                    ->whereNotIn('id', $selectedQuestions->pluck('id')->concat($meetingQuestions->pluck('id')))
                    ->inRandomOrder()
                    ->take($questionsPerModule - $meetingQuestions->count())
                    ->get();
                $meetingQuestions = $meetingQuestions->concat($additional);
            }

            $selectedQuestions = $selectedQuestions->concat($meetingQuestions);
        }

        // Fallback if no questions bound to meetings: get from general course pool
        if ($selectedQuestions->isEmpty()) {
            $selectedQuestions = QuestionBank::where('course_id', $course->id)
                ->inRandomOrder()
                ->take(10)
                ->get();
        }

        if ($selectedQuestions->isEmpty()) {
            return back()->with('error', 'Bank Soal untuk mata kuliah ini belum memiliki soal. Silakan tambahkan soal terlebih dahulu di halaman Bank Soal.');
        }

        // Create Pre-Test (assigned to first meeting)
        $preTest = Quiz::create([
            'course_id' => $course->id,
            'course_meeting_id' => $course->meetings->first()?->id,
            'title' => 'Pre-Test: ' . $validated['title'],
            'description' => 'Pre-test terpadu untuk mengukur pemahaman awal mahasiswa sebelum pembelajaran.',
            'type' => 'pre_test',
            'duration_minutes' => $validated['duration_minutes'],
            'max_attempts' => 1,
            'status' => 'published',
        ]);

        foreach ($selectedQuestions as $qb) {
            QuizQuestion::create([
                'quiz_id' => $preTest->id,
                'type' => 'multiple_choice',
                'question' => $qb->question,
                'options' => $qb->options,
                'correct_answers' => $qb->correct_answers,
                'explanation' => $qb->explanation,
                'weight' => $qb->weight ?? 5,
            ]);
            $qb->increment('usage_count');
        }

        // Create Post-Test paired with Pre-Test (assigned to last meeting)
        $postTest = Quiz::create([
            'course_id' => $course->id,
            'course_meeting_id' => $course->meetings->last()?->id,
            'parent_quiz_id' => $preTest->id,
            'title' => 'Post-Test: ' . $validated['title'],
            'description' => 'Post-test terpadu untuk mengukur hasil akhir pembelajaran mahasiswa.',
            'type' => 'post_test',
            'duration_minutes' => $validated['duration_minutes'],
            'max_attempts' => 1,
            'status' => 'published',
        ]);

        $postTest->syncQuestionsFromParent();

        return back()->with('success', 'Pre-Test dan Post-Test terpadu berhasil di-generate dengan ' . $selectedQuestions->count() . ' soal yang 100% identik! Pre-Test di Pertemuan 1, Post-Test di Pertemuan ' . $course->meetings->last()?->meeting_number . '.');
    }

    private function authorizeCourse(Course $course)
    {
        if (!Auth::check()) {
            abort(403);
        }

        $user = Auth::user();

        if ($user->role === 'mahasiswa') {
            abort(403, 'Anda tidak memiliki akses untuk mengelola course ini.');
        }

        // Allow course owner and co-teachers
        if ($course->teacher_id !== $user->id && !$course->isTeacher($user)) {
            abort(403, 'Anda tidak memiliki akses untuk mengelola course ini.');
        }
    }
}
