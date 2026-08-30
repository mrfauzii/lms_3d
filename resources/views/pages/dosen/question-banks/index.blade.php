@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="questionBankApp()">

    @if($selectedCourse)
        <div class="-mb-2">
            <a href="{{ route('dosen.question-banks.index') }}" class="inline-flex items-center gap-2 text-xs text-indigo-600 dark:text-indigo-400 font-bold hover:text-indigo-800 dark:hover:text-indigo-300 transition group">
                <span class="p-1.5 rounded-lg bg-indigo-50 dark:bg-indigo-950/60 border border-indigo-200 dark:border-indigo-800 group-hover:bg-indigo-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </span>
                <span>Kembali ke Semua Mata Kuliah</span>
            </a>
        </div>
    @endif

    <!-- Top Header Card -->
    <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 font-bold text-xs rounded-lg border border-indigo-200 dark:border-indigo-800">
                        {{ $selectedCourse ? $selectedCourse->code : 'REPOSITORY' }}
                    </span>
                    <span class="px-2.5 py-1 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-bold text-xs rounded-lg border border-emerald-200 dark:border-emerald-800">
                        Bank Soal v2
                    </span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-gray-900 dark:text-white mt-2 flex items-center gap-2">
                    <span>📦</span>
                    <span>{{ $selectedCourse ? "Bank Soal: {$selectedCourse->name}" : 'Bank Soal per Mata Kuliah' }}</span>
                </h1>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    {{ $selectedCourse ? "Kelola repositori butir soal, modul pengujian, dan ekualisasi skor untuk {$selectedCourse->name}." : 'Pilih mata kuliah di bawah ini untuk melihat, mengelola, dan mengambil acak butir soal.' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            @if(session('quiz_cta_url'))
                <a href="{{ session('quiz_cta_url') }}" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition shadow-xs inline-flex items-center gap-1.5 shrink-0">
                    <span>⚙️</span> {{ session('quiz_cta_title') ?? 'Atur Setting & Jadwal Kuis' }}
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            @endif
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- KPI Metric Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <div class="text-[11px] text-gray-500 dark:text-gray-400 font-semibold">{{ $selectedCourse ? 'Total Soal MK' : 'Total Soal System' }}</div>
                    <div class="text-xl font-extrabold text-gray-900 dark:text-white">{{ $stats['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div>
                    <div class="text-[11px] text-gray-500 dark:text-gray-400 font-semibold">Total Modul</div>
                    <div class="text-xl font-extrabold text-blue-600 dark:text-blue-400">{{ $stats['total_meetings'] }}</div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="text-[11px] text-gray-500 dark:text-gray-400 font-semibold">Disetujui</div>
                    <div class="text-xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $stats['approved'] }}</div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="text-[11px] text-gray-500 dark:text-gray-400 font-semibold">Perlu Review</div>
                    <div class="text-xl font-extrabold text-amber-600 dark:text-amber-400">{{ $stats['needs_review'] }}</div>
                </div>
            </div>
        </div>
    </div>

    @if(!$selectedCourse)
        <!-- ROOT VIEW: DATATABLES MATA KULIAH -->
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700/60 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 bg-gray-50/50 dark:bg-gray-800/80">
                <div>
                    <h3 class="text-sm font-extrabold text-gray-900 dark:text-white flex items-center gap-2">
                        <span>🎓</span>
                        <span>Daftar Bank Soal per Mata Kuliah</span>
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Klik tombol "Buka Bank Soal" untuk melihat dan mengelola butir soal mata kuliah terkait.</p>
                </div>
                <form method="GET" action="{{ route('dosen.question-banks.index') }}" class="w-full sm:w-auto">
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / kode MK..." class="w-full sm:w-64 pl-9 pr-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 dark:bg-gray-900/50 text-gray-500 dark:text-gray-400 text-[10px] font-bold uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5">Nama Mata Kuliah</th>
                            <th class="px-5 py-3.5">Kode MK</th>
                            <th class="px-5 py-3.5">Dosen Pengampu</th>
                            <th class="px-5 py-3.5 text-center">Jumlah Modul</th>
                            <th class="px-5 py-3.5 text-center">Total Bank Soal</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50 text-xs">
                        @php
                            $filteredCoursesList = $search 
                                ? $courses->filter(fn($c) => stripos($c->name, $search) !== false || stripos($c->code, $search) !== false) 
                                : $courses;
                        @endphp
                        @forelse($filteredCoursesList as $c)
                            <tr class="hover:bg-indigo-50/30 dark:hover:bg-indigo-950/20 transition group">
                                <td class="px-5 py-4">
                                    <div class="font-bold text-sm text-gray-900 dark:text-white group-hover:text-indigo-600 transition">
                                        {{ $c->name }}
                                    </div>
                                    <div class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">
                                        Semester {{ $c->semester ?? '-' }} • {{ $c->credits ?? 3 }} SKS
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 font-bold text-xs rounded-lg border border-indigo-200 dark:border-indigo-800">
                                        {{ $c->code }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-800 dark:text-gray-200">
                                        {{ $c->teacher->name ?? 'Dosen Tim' }}
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 rounded-lg font-bold text-xs">
                                        {{ $c->meetings_count }} Modul
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <div class="font-extrabold text-sm text-gray-900 dark:text-white">
                                        {{ $c->question_banks_count }} Soal
                                    </div>
                                    <div class="flex items-center justify-center gap-1.5 mt-0.5 text-[10px]">
                                        <span class="text-emerald-600 dark:text-emerald-400 font-bold">✅ {{ $c->approved_question_banks_count }} Approved</span>
                                        @if($c->needs_review_question_banks_count > 0)
                                            <span class="text-amber-600 dark:text-amber-400 font-bold">⏳ {{ $c->needs_review_question_banks_count }} Review</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('dosen.question-banks.index', ['course_id' => $c->id]) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition shadow-xs inline-flex items-center gap-1.5 cursor-pointer">
                                        <span>📚</span>
                                        <span>Buka Bank Soal</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-gray-500">
                                    Tidak ada mata kuliah ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <!-- SELECTED COURSE VIEW: DATATABLES SOAL-SOAL MATA KULIAH TERPILIH -->
        <!-- Card Header with Action Buttons & Filter Bar -->
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs space-y-3">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 pb-3 border-b border-gray-100 dark:border-gray-700/60">
                <div>
                    <h3 class="text-sm font-extrabold text-gray-900 dark:text-white flex items-center gap-2">
                        <span>📝</span>
                        <span>Butir Soal {{ $selectedCourse->name }}</span>
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Total {{ $questionBanks->total() }} butir soal terdaftar untuk mata kuliah ini.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <button type="button" @click="showImportFileModal = true" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-semibold rounded-xl text-xs transition cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Impor Soal (CSV/Aiken)
                    </button>
                    <button type="button" @click="showRandomSampleModal = true; initRandomModuleCounts()" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-xl text-xs transition shadow-xs cursor-pointer">
                        <span>🎲</span> Random Sampling
                    </button>
                    <button type="button" @click="openCreateModal()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition shadow-xs cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Soal
                    </button>
                </div>
            </div>

            <!-- Filter & Search Bar for Question Bank -->
            <form method="GET" action="{{ route('dosen.question-banks.index') }}">
                <input type="hidden" name="course_id" value="{{ $selectedCourseId }}">
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-3 items-stretch sm:items-center">
                    <div class="relative flex-1 min-w-0">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari teks soal..." class="w-full pl-9 pr-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <select name="meeting_id" onchange="this.form.submit()" class="px-2.5 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-xs text-gray-900 dark:text-white cursor-pointer font-medium">
                            <option value="">Semua Modul ({{ $selectedCourse->meetings_count }} Modul)</option>
                            @foreach($meetings as $m)
                                <option value="{{ $m->id }}" {{ $selectedMeetingId == $m->id ? 'selected' : '' }}>
                                    Modul {{ $m->meeting_number }} ({{ Str::limit($m->title, 22) }})
                                </option>
                            @endforeach
                            <option value="none" {{ $selectedMeetingId === 'none' ? 'selected' : '' }}>Umum / Tanpa Modul</option>
                        </select>

                        <select name="status" onchange="this.form.submit()" class="px-2.5 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-xs text-gray-900 dark:text-white cursor-pointer font-medium">
                            <option value="">Semua Status</option>
                            <option value="approved" {{ $selectedStatus == 'approved' ? 'selected' : '' }}>✅ Disetujui</option>
                            <option value="needs_review" {{ $selectedStatus == 'needs_review' ? 'selected' : '' }}>⏳ Review</option>
                            <option value="draft" {{ $selectedStatus == 'draft' ? 'selected' : '' }}>📝 Draf</option>
                        </select>

                        @if($selectedStatus || $selectedMeetingId || $search)
                            <a href="{{ route('dosen.question-banks.index', ['course_id' => $selectedCourseId]) }}" class="px-2.5 py-2 text-[11px] text-rose-600 hover:text-rose-700 font-semibold underline">Reset Filter</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Bulk Action Toolbar -->
        <div class="bg-indigo-50 dark:bg-indigo-950/40 p-3 rounded-xl border border-indigo-200 dark:border-indigo-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3" x-show="selectedQuestions.length > 0" x-transition>
            <div class="flex items-center gap-3 text-indigo-900 dark:text-indigo-200 font-medium text-sm">
                <span class="w-7 h-7 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold" x-text="selectedQuestions.length"></span>
                <span>Soal Terpilih untuk Aksi Massal</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="showCopyToQuizModal = true" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition flex items-center gap-1.5 shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    Salin ke Kuis...
                </button>
                <form method="POST" action="{{ route('dosen.question-banks.bulk-action') }}" class="inline-flex items-center gap-2" onsubmit="return confirm('Apakah Anda yakin ingin menerapkan aksi ini pada soal terpilih?');">
                    @csrf
                    <template x-for="id in selectedQuestions" :key="id">
                        <input type="hidden" name="question_bank_ids[]" :value="id">
                    </template>
                    <input type="hidden" name="action" value="change_status">
                    <select name="target_status" onchange="this.form.submit()" class="px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl text-xs text-gray-900 dark:text-white cursor-pointer font-medium">
                        <option value="">Ubah Status Massal...</option>
                        <option value="approved">Set ✅ Disetujui</option>
                        <option value="needs_review">Set ⏳ Perlu Review</option>
                        <option value="draft">Set 📝 Draf</option>
                        <option value="archived">Set 📦 Arsip</option>
                    </select>
                </form>
                <form method="POST" action="{{ route('dosen.question-banks.bulk-action') }}" class="inline" onsubmit="return confirm('Hapus semua soal terpilih dari Bank Soal?');">
                    @csrf
                    <template x-for="id in selectedQuestions" :key="id">
                        <input type="hidden" name="question_bank_ids[]" :value="id">
                    </template>
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="px-3 py-2 bg-rose-100 hover:bg-rose-200 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 text-xs font-semibold rounded-xl transition">
                        Hapus Terpilih
                    </button>
                </form>
            </div>
        </div>

        <!-- Data Table of Questions -->
        @if($questionBanks->isEmpty())
            <div class="bg-white dark:bg-gray-800 p-12 text-center rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
                <div class="w-16 h-16 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl flex items-center justify-center mx-auto text-indigo-600 dark:text-indigo-400 mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Belum Ada Soal pada Mata Kuliah Ini</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 max-w-sm mx-auto">Belum ada butir soal untuk {{ $selectedCourse->name }}. Silakan tambahkan soal baru atau impor dari kuis lain.</p>
                <button type="button" @click="openCreateModal()" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-semibold hover:bg-indigo-700 transition shadow-xs">
                    + Tambah Soal Baru
                </button>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-gray-700 dark:text-gray-300 cursor-pointer select-none">
                            <input type="checkbox" @change="toggleSelectAll($event)" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                            Pilih Semua
                        </label>
                    </div>
                    <div class="text-[11px] font-medium text-gray-500 dark:text-gray-400">
                        Menampilkan {{ $questionBanks->firstItem() }}–{{ $questionBanks->lastItem() }} dari {{ $questionBanks->total() }} butir soal
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 dark:bg-gray-900/50 text-gray-500 dark:text-gray-400 text-[10px] font-semibold uppercase tracking-wider">
                            <tr>
                                <th class="w-10 px-4 py-3 text-center"></th>
                                <th class="px-4 py-3">Modul</th>
                                <th class="px-4 py-3">Pertanyaan</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                            @foreach($questionBanks as $qb)
                                <tr class="hover:bg-indigo-50/40 dark:hover:bg-indigo-950/20 transition group">
                                    <td class="px-4 py-3 text-center" @click.stop>
                                        <input type="checkbox" value="{{ $qb->id }}" x-model="selectedQuestions" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 rounded-lg text-xs font-bold shrink-0">
                                            @if($qb->meeting)
                                                Modul {{ $qb->meeting->meeting_number }}
                                            @else
                                                Umum
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-xs font-semibold text-gray-900 dark:text-white line-clamp-2 leading-relaxed max-w-xl">
                                            {{ Str::limit(strip_tags($qb->question), 90) }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($qb->status === 'approved')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 rounded-full text-[11px] font-bold">
                                                ✅ Approved
                                            </span>
                                        @elseif($qb->status === 'needs_review')
                                            <button type="button" @click="openReviewModal({{ json_encode($qb) }})" class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-amber-100 dark:bg-amber-950 text-amber-700 dark:text-amber-300 rounded-full text-[11px] font-bold hover:underline">
                                                ⏳ Review
                                            </button>
                                        @elseif($qb->status === 'draft')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-full text-[11px] font-bold">
                                                📝 Draf
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-300 rounded-full text-[11px] font-bold">
                                                📦 Arsip
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button type="button" @click="openDetailModal({{ json_encode($qb) }})" class="px-2.5 py-1 bg-blue-50 hover:bg-blue-100 dark:bg-blue-950/50 dark:hover:bg-blue-900/60 text-blue-600 dark:text-blue-300 font-bold rounded-lg text-xs transition flex items-center gap-1 cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                Detail
                                            </button>
                                            <button type="button" @click="openEditModal({{ json_encode($qb) }})" class="px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/50 dark:hover:bg-indigo-900/60 text-indigo-600 dark:text-indigo-300 font-bold rounded-lg text-xs transition flex items-center gap-1 cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                Edit
                                            </button>

                                            <div class="relative" x-data="{ openMenu: false }">
                                                <button @click="openMenu = !openMenu" @click.outside="openMenu = false" type="button" class="p-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-600 dark:text-gray-300 rounded-lg transition flex items-center justify-center cursor-pointer" title="Opsi Lainnya">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg>
                                                </button>

                                                <div x-show="openMenu" x-transition x-cloak class="absolute right-0 bottom-full mb-2 w-44 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 py-1 z-30 space-y-0.5">
                                                    <button type="button" @click="openItemAnalysisModal({{ $qb->id }}); openMenu = false" class="w-full px-3 py-1.5 text-left text-xs font-medium text-purple-700 dark:text-purple-300 hover:bg-purple-50 dark:hover:bg-purple-950/40 flex items-center gap-2 transition">
                                                        <span>📊</span> Analisis Butir Soal
                                                    </button>
                                                    <button type="button" @click="openReviewModal({{ json_encode($qb) }}); openMenu = false" class="w-full px-3 py-1.5 text-left text-xs font-medium text-amber-700 dark:text-amber-300 hover:bg-amber-50 dark:hover:bg-amber-950/40 flex items-center gap-2 transition">
                                                        <span>👁</span> Review Soal
                                                    </button>
                                                    <form method="POST" action="{{ route('dosen.question-banks.duplicate', $qb->id) }}">
                                                        @csrf
                                                        <button type="submit" @click="openMenu = false" class="w-full px-3 py-1.5 text-left text-xs font-medium text-indigo-600 dark:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-950/40 flex items-center gap-2 transition">
                                                            <span>📋</span> Duplikasi Soal
                                                        </button>
                                                    </form>
                                                    <div class="border-t border-gray-100 dark:border-gray-700/60 my-0.5"></div>
                                                    <form id="delete-qb-form-{{ $qb->id }}" method="POST" action="{{ route('dosen.question-banks.destroy', $qb->id) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                                @click="openMenu = false; $dispatch('open-confirm-modal', {
                                                                    title: 'Konfirmasi Hapus Soal',
                                                                    message: 'Apakah Anda yakin ingin menghapus soal ini dari Bank Soal?',
                                                                    confirmText: 'Ya, Hapus Soal',
                                                                    cancelText: 'Batal',
                                                                    type: 'danger',
                                                                    formId: 'delete-qb-form-{{ $qb->id }}'
                                                                })"
                                                                class="w-full px-3 py-1.5 text-left text-xs font-medium text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 flex items-center gap-2 transition cursor-pointer">
                                                            <span>🗑</span> Hapus Soal
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-gray-100 dark:border-gray-700/60">
                    {{ $questionBanks->links() }}
                </div>
            </div>
        @endif
    @endif

    <!-- MODAL: QUESTION DETAIL & PEMBAHASAN -->
    <div x-show="showDetailModal" style="display: none;" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 md:p-6 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-2xl max-h-[85vh] sm:max-h-[90vh] flex flex-col overflow-hidden my-auto" @click.away="showDetailModal = false">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-300 rounded-lg text-xs font-bold">👁</span>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white">Detail & Pembahasan Soal</h3>
                </div>
                <button type="button" @click="showDetailModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <template x-if="detailQuestion">
                <div class="p-6 overflow-y-auto space-y-4 flex-1 custom-scrollbar min-h-0">
                    <!-- Badges Row -->
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-gray-100 dark:border-gray-700">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-1 bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-300 rounded-lg text-xs font-bold" x-text="detailQuestion.course ? detailQuestion.course.code : 'TMS'"></span>
                            <span class="px-2.5 py-1 bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 rounded-lg text-xs font-bold" x-text="detailQuestion.meeting ? `Modul ${detailQuestion.meeting.meeting_number}: ${detailQuestion.meeting.title}` : 'Umum / Tanpa Modul'"></span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold"
                                  :class="detailQuestion.status === 'approved' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : (detailQuestion.status === 'needs_review' ? 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300')"
                                  x-text="detailQuestion.status === 'approved' ? '✅ Approved' : (detailQuestion.status === 'needs_review' ? '⏳ Perlu Review' : '📝 Draf')">
                            </span>
                            <span class="px-2.5 py-1 bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 rounded-lg text-xs font-bold" x-text="`${detailQuestion.weight || 5} Poin`"></span>
                        </div>
                    </div>

                    <!-- Question Text -->
                    <div>
                        <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Pertanyaan Soal:</h4>
                        <div class="p-4 bg-gray-50 dark:bg-gray-900/60 rounded-xl border border-gray-200 dark:border-gray-700 text-sm font-semibold text-gray-900 dark:text-white leading-relaxed" x-text="detailQuestion.question"></div>
                    </div>

                    <!-- Choices / Answers -->
                    <template x-if="['single_choice', 'multiple_choice', 'true_false'].includes(detailQuestion.type) && detailQuestion.options">
                        <div>
                            <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Pilihan Jawaban & Kunci Benar:</h4>
                            <div class="space-y-2">
                                <template x-for="opt in (detailQuestion.options || [])" :key="opt.id">
                                    <div class="p-3 rounded-xl border flex items-start gap-3 transition"
                                         :class="((detailQuestion.correct_answers || []).map(String).includes(String(opt.id))) ? 'bg-emerald-50/80 border-emerald-300 dark:bg-emerald-950/40 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200 font-bold' : 'bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300'">
                                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold uppercase shrink-0 mt-0.5"
                                              :class="((detailQuestion.correct_answers || []).map(String).includes(String(opt.id))) ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'"
                                              x-text="opt.id">
                                        </span>
                                        <span class="flex-1 text-xs leading-relaxed" x-text="opt.text"></span>
                                        <template x-if="(detailQuestion.correct_answers || []).map(String).includes(String(opt.id))">
                                            <span class="px-2 py-0.5 bg-emerald-600 text-white rounded text-[10px] font-extrabold uppercase shrink-0">Kunci Benar</span>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Short Answer Keywords -->
                    <template x-if="detailQuestion.type === 'short_answer'">
                        <div class="p-4 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 rounded-xl">
                            <h4 class="text-xs font-bold text-amber-800 dark:text-amber-300 uppercase tracking-wider mb-1">Kata Kunci Jawaban Benar:</h4>
                            <p class="text-xs text-amber-900 dark:text-amber-200 font-bold" x-text="(detailQuestion.correct_answers || []).join(', ')"></p>
                        </div>
                    </template>

                    <!-- Explanation -->
                    <div>
                        <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Pembahasan / Solusi Jawaban:</h4>
                        <div class="p-4 bg-indigo-50/60 dark:bg-indigo-950/40 border border-indigo-200 dark:border-indigo-800 rounded-xl text-xs text-indigo-900 dark:text-indigo-200 leading-relaxed italic"
                             x-text="detailQuestion.explanation ? detailQuestion.explanation : 'Belum ada penjelasan/pembahasan tertulis untuk soal ini.'">
                        </div>
                    </div>
                </div>
            </template>

            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 rounded-b-2xl">
                <template x-if="detailQuestion">
                    <button type="button" @click="showDetailModal = false; openItemAnalysisModal(detailQuestion.id)" class="px-3.5 py-2 bg-purple-100 hover:bg-purple-200 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 text-xs font-semibold rounded-xl transition flex items-center gap-1.5">
                        <span>📊</span> Analisis Butir Soal
                    </button>
                </template>
                <div class="flex gap-2 ml-auto">
                    <button type="button" @click="showDetailModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl transition">
                        Tutup
                    </button>
                    <template x-if="detailQuestion">
                        <button type="button" @click="showDetailModal = false; openEditModal(detailQuestion)" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-xs transition flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit Soal
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 1: CREATE / EDIT QUESTION -->
    <div x-show="showCreateModal || showEditModal" style="display: none;" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 md:p-6 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-2xl max-h-[85vh] sm:max-h-[90vh] flex flex-col overflow-hidden my-auto" @click.away="showCreateModal = false; showEditModal = false">
            
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white" x-text="editId ? 'Edit Soal Bank Soal' : 'Tambah Soal Baru ke Bank Soal'"></h3>
                <button type="button" @click="showCreateModal = false; showEditModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form data-ajax-form="true" method="POST" :action="editId ? '{{ url('dosen/question-banks') }}/' + editId : '{{ route('dosen.question-banks.store') }}'" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <template x-if="editId">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="p-6 overflow-y-auto space-y-4 flex-1 custom-scrollbar min-h-0">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Mata Kuliah *</label>
                            <select name="course_id" x-model="courseId" @change="meetingId = ''" required class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-xs text-gray-900 dark:text-white">
                                @foreach($courses as $c)
                                    <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Modul / Pertemuan</label>
                            <select name="course_meeting_id" x-model="meetingId" class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-xs text-gray-900 dark:text-white">
                                <option value="">-- Semua / Umum --</option>
                                <template x-for="m in availableMeetings" :key="m.id">
                                    <option :value="m.id" x-text="`Modul ${m.meeting_number}: ${m.title}`" :selected="String(m.id) === String(meetingId)"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Status Soal *</label>
                            <select name="status" x-model="status" required class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-xs text-gray-900 dark:text-white">
                                <option value="approved">✅ Disetujui (Approved)</option>
                                <option value="needs_review">⏳ Perlu Review</option>
                                <option value="draft">📝 Draf (Draft)</option>
                            </select>
                        </div>
                    </div>
                    <input type="hidden" name="type" value="multiple_choice">

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Pertanyaan / Soal *</label>
                        <textarea name="question" x-model="question" rows="3" required placeholder="Tuliskan pertanyaan soal di sini..." class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>

                    <div class="space-y-2 p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-700">
                        <label class="block text-xs font-bold text-gray-800 dark:text-gray-200 mb-2">Pilihan Jawaban & Kunci Jawaban (Pilihan Ganda)</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <span class="text-xs text-gray-500 font-semibold">Opsi A *</span>
                                <input type="text" name="option_a" x-model="optionA" required placeholder="Jawaban A" class="w-full mt-1 px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-xs">
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 font-semibold">Opsi B *</span>
                                <input type="text" name="option_b" x-model="optionB" required placeholder="Jawaban B" class="w-full mt-1 px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-xs">
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 font-semibold">Opsi C *</span>
                                <input type="text" name="option_c" x-model="optionC" required placeholder="Jawaban C" class="w-full mt-1 px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-xs">
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 font-semibold">Opsi D *</span>
                                <input type="text" name="option_d" x-model="optionD" required placeholder="Jawaban D" class="w-full mt-1 px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-xs">
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Kunci Jawaban Benar *</label>
                            <select name="correct_answer" x-model="correctAnswer" required class="w-full px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-xs font-bold">
                                <option value="a">Opsi A</option>
                                <option value="b">Opsi B</option>
                                <option value="c">Opsi C</option>
                                <option value="d">Opsi D</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Pembahasan / Solusi (Opsional)</label>
                        <textarea name="explanation" x-model="explanation" rows="2" placeholder="Penjelasan singkat mengenai jawaban..." class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white"></textarea>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3 shrink-0 rounded-b-2xl">
                    <button type="button" @click="showCreateModal = false; showEditModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition shadow-xs">
                        Simpan Butir Soal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: COPY SELECTED TO QUIZ -->
    <div x-show="showCopyToQuizModal" style="display: none;" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-md max-h-[85vh] sm:max-h-[90vh] flex flex-col overflow-hidden my-auto" @click.away="showCopyToQuizModal = false">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Salin Soal ke Kuis Ujian</h3>
                <button type="button" @click="showCopyToQuizModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('dosen.question-banks.copy-to-quiz') }}" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <template x-for="id in selectedQuestions" :key="id">
                    <input type="hidden" name="question_bank_ids[]" :value="id">
                </template>

                <div class="p-6 space-y-4">
                    <p class="text-xs text-gray-600 dark:text-gray-400">
                        Anda memilih <strong class="text-indigo-600 dark:text-indigo-400" x-text="selectedQuestions.length"></strong> soal dari Bank Soal untuk dimasukkan ke dalam Kuis target.
                    </p>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Pilih Kuis Tujuan *</label>
                        <select name="quiz_id" required class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                            <option value="">-- Pilih Kuis --</option>
                            @foreach($quizzes as $qz)
                                <option value="{{ $qz->id }}">
                                    {{ $qz->meeting->course->code ?? 'MK' }} - {{ $qz->title }} (Pertemuan {{ $qz->meeting->meeting_number ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3 shrink-0 rounded-b-2xl">
                    <button type="button" @click="showCopyToQuizModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-xs">
                        Salin Soal Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: RANDOM SAMPLING TO QUIZ -->
    <div x-show="showRandomSampleModal" style="display: none;" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-xl max-h-[85vh] sm:max-h-[90vh] flex flex-col overflow-hidden my-auto" @click.away="showRandomSampleModal = false">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-300 rounded-lg text-xs font-bold">🎲</span>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Random Sampling per Modul ke Kuis</h3>
                </div>
                <button type="button" @click="showRandomSampleModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('dosen.question-banks.random-sample') }}" onsubmit="return confirm('Apakah Anda yakin ingin memasukkan ' + (this.querySelector('[x-text=\'totalRandomQuestionsSelected\']')?.innerText || '') + ' soal acak ke Kuis terpilih? Pembobotan nilai ($100/N) akan dihitung otomatis. Aksi ini tidak dapat dibatalkan secara otomatis.');" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <input type="hidden" name="course_id" :value="randomCourseId">
                <input type="hidden" name="target_type" :value="selectedRandomTargetOption?.target_type || 'modul_test'">
                <input type="hidden" name="target_meeting_id" :value="selectedRandomTargetOption?.target_meeting_id || ''">

                <div class="p-6 overflow-y-auto space-y-5 flex-1 custom-scrollbar min-h-0">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Target Evaluasi / Kuis (Mata Kuliah Ini) *</label>
                        <select x-model="randomTargetKey" class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-xs text-gray-900 dark:text-white font-medium">
                            <option value="">-- Pilih Target Evaluasi --</option>
                            <template x-for="opt in currentRandomCourseTargetOptions" :key="opt.key">
                                <option :value="opt.key" x-text="opt.label" :selected="opt.key === randomTargetKey" :disabled="opt.is_locked" :class="opt.is_locked ? 'text-gray-400 bg-gray-100 dark:bg-gray-800' : ''"></option>
                            </template>
                        </select>
                        <p x-show="!selectedRandomTargetOption?.is_locked" class="text-[11px] text-indigo-600 dark:text-indigo-400 mt-1 font-medium flex items-center gap-1">
                            <span>✨</span> Kuis akan otomatis dibuatkan jika belum ada, ber-status Draf agar Anda dapat mengatur jadwalnya terlebih dahulu.
                        </p>
                        <div x-show="selectedRandomTargetOption?.is_locked" class="mt-2 p-2.5 bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 rounded-xl text-[11px] text-rose-700 dark:text-rose-300 font-bold flex items-center gap-2">
                            <span>🔒</span>
                            <span>Target kuis ini telah dikerjakan oleh <span x-text="selectedRandomTargetOption?.attempts_count || 0"></span> mahasiswa dan terkunci dari Random Sampling.</span>
                        </div>
                    </div>

                    <!-- Auto Equalize Quick Tool -->
                    <div class="p-4 bg-gradient-to-r from-amber-50 to-indigo-50 dark:from-amber-950/30 dark:to-indigo-950/30 rounded-xl border border-amber-200/80 dark:border-amber-800/60 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold text-amber-900 dark:text-amber-200 flex items-center gap-1.5">
                                <span>⚡</span>
                                <span>Bagi Rata Otomatis</span>
                            </span>
                            <span class="text-[10px] text-gray-500 dark:text-gray-400">Pembagian seimbang ke tiap modul</span>
                        </div>
                        <div class="flex items-center gap-2 pt-1">
                            <input type="number" x-model.number="randomGoalTotal" min="1" max="100" class="w-24 px-3 py-1.5 bg-white dark:bg-gray-800 border border-amber-300 dark:border-amber-700 rounded-lg text-xs font-bold text-gray-900 dark:text-white">
                            <button type="button" @click="autoEqualizeRandom(randomGoalTotal)" class="px-3.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-xs font-bold transition shadow-xs cursor-pointer">
                                ⚡ Bagi Rata Setiap Modul
                            </button>
                        </div>
                    </div>

                    <!-- Per-Module Stepper Breakdown -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs font-bold text-gray-700 dark:text-gray-300">
                            <span>Jumlah Soal Per Modul:</span>
                            <span class="text-indigo-600 dark:text-indigo-400">Total: <strong class="text-sm font-black" x-text="totalRandomQuestionsSelected">0</strong> Soal</span>
                        </div>

                        <div class="space-y-2 max-h-60 overflow-y-auto pr-1">
                            <template x-for="m in currentRandomCourseMeetings" :key="m.id">
                                <div class="p-3 bg-gray-50 dark:bg-gray-900/60 border border-gray-200 dark:border-gray-700 rounded-xl flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="text-xs font-bold text-gray-900 dark:text-white truncate" x-text="`Modul ${m.meeting_number}: ${m.title}`"></div>
                                        <div class="text-[10px] text-gray-500 dark:text-gray-400 font-medium" x-text="`Tersedia: ${m.questions_count} Soal di Bank`"></div>
                                    </div>
                                    <div class="flex items-center gap-1 shrink-0">
                                        <button type="button" @click="decrementRandomModule(m.id)" class="w-7 h-7 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 rounded-lg text-gray-700 dark:text-gray-200 text-xs font-bold flex items-center justify-center cursor-pointer transition">-</button>
                                        <input type="number" :name="`module_counts[${m.id}]`" x-model.number="randomModuleCounts[m.id]" min="0" :max="m.questions_count" class="w-12 py-1 text-center bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-extrabold text-gray-900 dark:text-white">
                                        <button type="button" @click="incrementRandomModule(m.id, m.questions_count)" class="w-7 h-7 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 rounded-lg text-gray-700 dark:text-gray-200 text-xs font-bold flex items-center justify-center cursor-pointer transition">+</button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Warning Alert -->
                    <div class="p-3.5 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-700 dark:text-rose-300 text-xs flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <div class="leading-relaxed">
                            <strong class="font-bold block mb-0.5">⚠️ PERHATIAN PENTING:</strong>
                            Soal acak yang dimasukkan ke kuis akan memicu kalkulasi pembobotan otomatis ($100 / N$). Pastikan kuis yang dipilih sudah sesuai karena <strong>aksi ini tidak dapat dibatalkan secara otomatis</strong>.
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3 shrink-0 rounded-b-2xl">
                    <button type="button" @click="showRandomSampleModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl">
                        Batal
                    </button>
                    <button type="submit" :disabled="selectedRandomTargetOption?.is_locked" :class="selectedRandomTargetOption?.is_locked ? 'opacity-50 cursor-not-allowed bg-gray-400 text-white' : 'bg-amber-500 hover:bg-amber-600 text-white cursor-pointer'" class="px-5 py-2 font-bold rounded-xl text-xs shadow-xs inline-flex items-center gap-1.5 transition">
                        <span>🎲</span> Generate & Masukkan ke Kuis
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: IMPORT FILE (CSV / AIKEN) -->
    <div x-show="showImportFileModal" style="display: none;" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-lg max-h-[85vh] sm:max-h-[90vh] flex flex-col overflow-hidden my-auto" @click.away="showImportFileModal = false">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 rounded-lg text-xs font-bold">📥</span>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Impor Soal dari File (CSV / Aiken)</h3>
                </div>
                <button type="button" @click="showImportFileModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('dosen.question-banks.import-file') }}" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <div class="p-6 overflow-y-auto space-y-4 flex-1 custom-scrollbar min-h-0">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Target Mata Kuliah *</label>
                            <select name="course_id" x-model="importCourseId" @change="importMeetingId = ''" required class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-xs text-gray-900 dark:text-white">
                                @foreach($courses as $c)
                                    <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Target Modul / Pertemuan</label>
                            <select name="course_meeting_id" x-model="importMeetingId" class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-xs text-gray-900 dark:text-white">
                                <option value="">-- Semua / Umum --</option>
                                <template x-for="m in importAvailableMeetings" :key="m.id">
                                    <option :value="m.id" x-text="`Modul ${m.meeting_number}: ${m.title}`" :selected="String(m.id) === String(importMeetingId)"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Pilih File Soal (.csv / .txt / .aiken) *</label>
                        <input type="file" name="file" accept=".csv,.txt,.aiken" required class="w-full text-xs text-gray-700 dark:text-gray-300 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-950 dark:file:text-indigo-300 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700/50 cursor-pointer">
                    </div>

                    <!-- Format Guide Tabs -->
                    <div class="border-t border-gray-100 dark:border-gray-700 pt-3" x-data="{ tab: 'csv' }">
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold text-gray-700 dark:text-gray-300">Panduan Format File & Template:</label>
                            <div class="flex gap-1">
                                <button type="button" @click="tab = 'csv'" :class="tab === 'csv' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'" class="px-2.5 py-1 rounded-lg text-[10px] font-bold transition">Format CSV</button>
                                <button type="button" @click="tab = 'aiken'" :class="tab === 'aiken' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'" class="px-2.5 py-1 rounded-lg text-[10px] font-bold transition">Format Aiken (.txt)</button>
                            </div>
                        </div>

                        <div x-show="tab === 'csv'" class="p-3 bg-gray-50 dark:bg-gray-900/60 rounded-xl border border-gray-200 dark:border-gray-700 space-y-2">
                            <div class="flex justify-between items-center text-xs">
                                <span class="font-semibold text-gray-700 dark:text-gray-300">Header Kolom CSV:</span>
                                <a href="{{ route('dosen.question-banks.download-template', ['format' => 'csv']) }}" class="text-indigo-600 dark:text-indigo-400 font-bold hover:underline inline-flex items-center gap-1 text-[11px]">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    Unduh Template CSV
                                </a>
                            </div>
                            <pre class="text-[10px] bg-white dark:bg-gray-800 p-2 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 font-mono overflow-x-auto">question,option_a,option_b,option_c,option_d,correct_answer,explanation
"Berapakah 2 + 2?","3","4","5","6","b","2 tambah 2 = 4"</pre>
                        </div>

                        <div x-show="tab === 'aiken'" style="display: none;" class="p-3 bg-gray-50 dark:bg-gray-900/60 rounded-xl border border-gray-200 dark:border-gray-700 space-y-2">
                            <div class="flex justify-between items-center text-xs">
                                <span class="font-semibold text-gray-700 dark:text-gray-300">Contoh Format Aiken:</span>
                                <a href="{{ route('dosen.question-banks.download-template', ['format' => 'aiken']) }}" class="text-indigo-600 dark:text-indigo-400 font-bold hover:underline inline-flex items-center gap-1 text-[11px]">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    Unduh Sample Aiken (.txt)
                                </a>
                            </div>
                            <pre class="text-[10px] bg-white dark:bg-gray-800 p-2 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 font-mono overflow-x-auto">Berapakah hasil dari 2 + 3?
A. 4
B. 5
C. 6
D. 7
ANSWER: B</pre>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3 shrink-0 rounded-b-2xl">
                    <button type="button" @click="showImportFileModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-xs inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Unggah & Impor Soal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: REVIEW QUESTION -->
    <div x-show="showReviewModal" style="display: none;" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-md flex flex-col overflow-hidden my-auto" @click.away="showReviewModal = false">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Review Quality Assessment Soal</h3>
                <button type="button" @click="showReviewModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" :action="`{{ url('dosen/question-banks') }}/` + reviewQuestionId + `/review`" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <div class="p-6 space-y-4">
                    <div class="p-3 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-700 text-xs text-gray-800 dark:text-gray-200 italic">
                        "<span x-text="reviewQuestionText"></span>"
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Keputusan Status Review *</label>
                        <select name="status" x-model="reviewStatus" required class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                            <option value="approved">✅ Disetujui (Approved)</option>
                            <option value="needs_review">⏳ Perlu Revisi / Review Ulang</option>
                            <option value="draft">📝 Dikembalikan ke Draf</option>
                            <option value="archived">📦 Diarsipkan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Catatan Review (Opsional)</label>
                        <textarea name="review_notes" x-model="reviewNotes" rows="3" placeholder="Masukkan masukan atau catatan untuk pembuat soal..." class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white"></textarea>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3 shrink-0 rounded-b-2xl">
                    <button type="button" @click="showReviewModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-xs">
                        Simpan Hasil Review
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: ITEM ANALYSIS DETAIL -->
    <div x-show="showItemAnalysisModal" style="display: none;" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-2xl max-h-[calc(100vh-100px)] flex flex-col overflow-hidden my-auto" @click.away="showItemAnalysisModal = false">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 bg-purple-100 dark:bg-purple-900/50 text-purple-600 dark:text-purple-300 rounded-lg text-xs">📈</span>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Analisis Butir Soal (Item Analysis)</h3>
                </div>
                <button type="button" @click="showItemAnalysisModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-6 overflow-y-auto space-y-5 flex-1 custom-scrollbar min-h-0">
                <!-- Loading State -->
                <template x-if="itemAnalysisLoading">
                    <div class="py-12 text-center text-gray-500">
                        <svg class="animate-spin h-8 w-8 text-purple-600 mx-auto mb-3" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <div class="text-xs font-semibold">Menghitung statistik dan psikometrik soal...</div>
                    </div>
                </template>

                <!-- Data Display -->
                <template x-if="!itemAnalysisLoading && itemAnalysisData">
                    <div class="space-y-5">
                        <!-- Question Preview -->
                        <div class="p-3.5 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-700">
                            <div class="text-xs text-gray-500 mb-1 font-semibold">Teks Pertanyaan:</div>
                            <div class="text-xs text-gray-900 dark:text-white font-medium leading-relaxed" x-text="itemAnalysisData.question_text"></div>
                        </div>

                        <!-- Metrics Grid -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div class="p-3 bg-purple-50 dark:bg-purple-950/30 rounded-xl border border-purple-200 dark:border-purple-900/50 text-center">
                                <div class="text-[10px] text-purple-600 dark:text-purple-400 font-bold uppercase">Total Attempt</div>
                                <div class="text-xl font-extrabold text-purple-700 dark:text-purple-300 mt-0.5" x-text="itemAnalysisData.analysis.total_attempts"></div>
                                <div class="text-[10px] text-gray-500 mt-0.5" x-text="`${itemAnalysisData.analysis.correct_count} Benar`"></div>
                            </div>
                            <div class="p-3 bg-blue-50 dark:bg-blue-950/30 rounded-xl border border-blue-200 dark:border-blue-900/50 text-center">
                                <div class="text-[10px] text-blue-600 dark:text-blue-400 font-bold uppercase">Difficulty (P-Value)</div>
                                <div class="text-xl font-extrabold text-blue-700 dark:text-blue-300 mt-0.5" x-text="itemAnalysisData.analysis.difficulty_index !== null ? itemAnalysisData.analysis.difficulty_index : '-'"></div>
                                <div class="text-[10px] text-gray-500 mt-0.5 truncate" x-text="itemAnalysisData.analysis.difficulty_quality"></div>
                            </div>
                            <div class="p-3 bg-emerald-50 dark:bg-emerald-950/30 rounded-xl border border-emerald-200 dark:border-emerald-900/50 text-center">
                                <div class="text-[10px] text-emerald-600 dark:text-emerald-400 font-bold uppercase">Discrimination (D)</div>
                                <div class="text-xl font-extrabold text-emerald-700 dark:text-emerald-300 mt-0.5" x-text="itemAnalysisData.analysis.discrimination_index !== null ? itemAnalysisData.analysis.discrimination_index : '-'"></div>
                                <div class="text-[10px] text-gray-500 mt-0.5 truncate" x-text="itemAnalysisData.analysis.discrimination_quality"></div>
                            </div>
                            <div class="p-3 bg-amber-50 dark:bg-amber-950/30 rounded-xl border border-amber-200 dark:border-amber-900/50 text-center">
                                <div class="text-[10px] text-amber-600 dark:text-amber-400 font-bold uppercase">Distractor Status</div>
                                <div class="text-xl font-extrabold text-amber-700 dark:text-amber-300 mt-0.5" x-text="itemAnalysisData.analysis.distractors.length"></div>
                                <div class="text-[10px] text-gray-500 mt-0.5">Opsi Pilihan</div>
                            </div>
                        </div>

                        <!-- Distractor Breakdown Table -->
                        <template x-if="itemAnalysisData.analysis.distractors.length > 0">
                            <div>
                                <h4 class="text-xs font-bold text-gray-900 dark:text-white mb-2">Analisis Pengecoh (Distractor Breakdown)</h4>
                                <div class="border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden text-xs">
                                    <table class="w-full text-left">
                                        <thead class="bg-gray-50 dark:bg-gray-900/50 text-gray-500 font-semibold border-b border-gray-200 dark:border-gray-700">
                                            <tr>
                                                <th class="p-2.5">Opsi</th>
                                                <th class="p-2.5">Teks Opsi</th>
                                                <th class="p-2.5 text-center">Jumlah Dipilih</th>
                                                <th class="p-2.5 text-center">Persentase</th>
                                                <th class="p-2.5 text-center">Efektivitas Pengecoh</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50 text-gray-700 dark:text-gray-300">
                                            <template x-for="d in itemAnalysisData.analysis.distractors" :key="d.id">
                                                <tr :class="d.is_correct ? 'bg-emerald-50/50 dark:bg-emerald-950/20 font-semibold' : ''">
                                                    <td class="p-2.5 uppercase font-bold text-center w-12" x-text="d.id"></td>
                                                    <td class="p-2.5" x-text="d.text"></td>
                                                    <td class="p-2.5 text-center font-bold" x-text="`${d.count} x`"></td>
                                                    <td class="p-2.5 text-center">
                                                        <div class="flex items-center gap-2">
                                                            <div class="flex-1 bg-gray-200 dark:bg-gray-700 h-2 rounded-full overflow-hidden">
                                                                <div class="bg-indigo-600 h-full rounded-full" :style="`width: ${d.percentage}%`"></div>
                                                            </div>
                                                            <span class="w-10 text-right font-mono" x-text="`${d.percentage}%`"></span>
                                                        </div>
                                                    </td>
                                                    <td class="p-2.5 text-center">
                                                        <template x-if="d.is_correct">
                                                            <span class="px-2 py-0.5 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 rounded text-[10px] font-bold">KUNCI JAWABAN</span>
                                                        </template>
                                                        <template x-if="!d.is_correct && d.is_effective">
                                                            <span class="px-2 py-0.5 bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded text-[10px] font-bold">🟢 EFEKTIF (≥ 5%)</span>
                                                        </template>
                                                        <template x-if="!d.is_correct && !d.is_effective">
                                                            <span class="px-2 py-0.5 bg-rose-100 dark:bg-rose-900/50 text-rose-700 dark:text-rose-300 rounded text-[10px] font-bold">⚠️ TIDAK EFEKTIF (< 5%)</span>
                                                        </template>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </template>

                        <!-- Pedagogical Recommendation Alert -->
                        <div class="p-4 bg-indigo-50 dark:bg-indigo-950/40 border border-indigo-200 dark:border-indigo-800 rounded-xl">
                            <div class="text-xs font-bold text-indigo-900 dark:text-indigo-200 mb-1 flex items-center gap-1.5">
                                <span>💡 Rekomendasi Pedagogis Otomatis:</span>
                            </div>
                            <div class="text-xs text-indigo-800 dark:text-indigo-300 leading-relaxed" x-text="itemAnalysisData.analysis.recommendation"></div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700 flex justify-end shrink-0 rounded-b-2xl">
                <button type="button" @click="showItemAnalysisModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl">
                    Tutup
                </button>
            </div>
        </div>
    </div>

</div>

<script>
function questionBankApp() {
    return {
        showCreateModal: false,
        showEditModal: false,
        showCopyToQuizModal: false,
        showRandomSampleModal: false,
        showImportFileModal: false,
        showReviewModal: false,
        showItemAnalysisModal: false,
        showDetailModal: false,
        detailQuestion: null,
        itemAnalysisLoading: false,
        itemAnalysisData: null,
        selectedMeetingId: '{{ $selectedMeetingId ?? '' }}',

        allCourses: {!! json_encode($coursesData) !!},
        allQuizzes: {!! json_encode($quizzesData) !!},

        get availableQuizzes() {
            if (!this.randomCourseId) return this.allQuizzes;
            return this.allQuizzes.filter(q => String(q.course_id) === String(this.randomCourseId));
        },

        editId: null,
        courseId: '{{ $selectedCourseId ?: ($courses->first()->id ?? "") }}',
        meetingId: '{{ ($selectedMeetingId && $selectedMeetingId !== "none") ? $selectedMeetingId : "" }}',
        status: 'approved',
        type: 'single_choice',
        question: '',
        explanation: '',

        importCourseId: '{{ $selectedCourseId ?: ($courses->first()->id ?? "") }}',
        importMeetingId: '',

        get availableMeetings() {
            const found = this.allCourses.find(c => String(c.id) === String(this.courseId));
            return found ? found.meetings : [];
        },

        get importAvailableMeetings() {
            const found = this.allCourses.find(c => String(c.id) === String(this.importCourseId));
            return found ? found.meetings : [];
        },

        // Random Sampling State
        randomCourseId: '{{ $selectedCourseId ?: ($courses->first()->id ?? "") }}',
        randomQuizId: '',
        randomTargetKey: 'pre_test_null',
        randomGoalTotal: 10,
        randomModuleCounts: {},

        get currentRandomCourse() {
            const found = this.allCourses.find(c => String(c.id) === String(this.randomCourseId));
            return found || null;
        },

        get currentRandomCourseTargetOptions() {
            if (!this.currentRandomCourse) return [];
            
            const options = [];
            const courseName = this.currentRandomCourse.name || 'Mata Kuliah';

            const findQuiz = (type, meetingId) => {
                return (this.allQuizzes || []).find(q => 
                    String(q.course_id) === String(this.randomCourseId) && 
                    q.type === type && 
                    String(q.course_meeting_id || '') === String(meetingId || '')
                );
            };

            // Pre-Test
            const preQuiz = findQuiz('pre_test', '');
            const preLocked = preQuiz ? preQuiz.has_attempts : false;
            options.push({
                key: 'pre_test_null',
                target_type: 'pre_test',
                target_meeting_id: '',
                is_locked: preLocked,
                attempts_count: preQuiz ? preQuiz.attempts_count : 0,
                label: `📝 Pre-Test (${courseName})` + (preLocked ? ` 🔒 (Telah di isi)` : '')
            });

            // Post-Test
            const postQuiz = findQuiz('post_test', '');
            const postLocked = postQuiz ? postQuiz.has_attempts : false;
            options.push({
                key: 'post_test_null',
                target_type: 'post_test',
                target_meeting_id: '',
                is_locked: postLocked,
                attempts_count: postQuiz ? postQuiz.attempts_count : 0,
                label: `🏁 Post-Test (${courseName})` + (postLocked ? ` 🔒 (Telah di isi)` : '')
            });

            // Modules
            (this.currentRandomCourse.meetings || []).forEach(m => {
                const modQuiz = findQuiz('modul_test', m.id) || findQuiz('pre_test', m.id);
                const modLocked = modQuiz ? modQuiz.has_attempts : false;
                options.push({
                    key: `modul_${m.id}`,
                    target_type: 'modul_test',
                    target_meeting_id: String(m.id),
                    is_locked: modLocked,
                    attempts_count: modQuiz ? modQuiz.attempts_count : 0,
                    label: `📘 Kuis Modul ${m.meeting_number}: ${m.title}` + (modLocked ? ` 🔒 (Telah di isi)` : '')
                });
            });

            return options;
        },

        get selectedRandomTargetOption() {
            const opts = this.currentRandomCourseTargetOptions;
            return opts.find(o => o.key === this.randomTargetKey) || opts[0] || null;
        },

        get currentRandomCourseMeetings() {
            return this.currentRandomCourse ? (this.currentRandomCourse.meetings || []) : [];
        },

        get totalRandomQuestionsSelected() {
            let total = 0;
            for (let key in this.randomModuleCounts) {
                total += parseInt(this.randomModuleCounts[key] || 0);
            }
            return total;
        },

        initRandomModuleCounts() {
            const counts = {};
            if (this.currentRandomCourse) {
                (this.currentRandomCourse.meetings || []).forEach(m => {
                    counts[m.id] = 0;
                });
            }
            this.randomModuleCounts = counts;
        },

        autoEqualizeRandom(targetTotal = 10) {
            const meetings = this.currentRandomCourseMeetings;
            if (!meetings || meetings.length === 0) return;

            const counts = {};
            const totalToDistribute = Math.max(1, parseInt(targetTotal) || 10);
            const numMeetings = meetings.length;

            const base = Math.floor(totalToDistribute / numMeetings);
            let remainder = totalToDistribute % numMeetings;

            meetings.forEach((m, idx) => {
                let desired = base + (idx < remainder ? 1 : 0);
                counts[m.id] = Math.min(desired, m.questions_count || 0);
            });

            this.randomModuleCounts = counts;
        },

        incrementRandomModule(key, maxLimit) {
            const current = parseInt(this.randomModuleCounts[key] || 0);
            if (current < maxLimit) {
                this.randomModuleCounts[key] = current + 1;
            }
        },

        decrementRandomModule(key) {
            const current = parseInt(this.randomModuleCounts[key] || 0);
            if (current > 0) {
                this.randomModuleCounts[key] = current - 1;
            }
        },

        optionA: '',
        optionB: '',
        optionC: '',
        optionD: '',
        correctAnswer: 'a',
        correctAnswers: [],
        shortKeywords: '',

        reviewQuestionId: null,
        reviewQuestionText: '',
        reviewStatus: 'approved',
        reviewNotes: '',

        selectedQuestions: [],
        bulkActionType: '',

        openDetailModal(qb) {
            this.detailQuestion = qb;
            this.showDetailModal = true;
        },

        openItemAnalysisModal(id) {
            this.showItemAnalysisModal = true;
            this.itemAnalysisLoading = true;
            this.itemAnalysisData = null;

            fetch(`{{ url('dosen/question-banks') }}/${id}/item-analysis`)
                .then(res => res.json())
                .then(data => {
                    this.itemAnalysisData = data;
                    this.itemAnalysisLoading = false;
                })
                .catch(err => {
                    console.error(err);
                    this.itemAnalysisLoading = false;
                });
        },

        openCreateModal() {
            this.editId = null;
            this.courseId = '{{ $selectedCourseId ?: ($courses->first()->id ?? "") }}';
            this.meetingId = '{{ ($selectedMeetingId && $selectedMeetingId !== "none") ? $selectedMeetingId : "" }}';
            this.status = 'approved';
            this.type = 'multiple_choice';
            this.question = '';
            this.explanation = '';
            this.optionA = '';
            this.optionB = '';
            this.optionC = '';
            this.optionD = '';
            this.correctAnswer = 'a';
            this.correctAnswers = [];
            this.shortKeywords = '';
            this.showCreateModal = true;
        },

        openEditModal(item) {
            this.editId = item.id;
            this.courseId = String(item.course_id);
            this.meetingId = item.course_meeting_id ? String(item.course_meeting_id) : '';
            this.status = item.status || 'approved';
            this.type = item.type || 'multiple_choice';
            this.question = item.question || '';
            this.explanation = item.explanation || '';

            const opts = Array.isArray(item.options) ? item.options : (typeof item.options === 'string' ? JSON.parse(item.options || '[]') : []);
            
            const findOpt = (key, idx) => {
                const found = opts.find(o => String(o.id || '').toLowerCase() === key);
                return found ? (found.text || '') : (opts[idx]?.text || item['option_' + key] || '');
            };

            this.optionA = findOpt('a', 0);
            this.optionB = findOpt('b', 1);
            this.optionC = findOpt('c', 2);
            this.optionD = findOpt('d', 3);

            const corrects = Array.isArray(item.correct_answers) ? item.correct_answers : (item.correct_answers ? [item.correct_answers] : []);
            this.correctAnswer = (corrects[0] || item.correct_answer || 'a').toLowerCase();
            this.correctAnswers = corrects;
            this.shortKeywords = corrects.join(', ');

            this.showEditModal = true;
        },

        openReviewModal(item) {
            this.reviewQuestionId = item.id;
            this.reviewQuestionText = item.question;
            this.reviewStatus = item.status || 'approved';
            this.reviewNotes = item.review_notes || '';
            this.showReviewModal = true;
        },

        toggleSelectAll(event) {
            if (event.target.checked) {
                this.selectedQuestions = [
                    @foreach($questionBanks as $qb)
                        {{ $qb->id }},
                    @endforeach
                ];
            } else {
                this.selectedQuestions = [];
            }
        }
    };
}
</script>
@endsection
