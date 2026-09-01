<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseMeeting;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $teacherId = $request->query('teacher_id');
        $academicTerm = $request->query('academic_term');
        $academicYear = $request->query('academic_year');

        $query = Course::with(['teacher'])->withCount(['enrolledStudents', 'meetings']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($teacherId && $teacherId !== 'semua') {
            $query->where('teacher_id', $teacherId);
        }

        if ($academicTerm && $academicTerm !== 'semua') {
            $query->where('academic_term', $academicTerm);
        }

        if ($academicYear && $academicYear !== 'semua') {
            $query->where('academic_year', $academicYear);
        }

        $courses = $query->latest()->paginate(10)->withQueryString();
        $teachers = User::where('role', 'dosen')->orderBy('name')->get();

        $stats = [
            'total_courses' => Course::count(),
            'total_enrollments' => \DB::table('course_user')->count(),
            'total_teachers' => Course::distinct('teacher_id')->count('teacher_id'),
        ];

        return view('pages.admin.courses.index', compact('courses', 'teachers', 'stats', 'search', 'teacherId', 'academicTerm', 'academicYear'));
    }

    public function create()
    {
        $teachers = User::where('role', 'dosen')->orderBy('name')->get();
        return view('pages.admin.courses.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:courses,code'],
            'teacher_id' => ['required', 'exists:users,id'],
            'semester_level' => ['required', 'integer', 'min:1', 'max:8'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'academic_year' => ['required', 'string', 'max:20'],
            'academic_term' => ['required', 'in:ganjil,genap'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $course = Course::create($validated);

        // Automatically create 16 meetings
        for ($i = 1; $i <= 16; $i++) {
            CourseMeeting::create([
                'course_id' => $course->id,
                'meeting_number' => $i,
                'title' => "Pertemuan {$i}",
                'description' => "Materi dan topik perkuliahan untuk Pertemuan {$i}.",
            ]);
        }

        $course->ensurePrePostTestExists();

        return redirect()->route('admin.courses.index')->with('success', "Mata kuliah '{$course->name}' ({$course->code}) berhasil dibuat dengan 16 pertemuan!");
    }

    public function edit(Course $course)
    {
        $teachers = User::where('role', 'dosen')->orderBy('name')->get();
        return view('pages.admin.courses.edit', compact('course', 'teachers'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:courses,code,' . $course->id],
            'teacher_id' => ['required', 'exists:users,id'],
            'semester_level' => ['required', 'integer', 'min:1', 'max:8'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'academic_year' => ['required', 'string', 'max:20'],
            'academic_term' => ['required', 'in:ganjil,genap'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $course->update($validated);

        return redirect()->route('admin.courses.index')->with('success', "Data mata kuliah '{$course->name}' berhasil diperbarui!");
    }

    public function destroy(Course $course)
    {
        $name = $course->name;
        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', "Mata kuliah '{$name}' berhasil dihapus dari sistem.");
    }

    public function enrollment(Course $course)
    {
        $course->load(['teacher', 'enrolledStudents']);

        // Available students (students not yet enrolled in this course)
        $enrolledIds = $course->enrolledStudents->pluck('id')->toArray();
        $availableStudents = User::where('role', 'mahasiswa')
            ->whereNotIn('id', $enrolledIds)
            ->orderBy('name')
            ->get();

        return view('pages.admin.courses.enrollment', compact('course', 'availableStudents'));
    }

    public function storeEnrollment(Request $request, Course $course)
    {
        $validated = $request->validate([
            'student_ids' => ['required', 'array'],
            'student_ids.*' => ['exists:users,id'],
        ]);

        $course->enrolledStudents()->syncWithoutDetaching($validated['student_ids']);

        $count = count($validated['student_ids']);
        return back()->with('success', "Berhasil menambahkan {$count} mahasiswa ke mata kuliah '{$course->name}'!");
    }

    public function destroyEnrollment(Course $course, User $student)
    {
        $course->enrolledStudents()->detach($student->id);

        return back()->with('success', "Mahasiswa {$student->name} berhasil dilepas dari mata kuliah '{$course->name}'.");
    }
}
