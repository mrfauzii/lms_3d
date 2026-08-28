@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'content', activeMeeting: 1 }">
    <!-- Back button & Header Banner -->
    <div class="space-y-4">
        <a href="{{ route('dosen.courses.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Course
        </a>

        <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <span class="px-2.5 py-1 text-xs font-bold bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-lg">{{ $course->code }}</span>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $course->name }}</h1>
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $course->status === 'published' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300' }}">
                        {{ ucfirst($course->status) }}
                    </span>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                    Semester {{ $course->semester_level }} • {{ $course->sks }} SKS • {{ ucfirst($course->academic_term) }} {{ $course->academic_year }} • Dosen: <span class="font-semibold text-blue-600 dark:text-blue-400">{{ $course->teacher->name }}</span>
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('dosen.courses.edit', $course) }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-xs font-medium rounded-xl transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Course
                </a>
            </div>
        </div>
    </div>

    <!-- Alert success/error -->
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

    <!-- Navigation Tabs -->
    <div class="border-b border-gray-200 dark:border-gray-700 flex gap-4">
        <button @click="activeTab = 'content'" :class="activeTab === 'content' ? 'border-blue-600 text-blue-600 dark:border-blue-400 dark:text-blue-400 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 font-medium'" class="pb-3 border-b-2 text-sm transition px-1 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            Struktur Pembelajaran (1–16 Pertemuan)
        </button>
        <button @click="activeTab = 'research'" :class="activeTab === 'research' ? 'border-blue-600 text-blue-600 dark:border-blue-400 dark:text-blue-400 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 font-medium'" class="pb-3 border-b-2 text-sm transition px-1 flex items-center gap-2">
            <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            📊 Matriks Riset Evaluasi (Pre, Modul, Post)
        </button>
        <button @click="activeTab = 'overview'" :class="activeTab === 'overview' ? 'border-blue-600 text-blue-600 dark:border-blue-400 dark:text-blue-400 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 font-medium'" class="pb-3 border-b-2 text-sm transition px-1 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Overview & Deskripsi
        </button>
        <button @click="activeTab = 'students'" :class="activeTab === 'students' ? 'border-blue-600 text-blue-600 dark:border-blue-400 dark:text-blue-400 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 font-medium'" class="pb-3 border-b-2 text-sm transition px-1 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Daftar Peserta Kelas ({{ $course->students->count() }})
        </button>
        <a href="{{ route('dosen.courses.team.index', $course) }}" class="pb-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 font-medium text-sm transition px-1 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            👥 Tim Dosen
            @if($course->courseTeachers->count() > 0)
                <span class="px-1.5 py-0.5 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-full text-[10px] font-bold">{{ $course->courseTeachers->count() + 1 }}</span>
            @endif
        </a>
    </div>

    <!-- TAB: MATRIKS RISET EVALUASI (PRE-TEST, MODUL TESTS, POST-TEST) -->
    <div x-show="activeTab === 'research'" class="bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b border-gray-100 dark:border-gray-700">
            <div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Matriks Riset Evaluasi Pembelajaran (Pre-Test, Modul Tests, Post-Test)
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Rekapitulasi perbandingan skor Pre-Test & Post-Test identik untuk Kelas Kontrol vs Kelas Eksperimen (Penggunaan Web AR 3D).
                </p>
            </div>
            <a href="{{ route('dosen.courses.research-matrix.export', $course) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export Matriks (CSV/Excel)
            </a>
        </div>

        <!-- Matrix Table -->
        <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-xl">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900/60 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-700">
                        <th class="p-3">No</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Nama Mahasiswa</th>
                        <th class="p-3 text-center">Kelompok Perlakuan</th>
                        <th class="p-3 text-center bg-blue-50 dark:bg-blue-950/40 text-blue-800 dark:text-blue-200">Pre-Test</th>
                        @foreach($course->meetings->take(5) as $m)
                            <th class="p-3 text-center">Modul {{ $m->meeting_number }}</th>
                        @endforeach
                        <th class="p-3 text-center bg-indigo-50 dark:bg-indigo-950/40 text-indigo-800 dark:text-indigo-200">Post-Test</th>
                        <th class="p-3 text-center bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-200">N-Gain Score</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                    @forelse($course->students as $idx => $st)
                        @php
                            $group = $st->pivot->group ?? 'eksperimen';
                            $preQuiz = $course->preTest ?: \App\Models\Quiz::whereIn('course_meeting_id', $course->meetings->pluck('id'))->where('type', 'pre_test')->first();
                            $postQuiz = $course->postTest ?: \App\Models\Quiz::whereIn('course_meeting_id', $course->meetings->pluck('id'))->where('type', 'post_test')->first();
                            $preScore = $preQuiz ? $preQuiz->getFinalScoreFor($st) : null;
                            $postScore = $postQuiz ? $postQuiz->getFinalScoreFor($st) : null;
                            $nGain = null;
                            if ($preScore !== null && $postScore !== null && (100 - $preScore) > 0) {
                                $nGain = round((($postScore - $preScore) / (100 - $preScore)) * 100, 1);
                            }
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                            <td class="p-3 font-semibold text-gray-500">{{ $idx + 1 }}</td>
                            <td class="p-3 font-mono font-bold text-gray-700 dark:text-gray-300">{{ $st->nim ?? '-' }}</td>
                            <td class="p-3 font-bold text-gray-900 dark:text-white">{{ $st->name }}</td>
                            <td class="p-3 text-center">
                                <form action="{{ route('dosen.courses.enrollments.toggle-group', [$course, $st]) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" title="Klik untuk mengubah kelompok perlakuan" class="px-2.5 py-1 rounded-full text-[11px] font-bold transition shadow-2xs {{ $group === 'eksperimen' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300 hover:bg-indigo-200' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300 hover:bg-gray-200' }}">
                                        {{ $group === 'eksperimen' ? '✨ Eksperimen (AR 3D)' : '📘 Kontrol (Biasa)' }}
                                    </button>
                                </form>
                            </td>
                            <td class="p-3 text-center font-bold text-blue-600 dark:text-blue-400 bg-blue-50/40 dark:bg-blue-950/20">
                                {{ $preScore !== null ? round($preScore, 1) : '-' }}
                            </td>
                            @foreach($course->meetings->take(5) as $m)
                                @php
                                    $mQuiz = $m->quizzes->where('type', 'modul_test')->first();
                                    $mScore = $mQuiz ? $mQuiz->getFinalScoreFor($st) : null;
                                @endphp
                                <td class="p-3 text-center font-semibold text-gray-700 dark:text-gray-300">
                                    {{ $mScore !== null ? round($mScore, 1) : '-' }}
                                </td>
                            @endforeach
                            <td class="p-3 text-center font-bold text-indigo-600 dark:text-indigo-400 bg-indigo-50/40 dark:bg-indigo-950/20">
                                {{ $postScore !== null ? round($postScore, 1) : '-' }}
                            </td>
                            <td class="p-3 text-center font-extrabold bg-emerald-50/40 dark:bg-emerald-950/20">
                                @if($nGain !== null)
                                    <span class="{{ $nGain >= 70 ? 'text-emerald-600 dark:text-emerald-400' : ($nGain >= 30 ? 'text-amber-600 dark:text-amber-400' : 'text-rose-600 dark:text-rose-400') }}">
                                        {{ $nGain }}%
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="p-6 text-center text-gray-500">Belum ada mahasiswa terdaftar di mata kuliah ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 1: OVERVIEW -->
    <div x-show="activeTab === 'overview'" class="bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs space-y-4">
        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Informasi Ringkas Mata Kuliah</h3>
        <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed">{{ $course->description ?? 'Belum ada deskripsi yang ditambahkan untuk mata kuliah ini.' }}</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-gray-100 dark:border-gray-700">
            <div>
                <span class="text-xs text-gray-400 block">Total Pertemuan</span>
                <span class="text-base font-bold text-gray-900 dark:text-white">16 Pertemuan</span>
            </div>
            <div>
                <span class="text-xs text-gray-400 block">Status Publikasi</span>
                <span class="text-base font-bold text-emerald-600 dark:text-emerald-400">{{ ucfirst($course->status) }}</span>
            </div>
            <div>
                <span class="text-xs text-gray-400 block">Pengajar</span>
                <span class="text-base font-bold text-gray-900 dark:text-white">{{ $course->teacher->name }}</span>
            </div>
            <div>
                <span class="text-xs text-gray-400 block">Tahun Ajaran</span>
                <span class="text-base font-bold text-gray-900 dark:text-white">{{ $course->academic_year }}</span>
            </div>
        </div>
    </div>

    <!-- TAB 3: DAFTAR PESERTA KELAS (MAHASISWA) -->
    <div x-show="activeTab === 'students'" class="bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs space-y-6">
        <div class="flex justify-between items-center pb-4 border-b border-gray-100 dark:border-gray-700">
            <div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Daftar Peserta Terdaftar ({{ $course->students->count() }} Mahasiswa)
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Daftar mahasiswa yang secara resmi mengontrak mata kuliah ini.</p>
            </div>
        </div>

        @if($course->students->isEmpty())
            <div class="text-center py-8 text-gray-400 dark:text-gray-500 text-sm space-y-2">
                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <p class="font-medium">Belum ada mahasiswa yang terdaftar di course ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-gray-600 dark:text-gray-300">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 uppercase text-[11px] font-semibold text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="p-3">#</th>
                            <th class="p-3">Nama Mahasiswa</th>
                            <th class="p-3">NIM</th>
                            <th class="p-3">Program Studi</th>
                            <th class="p-3">Kelas</th>
                            <th class="p-3">Kehadiran Presensi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($course->students as $index => $st)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition">
                                <td class="p-3 font-semibold text-gray-400">{{ $index + 1 }}</td>
                                <td class="p-3">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $st->name }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $st->email }}</div>
                                </td>
                                <td class="p-3 font-mono font-medium text-gray-700 dark:text-gray-300">{{ $st->nim ?? '-' }}</td>
                                <td class="p-3">{{ $st->study_program ?? '-' }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 font-bold bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300 rounded-md">
                                        {{ $st->class_name ?? 'Reguler' }}
                                    </span>
                                </td>
                                <td class="p-3">
                                    @php
                                        $attendedCount = \App\Models\AttendanceRecord::where('student_id', $st->id)
                                            ->whereHas('session.meeting', function($q) use ($course) {
                                                $q->where('course_id', $course->id);
                                            })
                                            ->where('status', 'hadir')
                                            ->count();
                                        $totalSessions = \App\Models\AttendanceSession::whereHas('meeting', function($q) use ($course) {
                                                $q->where('course_id', $course->id);
                                            })->count();
                                    @endphp
                                    <span class="px-2 py-1 font-bold rounded-lg text-[11px] {{ $attendedCount > 0 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400' }}">
                                        {{ $attendedCount }} / {{ $totalSessions }} Pertemuan
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- TAB 2: PERTEMUAN 1-16 CONTENT -->
    <div x-show="activeTab === 'content'" x-data="{ showGeneratePrePostModal: false }" class="space-y-4">

        <!-- PRE-TEST & POST-TEST TERPADU CARD -->
        @php
            $coursePreTest = \App\Models\Quiz::where('course_id', $course->id)->where('type', 'pre_test')->first();
            $coursePostTest = \App\Models\Quiz::where('course_id', $course->id)->where('type', 'post_test')->first();
            $hasPrePostTest = $coursePreTest && $coursePostTest;
            $bankSoalCount = \App\Models\QuestionBank::where('course_id', $course->id)->count();
        @endphp
        <div class="p-5 bg-white dark:bg-gray-800 border-2 {{ $hasPrePostTest ? 'border-emerald-300 dark:border-emerald-700' : 'border-indigo-300 dark:border-indigo-700' }} rounded-2xl shadow-xs">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 {{ $hasPrePostTest ? 'bg-emerald-100 dark:bg-emerald-900/50' : 'bg-indigo-100 dark:bg-indigo-900/50' }}">
                        @if($hasPrePostTest)
                            <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @else
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"/></svg>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 dark:text-white text-base">Pre-Test & Post-Test Terpadu</h3>
                        @if($hasPrePostTest)
                            <p class="text-xs text-emerald-700 dark:text-emerald-400 mt-0.5 font-semibold">
                                ✅ Sudah di-generate — {{ $coursePreTest->questions->count() }} soal identik
                            </p>
                            <div class="flex flex-wrap gap-2 mt-2">
                                <span class="px-2.5 py-1 text-[11px] font-bold bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-lg">
                                    📋 Pre-Test: {{ $coursePreTest->title }} (Pertemuan {{ $coursePreTest->meeting?->meeting_number ?? '1' }})
                                </span>
                                <span class="px-2.5 py-1 text-[11px] font-bold bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-lg">
                                    📋 Post-Test: {{ $coursePostTest->title }} (Pertemuan {{ $coursePostTest->meeting?->meeting_number ?? '16' }})
                                </span>
                            </div>
                        @else
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                Belum di-generate. Soal diambil dari Bank Soal per modul/pertemuan. 
                                <span class="font-semibold text-amber-600 dark:text-amber-400">({{ $bankSoalCount }} soal tersedia di Bank Soal)</span>
                            </p>
                        @endif
                    </div>
                </div>
                <div class="shrink-0">
                    @if($hasPrePostTest)
                        <span class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 font-bold rounded-xl text-xs cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Sudah Di-generate (Final)
                        </span>
                    @else
                        <button type="button" @click.stop="showGeneratePrePostModal = true" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-xl text-xs transition shadow-sm cursor-pointer">
                            <svg class="w-4 h-4 text-amber-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"/></svg>
                            ⚡ Generate Pre & Post-Test
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- MODAL: GENERATE PRE & POST-TEST TERPADU -->
        @if(!$hasPrePostTest)
        <div x-show="showGeneratePrePostModal" style="display: none;" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-lg overflow-hidden my-auto" @click.away="showGeneratePrePostModal = false">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center bg-white dark:bg-gray-800">
                    <div class="flex items-center gap-2">
                        <span class="p-1.5 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 rounded-lg text-xs font-bold">⚡</span>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Generate Pre-Test & Post-Test — {{ $course->name }}</h3>
                    </div>
                    <button type="button" @click="showGeneratePrePostModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form action="{{ route('dosen.courses.generate-pre-post-test', $course) }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div class="p-3.5 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 rounded-xl text-xs text-blue-800 dark:text-blue-300 leading-relaxed">
                        <span class="font-bold block mb-1">ℹ️ Ketentuan Pre-Test & Post-Test Riset:</span>
                        Sistem akan memilih butir soal dari <strong>Bank Soal ({{ $bankSoalCount }} soal tersedia)</strong> secara acak & proporsional dari setiap Modul/Pertemuan.
                        Pre-Test dan Post-Test yang dihasilkan akan memiliki <strong>100% soal yang identik</strong> untuk validitas pengujian.
                        <br><br>
                        <span class="font-bold text-amber-700 dark:text-amber-400">⚠️ Perhatian: Generate hanya bisa dilakukan 1 kali dan bersifat final.</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Judul Evaluasi / Ujian *</label>
                        <input type="text" name="title" value="Evaluasi Pembelajaran {{ $course->name }}" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" placeholder="Misal: Evaluasi Pembelajaran Python" required>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Durasi Pengerjaan (Menit) *</label>
                            <input type="number" name="duration_minutes" value="30" min="5" max="180" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Jumlah Soal per Modul *</label>
                            <input type="number" name="questions_per_module" value="2" min="1" max="20" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" required>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-2">
                        <button type="button" @click="showGeneratePrePostModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold rounded-xl shadow-xs flex items-center gap-1.5">
                            <span>⚡ Generate Pre & Post-Test (Final)</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        <div class="flex justify-between items-center bg-blue-50 dark:bg-blue-950/40 p-4 rounded-xl border border-blue-200 dark:border-blue-800">
            <span class="text-xs font-semibold text-blue-800 dark:text-blue-300">💡 Pertemuan 1–16 telah dibuat secara otomatis. Klik pada judul pertemuan untuk mengelola Materi, AR Asset, Modul Test, Tugas, atau Absensi.</span>
        </div>

        <!-- 16 Meetings Accordion -->
        <div class="space-y-4">
            @foreach($course->meetings as $meeting)
                <div class="bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-2xl shadow-xs overflow-hidden transition" x-data="{ showAddMaterial: false, showAddQuiz: false, showAddAssignment: false, editMeeting: false }">

                    <!-- Accordion Header -->
                    <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 cursor-pointer hover:bg-gray-50/70 dark:hover:bg-gray-700/30 select-none" @click="activeMeeting = (activeMeeting === {{ $meeting->meeting_number }} ? null : {{ $meeting->meeting_number }})">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl font-bold text-sm flex items-center justify-center shrink-0" :class="activeMeeting === {{ $meeting->meeting_number }} ? 'bg-blue-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300'">
                                P{{ $meeting->meeting_number }}
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-base">Pertemuan {{ $meeting->meeting_number }}: {{ $meeting->title }}</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-1">{{ $meeting->description ?? 'Klik untuk menambah materi, AR asset, kuis, atau tugas.' }}</p>
                            </div>
                        </div>

                        <!-- Activity Badges & Expand Icon -->
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 text-[11px] font-medium bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-md">
                                {{ $meeting->materials->count() }} Materi
                            </span>
                            <span class="px-2 py-0.5 text-[11px] font-medium bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-md">
                                {{ $meeting->quizzes->count() }} Kuis
                            </span>
                            <span class="px-2 py-0.5 text-[11px] font-medium bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 rounded-md">
                                {{ $meeting->assignments->count() }} Tugas
                            </span>
                            @if($meeting->is_pretest_required)
                                <span class="px-2 py-0.5 text-[11px] font-bold bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 rounded-md">
                                    🔒 Pre-Test Required
                                </span>
                            @endif
                            @if($meeting->attendanceSession)
                                <span class="px-2 py-0.5 text-[11px] font-medium bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-md">
                                    Absensi {{ $meeting->attendanceSession->is_open ? '(Buka)' : '(Tutup)' }}
                                </span>
                            @endif

                            <svg class="w-5 h-5 text-gray-400 transition-transform duration-200" :class="activeMeeting === {{ $meeting->meeting_number }} ? 'rotate-180 text-blue-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    <!-- Accordion Body -->
                    <div x-show="activeMeeting === {{ $meeting->meeting_number }}" x-collapse class="border-t-2 border-gray-200 dark:border-gray-700 p-6 space-y-6 bg-gray-50/40 dark:bg-gray-900/30">

                        <!-- Edit Topik Form Toggle -->
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aktivitas & Konten Pertemuan {{ $meeting->meeting_number }}</span>
                            <button @click="editMeeting = !editMeeting" class="text-xs text-blue-600 hover:underline font-medium">
                                <span x-show="!editMeeting">Edit Topik Pertemuan</span>
                                <span x-show="editMeeting">Batal Edit</span>
                            </button>
                        </div>

                        <!-- Edit Topik Form -->
                        <form x-show="editMeeting" action="{{ route('dosen.courses.meetings.update', [$course, $meeting]) }}" method="POST" class="p-4 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 space-y-3">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Topik / Judul Pertemuan</label>
                                <input type="text" name="title" value="{{ $meeting->title }}" required class="w-full mt-1 px-3 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-sm">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Deskripsi / Capaian Pembelajaran</label>
                                <textarea name="description" rows="2" class="w-full mt-1 px-3 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-sm">{{ $meeting->description }}</textarea>
                            </div>
                            <div class="p-3 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 rounded-lg">
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="is_pretest_required" value="1" {{ $meeting->is_pretest_required ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded">
                                    <span class="text-xs font-bold text-amber-800 dark:text-amber-300">
                                        Wajibkan Pre-Test (Gate Pertemuan): Mahasiswa tidak dapat membuka materi sebelum menyelesaikan Pre-Test
                                    </span>
                                </label>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="px-4 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg">Simpan Topik & Pengaturan Gate</button>
                            </div>
                        </form>

                        <!-- Action Toolbar: Tambah Materi, Pre-Test, Post-Test, Tugas, Absensi -->
                        <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-200 dark:border-gray-700">
                            <button type="button" @click="showAddMaterial = !showAddMaterial; showAddQuiz = false; showAddAssignment = false; if(showAddMaterial) $nextTick(() => $refs.addMaterialForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' }))" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition inline-flex items-center gap-1.5 shadow-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span x-text="showAddMaterial ? 'Tutup Form' : 'Upload Materi'"></span>
                            </button>
                            <button type="button" @click="showAddQuiz = !showAddQuiz; showAddMaterial = false; showAddAssignment = false; if(showAddQuiz) $nextTick(() => $refs.addQuizForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' }))" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition inline-flex items-center gap-1.5 shadow-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span x-text="showAddQuiz ? 'Tutup Form' : '+ Buat Kuis / Test'"></span>
                            </button>
                            <button type="button" @click="showAddAssignment = !showAddAssignment; showAddMaterial = false; showAddQuiz = false; if(showAddAssignment) $nextTick(() => $refs.addAssignmentForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' }))" class="px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-medium rounded-lg transition inline-flex items-center gap-1.5 shadow-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span x-text="showAddAssignment ? 'Tutup Form' : 'Buat Tugas'"></span>
                            </button>
                            @if(!$meeting->attendanceSession)
                                <form action="{{ route('dosen.meetings.attendance.store', $meeting) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium rounded-lg transition inline-flex items-center gap-1.5 shadow-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Buka Sesi Absensi
                                    </button>
                                </form>
                            @endif
                        </div>

                        <!-- INLINE FORM 1: UPLOAD MATERI -->
                        <form x-show="showAddMaterial" x-collapse x-ref="addMaterialForm" action="{{ route('dosen.meetings.materials.store', $meeting) }}" method="POST" enctype="multipart/form-data" class="p-5 bg-blue-50/70 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 rounded-2xl space-y-4 text-xs shadow-xs my-3">
                            @csrf
                            <div class="flex justify-between items-center pb-2 border-b border-blue-200 dark:border-blue-800">
                                <h4 class="font-bold text-blue-900 dark:text-blue-200 text-sm">Upload Materi Pembelajaran Baru — Pertemuan {{ $meeting->meeting_number }}</h4>
                                <button type="button" @click="showAddMaterial = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
                            </div>
                            <div>
                                <label class="font-bold text-gray-700 dark:text-gray-300">Judul Materi *</label>
                                <input type="text" name="title" required placeholder="Contoh: Modul Transmisi Roda Gigi" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                            </div>
                            <div>
                                <x-form.rich-editor name="description" label="Deskripsi / Isi Materi" placeholder="Tuliskan rangkuman atau isi materi pembelajaran di sini..." />
                            </div>
                            <div>
                                <label class="font-bold text-gray-700 dark:text-gray-300">Upload File (PDF, DOCX, PPTX, XLSX, ZIP, Gambar, Video)</label>
                                <input type="file" name="file" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                            </div>
                            <div>
                                <label class="font-bold text-indigo-600 dark:text-indigo-400">Hubungkan AR Asset (Opsional)</label>
                                <select name="ar_asset_id" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                    <option value="">-- Tidak menghubungkan AR Asset --</option>
                                    @foreach($availableArAssets as $assetOpt)
                                        <option value="{{ $assetOpt->id }}">{{ $assetOpt->title }} ({{ ucfirst($assetOpt->visibility) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="hidden" name="status" value="published">
                            <div class="flex justify-end gap-2 pt-2 border-t border-blue-200 dark:border-blue-800">
                                <button type="button" @click="showAddMaterial = false" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-200 transition">Batal</button>
                                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition shadow-xs">Simpan Materi</button>
                            </div>
                        </form>

                        <!-- INLINE FORM 2: BUAT KUIS -->
                        <form x-show="showAddQuiz" x-collapse x-ref="addQuizForm" action="{{ route('dosen.meetings.quizzes.store', $meeting) }}" method="POST" enctype="multipart/form-data" class="p-5 bg-indigo-50/70 dark:bg-indigo-950/40 border border-indigo-200 dark:border-indigo-800 rounded-2xl space-y-4 text-xs shadow-xs my-3">
                            @csrf
                            <div class="flex justify-between items-center pb-2 border-b border-indigo-200 dark:border-indigo-800">
                                <h4 class="font-bold text-indigo-900 dark:text-indigo-200 text-sm">Buat Kuis / Test Baru (Engine 5 Tipe Soal) — Pertemuan {{ $meeting->meeting_number }}</h4>
                                <button type="button" @click="showAddQuiz = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
                            </div>
                            <div>
                                <label class="font-bold text-gray-700 dark:text-gray-300">Judul Kuis *</label>
                                <input type="text" name="title" required placeholder="Contoh: Kuis Evaluasi Transmisi Roda Gigi" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                            </div>
                            <div>
                                @php
                                    $hasModulTest = $meeting->quizzes->where('type', 'modul_test')->first();
                                @endphp
                                <input type="hidden" name="type" value="modul_test">
                                <label class="font-bold text-gray-700 dark:text-gray-300">Tipe Evaluasi</label>
                                <div class="mt-1 px-3 py-2 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-700 rounded-xl font-semibold text-emerald-800 dark:text-emerald-300 text-xs">
                                    📝 Modul Test (Ujian Pertemuan {{ $meeting->meeting_number }})
                                </div>

                                <!-- STATUS BADGE -->
                                <div class="mt-2.5">
                                    <span class="px-2 py-0.5 rounded-lg font-bold border flex items-center gap-1 text-[11px] w-fit {{ $hasModulTest ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-300 dark:border-emerald-800' : 'bg-gray-50 dark:bg-gray-800 text-gray-500 border-gray-200 dark:border-gray-700' }}">
                                        <span>{{ $hasModulTest ? '✅' : '⚪' }} Modul Test:</span>
                                        <strong class="{{ $hasModulTest ? 'text-emerald-900 dark:text-emerald-200' : 'text-gray-400' }}">{{ $hasModulTest ? 'Sudah Ada' : 'Belum Dibuat' }}</strong>
                                    </span>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="font-bold text-gray-700 dark:text-gray-300">Durasi (Menit)</label>
                                    <input type="number" name="duration_minutes" value="15" min="1" required class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                </div>
                                <div>
                                    <label class="font-bold text-gray-700 dark:text-gray-300">Maks Percobaan</label>
                                    <input type="number" name="max_attempts" value="1" min="1" required class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="font-bold text-gray-700 dark:text-gray-300">Tata Letak Soal</label>
                                    <select name="layout" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                        <option value="all_in_one">Semua Soal (1 Halaman)</option>
                                        <option value="one_per_page">1 Soal Per Halaman (Navigasi Grid)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="font-bold text-gray-700 dark:text-gray-300">Metode Penilaian</label>
                                    <select name="grading_method" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                        <option value="highest">Nilai Tertinggi</option>
                                        <option value="average">Nilai Rata-rata</option>
                                        <option value="latest">Percobaan Terakhir</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="font-bold text-gray-700 dark:text-gray-300">Kata Sandi Masuk / Passcode (Opsional)</label>
                                <input type="text" name="passcode" placeholder="Kosongkan jika tidak ada password" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl font-mono">
                            </div>
                            <div class="flex gap-4 pt-1">
                                <label class="flex items-center gap-2 cursor-pointer font-semibold text-gray-700 dark:text-gray-300">
                                    <input type="checkbox" name="shuffle_questions" value="1" class="w-4 h-4 text-indigo-600 rounded">
                                    Acak Urutan Soal
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer font-semibold text-gray-700 dark:text-gray-300">
                                    <input type="checkbox" name="shuffle_options" value="1" class="w-4 h-4 text-indigo-600 rounded">
                                    Acak Urutan Opsi Jawaban
                                </label>
                            </div>

                            <!-- Section Input / Import Soal (Langsung Dibuat Saat Simpan Kuis) -->
                            <div class="pt-4 border-t border-indigo-200 dark:border-indigo-800 space-y-4" x-data="{ inputMode: 'manual', initQType: 'single_choice', extraQuestions: [] }">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-indigo-100/50 dark:bg-indigo-900/30 p-2.5 rounded-xl border border-indigo-200 dark:border-indigo-800">
                                    <span class="font-bold text-indigo-900 dark:text-indigo-200 text-xs">
                                        ✍️ Input & Import Soal Kuis (Otomatis Tersimpan Bersama Kuis)
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="inputMode = 'manual'" :class="inputMode === 'manual' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100'" class="px-3 py-1 text-[11px] font-bold rounded-lg transition">
                                            ✍️ Tambah Soal Manual
                                        </button>
                                        <button type="button" @click="inputMode = 'import'" :class="inputMode === 'import' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100'" class="px-3 py-1 text-[11px] font-bold rounded-lg transition">
                                            📥 Import File Soal (CSV/TXT)
                                        </button>
                                    </div>
                                </div>

                                <!-- MODE 1: MANUAL ADD QUESTION & MULTI-SOAL BUILDER -->
                                <div x-show="inputMode === 'manual'" class="space-y-4">
                                    <!-- Soal Pertama -->
                                    <div class="p-3 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 space-y-3">
                                        <div class="flex justify-between items-center">
                                            <span class="font-bold text-indigo-600 dark:text-indigo-400 text-xs">Pertanyaan #1</span>
                                            <span class="text-[10px] text-gray-400">Engine 5 Tipe Soal</span>
                                        </div>
                                        <div class="grid grid-cols-3 gap-2">
                                            <div class="col-span-2">
                                                <label class="font-bold text-gray-700 dark:text-gray-300">Teks Pertanyaan</label>
                                                <input type="text" name="initial_question" placeholder="Contoh: Apakah fungsi utama dari sistem transmisi roda gigi?" class="w-full mt-1 px-3 py-1.5 bg-gray-50 dark:bg-gray-700 border rounded-xl">
                                            </div>
                                            <div>
                                                <label class="font-bold text-gray-700 dark:text-gray-300">Tipe Soal *</label>
                                                <select name="initial_type" x-model="initQType" class="w-full mt-1 px-2.5 py-1.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl font-medium text-gray-900 dark:text-white">
                                                    <option value="single_choice">Pilihan Ganda (Single Choice A, B, C, D)</option>
                                                    <option value="multiple_choice">Pilihan Ganda (Multiple Choice Checkbox)</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Single Choice -->
                                        <template x-if="initQType === 'single_choice'">
                                            <div class="space-y-2">
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div><label class="font-semibold">Pilihan A</label><input type="text" name="initial_option_a" placeholder="Opsi A" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                    <div><label class="font-semibold">Pilihan B</label><input type="text" name="initial_option_b" placeholder="Opsi B" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                    <div><label class="font-semibold">Pilihan C</label><input type="text" name="initial_option_c" placeholder="Opsi C" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                    <div><label class="font-semibold">Pilihan D</label><input type="text" name="initial_option_d" placeholder="Opsi D" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                </div>
                                                <div class="w-48">
                                                    <label class="font-bold">Jawaban Benar</label>
                                                    <select name="initial_correct_answer" class="w-full mt-0.5 px-2 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl font-bold">
                                                        <option value="a">A</option><option value="b">B</option><option value="c">C</option><option value="d">D</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </template>

                                        <!-- Multiple Choice -->
                                        <template x-if="initQType === 'multiple_choice'">
                                            <div class="space-y-2">
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div><label class="font-semibold">Pilihan A</label><input type="text" name="initial_options_text[]" placeholder="Opsi A" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                    <div><label class="font-semibold">Pilihan B</label><input type="text" name="initial_options_text[]" placeholder="Opsi B" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                    <div><label class="font-semibold">Pilihan C</label><input type="text" name="initial_options_text[]" placeholder="Opsi C" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                    <div><label class="font-semibold">Pilihan D</label><input type="text" name="initial_options_text[]" placeholder="Opsi D" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                </div>
                                                <div>
                                                    <label class="font-semibold block mb-1">Centang Jawaban yang Benar (Bisa lebih dari 1):</label>
                                                    <div class="flex gap-4">
                                                        <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" name="initial_correct_answers[]" value="a"> A</label>
                                                        <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" name="initial_correct_answers[]" value="b"> B</label>
                                                        <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" name="initial_correct_answers[]" value="c"> C</label>
                                                        <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" name="initial_correct_answers[]" value="d"> D</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>

                                        <!-- True/False -->
                                        <template x-if="initQType === 'true_false'">
                                            <div class="w-48">
                                                <label class="font-bold">Kunci Jawaban Benar</label>
                                                <select name="initial_correct_answer" class="w-full mt-0.5 px-2 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl font-bold">
                                                    <option value="true">Benar (True)</option>
                                                    <option value="false">Salah (False)</option>
                                                </select>
                                            </div>
                                        </template>

                                        <!-- Short Answer -->
                                        <template x-if="initQType === 'short_answer'">
                                            <div>
                                                <label class="font-bold">Kata Kunci Jawaban Benar (Pisahkan dengan koma)</label>
                                                <input type="text" name="initial_short_answer_keywords" placeholder="Contoh: transmisi, roda gigi, gear" class="w-full mt-1 px-3 py-1.5 bg-gray-50 dark:bg-gray-700 border rounded-xl">
                                            </div>
                                        </template>

                                        <!-- Essay -->
                                        <template x-if="initQType === 'essay'">
                                            <p class="text-xs text-gray-500 italic">Soal esai membutuhkan penilaian manual oleh Dosen setelah kuis diselesaikan mahasiswa.</p>
                                        </template>

                                        <div class="grid grid-cols-3 gap-2 pt-1 border-t border-gray-100 dark:border-gray-700">
                                            <div class="col-span-2">
                                                <label class="font-semibold">Pembahasan / Explanation (Opsional)</label>
                                                <input type="text" name="initial_explanation" placeholder="Penjelasan jawaban untuk mahasiswa..." class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl">
                                            </div>
                                            <div>
                                                <label class="font-semibold">Bobot Nilai</label>
                                                <input type="number" name="initial_weight" value="1" min="1" class="w-full mt-0.5 px-2 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Multi Soal Tambahan Loop -->
                                    <template x-for="(qItem, index) in extraQuestions" :key="index">
                                        <div class="p-3 bg-white dark:bg-gray-800 rounded-xl border border-indigo-200 dark:border-indigo-800 space-y-3">
                                            <div class="flex justify-between items-center">
                                                <span class="font-bold text-indigo-600 dark:text-indigo-400 text-xs" x-text="'Pertanyaan #' + (index + 2)"></span>
                                                <button type="button" @click="extraQuestions.splice(index, 1)" class="text-rose-500 hover:text-rose-700 text-xs font-bold">&times; Hapus Soal Ini</button>
                                            </div>
                                            <div class="grid grid-cols-3 gap-2">
                                                <div class="col-span-2">
                                                    <label class="font-bold">Teks Pertanyaan *</label>
                                                    <input type="text" :name="'questions[' + index + '][question]'" x-model="qItem.question" placeholder="Ketikkan teks pertanyaan..." required class="w-full mt-1 px-3 py-1.5 bg-gray-50 dark:bg-gray-700 border rounded-xl">
                                                </div>
                                                <div>
                                                    <label class="font-bold">Tipe Soal *</label>
                                                    <select :name="'questions[' + index + '][type]'" x-model="qItem.type" class="w-full mt-1 px-2.5 py-1.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl font-medium text-gray-900 dark:text-white">
                                                        <option value="single_choice">Pilihan Ganda (Single Choice A, B, C, D)</option>
                                                        <option value="multiple_choice">Pilihan Ganda (Multiple Choice Checkbox)</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Options for Extra Single Choice -->
                                            <template x-if="qItem.type === 'single_choice'">
                                                <div class="space-y-2">
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <div><label class="font-semibold">Pilihan A</label><input type="text" :name="'questions[' + index + '][option_a]'" placeholder="Opsi A" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                        <div><label class="font-semibold">Pilihan B</label><input type="text" :name="'questions[' + index + '][option_b]'" placeholder="Opsi B" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                        <div><label class="font-semibold">Pilihan C</label><input type="text" :name="'questions[' + index + '][option_c]'" placeholder="Opsi C" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                        <div><label class="font-semibold">Pilihan D</label><input type="text" :name="'questions[' + index + '][option_d]'" placeholder="Opsi D" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                    </div>
                                                    <div class="w-48">
                                                        <label class="font-bold">Jawaban Benar</label>
                                                        <select :name="'questions[' + index + '][correct_answer]'" class="w-full mt-0.5 px-2 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl font-bold">
                                                            <option value="a">A</option><option value="b">B</option><option value="c">C</option><option value="d">D</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </template>

                                            <!-- Options for Extra Multiple Choice -->
                                            <template x-if="qItem.type === 'multiple_choice'">
                                                <div class="space-y-2">
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <div><label class="font-semibold">Pilihan A</label><input type="text" :name="'questions[' + index + '][options_text][]'" placeholder="Opsi A" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                        <div><label class="font-semibold">Pilihan B</label><input type="text" :name="'questions[' + index + '][options_text][]'" placeholder="Opsi B" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                        <div><label class="font-semibold">Pilihan C</label><input type="text" :name="'questions[' + index + '][options_text][]'" placeholder="Opsi C" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                        <div><label class="font-semibold">Pilihan D</label><input type="text" :name="'questions[' + index + '][options_text][]'" placeholder="Opsi D" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl"></div>
                                                    </div>
                                                    <div>
                                                        <label class="font-semibold block mb-1">Centang Jawaban Benar:</label>
                                                        <div class="flex gap-4">
                                                            <label class="flex items-center gap-1"><input type="checkbox" :name="'questions[' + index + '][correct_answers][]'" value="a"> A</label>
                                                            <label class="flex items-center gap-1"><input type="checkbox" :name="'questions[' + index + '][correct_answers][]'" value="b"> B</label>
                                                            <label class="flex items-center gap-1"><input type="checkbox" :name="'questions[' + index + '][correct_answers][]'" value="c"> C</label>
                                                            <label class="flex items-center gap-1"><input type="checkbox" :name="'questions[' + index + '][correct_answers][]'" value="d"> D</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>

                                            <div class="grid grid-cols-3 gap-2 pt-1 border-t border-gray-100 dark:border-gray-700">
                                                <div class="col-span-2">
                                                    <label class="font-semibold">Pembahasan / Explanation</label>
                                                    <input type="text" :name="'questions[' + index + '][explanation]'" placeholder="Penjelasan..." class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl">
                                                </div>
                                                <div>
                                                    <label class="font-semibold">Bobot Nilai</label>
                                                    <input type="number" :name="'questions[' + index + '][weight]'" value="1" min="1" class="w-full mt-0.5 px-2 py-1 bg-gray-50 dark:bg-gray-700 border rounded-xl">
                                                </div>
                                            </div>
                                        </div>
                                    </template>

                                    <button type="button" @click="extraQuestions.push({ type: 'single_choice', question: '', weight: 1 })" class="w-full py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300 font-bold border border-indigo-200 dark:border-indigo-800 rounded-xl transition text-xs flex items-center justify-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        + Tambah Soal Lainnya (Multi-Soal Builder)
                                    </button>
                                </div>

                                <!-- MODE 2: IMPORT FILE SOAL MASSAL -->
                                <div x-show="inputMode === 'import'" class="p-4 bg-emerald-50/80 dark:bg-emerald-950/50 rounded-xl border border-emerald-200 dark:border-emerald-800 space-y-3">
                                    <div class="font-bold text-emerald-900 dark:text-emerald-200 text-xs flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        <span>Upload File Soal Massal (.CSV / .TXT Aiken)</span>
                                    </div>
                                    <p class="text-[11px] text-gray-600 dark:text-gray-300 leading-relaxed">
                                        Upload file format <code>.csv</code> (dengan kolom: <code>question, option_a, option_b, option_c, option_d, correct_answer, explanation</code>) atau format <code>.txt</code> Aiken Moodle. Seluruh soal di file akan otomatis dimasukkan ke kuis ini!
                                    </p>
                                    <div>
                                        <label class="font-bold text-gray-700 dark:text-gray-300">Pilih File Soal (.CSV atau .TXT)</label>
                                        <input type="file" name="import_file" accept=".csv,.txt" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border border-emerald-300 dark:border-emerald-700 rounded-xl text-xs">
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="status" value="published">
                            <div class="flex justify-end gap-2 pt-2 border-t border-indigo-200 dark:border-indigo-800">
                                <button type="button" @click="showAddQuiz = false" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-200 transition">Batal</button>
                                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition shadow-xs">Simpan Kuis & Soal</button>
                            </div>
                        </form>

                        <!-- INLINE FORM 3: BUAT TUGAS -->
                        <form x-show="showAddAssignment" x-collapse x-ref="addAssignmentForm" action="{{ route('dosen.meetings.assignments.store', $meeting) }}" method="POST" enctype="multipart/form-data" class="p-5 bg-amber-50/70 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 rounded-2xl space-y-4 text-xs shadow-xs my-3">
                            @csrf
                            <div class="flex justify-between items-center pb-2 border-b border-amber-200 dark:border-amber-800">
                                <h4 class="font-bold text-amber-900 dark:bg-amber-200 text-sm">Buat Tugas Baru — Pertemuan {{ $meeting->meeting_number }}</h4>
                                <button type="button" @click="showAddAssignment = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
                            </div>
                            <div>
                                <label class="font-bold text-gray-700 dark:text-gray-300">Judul Tugas *</label>
                                <input type="text" name="title" required placeholder="Contoh: Analisis Rasion Gear Transmisi" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                            </div>
                            <div>
                                <x-form.rich-editor name="instructions" label="Instruksi Tugas" placeholder="Tuliskan petunjuk pengerjaan tugas, kriteria penilaian, atau format jawaban..." required />
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="font-bold text-gray-700 dark:text-gray-300">Deadline *</label>
                                    <input type="datetime-local" name="deadline" required class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                </div>
                                <div>
                                    <label class="font-bold text-gray-700 dark:text-gray-300">Nilai Maksimal</label>
                                    <input type="number" name="max_score" value="100" min="1" max="100" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                </div>
                            </div>
                            <div>
                                <label class="font-bold text-gray-700 dark:text-gray-300">Lampiran Soal/Panduan (Opsional)</label>
                                <input type="file" name="file" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                            </div>
                            <input type="hidden" name="status" value="published">
                            <div class="flex justify-end gap-2 pt-2 border-t border-amber-200 dark:border-amber-800">
                                <button type="button" @click="showAddAssignment = false" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-200 transition">Batal</button>
                                <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-700 text-white font-semibold rounded-xl transition shadow-xs">Simpan Tugas</button>
                            </div>
                        </form>

                        <!-- SECTION 1: MATERI & AR ATTACHMENTS -->
                        <div class="space-y-3">
                            <h4 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Materi Pembelajaran & AR Models
                            </h4>

                            @if($meeting->materials->isEmpty())
                                <p class="text-xs text-gray-400 italic">Belum ada materi untuk pertemuan ini.</p>
                            @else
                                <div class="space-y-4">
                                    @foreach($meeting->materials as $material)
                                        <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl space-y-4 shadow-2xs" x-data="{ editMaterial: false }">
                                            <!-- Top Bar: Badge, Title & Edit/Delete Buttons -->
                                            <div class="flex justify-between items-start gap-4 pb-3 border-b border-gray-100 dark:border-gray-700/60">
                                                <div>
                                                    <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-md">
                                                        {{ strtoupper($material->file_type ?? 'Materi') }}
                                                    </span>
                                                    <h5 class="font-extrabold text-gray-900 dark:text-white text-base sm:text-lg mt-1.5 tracking-tight">{{ $material->title }}</h5>
                                                </div>

                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <button type="button" @click="editMaterial = !editMaterial; if(editMaterial) $nextTick(() => $refs.editMaterialForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' }))" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 hover:bg-amber-100 dark:hover:bg-amber-900/60 border border-amber-200/60 dark:border-amber-800/60 rounded-lg text-xs font-semibold transition">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                        <span x-text="editMaterial ? 'Batal' : 'Edit'"></span>
                                                    </button>
                                                    <form action="{{ route('dosen.materials.destroy', $material) }}" method="POST" onsubmit="return confirm('Hapus materi ini?')" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/60 border border-rose-200/60 dark:border-rose-800/60 rounded-lg text-xs font-semibold transition">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <!-- Description Content (Full Width Across Entire Card Width) -->
                                            @if($material->description)
                                                <div class="material-description-content w-full leading-relaxed">{!! $material->description !!}</div>
                                            @endif

                                            @if($material->file_path)
                                                <div class="pt-1">
                                                    <a href="{{ route('dosen.materials.download', $material) }}" target="_blank" class="inline-flex items-center gap-3 p-2.5 bg-blue-50/80 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800/60 rounded-xl hover:bg-blue-100 dark:hover:bg-blue-950/70 hover:shadow-xs transition group cursor-pointer w-full">
                                                        <div class="w-8 h-8 bg-blue-100 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-800/80 rounded-lg flex items-center justify-center shrink-0 shadow-xs">
                                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                                                <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM9.5 11.5C9.5 12.3 8.8 13 8 13H7V15H5.5V9H8C8.8 9 9.5 9.7 9.5 10.5V11.5ZM14.5 13.5C14.5 14.3 13.8 15 13 15H10.5V9H13C13.8 9 14.5 9.7 14.5 10.5V13.5ZM18.5 10.5H16.5V11.7H18V13H16.5V15H15V9H18.5V10.5ZM7 10.5H8V11.5H7V10.5ZM12 10.5H13V13.5H12V10.5Z"/>
                                                            </svg>
                                                        </div>
                                                        <div class="grow min-w-0 text-left">
                                                            <span class="text-xs font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition flex items-center gap-1.5 truncate">
                                                                <span class="truncate">{{ $material->file_name ?? ('Dokumen_Materi.' . ($material->file_type ?? 'file')) }}</span>
                                                                <svg class="w-3.5 h-3.5 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                            </span>
                                                            <span class="text-[10px] text-gray-500 dark:text-gray-400 block truncate">Klik untuk lihat / download {{ strtoupper($material->file_type ?? 'file') }} di tab baru ↗</span>
                                                        </div>
                                                    </a>
                                                </div>
                                            @endif

                                            <!-- AR Assets Attached to this material -->
                                            <div class="pt-2 border-t border-gray-100 dark:border-gray-700/60 space-y-2">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-[11px] font-bold text-indigo-600 dark:text-indigo-400 flex items-center gap-1">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                                        AR Assets Hubungan ({{ $material->arAssets->count() }}):
                                                    </span>
                                                </div>

                                                <div class="flex flex-wrap gap-1.5">
                                                    @foreach($material->arAssets as $arAsset)
                                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 text-xs rounded-lg border border-indigo-200 dark:border-indigo-800">
                                                            <a href="{{ route('dosen.ar-assets.show', $arAsset) }}" class="font-medium hover:underline flex items-center gap-1">
                                                                <span>{{ $arAsset->title }}</span>
                                                            </a>
                                                            <form action="{{ route('dosen.materials.detach-ar', [$material, $arAsset]) }}" method="POST" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-indigo-400 hover:text-rose-600 font-bold ml-1" title="Lepas AR Asset">&times;</button>
                                                            </form>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <!-- Attach AR Asset form -->
                                                <form action="{{ route('dosen.materials.attach-ar', $material) }}" method="POST" class="flex gap-2 pt-1">
                                                    @csrf
                                                    <select name="ar_asset_id" required class="w-full text-xs px-2.5 py-1.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg">
                                                        <option value="">-- Pilih AR Asset dari Library --</option>
                                                        @foreach($availableArAssets as $assetOpt)
                                                            <option value="{{ $assetOpt->id }}">{{ $assetOpt->title }} ({{ ucfirst($assetOpt->visibility) }})</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-lg shrink-0 hover:bg-indigo-700">+ Attach AR</button>
                                                </form>
                                            </div>

                                            <!-- INLINE EDIT MATERIAL FORM -->
                                            <div x-show="editMaterial" x-collapse x-ref="editMaterialForm" class="p-4 bg-amber-50/70 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 rounded-2xl space-y-3 mt-3 text-xs">
                                                <div class="flex justify-between items-center pb-2 border-b border-amber-200 dark:border-amber-800">
                                                    <h5 class="font-bold text-amber-900 dark:text-amber-200 text-sm">Edit Materi — {{ $material->title }}</h5>
                                                    <button type="button" @click="editMaterial = false" class="text-gray-400 hover:text-gray-600 font-bold">&times;</button>
                                                </div>

                                                <form action="{{ route('dosen.materials.update', $material) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                                    @csrf
                                                    @method('PUT')
                                                    <div>
                                                        <label class="font-bold text-gray-700 dark:text-gray-300">Judul Materi *</label>
                                                        <input type="text" name="title" value="{{ $material->title }}" required class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                                    </div>
                                                    <div>
                                                        <x-form.rich-editor name="description" label="Deskripsi / Isi Materi" :value="$material->description" placeholder="Tuliskan rangkuman atau isi materi pembelajaran di sini..." />
                                                    </div>
                                                    <div>
                                                        <label class="font-bold text-gray-700 dark:text-gray-300">Ganti File (Opsional)</label>
                                                        @if($material->file_name)
                                                            <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">File saat ini: <strong class="text-gray-700 dark:text-gray-300">{{ $material->file_name }}</strong></p>
                                                        @endif
                                                        <input type="file" name="file" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                                    </div>
                                                    <input type="hidden" name="status" value="published">

                                                    <div class="flex justify-end gap-2 pt-2 border-t border-amber-200 dark:border-amber-800">
                                                        <button type="button" @click="editMaterial = false" class="px-4 py-1.5 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-200 transition">Batal</button>
                                                        <button type="submit" class="px-5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- SECTION 2: PRE-TEST & POST-TEST QUIZZES -->
                        <div class="space-y-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <h4 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                Kuis / Evaluasi (Pre-Test & Post-Test)
                            </h4>

                            @if($meeting->quizzes->isEmpty())
                                <p class="text-xs text-gray-400 italic">Belum ada kuis untuk pertemuan ini.</p>
                            @else
                                <div class="space-y-3">
                                    @foreach($meeting->quizzes as $quiz)
                                        <div class="p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl space-y-3 shadow-2xs" x-data="{ showQuestions: false, addQ: false, editQuizModal: false, quizResultsModal: false }">
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="px-2.5 py-0.5 text-xs font-bold uppercase rounded-md {{ $quiz->type === 'pre_test' ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300' : ($quiz->type === 'post_test' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300' : ($quiz->type === 'uts' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300' : ($quiz->type === 'uas' ? 'bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-300' : 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300'))) }}">
                                                        {{ $quiz->type === 'pre_test' ? 'Pre-Test (Pembuka)' : ($quiz->type === 'post_test' ? 'Post-Test (Evaluasi)' : ($quiz->type === 'uts' ? 'UTS' : ($quiz->type === 'uas' ? 'UAS' : 'Kuis'))) }}
                                                    </span>
                                                    <h5 class="font-bold text-gray-900 dark:text-white text-sm">{{ $quiz->title }}</h5>
                                                    <span class="text-xs text-gray-400">({{ $quiz->duration_minutes }} Menit • Max {{ $quiz->max_attempts }}x Percobaan)</span>
                                                </div>
                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <button type="button" @click="quizResultsModal = !quizResultsModal; editQuizModal = false; showQuestions = false; if(quizResultsModal) $nextTick(() => $refs.quizResultsPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' }))" class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 border border-emerald-200/60 dark:border-emerald-800/60 rounded-lg text-xs font-semibold transition">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                                        <span x-text="quizResultsModal ? 'Tutup Hasil' : 'Hasil & Nilai ({{ $quiz->attempts->count() }})'"></span>
                                                    </button>
                                                    <button type="button" @click="showQuestions = !showQuestions; quizResultsModal = false; editQuizModal = false; if(showQuestions) $nextTick(() => $refs.questionsPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' }))" class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 hover:bg-blue-100 dark:hover:bg-blue-900/60 border border-blue-200/60 dark:border-blue-800/60 rounded-lg text-xs font-semibold transition">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                        <span x-show="!showQuestions">Soal ({{ $quiz->questions->count() }})</span>
                                                        <span x-show="showQuestions">Tutup Soal</span>
                                                    </button>
                                                    <button type="button" @click="editQuizModal = !editQuizModal; quizResultsModal = false; showQuestions = false; if(editQuizModal) $nextTick(() => $refs.editQuizForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' }))" class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 hover:bg-amber-100 dark:hover:bg-amber-900/60 border border-amber-200/60 dark:border-amber-800/60 rounded-lg text-xs font-semibold transition">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                        <span x-text="editQuizModal ? 'Batal' : 'Edit'"></span>
                                                    </button>
                                                    <form action="{{ route('dosen.quizzes.destroy', $quiz) }}" method="POST" onsubmit="return confirm('Hapus kuis ini?')" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/60 border border-rose-200/60 dark:border-rose-800/60 rounded-lg text-xs font-semibold transition">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <!-- INLINE QUIZ RESULTS & REKAP PANEL -->
                                            <div x-show="quizResultsModal" x-collapse x-ref="quizResultsPanel" class="p-5 bg-emerald-50/70 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-2xl space-y-4 my-3 text-xs shadow-xs">
                                                <div class="flex justify-between items-center pb-2 border-b border-emerald-200 dark:border-emerald-800">
                                                    <div>
                                                        <h3 class="font-bold text-gray-900 dark:text-white text-base">Rekap Hasil Kuis — {{ $quiz->title }}</h3>
                                                        <p class="text-xs text-gray-500">Tipe: {{ strtoupper(str_replace('_', ' ', $quiz->type)) }} • {{ $quiz->attempts->count() }} Percobaan Pengerjaan</p>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <a href="{{ route('dosen.quizzes.export', $quiz) }}" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg transition inline-flex items-center gap-1">
                                                            📥 Ekspor CSV
                                                        </a>
                                                        <button type="button" @click="quizResultsModal = false" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                                                    </div>
                                                </div>

                                                @php
                                                    $avgScore = $quiz->attempts->count() > 0 ? round($quiz->attempts->avg('score'), 1) : 0;
                                                    $maxScore = $quiz->attempts->count() > 0 ? $quiz->attempts->max('score') : 0;
                                                    $minScore = $quiz->attempts->count() > 0 ? $quiz->attempts->min('score') : 0;
                                                @endphp

                                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-3 bg-white dark:bg-gray-800 rounded-xl text-xs border border-emerald-100 dark:border-emerald-900">
                                                    <div>
                                                        <span class="text-gray-400 block">Total Mengerjakan</span>
                                                        <span class="font-bold text-gray-900 dark:text-white text-sm">{{ $quiz->attempts->count() }} Percobaan</span>
                                                    </div>
                                                    <div>
                                                        <span class="text-gray-400 block">Rata-rata Nilai</span>
                                                        <span class="font-bold text-emerald-600 dark:text-emerald-400 text-sm">{{ $avgScore }} / 100</span>
                                                    </div>
                                                    <div>
                                                        <span class="text-gray-400 block">Nilai Tertinggi</span>
                                                        <span class="font-bold text-indigo-600 dark:text-indigo-400 text-sm">{{ $maxScore }}</span>
                                                    </div>
                                                    <div>
                                                        <span class="text-gray-400 block">Nilai Terendah</span>
                                                        <span class="font-bold text-amber-600 dark:text-amber-400 text-sm">{{ $minScore }}</span>
                                                    </div>
                                                </div>

                                                @if($quiz->attempts->isEmpty())
                                                    <div class="text-center py-6 text-gray-400 dark:text-gray-500 text-xs italic">
                                                        Belum ada mahasiswa yang mengerjakan kuis ini.
                                                    </div>
                                                @else
                                                    <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-xl border border-emerald-100 dark:border-emerald-900">
                                                        <table class="w-full text-xs text-left text-gray-600 dark:text-gray-300">
                                                            <thead class="bg-gray-50 dark:bg-gray-700/50 uppercase text-[11px] font-semibold text-gray-500">
                                                                <tr>
                                                                    <th class="p-3 text-center w-10">#</th>
                                                                    <th class="p-3">Mahasiswa</th>
                                                                    <th class="p-3">Waktu Selesai</th>
                                                                    <th class="p-3">Anti-Curang (Tab)</th>
                                                                    <th class="p-3">Status / Nilai</th>
                                                                    <th class="p-3 text-left">AKSI</th>
                                                                </tr>
                                                            </thead>
                                                            @foreach($quiz->attempts as $attIdx => $att)
                                                                <tbody x-data="{ gradeDrawer: false }" class="divide-y divide-gray-100 dark:divide-gray-700 border-b border-gray-100 dark:border-gray-700">
                                                                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition">
                                                                        <td class="p-3 font-semibold text-gray-400 align-middle text-center w-10">
                                                                            {{ $attIdx + 1 }}
                                                                        </td>
                                                                        <td class="p-3 align-middle">
                                                                            <div class="font-bold text-gray-900 dark:text-white">{{ $att->student->name ?? 'Mahasiswa' }}</div>
                                                                            <div class="text-[11px] text-gray-400">{{ $att->student->email ?? '-' }}</div>
                                                                        </td>
                                                                        <td class="p-3 text-xs text-gray-500 dark:text-gray-400 align-middle whitespace-nowrap">
                                                                            {{ $att->completed_at ? $att->completed_at->format('d M Y, H:i') : 'Sedang Pengerjaan' }}
                                                                        </td>
                                                                        <td class="p-3 align-middle whitespace-nowrap">
                                                                            @if(($att->tab_switch_count ?? 0) > 0)
                                                                                <span class="px-2.5 py-1 bg-rose-100 dark:bg-rose-950/80 text-rose-800 dark:text-rose-300 text-[11px] font-extrabold rounded-lg border border-rose-300 dark:border-rose-800 inline-flex items-center gap-1">
                                                                                    ⚠️ {{ $att->tab_switch_count }}x Pindah Tab
                                                                                </span>
                                                                            @else
                                                                                <span class="px-2.5 py-1 bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 text-[11px] font-bold rounded-lg border border-emerald-200 dark:border-emerald-800 inline-flex items-center gap-1">
                                                                                    🟢 0x (Tertib)
                                                                                </span>
                                                                            @endif
                                                                        </td>
                                                                        <td class="p-3 align-middle whitespace-nowrap">
                                                                            @if($att->needs_manual_grading || $att->status === 'needs_grading')
                                                                                <span class="px-2.5 py-1 bg-amber-100 dark:bg-amber-900/60 text-amber-700 dark:text-amber-300 text-[11px] font-bold rounded-lg border border-amber-300 dark:border-amber-700">
                                                                                    ⏳ Perlu Penilaian
                                                                                </span>
                                                                            @else
                                                                                <span class="font-black text-emerald-600 dark:text-emerald-400 text-sm">
                                                                                    {{ $att->score }} <span class="text-xs text-gray-400 font-normal">/ 100</span>
                                                                                </span>
                                                                            @endif
                                                                        </td>
                                                                        <td class="p-3 text-left align-middle whitespace-nowrap">
                                                                            <button type="button" @click="gradeDrawer = !gradeDrawer" class="px-3 py-1.5 bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-100 dark:hover:bg-indigo-900/80 rounded-lg text-xs font-bold transition border border-indigo-200 dark:border-indigo-800 shadow-2xs">
                                                                                <span x-text="gradeDrawer ? '✕ Tutup' : 'Detail / Nilai'"></span>
                                                                            </button>
                                                                        </td>
                                                                    </tr>

                                                                    <!-- Inline Grading / Detail Drawer -->
                                                                    <tr x-show="gradeDrawer" class="bg-gray-50/80 dark:bg-gray-700/40">
                                                                        <td colspan="6" class="p-4 space-y-3">
                                                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b border-gray-200 dark:border-gray-600">
                                                                                <h6 class="font-bold text-xs text-gray-900 dark:text-white">Lembar Jawaban & Penilaian Dosen</h6>
                                                                                
                                                                                <!-- Anti-Curang Badge Banner -->
                                                                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold border {{ ($att->tab_switch_count ?? 0) > 0 ? 'bg-rose-100 dark:bg-rose-950/80 text-rose-800 dark:text-rose-200 border-rose-300 dark:border-rose-800' : 'bg-emerald-100 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-200 border-emerald-300 dark:border-emerald-800' }}">
                                                                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                                                    <span>Fitur Keamanan Anti-Curang: {{ ($att->tab_switch_count ?? 0) > 0 ? '⚠️ Terdeteksi ' . $att->tab_switch_count . 'x Berpindah Tab' : '🟢 Tertib (0x Berpindah Tab)' }}</span>
                                                                                </div>
                                                                            </div>
                                                                            <form action="{{ route('dosen.attempts.grade', $att) }}" method="POST" class="space-y-3">
                                                                                @csrf
                                                                                @php
                                                                                    $attAnswers = $att->user_answers ?? [];
                                                                                    $attFeedback = $att->feedback['essay_grades'] ?? [];
                                                                                @endphp
                                                                                @foreach($quiz->questions as $qIdx => $qItem)
                                                                                    <div class="p-3 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 text-xs space-y-2">
                                                                                        <div class="flex justify-between items-start">
                                                                                            <span class="font-bold text-gray-800 dark:text-gray-200">{{ $qIdx + 1 }}. {{ $qItem->question }} (Bobot: {{ $qItem->weight }})</span>
                                                                                            <span class="px-1.5 py-0.5 text-[10px] uppercase font-bold rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                                                                                                {{ str_replace('_', ' ', $qItem->type ?? 'single_choice') }}
                                                                                            </span>
                                                                                        </div>

                                                                                        <div class="p-2 bg-gray-50 dark:bg-gray-700/50 rounded text-gray-700 dark:text-gray-300">
                                                                                            <span class="text-[10px] text-gray-400 font-bold block">Jawaban Mahasiswa:</span>
                                                                                            @php $studentAnsVal = $attAnswers[$qItem->id] ?? null; @endphp
                                                                                            <strong>
                                                                                                @if(is_array($studentAnsVal))
                                                                                                    {{ implode(', ', $studentAnsVal) }}
                                                                                                @else
                                                                                                    {{ $studentAnsVal ?? '(Kosong)' }}
                                                                                                @endif
                                                                                            </strong>
                                                                                        </div>

                                                                                        @if($qItem->type === 'essay')
                                                                                            <div class="pt-1 flex items-center gap-2">
                                                                                                <label class="font-semibold text-indigo-600 dark:text-indigo-400">Beri Nilai (Max {{ $qItem->weight }} Poin):</label>
                                                                                                <input type="number" step="0.5" name="essay_grades[{{ $qItem->id }}]" value="{{ $attFeedback[$qItem->id] ?? $qItem->weight }}" min="0" max="{{ $qItem->weight }}" required class="w-20 px-2 py-1 bg-white dark:bg-gray-700 border rounded font-bold">
                                                                                            </div>
                                                                                        @endif
                                                                                    </div>
                                                                                @endforeach
                                                                                <div class="flex justify-end pt-1">
                                                                                    <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg transition">Simpan Penilaian Nilai</button>
                                                                                </div>
                                                                            </form>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            @endforeach
                                                        </table>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- INLINE EDIT QUIZ FORM -->
                                            <div x-show="editQuizModal" x-collapse x-ref="editQuizForm" class="p-5 bg-amber-50/70 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 rounded-2xl space-y-4 my-3 text-xs shadow-xs">
                                                <div class="flex justify-between items-center pb-2 border-b border-amber-200 dark:border-amber-800">
                                                    <h5 class="font-bold text-amber-900 dark:text-amber-200 text-sm">Edit Kuis — {{ $quiz->title }}</h5>
                                                    <button type="button" @click="editQuizModal = false" class="text-gray-400 hover:text-gray-600 font-bold">&times;</button>
                                                </div>

                                                <form action="{{ route('dosen.quizzes.update', $quiz) }}" method="POST" class="space-y-4">
                                                    @csrf
                                                    @method('PUT')
                                                    <div>
                                                        <label class="font-bold text-gray-700 dark:text-gray-300">Judul Kuis *</label>
                                                        <input type="text" name="title" value="{{ $quiz->title }}" required class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                                    </div>
                                                    <div>
                                                        <label class="font-bold text-gray-700 dark:text-gray-300">Tipe Kuis</label>
                                                        @if(in_array($quiz->type, ['pre_test', 'post_test']))
                                                            <input type="hidden" name="type" value="{{ $quiz->type }}">
                                                            <div class="mt-1 px-3 py-2 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-700 rounded-xl font-semibold text-blue-800 dark:text-blue-300 text-xs">
                                                                🔒 {{ $quiz->type === 'pre_test' ? 'Pre-Test (Dikelola otomatis oleh sistem)' : 'Post-Test (Dikelola otomatis oleh sistem)' }}
                                                            </div>
                                                        @else
                                                            <input type="hidden" name="type" value="modul_test">
                                                            <div class="mt-1 px-3 py-2 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-700 rounded-xl font-semibold text-emerald-800 dark:text-emerald-300 text-xs">
                                                                📝 Modul Test (Ujian Pertemuan)
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-3">
                                                        <div>
                                                            <label class="font-bold text-gray-700 dark:text-gray-300">Durasi (Menit)</label>
                                                            <input type="number" name="duration_minutes" value="{{ $quiz->duration_minutes }}" min="1" required class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                                        </div>
                                                        <div>
                                                            <label class="font-bold text-gray-700 dark:text-gray-300">Maks Percobaan</label>
                                                            <input type="number" name="max_attempts" value="{{ $quiz->max_attempts }}" min="1" required class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                                        </div>
                                                    </div>

                                                    <!-- Phase 2 Settings -->
                                                    <div class="grid grid-cols-2 gap-3">
                                                        <div>
                                                            <label class="font-bold text-gray-700 dark:text-gray-300">Tata Letak Soal</label>
                                                            <select name="layout" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                                                <option value="all_in_one" {{ ($quiz->layout ?? '') === 'all_in_one' ? 'selected' : '' }}>Semua Soal (1 Halaman)</option>
                                                                <option value="one_per_page" {{ ($quiz->layout ?? '') === 'one_per_page' ? 'selected' : '' }}>1 Soal Per Halaman (Navigasi)</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label class="font-bold text-gray-700 dark:text-gray-300">Metode Penilaian</label>
                                                            <select name="grading_method" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                                                <option value="highest" {{ ($quiz->grading_method ?? '') === 'highest' ? 'selected' : '' }}>Nilai Tertinggi</option>
                                                                <option value="average" {{ ($quiz->grading_method ?? '') === 'average' ? 'selected' : '' }}>Nilai Rata-rata</option>
                                                                <option value="latest" {{ ($quiz->grading_method ?? '') === 'latest' ? 'selected' : '' }}>Percobaan Terakhir</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div>
                                                        <label class="font-bold text-gray-700 dark:text-gray-300">Kata Sandi Masuk / Passcode (Opsional)</label>
                                                        <input type="text" name="passcode" value="{{ $quiz->passcode }}" placeholder="Kosongkan jika tidak ada password" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl font-mono">
                                                    </div>

                                                    <div class="flex gap-4 pt-1">
                                                        <label class="flex items-center gap-2 cursor-pointer font-semibold text-gray-700 dark:text-gray-300">
                                                            <input type="checkbox" name="shuffle_questions" value="1" {{ $quiz->shuffle_questions ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 rounded">
                                                            Acak Urutan Soal
                                                        </label>
                                                        <label class="flex items-center gap-2 cursor-pointer font-semibold text-gray-700 dark:text-gray-300">
                                                            <input type="checkbox" name="shuffle_options" value="1" {{ $quiz->shuffle_options ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 rounded">
                                                            Acak Urutan Opsi Jawaban
                                                        </label>
                                                    </div>

                                                    <div>
                                                        <label class="font-bold text-gray-700 dark:text-gray-300">Status Kuis</label>
                                                        <select name="status" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                                            <option value="published" {{ $quiz->status === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                                                            <option value="draft" {{ $quiz->status === 'draft' ? 'selected' : '' }}>Draft (Disembunyikan)</option>
                                                        </select>
                                                    </div>

                                                    <div class="flex justify-end gap-2 pt-2 border-t border-amber-200 dark:border-amber-800">
                                                        <button type="button" @click="editQuizModal = false" class="px-4 py-1.5 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-200 transition">Batal</button>
                                                        <button type="submit" class="px-5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>

                                            <!-- Questions Drawer -->
                                            <div x-show="showQuestions" x-data="{ importQ: false, equalizeQ: false }" class="pt-3 border-t border-gray-100 dark:border-gray-700 space-y-3">
                                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                                    <div class="flex items-center gap-2">
                                                        <span class="text-xs font-bold text-gray-700 dark:text-gray-200">Daftar Pertanyaan ({{ $quiz->questions->count() }})</span>
                                                        <span class="px-2 py-0.5 text-[11px] font-extrabold bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 rounded-md border border-amber-300/60 dark:border-amber-800/60">
                                                            Total Bobot: {{ $quiz->questions->sum('weight') }} Poin
                                                        </span>
                                                    </div>
                                                    <div class="flex flex-wrap gap-1.5">
                                                        <button type="button" @click="equalizeQ = !equalizeQ; importQ = false; addQ = false" class="text-xs px-2.5 py-1 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-bold inline-flex items-center gap-1 shadow-2xs transition">
                                                            ⚡ Normalisasi Bobot (Total 100)
                                                        </button>
                                                        <button type="button" @click="importQ = !importQ; equalizeQ = false; addQ = false" class="text-xs px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold inline-flex items-center gap-1 shadow-2xs transition">
                                                            📥 Impor Soal (CSV/Txt)
                                                        </button>
                                                        <a href="{{ route('dosen.question-banks.index', ['course_id' => $meeting->course_id]) }}" class="text-xs px-2.5 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-bold inline-flex items-center gap-1 shadow-2xs transition">
                                                            🏦 Bank Soal
                                                        </a>
                                                        <button type="button" @click="addQ = !addQ; equalizeQ = false; importQ = false" class="text-xs px-2.5 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-bold shadow-2xs transition">
                                                            + Tambah Soal
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Form / Konfirmasi Rata-ratakan Bobot Soal -->
                                                <form x-show="equalizeQ" action="{{ route('dosen.quizzes.equalize-weights', $quiz) }}" method="POST" class="p-4 bg-amber-50/90 dark:bg-amber-950/50 rounded-xl space-y-3 text-xs border border-amber-300 dark:border-amber-700 shadow-2xs">
                                                    @csrf
                                                    <div class="flex items-center gap-2 font-bold text-amber-900 dark:text-amber-200 text-xs">
                                                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                                        <span>Konfirmasi Pembobotan Otomatis Soal Kuis (Nilai Maksimum 100)</span>
                                                    </div>
                                                    
                                                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                                        Sistem akan secara otomatis meratakan bobot seluruh <strong>{{ $quiz->questions->count() }} soal</strong> agar akumulasi bobot menghasilkan total <strong>100 Poin</strong> (Rata-rata <strong>~{{ $quiz->questions->count() > 0 ? round(100 / $quiz->questions->count(), 1) : 0 }} Poin per soal</strong>).
                                                    </p>

                                                    <div class="flex items-center gap-3 bg-white dark:bg-gray-800 p-2.5 rounded-lg border border-amber-200 dark:border-amber-800">
                                                        <label class="font-bold text-gray-700 dark:text-gray-300">Target Nilai Maksimum Kuis:</label>
                                                        <input type="number" name="target_total" value="100" min="1" max="1000" class="w-24 px-3 py-1 bg-amber-50 dark:bg-amber-950/50 border border-amber-300 dark:border-amber-700 rounded-lg font-extrabold text-amber-700 dark:text-amber-300 text-center">
                                                        <span class="font-semibold text-gray-500">Poin</span>
                                                    </div>

                                                    <div class="p-2.5 bg-amber-100/70 dark:bg-amber-900/50 rounded-lg text-[11px] font-semibold text-amber-900 dark:text-amber-200">
                                                        ⚠️ Apakah Anda yakin ingin memperbarui dan meratakan bobot {{ $quiz->questions->count() }} soal ke total nilai di atas?
                                                    </div>

                                                    <div class="flex justify-end gap-2 pt-1">
                                                        <button type="button" @click="equalizeQ = false" class="px-3.5 py-1.5 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 font-bold rounded-lg hover:bg-gray-300 transition">
                                                            ✕ Tidak, Batal
                                                        </button>
                                                        <button type="submit" class="px-4 py-1.5 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-lg transition shadow-xs flex items-center gap-1">
                                                            ✓ Ya, Terapkan Pembobotan Otomatis
                                                        </button>
                                                    </div>
                                                </form>

                                                <!-- Form Impor Soal -->
                                                <form x-show="importQ" action="{{ route('dosen.quizzes.import-questions', $quiz) }}" method="POST" enctype="multipart/form-data" class="p-3 bg-emerald-50/70 dark:bg-emerald-950/40 rounded-lg space-y-2 text-xs border border-emerald-200 dark:border-emerald-800">
                                                    @csrf
                                                    <div class="font-bold text-emerald-800 dark:text-emerald-300">Impor Soal Massal (Format CSV / Aiken TXT)</div>
                                                    <p class="text-[11px] text-gray-600 dark:text-gray-400">
                                                        Upload file <code>.csv</code> (header: question, option_a, option_b, option_c, option_d, correct_answer) atau format <code>.txt</code> Aiken Moodle.
                                                    </p>
                                                    <div class="flex items-center gap-2">
                                                        <input type="file" name="file" required accept=".csv,.txt" class="px-2 py-1 bg-white dark:bg-gray-800 border rounded text-xs">
                                                        <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded">Upload & Impor</button>
                                                    </div>
                                                </form>

                                                <!-- Form Tambah Soal (Dynamic 5 Types) -->
                                                <form x-show="addQ" x-data="{ qType: 'single_choice' }" action="{{ route('dosen.quizzes.questions.store', $quiz) }}" method="POST" class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg space-y-3 text-xs border border-gray-200 dark:border-gray-600">
                                                    @csrf
                                                    <div class="grid grid-cols-3 gap-2">
                                                        <div class="col-span-2">
                                                            <label class="font-semibold">Pertanyaan *</label>
                                                            <input type="text" name="question" required placeholder="Tuliskan teks pertanyaan..." class="w-full mt-1 px-3 py-1.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded">
                                                        </div>
                                                        <div>
                                                            <label class="font-semibold">Tipe Soal *</label>
                                                            <select name="type" x-model="qType" class="w-full mt-1 px-2.5 py-1.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded font-medium text-gray-900 dark:text-white">
                                                                 <option value="single_choice">Pilihan Ganda (Single Choice A, B, C, D)</option>
                                                                 <option value="multiple_choice">Pilihan Ganda (Multiple Choice Checkbox)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- INPUT OPSI BERDASARKAN TIPE -->
                                                    <!-- Single Choice -->
                                                    <template x-if="qType === 'single_choice'">
                                                        <div class="space-y-2">
                                                            <div class="grid grid-cols-2 gap-2">
                                                                <div>
                                                                    <label>Pilihan A *</label>
                                                                    <input type="text" name="option_a" required class="w-full mt-0.5 px-2.5 py-1 bg-white dark:bg-gray-800 border rounded">
                                                                </div>
                                                                <div>
                                                                    <label>Pilihan B *</label>
                                                                    <input type="text" name="option_b" required class="w-full mt-0.5 px-2.5 py-1 bg-white dark:bg-gray-800 border rounded">
                                                                </div>
                                                                <div>
                                                                    <label>Pilihan C *</label>
                                                                    <input type="text" name="option_c" required class="w-full mt-0.5 px-2.5 py-1 bg-white dark:bg-gray-800 border rounded">
                                                                </div>
                                                                <div>
                                                                    <label>Pilihan D *</label>
                                                                    <input type="text" name="option_d" required class="w-full mt-0.5 px-2.5 py-1 bg-white dark:bg-gray-800 border rounded">
                                                                </div>
                                                            </div>
                                                            <div class="w-48">
                                                                <label class="font-semibold">Jawaban Benar *</label>
                                                                <select name="correct_answer" required class="w-full mt-0.5 px-2 py-1 bg-white dark:bg-gray-800 border rounded">
                                                                    <option value="a">A</option>
                                                                    <option value="b">B</option>
                                                                    <option value="c">C</option>
                                                                    <option value="d">D</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <!-- Multiple Choice (Checkboxes) -->
                                                    <template x-if="qType === 'multiple_choice'">
                                                        <div class="space-y-2">
                                                            <div class="grid grid-cols-2 gap-2">
                                                                <div>
                                                                    <label>Pilihan A *</label>
                                                                    <input type="text" name="options_text[]" required class="w-full mt-0.5 px-2.5 py-1 bg-white dark:bg-gray-800 border rounded">
                                                                </div>
                                                                <div>
                                                                    <label>Pilihan B *</label>
                                                                    <input type="text" name="options_text[]" required class="w-full mt-0.5 px-2.5 py-1 bg-white dark:bg-gray-800 border rounded">
                                                                </div>
                                                                <div>
                                                                    <label>Pilihan C *</label>
                                                                    <input type="text" name="options_text[]" required class="w-full mt-0.5 px-2.5 py-1 bg-white dark:bg-gray-800 border rounded">
                                                                </div>
                                                                <div>
                                                                    <label>Pilihan D *</label>
                                                                    <input type="text" name="options_text[]" required class="w-full mt-0.5 px-2.5 py-1 bg-white dark:bg-gray-800 border rounded">
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <label class="font-semibold block mb-1">Centang Jawaban yang Benar (Bisa lebih dari 1):</label>
                                                                <div class="flex gap-4">
                                                                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" name="correct_answers[]" value="a"> A</label>
                                                                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" name="correct_answers[]" value="b"> B</label>
                                                                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" name="correct_answers[]" value="c"> C</label>
                                                                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" name="correct_answers[]" value="d"> D</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <div class="grid grid-cols-3 gap-2 pt-1 border-t border-gray-200 dark:border-gray-600">
                                                        <div class="col-span-2">
                                                            <label class="font-semibold">Pembahasan / Explanation (Opsional)</label>
                                                            <input type="text" name="explanation" placeholder="Penjelasan jawaban untuk mahasiswa..." class="w-full mt-0.5 px-2.5 py-1 bg-white dark:bg-gray-800 border rounded">
                                                        </div>
                                                        <div>
                                                            <label class="font-semibold">Bobot Nilai</label>
                                                            <input type="number" name="weight" value="1" min="1" class="w-full mt-0.5 px-2 py-1 bg-white dark:bg-gray-800 border rounded">
                                                        </div>
                                                    </div>

                                                    <div class="flex justify-end pt-1">
                                                        <button type="submit" class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded font-bold transition">Simpan Soal</button>
                                                    </div>
                                                </form>

                                                <!-- Questions List -->
                                                @if($quiz->questions->isEmpty())
                                                    <p class="text-xs text-gray-400 italic">Belum ada soal pada kuis ini.</p>
                                                @else
                                                    <div class="space-y-2">
                                                        @foreach($quiz->questions as $idx => $q)
                                                            <div class="p-2.5 bg-gray-50 dark:bg-gray-700/30 rounded border border-gray-100 dark:border-gray-700 text-xs space-y-2" x-data="{ editQ: false, qType: '{{ $q->type ?? 'single_choice' }}' }">
                                                                <div class="flex justify-between items-start gap-2 font-semibold">
                                                                    <div>
                                                                        <span class="px-1.5 py-0.5 text-[10px] font-bold rounded bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 uppercase mr-1">
                                                                            {{ str_replace('_', ' ', $q->type ?? 'single_choice') }}
                                                                        </span>
                                                                        <span class="text-gray-900 dark:text-white">{{ $idx + 1 }}. {{ $q->question }}</span>
                                                                        <span class="text-[10px] text-gray-400 font-normal ml-2">(Bobot: {{ $q->weight }})</span>
                                                                    </div>
                                                                    <div class="flex items-center gap-1.5 shrink-0">
                                                                        <button type="button" @click="editQ = !editQ" class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 hover:bg-amber-100 dark:hover:bg-amber-900/60 border border-amber-200/60 dark:border-amber-800/60 rounded-md text-[11px] font-semibold transition">
                                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                                            Edit
                                                                        </button>
                                                                        <form action="{{ route('dosen.questions.destroy', $q) }}" method="POST" onsubmit="return confirm('Hapus soal ini?')" class="inline">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="submit" class="inline-flex items-center gap-1 px-2 py-0.5 bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/60 border border-rose-200/60 dark:border-rose-800/60 rounded-md text-[11px] font-semibold transition">
                                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                                                Hapus
                                                                            </button>
                                                                        </form>
                                                                    </div>
                                                                </div>

                                                                <!-- Dynamic 5 Question Types Inline Edit Form -->
                                                                <form x-show="editQ" action="{{ route('dosen.questions.update', $q) }}" method="POST" class="p-3 bg-white dark:bg-gray-800 rounded-lg space-y-3 text-xs border border-indigo-200 dark:border-indigo-700 mt-2">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="grid grid-cols-3 gap-2">
                                                                        <div class="col-span-2">
                                                                            <label class="font-semibold">Pertanyaan *</label>
                                                                            <input type="text" name="question" value="{{ $q->question }}" required class="w-full mt-1 px-3 py-1.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded">
                                                                        </div>
                                                                        <div>
                                                                            <label class="font-semibold">Tipe Soal *</label>
                                                                            <select name="type" x-model="qType" class="w-full mt-1 px-2.5 py-1.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded font-medium text-gray-900 dark:text-white">
                                                                                 <option value="single_choice">Pilihan Ganda (Single Choice A, B, C, D)</option>
                                                                                 <option value="multiple_choice">Pilihan Ganda (Multiple Choice Checkbox)</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Single Choice Edit -->
                                                                    <template x-if="qType === 'single_choice'">
                                                                        <div class="space-y-2">
                                                                            <div class="grid grid-cols-2 gap-2">
                                                                                <div>
                                                                                    <label>Pilihan A *</label>
                                                                                    <input type="text" name="option_a" value="{{ $q->option_a }}" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                                </div>
                                                                                <div>
                                                                                    <label>Pilihan B *</label>
                                                                                    <input type="text" name="option_b" value="{{ $q->option_b }}" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                                </div>
                                                                                <div>
                                                                                    <label>Pilihan C *</label>
                                                                                    <input type="text" name="option_c" value="{{ $q->option_c }}" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                                </div>
                                                                                <div>
                                                                                    <label>Pilihan D *</label>
                                                                                    <input type="text" name="option_d" value="{{ $q->option_d }}" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                                </div>
                                                                            </div>
                                                                            <div class="w-48">
                                                                                <label class="font-semibold">Jawaban Benar *</label>
                                                                                <select name="correct_answer" class="w-full mt-0.5 px-2 py-1 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                                    <option value="a" {{ ($q->correct_answer ?? ($q->correct_answers[0] ?? '')) === 'a' ? 'selected' : '' }}>A</option>
                                                                                    <option value="b" {{ ($q->correct_answer ?? ($q->correct_answers[0] ?? '')) === 'b' ? 'selected' : '' }}>B</option>
                                                                                    <option value="c" {{ ($q->correct_answer ?? ($q->correct_answers[0] ?? '')) === 'c' ? 'selected' : '' }}>C</option>
                                                                                    <option value="d" {{ ($q->correct_answer ?? ($q->correct_answers[0] ?? '')) === 'd' ? 'selected' : '' }}>D</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </template>

                                                                    <!-- Multiple Choice Edit -->
                                                                    <template x-if="qType === 'multiple_choice'">
                                                                        <div class="space-y-2">
                                                                            @php
                                                                                $opts = $q->formatted_options ?? [];
                                                                                $correctArr = $q->correct_answers ?? [];
                                                                            @endphp
                                                                            <div class="grid grid-cols-2 gap-2">
                                                                                <div>
                                                                                    <label>Pilihan A *</label>
                                                                                    <input type="text" name="options_text[]" value="{{ $opts[0]['text'] ?? $q->option_a }}" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                                </div>
                                                                                <div>
                                                                                    <label>Pilihan B *</label>
                                                                                    <input type="text" name="options_text[]" value="{{ $opts[1]['text'] ?? $q->option_b }}" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                                </div>
                                                                                <div>
                                                                                    <label>Pilihan C *</label>
                                                                                    <input type="text" name="options_text[]" value="{{ $opts[2]['text'] ?? $q->option_c }}" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                                </div>
                                                                                <div>
                                                                                    <label>Pilihan D *</label>
                                                                                    <input type="text" name="options_text[]" value="{{ $opts[3]['text'] ?? $q->option_d }}" class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                                </div>
                                                                            </div>
                                                                            <div>
                                                                                <label class="font-semibold block mb-1">Centang Jawaban yang Benar (Bisa lebih dari 1):</label>
                                                                                <div class="flex gap-4">
                                                                                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" name="correct_answers[]" value="a" {{ in_array('a', $correctArr) ? 'checked' : '' }}> A</label>
                                                                                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" name="correct_answers[]" value="b" {{ in_array('b', $correctArr) ? 'checked' : '' }}> B</label>
                                                                                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" name="correct_answers[]" value="c" {{ in_array('c', $correctArr) ? 'checked' : '' }}> C</label>
                                                                                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" name="correct_answers[]" value="d" {{ in_array('d', $correctArr) ? 'checked' : '' }}> D</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </template>

                                                                    <!-- True/False Edit -->
                                                                    <template x-if="qType === 'true_false'">
                                                                        <div class="w-48">
                                                                            <label class="font-semibold">Kunci Jawaban Benar *</label>
                                                                            <select name="correct_answer" class="w-full mt-0.5 px-2 py-1 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                                <option value="true" {{ ($q->correct_answer ?? ($q->correct_answers[0] ?? '')) === 'true' ? 'selected' : '' }}>Benar (True)</option>
                                                                                <option value="false" {{ ($q->correct_answer ?? ($q->correct_answers[0] ?? '')) === 'false' ? 'selected' : '' }}>Salah (False)</option>
                                                                            </select>
                                                                        </div>
                                                                    </template>

                                                                    <!-- Short Answer Edit -->
                                                                    <template x-if="qType === 'short_answer'">
                                                                        <div>
                                                                            <label class="font-semibold">Kata Kunci Jawaban Benar (Pisahkan dengan koma) *</label>
                                                                            <input type="text" name="short_answer_keywords" value="{{ is_array($q->correct_answers) ? implode(', ', $q->correct_answers) : $q->correct_answer }}" placeholder="Contoh: internet, web" class="w-full mt-1 px-3 py-1.5 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                        </div>
                                                                    </template>

                                                                    <!-- Essay Edit -->
                                                                    <template x-if="qType === 'essay'">
                                                                        <p class="text-xs text-gray-500 italic">Soal esai membutuhkan penilaian manual oleh Dosen setelah kuis diselesaikan mahasiswa.</p>
                                                                    </template>

                                                                    <div class="grid grid-cols-3 gap-2 pt-1 border-t border-gray-200 dark:border-gray-600">
                                                                        <div class="col-span-2">
                                                                            <label class="font-semibold">Pembahasan / Explanation (Opsional)</label>
                                                                            <input type="text" name="explanation" value="{{ $q->explanation }}" placeholder="Penjelasan jawaban untuk mahasiswa..." class="w-full mt-0.5 px-2.5 py-1 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                        </div>
                                                                        <div>
                                                                            <label class="font-semibold">Bobot Nilai</label>
                                                                            <input type="number" name="weight" value="{{ $q->weight }}" min="1" class="w-full mt-0.5 px-2 py-1 bg-gray-50 dark:bg-gray-700 border rounded">
                                                                        </div>
                                                                    </div>

                                                                    <div class="flex justify-end gap-2 pt-1">
                                                                        <button type="button" @click="editQ = false" class="px-3 py-1 bg-gray-200 dark:bg-gray-700 rounded font-medium">Batal</button>
                                                                        <button type="submit" class="px-3 py-1 bg-indigo-600 text-white rounded font-medium">Update Soal</button>
                                                                    </div>
                                                                </form>

                                                                <!-- Static Preview of Question, Answer Key & Discussion -->
                                                                <div x-show="!editQ" class="space-y-1.5 text-[11px] text-gray-600 dark:text-gray-400 pl-3">
                                                                    @if(($q->type ?? 'single_choice') === 'single_choice' || ($q->type ?? '') === 'multiple_choice')
                                                                        @php
                                                                            $opts = $q->formatted_options ?? [];
                                                                            $correctArr = $q->correct_answers ?? [];
                                                                        @endphp
                                                                        <div class="grid grid-cols-2 gap-1">
                                                                            @foreach($opts as $optItem)
                                                                                @php $isOptCorrect = in_array($optItem['id'], $correctArr) || ($q->correct_answer === $optItem['id']); @endphp
                                                                                <span class="{{ $isOptCorrect ? 'font-bold text-emerald-600 dark:text-emerald-400' : '' }}">
                                                                                    {{ strtoupper($optItem['id']) }}. {{ $optItem['text'] }} {{ $isOptCorrect ? '✓' : '' }}
                                                                                </span>
                                                                            @endforeach
                                                                        </div>
                                                                    @elseif(($q->type ?? '') === 'true_false')
                                                                        <div class="font-semibold text-emerald-600 dark:text-emerald-400">
                                                                            Kunci Jawaban: {{ ($q->correct_answer ?? ($q->correct_answers[0] ?? '')) === 'true' ? 'Benar (True)' : 'Salah (False)' }}
                                                                        </div>
                                                                    @elseif(($q->type ?? '') === 'short_answer')
                                                                        <div class="font-semibold text-indigo-600 dark:text-indigo-400">
                                                                            Kata Kunci Benar: {{ is_array($q->correct_answers) ? implode(', ', $q->correct_answers) : $q->correct_answer }}
                                                                        </div>
                                                                    @elseif(($q->type ?? '') === 'essay')
                                                                        <div class="text-amber-600 dark:text-amber-400 italic">
                                                                            (Penilaian Esai Manual oleh Dosen)
                                                                        </div>
                                                                    @endif

                                                                    @if(!empty($q->explanation))
                                                                        <div class="text-indigo-700 dark:text-indigo-300 bg-indigo-50/70 dark:bg-indigo-950/40 p-2 rounded-lg border border-indigo-200/60 dark:border-indigo-900/50 mt-1">
                                                                            <strong>💡 Pembahasan / Explanation:</strong> {{ $q->explanation }}
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- SECTION 3: TUGAS / ASSIGNMENT -->
                        <div class="space-y-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <h4 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                Tugas Mahasiswa (Assignment)
                            </h4>

                            @if($meeting->assignments->isEmpty())
                                <p class="text-xs text-gray-400 italic">Belum ada tugas untuk pertemuan ini.</p>
                            @else
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach($meeting->assignments as $assignment)
                                        <div class="p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl space-y-2 shadow-2xs" x-data="{ editAssignmentModal: false, submissionsModal: false }">
                                            <div class="flex justify-between items-start gap-3">
                                                <div>
                                                    <h5 class="font-bold text-gray-900 dark:text-white text-sm">{{ $assignment->title }}</h5>
                                                    @if($assignment->instructions)
                                                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 prose dark:prose-invert max-w-none">{!! $assignment->instructions !!}</div>
                                                    @else
                                                        <p class="text-xs text-gray-500 mt-0.5">Tidak ada instruksi khusus.</p>
                                                    @endif
                                                </div>
                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <button type="button" @click="submissionsModal = !submissionsModal; editAssignmentModal = false; if(submissionsModal) $nextTick(() => $refs.submissionsPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' }))" class="inline-flex items-center gap-1 px-2.5 py-1 bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/60 border border-indigo-200/60 dark:border-indigo-800/60 rounded-lg text-xs font-semibold transition">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01-2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                        <span x-text="submissionsModal ? 'Tutup' : 'Pengumpulan & Penilaian ({{ $assignment->submissions->count() }})'"></span>
                                                    </button>
                                                    <button type="button" @click="editAssignmentModal = !editAssignmentModal; submissionsModal = false; if(editAssignmentModal) $nextTick(() => $refs.editAssignmentForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' }))" class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 hover:bg-amber-100 dark:hover:bg-amber-900/60 border border-amber-200/60 dark:border-amber-800/60 rounded-lg text-xs font-semibold transition">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                        <span x-text="editAssignmentModal ? 'Batal' : 'Edit'"></span>
                                                    </button>
                                                    <form action="{{ route('dosen.assignments.destroy', $assignment) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/60 border border-rose-200/60 dark:border-rose-800/60 rounded-lg text-xs font-semibold transition">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-between text-xs text-gray-600 dark:text-gray-300 pt-2 border-t border-gray-100 dark:border-gray-700">
                                                <span>Deadline: <strong class="text-amber-600 dark:text-amber-400">{{ $assignment->deadline ? $assignment->deadline->format('d M Y H:i') : '-' }}</strong></span>
                                                <span>Max Score: <strong>{{ $assignment->max_score }}</strong></span>
                                            </div>

                                            <!-- INLINE ASSIGNMENT SUBMISSIONS & GRADING PANEL -->
                                            <div x-show="submissionsModal" x-collapse x-ref="submissionsPanel" class="p-5 bg-indigo-50/70 dark:bg-indigo-950/40 border border-indigo-200 dark:border-indigo-800 rounded-2xl space-y-4 my-3 text-xs shadow-xs">
                                                <div class="flex justify-between items-center pb-2 border-b border-indigo-200 dark:border-indigo-800">
                                                    <div>
                                                        <h5 class="font-bold text-indigo-900 dark:text-indigo-200 text-sm">Pengumpulan Tugas — {{ $assignment->title }}</h5>
                                                        <p class="text-xs text-gray-500">Max Score: {{ $assignment->max_score }} • Deadline: {{ $assignment->deadline ? $assignment->deadline->format('d M Y, H:i') : '-' }}</p>
                                                    </div>
                                                    <button type="button" @click="submissionsModal = false" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                                                </div>

                                                @if($assignment->submissions->isEmpty())
                                                    <div class="text-center py-6 text-gray-400 dark:text-gray-500 text-xs italic">
                                                        Belum ada mahasiswa yang mengumpulkan tugas ini.
                                                    </div>
                                                @else
                                                    <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-xl border border-indigo-100 dark:border-indigo-900">
                                                        <table class="w-full text-xs text-left text-gray-600 dark:text-gray-300">
                                                            <thead class="bg-gray-50 dark:bg-gray-700/50 uppercase text-[11px] font-semibold text-gray-500">
                                                                <tr>
                                                                    <th class="p-3">#</th>
                                                                    <th class="p-3">Mahasiswa</th>
                                                                    <th class="p-3">Waktu Pengiriman</th>
                                                                    <th class="p-3">Jawaban / File</th>
                                                                    <th class="p-3">Input Nilai</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                                                @foreach($assignment->submissions as $subIdx => $sub)
                                                                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition">
                                                                        <td class="p-3 text-gray-400 font-semibold">{{ $subIdx + 1 }}</td>
                                                                        <td class="p-3">
                                                                            <div class="font-bold text-gray-900 dark:text-white">{{ $sub->student->name ?? 'Mahasiswa' }}</div>
                                                                            <div class="text-[11px] text-gray-400">{{ $sub->student->email ?? '-' }}</div>
                                                                        </td>
                                                                        <td class="p-3 text-gray-500">
                                                                            {{ $sub->submitted_at ? $sub->submitted_at->format('d M Y H:i') : '-' }}
                                                                            @if($assignment->deadline && $sub->submitted_at && $sub->submitted_at->gt($assignment->deadline))
                                                                                <span class="block text-[10px] text-rose-500 font-bold">Terlambat</span>
                                                                            @endif
                                                                        </td>
                                                                        <td class="p-3">
                                                                            @if($sub->submission_type === 'pdf' && $sub->file_path)
                                                                                <a href="{{ route('dosen.submissions.download', $sub) }}" target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-red-50 text-red-700 dark:bg-red-950/40 dark:text-red-300 border border-red-200 dark:border-red-800 rounded-lg text-xs font-semibold hover:bg-red-100 transition">
                                                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                                                    Lihat File PDF ({{ $sub->file_name ?? 'Jawaban.pdf' }})
                                                                                </a>
                                                                            @elseif($sub->content)
                                                                                <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl border border-gray-200 dark:border-gray-600 text-xs prose dark:prose-invert max-w-none max-h-36 overflow-y-auto">
                                                                                    {!! $sub->content !!}
                                                                                </div>
                                                                            @else
                                                                                <span class="text-gray-400 italic">Tidak ada konten</span>
                                                                            @endif
                                                                        </td>
                                                                        <td class="p-3">
                                                                            <form action="{{ route('dosen.submissions.grade', $sub) }}" method="POST" class="flex items-center gap-2">
                                                                                @csrf
                                                                                <input type="number" name="score" value="{{ $sub->score }}" min="0" max="{{ $assignment->max_score }}" placeholder="0-{{ $assignment->max_score }}" required class="w-20 px-2 py-1 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-bold text-center">
                                                                                <span class="text-xs text-gray-400">/ {{ $assignment->max_score }}</span>
                                                                                <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs transition shrink-0">
                                                                                    Simpan
                                                                                </button>
                                                                            </form>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- INLINE EDIT ASSIGNMENT FORM -->
                                            <div x-show="editAssignmentModal" x-collapse x-ref="editAssignmentForm" class="p-5 bg-amber-50/70 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 rounded-2xl space-y-4 my-3 text-xs shadow-xs">
                                                <div class="flex justify-between items-center pb-2 border-b border-amber-200 dark:border-amber-800">
                                                    <h5 class="font-bold text-amber-900 dark:text-amber-200 text-sm">Edit Tugas — {{ $assignment->title }}</h5>
                                                    <button type="button" @click="editAssignmentModal = false" class="text-gray-400 hover:text-gray-600 font-bold">&times;</button>
                                                </div>

                                                <form action="{{ route('dosen.assignments.update', $assignment) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                                    @csrf
                                                    @method('PUT')
                                                    <div>
                                                        <label class="font-bold text-gray-700 dark:text-gray-300">Judul Tugas *</label>
                                                        <input type="text" name="title" value="{{ $assignment->title }}" required class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                                    </div>
                                                    <div>
                                                        <x-form.rich-editor name="instructions" label="Instruksi Tugas" :value="$assignment->instructions" placeholder="Tuliskan petunjuk pengerjaan tugas, kriteria penilaian, atau format jawaban..." required />
                                                    </div>
                                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                        <div>
                                                            <label class="font-bold text-gray-700 dark:text-gray-300">Deadline *</label>
                                                            <input type="datetime-local" name="deadline" value="{{ $assignment->deadline ? $assignment->deadline->format('Y-m-d\TH:i') : '' }}" required class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                                        </div>
                                                        <div>
                                                            <label class="font-bold text-gray-700 dark:text-gray-300">Nilai Maksimal</label>
                                                            <input type="number" name="max_score" value="{{ $assignment->max_score }}" min="1" max="100" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="font-bold text-gray-700 dark:text-gray-300">Ganti Lampiran Soal/Panduan (Opsional)</label>
                                                        @if($assignment->file_name)
                                                            <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">Lampiran saat ini: <strong class="text-gray-700 dark:text-gray-300">{{ $assignment->file_name }}</strong></p>
                                                        @endif
                                                        <input type="file" name="file" class="w-full mt-1 px-3 py-2 bg-white dark:bg-gray-800 border rounded-xl">
                                                    </div>
                                                    <input type="hidden" name="status" value="published">

                                                    <div class="flex justify-end gap-2 pt-2 border-t border-amber-200 dark:border-amber-800">
                                                        <button type="button" @click="editAssignmentModal = false" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-200 transition">Batal</button>
                                                        <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-700 text-white font-semibold rounded-xl transition">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- SECTION 4: ABSENSI / ATTENDANCE -->
                        <div class="space-y-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex justify-between items-center">
                                <h4 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    Presensi / Kehadiran Mahasiswa
                                </h4>

                                @if($meeting->attendanceSession)
                                    <form action="{{ route('dosen.attendance.toggle', $meeting->attendanceSession) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 text-xs font-semibold rounded-lg transition {{ $meeting->attendanceSession->is_open ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' }}">
                                            {{ $meeting->attendanceSession->is_open ? 'Tutup Absensi' : 'Buka Absensi' }}
                                        </button>
                                    </form>
                                @endif
                            </div>

                            @if(!$meeting->attendanceSession)
                                <p class="text-xs text-gray-400 italic">Sesi absensi belum dibuka untuk Pertemuan {{ $meeting->meeting_number }}.</p>
                            @else
                                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden text-xs">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-gray-50 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-700">
                                                <th class="p-3">Mahasiswa</th>
                                                <th class="p-3">Email</th>
                                                <th class="p-3">Status Kehadiran</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                            @foreach($meeting->attendanceSession->records as $rec)
                                                <tr>
                                                    <td class="p-3 font-semibold text-gray-900 dark:text-white">{{ $rec->student->name }}</td>
                                                    <td class="p-3 text-gray-500">{{ $rec->student->email }}</td>
                                                    <td class="p-3">
                                                        <form action="{{ route('dosen.attendance.records.update', $rec) }}" method="POST" class="inline-flex items-center gap-2">
                                                            @csrf
                                                            @method('PUT')
                                                            <select name="status" onchange="this.form.submit()" class="px-2.5 py-1 text-xs rounded border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 font-medium">
                                                                <option value="hadir" {{ $rec->status === 'hadir' ? 'selected' : '' }}>Hadir</option>
                                                                <option value="izin" {{ $rec->status === 'izin' ? 'selected' : '' }}>Izin</option>
                                                                <option value="sakit" {{ $rec->status === 'sakit' ? 'selected' : '' }}>Sakit</option>
                                                                <option value="alpha" {{ $rec->status === 'alpha' ? 'selected' : '' }}>Alpha</option>
                                                            </select>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
