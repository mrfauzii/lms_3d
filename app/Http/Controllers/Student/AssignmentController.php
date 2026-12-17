<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Services\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        $assignments = Assignment::whereHas('meeting.course.students', function ($q) use ($student) {
                $q->where('users.id', $student->id);
            })
            ->where('status', 'published')
            ->with(['meeting.course', 'submissions' => function ($q) use ($student) {
                $q->where('user_id', $student->id);
            }])
            ->orderBy('deadline', 'asc')
            ->get();

        $pendingAssignments = $assignments->filter(function ($a) {
            return $a->submissions->isEmpty();
        });

        $submittedAssignments = $assignments->filter(function ($a) {
            return $a->submissions->isNotEmpty();
        });

        return view('pages.student.assignments.index', [
            'title' => 'Tugas Saya',
            'pendingAssignments' => $pendingAssignments,
            'submittedAssignments' => $submittedAssignments,
        ]);
    }

    public function show(Assignment $assignment)
    {
        $student = Auth::user();
        $meeting = $assignment->meeting;
        $course = $meeting->course;

        // Ensure enrollment
        if (!$student->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'Anda belum terdaftar pada course ini.');
        }

        // Ensure meeting is unlocked
        if (!$meeting->isUnlockedFor($student)) {
            return redirect()->route('student.meetings.show', $meeting)
                ->with('error', 'Pertemuan ini masih terkunci. Selesaikan Pre-Test terlebih dahulu.');
        }

        $submission = $assignment->submissionFor($student);

        return view('pages.student.assignments.show', [
            'title' => "Tugas: {$assignment->title}",
            'assignment' => $assignment,
            'meeting' => $meeting,
            'course' => $course,
            'submission' => $submission,
        ]);
    }

    public function submit(Request $request, Assignment $assignment)
    {
        $student = Auth::user();
        $meeting = $assignment->meeting;
        $course = $meeting->course;

        // Ensure enrollment
        if (!$student->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'Anda belum terdaftar pada course ini.');
        }

        // Ensure meeting is unlocked
        if (!$meeting->isUnlockedFor($student)) {
            return redirect()->route('student.meetings.show', $meeting)
                ->with('error', 'Pertemuan ini masih terkunci.');
        }

        $validated = $request->validate([
            'submission_type' => ['required', 'in:pdf,text'],
            'pdf_file' => ['required_if:submission_type,pdf', 'nullable', 'file', 'mimes:pdf', 'max:10240'], // Max 10MB PDF
            'content' => ['required_if:submission_type,text', 'nullable', 'string', 'min:5'],
        ], [
            'pdf_file.mimes' => 'Format file tidak diizinkan. Pengiriman tugas HANYA menerima format PDF.',
            'pdf_file.required_if' => 'Harap unggah file PDF jawaban Anda.',
            'content.required_if' => 'Harap isi teks jawaban Anda.',
        ]);

        $filePath = null;
        $fileName = null;

        if ($validated['submission_type'] === 'pdf' && $request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('assignments/submissions', 'public');
        }

        $existingSubmission = $assignment->submissionFor($student);

        // Update or Create submission
        $submission = AssignmentSubmission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'user_id' => $student->id,
            ],
            [
                'submission_type' => $validated['submission_type'],
                'file_path' => $filePath ?? ($existingSubmission->file_path ?? null),
                'file_name' => $fileName ?? ($existingSubmission->file_name ?? null),
                'content' => $validated['submission_type'] === 'text' ? HtmlSanitizer::sanitize($validated['content']) : null,
                'submitted_at' => now(),
            ]
        );

        return redirect()->route('student.assignments.show', $assignment)
            ->with('success', 'Tugas berhasil dikirim!');
    }

    public function downloadAttachment(Assignment $assignment)
    {
        $student = Auth::user();
        $meeting = $assignment->meeting;
        $course = $meeting->course;

        if (!$student->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403);
        }

        if (!$assignment->file_path || !Storage::disk('public')->exists($assignment->file_path)) {
            abort(404, 'File lampiran tidak ditemukan.');
        }

        $fullPath = Storage::disk('public')->path($assignment->file_path);
        $mimeType = Storage::disk('public')->mimeType($assignment->file_path) ?: 'application/pdf';

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . ($assignment->file_name ?? basename($assignment->file_path)) . '"',
        ]);
    }
}
