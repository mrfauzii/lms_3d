@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-md mx-auto pt-6">
    <a href="{{ route('student.meetings.show', $meeting) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Pertemuan {{ $meeting->meeting_number }}
    </a>

    <div class="p-8 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-lg space-y-6 text-center">
        <div class="w-16 h-16 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center mx-auto">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>

        <div class="space-y-2">
            <h1 class="text-xl font-extrabold text-gray-900 dark:text-white">Kuis Dilindungi Kata Sandi</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 max-w-xs mx-auto">
                Kuis <strong>{{ $quiz->title }}</strong> memerlukan kata sandi masuk dari Dosen untuk dapat mengerjakan.
            </p>
        </div>

        @if(session('error'))
            <div class="p-3 bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 text-xs font-semibold rounded-xl border border-rose-200 dark:border-rose-800">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('student.quizzes.show', $quiz) }}" class="space-y-4">
            @csrf
            <div>
                <input type="password" name="passcode" required autofocus placeholder="Masukkan Kata Sandi Kuis..." class="w-full px-4 py-3 text-center bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-sm font-bold text-gray-900 dark:text-white tracking-widest focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl transition shadow-md flex items-center justify-center gap-2">
                Buka & Mulai Kuis
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l7-7m7-7H3"/></svg>
            </button>
        </form>
    </div>
</div>
@endsection
