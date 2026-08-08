@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-3xl mx-auto">
    <!-- Header -->
    <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Profil Mahasiswa</h1>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Informasi identitas dan data akademis akun pembelajaran Anda.</p>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Profile Form & Card -->
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
        <form method="POST" action="{{ route('student.profile.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Fixed / Official Identifier Fields (Read Only) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-gray-50 dark:bg-gray-700/40 rounded-xl border border-gray-200 dark:border-gray-600">
                <div>
                    <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 block">Nomor Induk Mahasiswa (NIM)</label>
                    <input type="text" value="{{ $student->nim ?? '-' }}" disabled
                        class="w-full mt-1 px-3 py-2 text-xs font-bold rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 cursor-not-allowed">
                </div>

                <div>
                    <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 block">Role Akun</label>
                    <input type="text" value="Mahasiswa (Learner)" disabled
                        class="w-full mt-1 px-3 py-2 text-xs font-bold rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 cursor-not-allowed uppercase">
                </div>
            </div>

            <!-- Editable Profile Fields -->
            <div class="space-y-4">
                <div>
                    <label class="text-xs font-semibold text-gray-700 dark:text-gray-300 block">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $student->name) }}" required
                        class="w-full mt-1 px-3.5 py-2.5 text-xs rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="text-xs font-semibold text-gray-700 dark:text-gray-300 block">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" required
                        class="w-full mt-1 px-3.5 py-2.5 text-xs rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-semibold text-gray-700 dark:text-gray-300 block">Program Studi</label>
                        <input type="text" name="study_program" value="{{ old('study_program', $student->study_program) }}"
                            class="w-full mt-1 px-3.5 py-2.5 text-xs rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-gray-700 dark:text-gray-300 block">Kelas</label>
                        <input type="text" name="class_name" value="{{ old('class_name', $student->class_name) }}"
                            class="w-full mt-1 px-3.5 py-2.5 text-xs rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl transition shadow-xs">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
