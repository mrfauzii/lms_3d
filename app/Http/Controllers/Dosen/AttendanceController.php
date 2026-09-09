<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\CourseMeeting;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function store(Request $request, CourseMeeting $meeting)
    {
        if (!\Illuminate\Support\Facades\Auth::check() || !$meeting->course->isTeacher(\Illuminate\Support\Facades\Auth::user())) {
            abort(403, 'Anda tidak memiliki akses ke presensi mata kuliah ini.');
        }

        $session = AttendanceSession::firstOrCreate(
            ['course_meeting_id' => $meeting->id],
            [
                'title' => "Presensi Pertemuan {$meeting->meeting_number}",
                'is_open' => true,
                'opened_at' => now(),
            ]
        );

        // Populate enrolled students for this course
        $students = $meeting->course->students;
        if ($students->isEmpty()) {
            $students = User::where('role', 'mahasiswa')->orWhere('role', 'student')->get();
        }

        $existingStudentIds = AttendanceRecord::where('attendance_session_id', $session->id)
            ->pluck('student_id')
            ->toArray();

        $newRecords = [];
        $now = now();
        foreach ($students as $student) {
            if (!in_array($student->id, $existingStudentIds)) {
                $newRecords[] = [
                    'attendance_session_id' => $session->id,
                    'student_id' => $student->id,
                    'status' => 'hadir',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (!empty($newRecords)) {
            AttendanceRecord::insert($newRecords);
        }

        return back()->with('success', 'Sesi absensi dibuka!');
    }

    public function toggle(AttendanceSession $session)
    {
        $meeting = $session->meeting;
        if (!\Illuminate\Support\Facades\Auth::check() || !$meeting?->course->isTeacher(\Illuminate\Support\Facades\Auth::user())) {
            abort(403, 'Anda tidak memiliki akses ke presensi mata kuliah ini.');
        }

        $session->is_open = !$session->is_open;
        if ($session->is_open) {
            $session->opened_at = now();
            $session->closed_at = null;
        } else {
            $session->closed_at = now();
        }
        $session->save();

        $statusStr = $session->is_open ? 'dibuka' : 'ditutup';
        return back()->with('success', "Sesi absensi berhasil {$statusStr}.");
    }

    public function updateRecord(Request $request, AttendanceRecord $record)
    {
        $meeting = $record->session?->meeting;
        if (!\Illuminate\Support\Facades\Auth::check() || !$meeting?->course->isTeacher(\Illuminate\Support\Facades\Auth::user())) {
            abort(403, 'Anda tidak memiliki akses ke presensi mata kuliah ini.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:hadir,izin,sakit,alpha'],
            'notes' => ['nullable', 'string'],
        ]);

        $record->update($validated);

        return back()->with('success', "Status kehadiran {$record->student->name} diperbarui!");
    }
}
