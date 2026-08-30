<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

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

        // Regular users (Mahasiswa) can ONLY update login credentials (email & password)
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($student->id)],
            'current_password' => ['nullable', 'required_with:new_password', 'string'],
            'new_password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if ($request->filled('new_password')) {
            if (!Hash::check($request->input('current_password'), $student->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])->withInput();
            }
            $student->password = Hash::make($request->input('new_password'));
        }

        $student->email = $validated['email'];
        $student->save();

        return back()->with('success', 'Kredensial login berhasil diperbarui!');
    }
}
