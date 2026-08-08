@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Welcome Header Banner -->
    <div class="p-6 sm:p-8 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 rounded-2xl text-white shadow-lg relative overflow-hidden">
        <div class="relative z-10 space-y-2">
            <span class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-semibold uppercase tracking-wider">LMS Mahasiswa</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold">Selamat Datang, {{ $student->name }}! 👋</h1>
            <p class="text-xs sm:text-sm text-blue-100 max-w-xl">
                NIM: <strong>{{ $student->nim ?? '-' }}</strong> • Program Studi: <strong>{{ $student->study_program ?? '-' }}</strong> • Kelas: <strong>{{ $student->class_name ?? '-' }}</strong>
            </p>
        </div>
        <div class="absolute right-0 bottom-0 opacity-10 pointer-events-none transform translate-x-4 translate-y-4">
            <svg class="w-64 h-64 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/></svg>
        </div>
    </div>

    <!-- Quick Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Course Saya</p>
                <h3 class="text-xl font-extrabold text-gray-900 dark:text-white">{{ $coursesWithProgress->count() }} Mata Kuliah</h3>
            </div>
        </div>

        <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Pre-Test Perlu Dikerjakan</p>
                <h3 class="text-xl font-extrabold text-gray-900 dark:text-white">{{ $pendingPreTests->count() }} Pre-Test</h3>
            </div>
        </div>

        <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Tugas Pembelajaran</p>
                <h3 class="text-xl font-extrabold text-gray-900 dark:text-white">{{ $availableAssignments->count() }} Tugas</h3>
            </div>
        </div>

        <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Post-Test Pembelajaran</p>
                <h3 class="text-xl font-extrabold text-gray-900 dark:text-white">{{ $pendingPostTests->count() }} Post-Test</h3>
            </div>
        </div>
    </div>

    <!-- Main Section: Course Saya Grid -->
    <div class="space-y-4">
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Course Saya
            </h2>
            <a href="{{ route('student.courses.index') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Lihat Semua Course →</a>
        </div>

        @if($coursesWithProgress->isEmpty())
            <div class="p-8 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 text-center space-y-3">
                <p class="text-sm text-gray-500 dark:text-gray-400">Anda belum terdaftar dalam course pembelajaran apapun.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($coursesWithProgress as $item)
                    @php $c = $item['course']; @endphp
                    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs hover:shadow-md transition space-y-4 flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex justify-between items-start">
                                <span class="px-2.5 py-1 text-xs font-bold bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-300 rounded-lg">{{ $c->code }}</span>
                                <span class="px-2.5 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg">Semester {{ $c->semester_level }} • {{ $c->sks }} SKS</span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white line-clamp-1">{{ $c->name }}</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Dosen: <strong class="text-gray-700 dark:text-gray-300">{{ $c->teacher->name ?? 'Dosen LMS' }}</strong></p>
                            <p class="text-xs text-gray-400">Tahun Ajaran: {{ $c->academic_year }} ({{ ucfirst($c->academic_term) }})</p>
                        </div>

                        <!-- Progress Bar -->
                        <div class="space-y-2 pt-2 border-t border-gray-100 dark:border-gray-700">
                            <div class="flex justify-between text-xs font-medium">
                                <span class="text-gray-500 dark:text-gray-400">Progress Pembelajaran</span>
                                <span class="text-indigo-600 dark:text-indigo-400 font-bold">{{ $item['progress_percentage'] }}%</span>
                            </div>
                            <div class="w-full h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full transition-all duration-500" style="width: {{ $item['progress_percentage'] }}%"></div>
                            </div>
                            <p class="text-[11px] text-gray-400 text-right">{{ $item['unlocked_meetings'] }} / {{ $item['total_meetings'] }} pertemuan terbuka</p>

                            <a href="{{ route('student.courses.show', $c) }}" class="w-full mt-3 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs rounded-xl transition shadow-xs">
                                Buka Course
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Aktivitas Pembelajaran Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pre-Test / Tasks Alert -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
            <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                Pre-Test Perlu Dikerjakan
            </h2>

            @if($pendingPreTests->isEmpty())
                <p class="text-xs text-gray-400 italic">Tidak ada Pre-Test yang tertunda saat ini.</p>
            @else
                <div class="space-y-3 divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($pendingPreTests as $quiz)
                        <div class="pt-3 first:pt-0 flex items-center justify-between gap-4">
                            <div>
                                <h4 class="text-xs font-bold text-gray-900 dark:text-white">{{ $quiz->title }}</h4>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">{{ $quiz->meeting->course->name }} • Pertemuan {{ $quiz->meeting->meeting_number }}</p>
                            </div>
                            <a href="{{ route('student.quizzes.show', $quiz) }}" class="shrink-0 px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg transition shadow-xs">
                                Kerjakan
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Assignments Alert -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
            <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Tugas Pembelajaran Terbaru
            </h2>

            @if($availableAssignments->isEmpty())
                <p class="text-xs text-gray-400 italic">Belum ada tugas pembelajaran.</p>
            @else
                <div class="space-y-3 divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($availableAssignments as $assign)
                        @php $sub = $assign->submissions->first(); @endphp
                        <div class="pt-3 first:pt-0 flex items-center justify-between gap-4">
                            <div>
                                <h4 class="text-xs font-bold text-gray-900 dark:text-white">{{ $assign->title }}</h4>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">{{ $assign->meeting->course->name }} • Deadline: {{ $assign->deadline ? $assign->deadline->format('d M Y, H:i') : '-' }}</p>
                            </div>
                            <div>
                                @if($sub)
                                    <span class="px-2.5 py-1 text-[11px] font-semibold bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 rounded-lg inline-flex items-center gap-1">
                                        ✓ Submitted
                                    </span>
                                @else
                                    <a href="{{ route('student.assignments.show', $assign) }}" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg transition shadow-xs">
                                        Kirim Tugas
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
