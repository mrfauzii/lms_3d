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
        $session = AttendanceSession::firstOrCreate(
            ['course_meeting_id' => $meeting->id],
            [
                'title' => "Presensi Pertemuan {$meeting->meeting_number}",
                'is_open' => true,
                'opened_at' => now(),
            ]
        );

        // Populate students if records are empty
        $students = User::where('role', 'mahasiswa')->orWhere('role', 'student')->get();
        if ($students->isEmpty()) {
            // fallback: get non-dosen users
            $students = User::where('role', '!=', 'dosen')->get();
        }

        foreach ($students as $student) {
            AttendanceRecord::firstOrCreate(
                [
                    'attendance_session_id' => $session->id,
                    'student_id' => $student->id,
                ],
                [
                    'status' => 'hadir',
                ]
            );
        }

        return back()->with('success', 'Sesi absensi dibuka!');
    }

    public function toggle(AttendanceSession $session)
    {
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
        $validated = $request->validate([
            'status' => ['required', 'in:hadir,izin,sakit,alpha'],
            'notes' => ['nullable', 'string'],
        ]);

        $record->update($validated);

        return back()->with('success', "Status kehadiran {$record->student->name} diperbarui!");
    }
}
