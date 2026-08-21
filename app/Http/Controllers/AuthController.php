<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showSignin()
    {
        if (Auth::check()) {
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            return Auth::user()->isMahasiswa()
                ? redirect()->route('student.dashboard')
                : redirect()->route('dosen.dashboard');
        }
        return view('pages.auth.signin', ['title' => 'Sign In']);
    }

    public function signin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            if (Auth::user()->isMahasiswa()) {
                return redirect()->route('student.dashboard');
            }

            return redirect()->route('dosen.dashboard');
        }

        return back()->withErrors([
            'email' => 'Kredensial yang Anda masukkan tidak cocok dengan data kami.',
        ])->onlyInput('email');
    }

    public function showSignup()
    {
        return view('pages.auth.signup', ['title' => 'Sign Up']);
    }

    public function signup(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['nullable', 'in:dosen,mahasiswa'],
        ]);

        $role = $validated['role'] ?? 'mahasiswa';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
        ]);

        Auth::login($user);

        return $user->isMahasiswa()
            ? redirect()->route('student.dashboard')->with('success', 'Akun Mahasiswa berhasil dibuat!')
            : redirect()->route('dosen.dashboard')->with('success', 'Akun Dosen berhasil dibuat!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('signin');
    }
}
