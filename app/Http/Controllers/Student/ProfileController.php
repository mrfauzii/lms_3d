<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show()
    {
        $student = Auth::user();

        return view('pages.student.profile', [
            'title' => 'Profil Saya',
            'student' => $student,
        ]);
    }

    public function update(Request $request)
    {
        $student = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $student->id],
            'study_program' => ['nullable', 'string', 'max:100'],
            'class_name' => ['nullable', 'string', 'max:50'],
        ]);

        // Student CANNOT modify role or NIM
        $student->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
