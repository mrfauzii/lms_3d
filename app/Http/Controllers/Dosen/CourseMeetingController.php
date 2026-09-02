<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseMeeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseMeetingController extends Controller
{
    public function update(Request $request, Course $course, CourseMeeting $meeting)
    {
        if ($course->teacher_id !== Auth::id() || $meeting->course_id !== $course->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_pretest_required' => ['nullable', 'boolean'],
        ]);

        $isPretestReq = $meeting->meeting_number == 1 ? $request->boolean('is_pretest_required') : false;

        if ($isPretestReq) {
            $hasValidPretest = $meeting->quizzes()
                ->where('type', 'pre_test')
                ->where('status', 'published')
                ->whereHas('questions')
                ->exists();

            if (!$hasValidPretest) {
                return back()->with('error', 'Gagal mengaktifkan Gate Pre-Test: Pertemuan ini harus memiliki minimal 1 Kuis Pre-Test berstatus Published yang sudah terisi soal!');
            }
        }

        $validated['is_pretest_required'] = $isPretestReq;

        $meeting->update($validated);

        return back()->with('success', "Pertemuan {$meeting->meeting_number} berhasil diperbarui!");
    }
}
