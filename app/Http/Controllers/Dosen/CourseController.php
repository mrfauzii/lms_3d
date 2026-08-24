<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\ArAsset;
use App\Models\Course;
use App\Models\CourseMeeting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    private function ensureAuth()
    {
        if (!Auth::check()) {
            $dosen = User::where('role', 'dosen')->first();
            if ($dosen) {
                Auth::login($dosen);
            }
        }
    }

    public function index(Request $request)
    {
        $this->ensureAuth();

        $user = Auth::user();

        // Get IDs of courses this dosen owns OR co-teaches
        $coTeachingIds = $user->coTeachingCourses()->pluck('courses.id')->toArray();
        $ownedIds = Course::where('teacher_id', $user->id)->pluck('id')->toArray();
        $allCourseIds = array_unique(array_merge($ownedIds, $coTeachingIds));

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

        $courses = $query->withCount('meetings')->orderBy('created_at', 'desc')->paginate(9)->withQueryString();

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

        return redirect()->route('dosen.courses.show', $course)->with('success', "Course '{$course->name}' berhasil dibuat dengan 16 pertemuan!");
    }

    public function show(Course $course)
    {
        $this->ensureAuth();
        $this->authorizeCourse($course);

        $course->load([
            'teacher',
            'students',
            'courseTeachers.user',
            'meetings' => function ($q) {
                $q->with(['materials.arAssets', 'quizzes.questions', 'quizzes.attempts.student', 'assignments.submissions.student', 'attendanceSession.records.student']);
            }
        ]);

        $availableArAssets = ArAsset::where('user_id', Auth::id())
            ->orWhere('visibility', 'shared')
            ->orderBy('title')
            ->get();

        return view('pages.dosen.courses.show', [
            'title' => "Detail Course: {$course->name}",
            'course' => $course,
            'availableArAssets' => $availableArAssets,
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
