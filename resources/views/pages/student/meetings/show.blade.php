@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <a href="{{ route('student.courses.show', $course) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke {{ $course->name }}
    </a>

    <!-- Flash Alert Success/Error -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Meeting Header Card -->
    <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-3">
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-1 text-xs font-bold bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-lg">Pertemuan {{ $meeting->meeting_number }}</span>
            <span class="text-xs text-gray-500 dark:text-gray-400">• {{ $course->name }} ({{ $course->code }})</span>
        </div>
        <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $meeting->title }}</h1>
        @if($meeting->description)
            <p class="text-xs text-gray-600 dark:text-gray-400">{{ $meeting->description }}</p>
        @endif
    </div>

    <!-- LOCKED GATE SCREEN (Requirement 6, 7, 8, 9) -->
    @if(!$isUnlocked)
        <div class="p-8 sm:p-12 bg-white dark:bg-gray-800 border-2 border-dashed border-amber-300 dark:border-amber-700/60 rounded-2xl text-center space-y-6 max-w-2xl mx-auto shadow-sm">
            <div class="w-16 h-16 bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400 rounded-2xl flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>

            <div class="space-y-2">
                <h2 class="text-xl font-extrabold text-gray-900 dark:text-white">🔒 Pertemuan Terkunci</h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 max-w-md mx-auto">
                    Pre-Test wajib diselesaikan sebelum kamu dapat mengakses materi pada pertemuan ini.
                </p>
            </div>

            @if($preTest)
                <div class="pt-2">
                    <a href="{{ route('student.quizzes.show', $preTest) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm rounded-xl transition shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Mulai Pre-Test Sekarang
                    </a>
                </div>
            @endif
        </div>
    @else
        <!-- UNLOCKED MEETING CONTENT -->

        <!-- Status pretest info if was required -->
        @if($preTestCompleted)
            <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 rounded-xl text-xs flex items-center justify-between">
                <span class="flex items-center gap-2 font-semibold">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    ✓ Pre-Test selesai. Materi pertemuan sudah dapat diakses.
                </span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Materi & AR Learning (2 cols) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Materi Section -->
                @if($meeting->materials->count() > 0)
                    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
                        <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            Materi Pembelajaran
                        </h2>

                        <div class="space-y-4 divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($meeting->materials as $mat)
                                <div class="pt-4 first:pt-0 space-y-3">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h3 class="text-sm font-bold text-gray-900 dark:text-white">{{ $mat->title }}</h3>
                                            @if($mat->description)
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $mat->description }}</p>
                                            @endif
                                        </div>
                                        @if($mat->file_path)
                                            <a href="{{ route('dosen.materials.download', $mat) }}" class="px-3 py-1.5 bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-300 hover:bg-indigo-100 text-xs font-semibold rounded-lg transition shrink-0 flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                Download Materi
                                            </a>
                                        @endif
                                    </div>

                                    <!-- AR Attached to this Material -->
                                    @if($mat->arAssets->count() > 0)
                                        <div class="p-3 bg-purple-50 dark:bg-purple-950/40 border border-purple-200 dark:border-purple-800/60 rounded-xl space-y-2">
                                            <div class="flex items-center gap-2 text-xs font-bold text-purple-700 dark:text-purple-300">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                                AR Learning Object Disertakan
                                            </div>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($mat->arAssets as $arAsset)
                                                    <a href="{{ route('student.ar.show', $arAsset) }}" class="px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold rounded-lg transition shadow-xs flex items-center gap-1.5">
                                                        <span>Scan / View AR: <strong>{{ $arAsset->title }}</strong></span>
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column: Quizzes & Assignments (1 col) -->
            <div class="space-y-6">
                <!-- Quizzes Card -->
                @if($preTest || $postTest)
                    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
                        <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Evaluasi & Kuis
                        </h2>

                        <div class="space-y-3">
                            <!-- Pre-Test -->
                            @if($preTest)
                                <div class="p-3 border border-gray-200 dark:border-gray-700 rounded-xl space-y-2">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-bold text-gray-900 dark:text-white">Pre-Test</span>
                                        @if($preTestCompleted)
                                            <span class="px-2 py-0.5 text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300 rounded-md">
                                                ✓ Selesai
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300 rounded-md">
                                                Belum dikerjakan
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $preTest->title }}</p>
                                    <a href="{{ route('student.quizzes.show', $preTest) }}" class="w-full inline-flex justify-center text-xs font-semibold px-3 py-1.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg transition">
                                        {{ $preTestCompleted ? 'Lihat Pre-Test' : 'Mulai Pre-Test' }}
                                    </a>
                                </div>
                            @endif

                            <!-- Post-Test -->
                            @if($postTest)
                                <div class="p-3 border border-gray-200 dark:border-gray-700 rounded-xl space-y-2">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-bold text-gray-900 dark:text-white">Post-Test</span>
                                        @if($postTestCompleted)
                                            <span class="px-2 py-0.5 text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300 rounded-md">
                                                ✓ Selesai
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300 rounded-md">
                                                Tersedia
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $postTest->title }}</p>
                                    <a href="{{ route('student.quizzes.show', $postTest) }}" class="w-full inline-flex justify-center text-xs font-semibold px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition shadow-xs">
                                        {{ $postTestCompleted ? 'Lihat Post-Test' : 'Mulai Post-Test' }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Assignments Card -->
                @if($assignmentsWithStatus->count() > 0)
                    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
                        <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Tugas Pertemuan
                        </h2>

                        <div class="space-y-3">
                            @foreach($assignmentsWithStatus as $item)
                                @php
                                    $assign = $item['assignment'];
                                    $isSubmitted = $item['is_submitted'];
                                    $submission = $item['submission'];
                                @endphp
                                <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-xl space-y-3">
                                    <div class="flex justify-between items-start">
                                        <h3 class="text-xs font-bold text-gray-900 dark:text-white">{{ $assign->title }}</h3>
                                        @if($isSubmitted)
                                            <span class="px-2 py-0.5 text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300 rounded-md shrink-0">
                                                ✓ Submitted
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300 rounded-md shrink-0">
                                                Belum Submit
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-[11px] text-gray-500 dark:text-gray-400">Deadline: <strong>{{ $assign->deadline ? $assign->deadline->format('d M Y, H:i') : '-' }}</strong></p>

                                    <a href="{{ route('student.assignments.show', $assign) }}" class="w-full inline-flex justify-center text-xs font-semibold px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition shadow-xs">
                                        {{ $isSubmitted ? 'Lihat Submission' : 'Buka & Submit Tugas' }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
