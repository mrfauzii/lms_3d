@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <x-common.breadcrumb :items="[['label' => 'Laporan & Log']]" />

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2.5">
                <svg class="w-7 h-7 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Laporan & Log Aktivitas Akademik
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">
                Rekapitulasi pengerjaan kuis, pengumpulan tugas, interaksi AR 3D, dan pembacaan materi oleh mahasiswa.
            </p>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase">Total Pengerjaan Kuis</p>
            <h4 class="text-2xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $stats['total_quiz_attempts'] }}</h4>
            <p class="text-[11px] text-indigo-600 dark:text-indigo-400 mt-0.5">Rata-rata Nilai: {{ $stats['avg_quiz_score'] }}</p>
        </div>

        <div class="p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase">Pengumpulan Tugas</p>
            <h4 class="text-2xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $stats['total_submissions'] }}</h4>
            <p class="text-[11px] text-purple-600 dark:text-purple-400 mt-0.5">Submisi Tugas Aktif</p>
        </div>

        <div class="p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase">Interaksi Model AR 3D</p>
            <h4 class="text-2xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $stats['total_ar_interactions'] }}</h4>
            <p class="text-[11px] text-emerald-600 dark:text-emerald-400 mt-0.5">Akses Kamera AR</p>
        </div>

        <div class="p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase">Akses Materi</p>
            <h4 class="text-2xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $stats['total_material_views'] }}</h4>
            <p class="text-[11px] text-blue-600 dark:text-blue-400 mt-0.5">Total View Materi</p>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="flex flex-wrap items-center gap-2 p-1 bg-gray-100 dark:bg-gray-800/80 rounded-xl border border-gray-200 dark:border-gray-700 w-fit">
        <a href="{{ route('admin.reports.index', ['tab' => 'quizzes']) }}"
           class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $tab === 'quizzes' ? 'bg-white dark:bg-gray-700 text-indigo-600 dark:text-indigo-400 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
            Rekap Kuis
        </a>
        <a href="{{ route('admin.reports.index', ['tab' => 'assignments']) }}"
           class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $tab === 'assignments' ? 'bg-white dark:bg-gray-700 text-purple-600 dark:text-purple-400 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
            Submisi Tugas
        </a>
        <a href="{{ route('admin.reports.index', ['tab' => 'ar_logs']) }}"
           class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $tab === 'ar_logs' ? 'bg-white dark:bg-gray-700 text-emerald-600 dark:text-emerald-400 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
            Log Interaksi AR
        </a>
        <a href="{{ route('admin.reports.index', ['tab' => 'material_views']) }}"
           class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $tab === 'material_views' ? 'bg-white dark:bg-gray-700 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
            Log Baca Materi
        </a>
        <a href="{{ route('admin.reports.index', ['tab' => 'students']) }}"
           class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $tab === 'students' ? 'bg-white dark:bg-gray-700 text-amber-600 dark:text-amber-400 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
            Progres Mahasiswa
        </a>
    </div>

    <!-- Content Tables based on Tab -->
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs overflow-hidden">
        @if($tab === 'quizzes')
            <!-- Quizzes Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/40 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase">
                            <th class="py-3.5 px-4 sm:px-6">Mahasiswa</th>
                            <th class="py-3.5 px-4">Kuis & Mata Kuliah</th>
                            <th class="py-3.5 px-4 text-center">Nilai</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-4 sm:px-6 text-right">Waktu Submit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($quizAttempts as $attempt)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition">
                                <td class="py-3.5 px-4 sm:px-6 font-bold text-gray-900 dark:text-white">
                                    {{ $attempt->student->name ?? 'Mahasiswa' }}
                                    <div class="text-xs text-gray-400 font-normal">NIM: {{ $attempt->student->nim ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-xs">
                                    <div class="font-bold text-gray-800 dark:text-gray-200">{{ $attempt->quiz->title ?? '-' }}</div>
                                    <div class="text-gray-400">{{ $attempt->quiz->meeting->course->name ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-center font-extrabold text-base {{ ($attempt->score ?? 0) >= 70 ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                    {{ $attempt->score ?? 0 }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2 py-0.5 text-[11px] font-bold rounded-md uppercase {{ $attempt->status === 'completed' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300' }}">
                                        {{ $attempt->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 text-right text-xs text-gray-500 dark:text-gray-400">
                                    {{ $attempt->completed_at ? $attempt->completed_at->format('d M Y, H:i') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada riwayat kuis mahasiswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($quizAttempts->hasPages())
                <div class="p-4 border-t border-gray-200 dark:border-gray-700">{{ $quizAttempts->links() }}</div>
            @endif

        @elseif($tab === 'assignments')
            <!-- Assignments Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/40 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase">
                            <th class="py-3.5 px-4 sm:px-6">Mahasiswa</th>
                            <th class="py-3.5 px-4">Tugas & Mata Kuliah</th>
                            <th class="py-3.5 px-4 text-center">Nilai</th>
                            <th class="py-3.5 px-4 sm:px-6 text-right">Waktu Pengumpulan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($submissions as $sub)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition">
                                <td class="py-3.5 px-4 sm:px-6 font-bold text-gray-900 dark:text-white">
                                    {{ $sub->student->name ?? 'Mahasiswa' }}
                                    <div class="text-xs text-gray-400 font-normal">NIM: {{ $sub->student->nim ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-xs">
                                    <div class="font-bold text-gray-800 dark:text-gray-200">{{ $sub->assignment->title ?? '-' }}</div>
                                    <div class="text-gray-400">{{ $sub->assignment->meeting->course->name ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-center font-extrabold text-base {{ is_null($sub->score) ? 'text-gray-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                                    {{ is_null($sub->score) ? 'Belum Dinilai' : $sub->score }}
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 text-right text-xs text-gray-500 dark:text-gray-400">
                                    {{ $sub->submitted_at ? $sub->submitted_at->format('d M Y, H:i') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada tugas yang dikumpulkan mahasiswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($submissions->hasPages())
                <div class="p-4 border-t border-gray-200 dark:border-gray-700">{{ $submissions->links() }}</div>
            @endif

        @elseif($tab === 'ar_logs')
            <!-- AR Logs Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/40 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase">
                            <th class="py-3.5 px-4 sm:px-6">Mahasiswa</th>
                            <th class="py-3.5 px-4">Asset 3D AR</th>
                            <th class="py-3.5 px-4 text-center">Tipe Interaksi</th>
                            <th class="py-3.5 px-4 sm:px-6 text-right">Waktu Akses</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($arViews as $view)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition">
                                <td class="py-3.5 px-4 sm:px-6 font-bold text-gray-900 dark:text-white">
                                    {{ $view->user->name ?? 'Mahasiswa' }}
                                </td>
                                <td class="py-3.5 px-4 text-xs">
                                    <div class="font-bold text-gray-800 dark:text-gray-200">{{ $view->arAsset->title ?? '-' }}</div>
                                    <div class="text-gray-400">{{ $view->arAsset->category ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2 py-0.5 text-xs font-bold rounded-md bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300">
                                        {{ $view->interaction_type ?? 'view_ar' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 text-right text-xs text-gray-500 dark:text-gray-400">
                                    {{ $view->created_at ? $view->created_at->format('d M Y, H:i') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada log interaksi AR tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($arViews->hasPages())
                <div class="p-4 border-t border-gray-200 dark:border-gray-700">{{ $arViews->links() }}</div>
            @endif

        @elseif($tab === 'material_views')
            <!-- Material Views Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/40 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase">
                            <th class="py-3.5 px-4 sm:px-6">Mahasiswa</th>
                            <th class="py-3.5 px-4">Materi & Mata Kuliah</th>
                            <th class="py-3.5 px-4 sm:px-6 text-right">Waktu Pembacaan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($materialViews as $mat)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition">
                                <td class="py-3.5 px-4 sm:px-6 font-bold text-gray-900 dark:text-white">
                                    {{ $mat->user->name ?? 'Mahasiswa' }}
                                </td>
                                <td class="py-3.5 px-4 text-xs">
                                    <div class="font-bold text-gray-800 dark:text-gray-200">{{ $mat->material->title ?? '-' }}</div>
                                    <div class="text-gray-400">{{ $mat->material->meeting->course->name ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 text-right text-xs text-gray-500 dark:text-gray-400">
                                    {{ $mat->created_at ? $mat->created_at->format('d M Y, H:i') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada log pembacaan materi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($materialViews->hasPages())
                <div class="p-4 border-t border-gray-200 dark:border-gray-700">{{ $materialViews->links() }}</div>
            @endif

        @elseif($tab === 'students')
            <!-- Students Summary Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/40 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase">
                            <th class="py-3.5 px-4 sm:px-6">Mahasiswa</th>
                            <th class="py-3.5 px-4">Program Studi / Kelas</th>
                            <th class="py-3.5 px-4 text-center">Kelas Terdaftar</th>
                            <th class="py-3.5 px-4 text-center">Kuis Selesai</th>
                            <th class="py-3.5 px-4 sm:px-6 text-center">Tugas Dikirim</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($students as $st)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition">
                                <td class="py-3.5 px-4 sm:px-6">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $st->name }}</div>
                                    <div class="text-xs text-gray-400">NIM: {{ $st->nim ?? '-' }} • {{ $st->email }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-gray-600 dark:text-gray-400">
                                    {{ $st->study_program ?? 'Teknik Mesin' }} ({{ $st->class_name ?? '-' }})
                                </td>
                                <td class="py-3.5 px-4 text-center font-bold text-indigo-600 dark:text-indigo-400">
                                    {{ $st->enrolled_courses_count }} Course
                                </td>
                                <td class="py-3.5 px-4 text-center font-bold text-emerald-600 dark:text-emerald-400">
                                    {{ $st->quiz_attempts_count }} Kuis
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 text-center font-bold text-purple-600 dark:text-purple-400">
                                    {{ $st->submissions_count }} Tugas
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada data mahasiswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($students->hasPages())
                <div class="p-4 border-t border-gray-200 dark:border-gray-700">{{ $students->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
