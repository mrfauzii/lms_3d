@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <a href="{{ route('student.courses.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Course Saya
    </a>

    <!-- Course Header Info Card -->
    <div class="p-6 sm:p-8 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-gray-100 dark:border-gray-700 pb-6">
            <div class="space-y-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-1 text-xs font-bold bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-lg">{{ $course->code }}</span>
                    <span class="px-2.5 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg">Semester {{ $course->semester_level }}</span>
                    <span class="px-2.5 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg">{{ $course->sks }} SKS</span>
                    <span class="px-2.5 py-1 text-xs font-semibold bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-lg">Tahun Ajaran {{ $course->academic_year }} ({{ ucfirst($course->academic_term) }})</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white">{{ $course->name }}</h1>
                <p class="text-xs text-gray-500 dark:text-gray-400">Dosen Pengajar: <strong class="text-indigo-600 dark:text-indigo-400">{{ $course->teacher->name ?? 'Dosen LMS' }}</strong></p>
            </div>

            <!-- Progress Box -->
            <div class="w-full md:w-64 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-xl border border-gray-200 dark:border-gray-600 space-y-2 shrink-0">
                <div class="flex justify-between text-xs font-semibold">
                    <span class="text-gray-600 dark:text-gray-300">Progress Course</span>
                    <span class="text-indigo-600 dark:text-indigo-400 font-bold">{{ $progressPercentage }}%</span>
                </div>
                <div class="w-full h-2.5 bg-gray-200 dark:bg-gray-600 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full transition-all duration-500" style="width: {{ $progressPercentage }}%"></div>
                </div>
                <p class="text-[11px] text-gray-400 text-right">{{ $unlockedMeetings }} / {{ $totalMeetings }} pertemuan selesai/terbuka</p>
            </div>
        </div>

        @if($course->description)
            <div class="space-y-1">
                <h3 class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Deskripsi Mata Kuliah</h3>
                <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">{{ $course->description }}</p>
            </div>
        @endif
    </div>

    <!-- Meetings List Section -->
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            Daftar Pertemuan Pembelajaran ({{ $totalMeetings }} Pertemuan)
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($meetingsStatus as $item)
                @php
                    $m = $item['meeting'];
                    $isUnlocked = $item['is_unlocked'];
                    $statusLabel = $item['status_label'];
                    $actProg = $item['activity_progress'];
                @endphp
                <div class="bg-white dark:bg-gray-800 border {{ $isUnlocked ? 'border-gray-200 dark:border-gray-700/60' : 'border-gray-200 dark:border-gray-700/40 bg-gray-50/50 dark:bg-gray-800/50' }} rounded-2xl p-5 shadow-xs flex flex-col justify-between space-y-4 transition">
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase">Pertemuan {{ $m->meeting_number }}</span>

                            <!-- Status Badge -->
                            @if($statusLabel === 'completed')
                                <span class="px-2.5 py-1 text-xs font-bold bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 rounded-lg flex items-center gap-1">
                                    ✓ Selesai
                                </span>
                            @elseif($statusLabel === 'in_progress')
                                <span class="px-2.5 py-1 text-xs font-bold bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300 rounded-lg flex items-center gap-1">
                                    🔓 Sedang Berlangsung
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-xs font-bold bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 rounded-lg flex items-center gap-1">
                                    🔒 Terkunci
                                </span>
                            @endif
                        </div>

                        <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ $m->title }}</h3>

                        @if($m->description)
                            <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2">{{ $m->description }}</p>
                        @endif

                        <!-- Progress Bar & Count -->
                        @if($isUnlocked && $actProg['total_items'] > 0)
                            <div class="space-y-1 pt-1 border-t border-gray-100 dark:border-gray-700/60">
                                <div class="flex justify-between text-[11px] font-semibold text-gray-600 dark:text-gray-400">
                                    <span>Aktivitas Selesai</span>
                                    <span>{{ $actProg['completed_items'] }} / {{ $actProg['total_items'] }} ({{ $actProg['percentage'] }}%)</span>
                                </div>
                                <div class="w-full h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-indigo-600 rounded-full transition-all duration-300" style="width: {{ $actProg['percentage'] }}%"></div>
                                </div>
                            </div>
                        @endif

                        <!-- Activity Badges summary -->
                        <div class="flex items-center gap-2 pt-1 flex-wrap">
                            @if($m->materials->count() > 0)
                                <span class="px-2 py-0.5 text-[11px] font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-md">📄 {{ $m->materials->count() }} Materi</span>
                            @endif
                            @if($m->quizzes->count() > 0)
                                <span class="px-2 py-0.5 text-[11px] font-medium bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 rounded-md">📝 {{ $m->quizzes->count() }} Kuis</span>
                            @endif
                            @if($m->assignments->count() > 0)
                                <span class="px-2 py-0.5 text-[11px] font-medium bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded-md">📌 {{ $m->assignments->count() }} Tugas</span>
                            @endif
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="pt-2 border-t border-gray-100 dark:border-gray-700">
                        @if($isUnlocked)
                            <a href="{{ route('student.meetings.show', $m) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs rounded-xl transition shadow-xs">
                                Masuk Pertemuan
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        @else
                            <a href="{{ route('student.meetings.show', $m) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-semibold text-xs rounded-xl transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                Buka Pertemuan (Pre-Test Wajib)
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
