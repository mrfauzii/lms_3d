<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseTeacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseTeacherController extends Controller
{
    /**
     * Display the team teaching management page for a course.
     */
    public function index(Course $course)
    {
        $this->authorizeCourseOwner($course);

        $course->load(['teacher', 'courseTeachers.user']);

        // Get all dosen users for the invite dropdown (exclude already assigned)
        $assignedUserIds = $course->courseTeachers->pluck('user_id')->push($course->teacher_id)->toArray();
        $availableDosen = User::where('role', 'dosen')
            ->whereNotIn('id', $assignedUserIds)
            ->orderBy('name')
            ->get();

        // Get contribution stats per team member
        $teamStats = [];
        foreach ($course->courseTeachers as $ct) {
            $teamStats[$ct->user_id] = [
                'questions_created' => \App\Models\QuestionBank::where('course_id', $course->id)
                    ->where('created_by', $ct->user_id)
                    ->count(),
                'questions_reviewed' => \App\Models\QuestionBank::where('course_id', $course->id)
                    ->where('reviewed_by', $ct->user_id)
                    ->count(),
            ];
        }

        // Owner stats
        $teamStats[$course->teacher_id] = [
            'questions_created' => \App\Models\QuestionBank::where('course_id', $course->id)
                ->where('created_by', $course->teacher_id)
                ->count(),
            'questions_reviewed' => \App\Models\QuestionBank::where('course_id', $course->id)
                ->where('reviewed_by', $course->teacher_id)
                ->count(),
        ];

        return view('pages.dosen.courses.team', [
            'title' => "Tim Dosen: {$course->name}",
            'course' => $course,
            'availableDosen' => $availableDosen,
            'teamStats' => $teamStats,
        ]);
    }

    /**
     * Add a new teacher to the course team.
     */
    public function store(Request $request, Course $course)
    {
        $this->authorizeCourseOwner($course);

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'role' => ['required', 'in:koordinator,co_teacher,asisten'],
        ]);

        // Ensure user is a dosen
        $user = User::findOrFail($validated['user_id']);
        if ($user->role !== 'dosen') {
            return back()->with('error', 'Hanya user dengan role dosen yang bisa ditambahkan ke tim pengajar.');
        }

        // Check if already exists
        $existing = CourseTeacher::where('course_id', $course->id)
            ->where('user_id', $validated['user_id'])
            ->first();

        if ($existing) {
            return back()->with('error', 'Dosen ini sudah ada dalam tim pengajar.');
        }

        // Don't allow adding the course owner as co-teacher
        if ($course->teacher_id == $validated['user_id']) {
            return back()->with('error', 'Pemilik mata kuliah tidak perlu ditambahkan sebagai co-teacher.');
        }

        $permissions = CourseTeacher::getDefaultPermissions($validated['role']);

        CourseTeacher::create([
            'course_id' => $course->id,
            'user_id' => $validated['user_id'],
            'role' => $validated['role'],
            'permissions' => $permissions,
        ]);

        return back()->with('success', "Dosen {$user->name} berhasil ditambahkan sebagai " . ucfirst(str_replace('_', ' ', $validated['role'])) . '!');
    }

    /**
     * Update a team member's role and permissions.
     */
    public function update(Request $request, CourseTeacher $courseTeacher)
    {
        $this->authorizeCourseOwner($courseTeacher->course);

        $validated = $request->validate([
            'role' => ['required', 'in:koordinator,co_teacher,asisten'],
            'permissions' => ['nullable', 'array'],
        ]);

        $permissions = $validated['permissions'] ?? CourseTeacher::getDefaultPermissions($validated['role']);

        // Normalize checkbox values to boolean
        $normalizedPermissions = [];
        foreach (['manage_bank', 'manage_quiz', 'grade_quiz', 'review_questions'] as $key) {
            $normalizedPermissions[$key] = !empty($permissions[$key]);
        }

        $courseTeacher->update([
            'role' => $validated['role'],
            'permissions' => $normalizedPermissions,
        ]);

        return back()->with('success', "Role dan permission untuk {$courseTeacher->user->name} berhasil diperbarui!");
    }

    /**
     * Remove a teacher from the course team.
     */
    public function destroy(CourseTeacher $courseTeacher)
    {
        $this->authorizeCourseOwner($courseTeacher->course);

        $name = $courseTeacher->user->name;
        $courseTeacher->delete();

        return back()->with('success', "Dosen {$name} telah dihapus dari tim pengajar.");
    }

    /**
     * Only the course owner can manage the team.
     */
    private function authorizeCourseOwner(Course $course): void
    {
        if (!Auth::check() || Auth::id() !== $course->teacher_id) {
            abort(403, 'Hanya pemilik/koordinator mata kuliah yang dapat mengelola tim dosen.');
        }
    }
}
