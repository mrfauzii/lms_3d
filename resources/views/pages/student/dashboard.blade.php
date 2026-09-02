@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <x-common.breadcrumb :pageTitle="'Dashboard'" />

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
        <!-- Card 1: Course Saya -->
        <div class="p-5 bg-white dark:bg-gray-800 border border-blue-200 dark:border-blue-800/60 rounded-2xl shadow-xs flex flex-col justify-between space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Course Saya</p>
                    <h3 class="text-lg font-extrabold text-gray-900 dark:text-white">{{ $coursesWithProgress->count() }} Mata Kuliah</h3>
                </div>
            </div>
            <a href="{{ route('student.courses.index') }}" class="w-full py-1.5 px-3 bg-blue-50 hover:bg-blue-100 dark:bg-blue-950/60 dark:hover:bg-blue-900/80 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1">
                Semua Course Saya ➔
            </a>
        </div>

        <!-- Card 2: Test Perlu Dikerjakan -->
        <div class="p-5 bg-white dark:bg-gray-800 border border-amber-200 dark:border-amber-800/60 rounded-2xl shadow-xs flex flex-col justify-between space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Test Perlu Dikerjakan</p>
                    <h3 class="text-lg font-extrabold text-gray-900 dark:text-white">{{ $pendingTests->count() }} Test</h3>
                </div>
            </div>
            <a href="#test-section" class="w-full py-1.5 px-3 bg-amber-50 hover:bg-amber-100 dark:bg-amber-950/60 dark:hover:bg-amber-900/80 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1">
                Daftar Test ➔
            </a>
        </div>
        
        <!-- Card 3: Tugas Pembelajaran -->
        <div class="p-5 bg-white dark:bg-gray-800 border border-purple-200 dark:border-purple-800/60 rounded-2xl shadow-xs flex flex-col justify-between space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Tugas Pembelajaran</p>
                    <h3 class="text-lg font-extrabold text-gray-900 dark:text-white">{{ $unsubmittedAssignmentsCount }} Belum Submit</h3>
                </div>
            </div>
            <a href="{{ route('student.assignments.index') }}" class="w-full py-1.5 px-3 bg-purple-50 hover:bg-purple-100 dark:bg-purple-950/60 dark:hover:bg-purple-900/80 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1">
                Fitur Tugas Pembelajaran ➔
            </a>
        </div>

        <!-- Card 4: Total Progress Saya -->
        <div class="p-5 bg-white dark:bg-gray-800 border border-emerald-200 dark:border-emerald-800/60 rounded-2xl shadow-xs flex flex-col justify-between space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Total Progress Saya</p>
                    <h3 class="text-lg font-extrabold text-gray-900 dark:text-white">{{ $totalProgressPercentage }}% Selesai</h3>
                </div>
            </div>
            <a href="{{ route('student.progress') }}" class="w-full py-1.5 px-3 bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-950/60 dark:hover:bg-emerald-900/80 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1">
                Progress Saya ➔
            </a>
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
        <!-- Test Perlu Dikerjakan Card (Max 4 per page, max 20) -->
        <div id="test-section" class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4 scroll-mt-24 flex flex-col justify-between"
             x-data="{ page: 1, pageSize: 4, total: {{ $pendingTests->count() }} }">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Test Perlu Dikerjakan
                    </h2>
                </div>

                @if($pendingTests->isEmpty())
                    <p class="text-xs text-gray-400 italic py-8 text-center">Tidak ada Test yang tertunda saat ini.</p>
                @else
                    <div class="space-y-2.5 min-h-[260px]">
                        @foreach($pendingTests as $index => $quiz)
                            @php
                                $qTypeLabel = match($quiz->type) {
                                    'pre_test' => 'Pre-Test',
                                    'modul_test' => 'Modul Test',
                                    'post_test' => 'Post-Test',
                                    default => strtoupper(str_replace('_', ' ', $quiz->type))
                                };
                                $qBadgeClass = match($quiz->type) {
                                    'pre_test' => 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800',
                                    'modul_test' => 'bg-emerald-100 text-emerald-800 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
                                    'post_test' => 'bg-indigo-100 text-indigo-800 border-indigo-200 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-800',
                                    default => 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800'
                                };
                            @endphp
                            <div x-show="Math.floor({{ $index }} / pageSize) + 1 === page"
                                 x-cloak
                                 class="p-3 bg-gray-50/70 dark:bg-gray-750 border border-gray-200/80 dark:border-gray-700/60 rounded-xl flex items-center justify-between gap-3 shadow-2xs hover:border-amber-300 dark:hover:border-amber-700/60 hover:bg-amber-50/30 dark:hover:bg-amber-950/20 transition">
                                <div class="space-y-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide border rounded-md {{ $qBadgeClass }}">
                                            {{ $qTypeLabel }}
                                        </span>
                                        <span class="text-[11px] text-gray-500 dark:text-gray-400 flex items-center gap-1 font-medium">
                                            ⏱️ {{ $quiz->duration_minutes }} Menit
                                        </span>
                                    </div>
                                    <h4 class="text-xs font-bold text-gray-900 dark:text-white line-clamp-1">{{ $quiz->title }}</h4>
                                    <p class="text-[11px] text-gray-500 dark:text-gray-400 truncate">
                                        {{ $quiz->meeting->course->name }} • Pertemuan {{ $quiz->meeting->meeting_number }}
                                    </p>
                                </div>
                                @php
                                    $hasActiveAttempt = \App\Models\QuizAttempt::where('user_id', auth()->id())
                                        ->where('quiz_id', $quiz->id)
                                        ->where('status', 'in_progress')
                                        ->exists();
                                @endphp
                                <a href="{{ route('student.quizzes.show', $quiz) }}" class="shrink-0 px-3.5 py-2 {{ $hasActiveAttempt ? 'bg-amber-600 hover:bg-amber-700 font-extrabold' : 'bg-amber-500 hover:bg-amber-600 font-bold' }} text-white text-xs rounded-xl transition shadow-2xs">
                                    {{ $hasActiveAttempt ? '▶️ Lanjutkan' : 'Kerjakan' }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Modern Pagination Controls for Pending Tests -->
            @if($pendingTests->count() > 4)
                <div class="pt-4 mt-3 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-between text-xs">
                    <span class="text-[11px] text-gray-500 dark:text-gray-400 font-medium">
                        <span x-text="(page - 1) * pageSize + 1"></span>-<span x-text="Math.min(page * pageSize, total)"></span> dari {{ $pendingTests->count() }} test
                    </span>

                    <div class="flex items-center gap-1.5">
                        <button type="button"
                                @click="if (page > 1) page--"
                                :disabled="page === 1"
                                :class="page === 1 ? 'opacity-40 cursor-not-allowed text-gray-400 border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800' : 'text-amber-600 dark:text-amber-400 border-gray-200 dark:border-gray-700 hover:bg-amber-50 dark:hover:bg-amber-950/40 hover:border-amber-300 cursor-pointer bg-white dark:bg-gray-800'"
                                class="w-8 h-8 rounded-xl border flex items-center justify-center transition shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>

                        <div class="flex items-center gap-1">
                            <template x-for="p in Math.ceil(total / pageSize)" :key="p">
                                <button type="button"
                                        @click="page = p"
                                        :class="page === p ? 'bg-amber-500 text-white font-extrabold border-amber-500 shadow-2xs scale-105' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-750 cursor-pointer'"
                                        class="w-7 h-7 rounded-lg border text-[11px] transition-all font-semibold"
                                        x-text="p">
                                </button>
                            </template>
                        </div>

                        <button type="button"
                                @click="if (page * pageSize < total) page++"
                                :disabled="page * pageSize >= total"
                                :class="page * pageSize >= total ? 'opacity-40 cursor-not-allowed text-gray-400 border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800' : 'text-amber-600 dark:text-amber-400 border-gray-200 dark:border-gray-700 hover:bg-amber-50 dark:hover:bg-amber-950/40 hover:border-amber-300 cursor-pointer bg-white dark:bg-gray-800'"
                                class="w-8 h-8 rounded-xl border flex items-center justify-center transition shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>

        <!-- Aktivitas Terbaru Feed (Paginated 4 items per page, max 20) -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4 flex flex-col justify-between"
             x-data="{ page: 1, pageSize: 4, total: {{ $recentActivities->count() }} }">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Aktivitas Pembelajaran Terbaru
                    </h2>
                </div>

                @if($recentActivities->isEmpty())
                    <p class="text-xs text-gray-400 italic py-8 text-center">Belum ada aktivitas pembelajaran dari Dosen saat ini.</p>
                @else
                    <div class="space-y-2.5 min-h-[260px]">
                        @foreach($recentActivities as $index => $act)
                            <div x-show="Math.floor({{ $index }} / pageSize) + 1 === page" 
                                 x-cloak 
                                 class="p-3 bg-gray-50/70 dark:bg-gray-750 border border-gray-200/80 dark:border-gray-700/60 rounded-xl flex items-center justify-between gap-3 group hover:border-indigo-300 dark:hover:border-indigo-700/60 hover:bg-indigo-50/30 dark:hover:bg-indigo-950/20 transition shadow-2xs">
                                <div class="space-y-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide border rounded-md {{ $act['badge_bg'] }}">
                                            {{ $act['category'] }}
                                        </span>
                                        <span class="text-[11px] text-gray-500 dark:text-gray-400 flex items-center gap-1 font-medium">
                                            <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ $act['time_formatted'] }} <span class="text-gray-400">({{ $act['diff_time'] }})</span>
                                        </span>
                                    </div>
                                    <h4 class="text-xs font-bold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition line-clamp-1">
                                        <a href="{{ $act['url'] }}">{{ $act['title'] }}</a>
                                    </h4>
                                    <p class="text-[11px] text-gray-500 dark:text-gray-400 truncate">
                                        {{ $act['course_name'] }} • {{ $act['meeting_name'] }}
                                    </p>
                                </div>

                                <a href="{{ $act['url'] }}" class="shrink-0 px-3 py-1.5 bg-white dark:bg-gray-800 hover:bg-indigo-600 hover:text-white text-indigo-600 dark:text-indigo-300 text-xs font-bold rounded-lg transition border border-indigo-200 dark:border-indigo-800 shadow-2xs">
                                    Buka ↗
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Modern Pagination Controls for Recent Activities -->
            @if($recentActivities->count() > 4)
                <div class="pt-4 mt-3 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-between text-xs">
                    <span class="text-[11px] text-gray-500 dark:text-gray-400 font-medium">
                        <span x-text="(page - 1) * pageSize + 1"></span>-<span x-text="Math.min(page * pageSize, total)"></span> dari {{ $recentActivities->count() }} aktivitas
                    </span>

                    <div class="flex items-center gap-1.5">
                        <button type="button" 
                                @click="if (page > 1) page--" 
                                :disabled="page === 1"
                                :class="page === 1 ? 'opacity-40 cursor-not-allowed text-gray-400 border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800' : 'text-indigo-600 dark:text-indigo-400 border-gray-200 dark:border-gray-700 hover:bg-indigo-50 dark:hover:bg-indigo-950/40 hover:border-indigo-300 cursor-pointer bg-white dark:bg-gray-800'"
                                class="w-8 h-8 rounded-xl border flex items-center justify-center transition shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>

                        <div class="flex items-center gap-1">
                            <template x-for="p in Math.ceil(total / pageSize)" :key="p">
                                <button type="button"
                                        @click="page = p"
                                        :class="page === p ? 'bg-indigo-600 text-white font-extrabold border-indigo-600 shadow-2xs scale-105' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-750 cursor-pointer'"
                                        class="w-7 h-7 rounded-lg border text-[11px] transition-all font-semibold"
                                        x-text="p">
                                </button>
                            </template>
                        </div>

                        <button type="button" 
                                @click="if (page * pageSize < total) page++" 
                                :disabled="page * pageSize >= total"
                                :class="page * pageSize >= total ? 'opacity-40 cursor-not-allowed text-gray-400 border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800' : 'text-indigo-600 dark:text-indigo-400 border-gray-200 dark:border-gray-700 hover:bg-indigo-50 dark:hover:bg-indigo-950/40 hover:border-indigo-300 cursor-pointer bg-white dark:bg-gray-800'"
                                class="w-8 h-8 rounded-xl border flex items-center justify-center transition shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
