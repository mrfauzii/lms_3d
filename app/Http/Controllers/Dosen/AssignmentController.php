<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\CourseMeeting;
use App\Services\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    private function authorizeMeeting(CourseMeeting $meeting): void
    {
        if (!\Illuminate\Support\Facades\Auth::check()) {
            abort(403);
        }
        $user = \Illuminate\Support\Facades\Auth::user();
        $course = $meeting->course;
        if (!$course || ($course->teacher_id !== $user->id && !$course->isTeacher($user))) {
            abort(403, 'Anda tidak memiliki akses ke mata kuliah ini.');
        }
    }

    private function authorizeAssignment(Assignment $assignment): void
    {
        if (!\Illuminate\Support\Facades\Auth::check()) {
            abort(403);
        }
        $user = \Illuminate\Support\Facades\Auth::user();
        $course = $assignment->meeting?->course;
        if (!$course || ($course->teacher_id !== $user->id && !$course->isTeacher($user))) {
            abort(403, 'Anda tidak memiliki akses ke tugas mata kuliah ini.');
        }
    }

    public function store(Request $request, CourseMeeting $meeting)
    {
        $this->authorizeMeeting($meeting);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,csv,zip,rar,png,jpg,jpeg,webp', 'max:20480'],
            'deadline' => ['required', 'date'],
            'max_score' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $filePath = null;
        $fileName = null;

        try {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $fileName = $file->getClientOriginalName();
                $filePath = $file->store('assignments', 'public');
            }

            DB::transaction(function () use ($meeting, $validated, $filePath, $fileName) {
                Assignment::create([
                    'course_meeting_id' => $meeting->id,
                    'title' => $validated['title'],
                    'instructions' => HtmlSanitizer::sanitize($validated['instructions'] ?? null),
                    'file_path' => $filePath,
                    'file_name' => $fileName,
                    'deadline' => $validated['deadline'],
                    'max_score' => $validated['max_score'],
                    'status' => $validated['status'],
                ]);
            });
        } catch (\Throwable $e) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            Log::error('[AssignmentController::store] Gagal membuat tugas', [
                'meeting_id' => $meeting->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan tugas. Silakan coba lagi.'])
                ->withInput();
        }

        return back()->with('success', 'Tugas berhasil dibuat!');
    }

    public function update(Request $request, Assignment $assignment)
    {
        $this->authorizeAssignment($assignment);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,csv,zip,rar,png,jpg,jpeg,webp', 'max:20480'],
            'deadline' => ['required', 'date'],
            'max_score' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $newFilePath = null;
        $oldFilePath = $assignment->file_path;

        try {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $assignment->file_name = $file->getClientOriginalName();
                $newFilePath = $file->store('assignments', 'public');
                $assignment->file_path = $newFilePath;
            }

            $assignment->title = $validated['title'];
            $assignment->instructions = HtmlSanitizer::sanitize($validated['instructions'] ?? null);
            $assignment->deadline = $validated['deadline'];
            $assignment->max_score = $validated['max_score'];
            $assignment->status = $validated['status'];

            DB::transaction(function () use ($assignment) {
                $assignment->save();
            });

            if ($newFilePath && $oldFilePath && Storage::disk('public')->exists($oldFilePath)) {
                Storage::disk('public')->delete($oldFilePath);
            }
        } catch (\Throwable $e) {
            if ($newFilePath && Storage::disk('public')->exists($newFilePath)) {
                Storage::disk('public')->delete($newFilePath);
            }
            Log::error('[AssignmentController::update] Gagal memperbarui tugas', [
                'assignment_id' => $assignment->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['error' => 'Terjadi kesalahan saat memperbarui tugas. Data lama tetap aman.'])
                ->withInput();
        }

        return back()->with('success', 'Tugas berhasil diperbarui!');
    }

    public function destroy(Assignment $assignment)
    {
        $this->authorizeAssignment($assignment);

        if ($assignment->file_path && Storage::disk('public')->exists($assignment->file_path)) {
            Storage::disk('public')->delete($assignment->file_path);
        }

        $assignment->delete();

        return back()->with('success', 'Tugas berhasil dihapus.');
    }

    public function download(Assignment $assignment)
    {
        $this->authorizeAssignment($assignment);

        if (!$assignment->file_path || !Storage::disk('public')->exists($assignment->file_path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        $fullPath = Storage::disk('public')->path($assignment->file_path);
        $mimeType = Storage::disk('public')->mimeType($assignment->file_path) ?: 'application/pdf';

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . ($assignment->file_name ?? basename($assignment->file_path)) . '"',
        ]);
    }

    public function gradeSubmission(Request $request, AssignmentSubmission $submission)
    {
        if (!$submission->assignment) {
            abort(404, 'Tugas tidak ditemukan.');
        }
        $this->authorizeAssignment($submission->assignment);

        $maxScore = $submission->assignment->max_score ?? 100;

        $validated = $request->validate([
            'score' => ['required', 'integer', 'min:0', "max:{$maxScore}"],
        ]);

        $submission->update([
            'score' => $validated['score'],
        ]);

        return back()->with('success', "Nilai tugas {$submission->student->name} berhasil diperbarui ({$submission->score}/{$maxScore})!");
    }

    public function downloadSubmission(AssignmentSubmission $submission)
    {
        if (!$submission->assignment) {
            abort(404, 'Tugas tidak ditemukan.');
        }
        $this->authorizeAssignment($submission->assignment);

        if (!$submission->file_path || !Storage::disk('public')->exists($submission->file_path)) {
            return back()->with('error', 'File pengumpulan mahasiswa tidak ditemukan.');
        }

        $fullPath = Storage::disk('public')->path($submission->file_path);
        $mimeType = Storage::disk('public')->mimeType($submission->file_path) ?: 'application/pdf';

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . ($submission->file_name ?? basename($submission->file_path)) . '"',
        ]);
    }
}
