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

        $validated['is_pretest_required'] = $request->boolean('is_pretest_required');

        $meeting->update($validated);

        return back()->with('success', "Pertemuan {$meeting->meeting_number} berhasil diperbarui!");
    }
}
