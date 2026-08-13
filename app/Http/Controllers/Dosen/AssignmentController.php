<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\CourseMeeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Models\AssignmentSubmission;

class AssignmentController extends Controller
{
    public function store(Request $request, CourseMeeting $meeting)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:20480'],
            'deadline' => ['required', 'date'],
            'max_score' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('assignments', 'public');
        }

        Assignment::create([
            'course_meeting_id' => $meeting->id,
            'title' => $validated['title'],
            'instructions' => $validated['instructions'] ?? null,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'deadline' => $validated['deadline'],
            'max_score' => $validated['max_score'],
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Tugas berhasil dibuat!');
    }

    public function update(Request $request, Assignment $assignment)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:20480'],
            'deadline' => ['required', 'date'],
            'max_score' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', 'in:draft,published'],
        ]);

        if ($request->hasFile('file')) {
            if ($assignment->file_path && Storage::disk('public')->exists($assignment->file_path)) {
                Storage::disk('public')->delete($assignment->file_path);
            }
            $file = $request->file('file');
            $assignment->file_name = $file->getClientOriginalName();
            $assignment->file_path = $file->store('assignments', 'public');
        }

        $assignment->title = $validated['title'];
        $assignment->instructions = $validated['instructions'] ?? null;
        $assignment->deadline = $validated['deadline'];
        $assignment->max_score = $validated['max_score'];
        $assignment->status = $validated['status'];
        $assignment->save();

        return back()->with('success', 'Tugas berhasil diperbarui!');
    }

    public function destroy(Assignment $assignment)
    {
        if ($assignment->file_path && Storage::disk('public')->exists($assignment->file_path)) {
            Storage::disk('public')->delete($assignment->file_path);
        }

        $assignment->delete();

        return back()->with('success', 'Tugas berhasil dihapus.');
    }

    public function download(Assignment $assignment)
    {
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
