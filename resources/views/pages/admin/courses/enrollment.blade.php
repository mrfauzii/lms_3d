@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{
    studentSearch: '',
    selectedStudents: []
}">
    <!-- Header Back -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.courses.index') }}" class="p-2 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 text-xs font-bold bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-md">{{ $course->code }}</span>
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">{{ $course->name }}</h1>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Dosen Pengampu: <strong>{{ $course->teacher->name ?? '-' }}</strong> • Semester {{ $course->semester_level }} ({{ $course->sks }} SKS)
                </p>
            </div>
        </div>
        <div class="px-4 py-2 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-300 font-bold rounded-xl text-sm">
            {{ $course->enrolledStudents->count() }} Mahasiswa Terdaftar
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Enrolled Students Table (2 cols) -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Daftar Mahasiswa Terdaftar (KRS)
                </h2>
                <span class="text-xs text-gray-400 font-semibold">{{ $course->enrolledStudents->count() }} Total</span>
            </div>

            @if($course->enrolledStudents->isEmpty())
                <div class="text-center py-12 text-gray-500 dark:text-gray-400 text-sm">
                    Belum ada mahasiswa yang didaftarkan ke mata kuliah ini. Silakan tambahkan mahasiswa melalui form di sebelah kanan.
                </div>
            @else
                <div class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($course->enrolledStudents as $student)
                        <div class="py-3 flex items-center justify-between gap-3 hover:bg-gray-50/50 dark:hover:bg-gray-700/30 px-3 rounded-xl transition">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-emerald-100 dark:bg-emerald-900/60 text-emerald-700 dark:text-emerald-300 font-bold flex items-center justify-center text-xs shrink-0">
                                    {{ strtoupper(substr($student->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900 dark:text-white text-sm">{{ $student->name }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        NIM: <strong>{{ $student->nim ?? '-' }}</strong> • {{ $student->study_program ?? 'Teknik Mesin' }} ({{ $student->class_name ?? '-' }})
                                    </div>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('admin.courses.enrollment.destroy', ['course' => $course->id, 'student' => $student->id]) }}" onsubmit="return confirm('Lepas mahasiswa {{ $student->name }} dari kelas ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 text-xs font-bold text-red-600 hover:text-red-800 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/60 rounded-lg transition border border-red-200 dark:border-red-800/60" title="Lepas Mahasiswa">
                                    Lepas
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Add Students Form (1 col) -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
            <div class="pb-3 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    Tambah Mahasiswa ke Kelas
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Pilih mahasiswa yang belum terdaftar di mata kuliah ini.</p>
            </div>

            @if($availableStudents->isEmpty())
                <div class="text-center py-8 text-gray-500 dark:text-gray-400 text-xs">
                    Semua mahasiswa aktif di sistem sudah terdaftar di mata kuliah ini.
                </div>
            @else
                <form method="POST" action="{{ route('admin.courses.enrollment.store', $course) }}" class="space-y-4">
                    @csrf

                    <div>
                        <input type="text" x-model="studentSearch" placeholder="Cari nama atau NIM..."
                               class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 mb-2">

                        <div class="max-h-72 overflow-y-auto space-y-1.5 p-2 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-700">
                            @foreach($availableStudents as $s)
                                <label x-show="'{{ strtolower($s->name . ' ' . $s->nim . ' ' . $s->class_name) }}'.includes(studentSearch.toLowerCase())"
                                       class="flex items-center gap-2.5 p-2 rounded-lg hover:bg-white dark:hover:bg-gray-800 transition cursor-pointer text-xs">
                                    <input type="checkbox" name="student_ids[]" value="{{ $s->id }}"
                                           class="rounded text-indigo-600 focus:ring-indigo-500 border-gray-300 dark:border-gray-600">
                                    <div class="flex-1 truncate">
                                        <div class="font-bold text-gray-900 dark:text-white">{{ $s->name }}</div>
                                        <div class="text-[11px] text-gray-500 dark:text-gray-400">{{ $s->nim ?? 'No NIM' }} • {{ $s->class_name ?? 'Kelas -' }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition shadow-xs">
                        Daftarkan Mahasiswa Terpilih
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
