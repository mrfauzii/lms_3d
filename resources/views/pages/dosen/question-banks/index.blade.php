@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{
    showCreateModal: false,
    showEditModal: false,
    showGeneratePrePostModal: false,
    showCreateCollectionModal: false,
    showEditCollectionModal: false,
    showCopyToQuizModal: false,
    showRandomSampleModal: false,
    showImportFromQuizModal: false,
    showReviewModal: false,
    showItemAnalysisModal: false,
    itemAnalysisLoading: false,
    itemAnalysisData: null,
    selectedMeetingId: '{{ $selectedMeetingId ?? '' }}',
    viewMode: '{{ $viewMode }}',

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

    // Form state for Create / Edit Question
    editId: null,
    courseId: '{{ $selectedCourseId ?: ($courses->first()->id ?? '') }}',
    collectionId: '{{ $selectedCollectionId ?: '' }}',
    category: 'Sistem Transmisi & Roda Gigi',
    difficulty: 'sedang',
    status: 'approved',
    type: 'single_choice',
    question: '',
    weight: 5,
    explanation: '',

    // Options for Single & Multiple Choice
    optionA: '',
    optionB: '',
    optionC: '',
    optionD: '',
    correctAnswer: 'a',
    correctAnswers: [],
    shortKeywords: '',

    // Collection Modal State
    collectionEditId: null,
    collectionCourseId: '{{ $selectedCourseId ?: ($courses->first()->id ?? '') }}',
    collectionName: '',
    collectionDescription: '',
    collectionVisibility: 'shared',

    // Review Modal State
    reviewQuestionId: null,
    reviewQuestionText: '',
    reviewStatus: 'approved',
    reviewNotes: '',

    // Selection state for Bulk actions
    selectedQuestions: [],
    bulkActionType: '',

    openCreateModal() {
        this.editId = null;
        this.category = 'Sistem Transmisi & Roda Gigi';
        this.difficulty = 'sedang';
        this.status = 'approved';
        this.type = 'single_choice';
        this.question = '';
        this.weight = 5;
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
        this.courseId = item.course_id;
        this.collectionId = item.collection_id || '';
        this.category = item.category || 'Umum';
        this.difficulty = item.difficulty || 'sedang';
        this.status = item.status || 'approved';
        this.type = item.type || 'single_choice';
        this.question = item.question || '';
        this.weight = item.weight || 5;
        this.explanation = item.explanation || '';

        const opts = item.options || [];
        this.optionA = opts[0]?.text || item.option_a || '';
        this.optionB = opts[1]?.text || item.option_b || '';
        this.optionC = opts[2]?.text || item.option_c || '';
        this.optionD = opts[3]?.text || item.option_d || '';

        const corrects = item.correct_answers || [];
        this.correctAnswer = corrects[0] || 'a';
        this.correctAnswers = corrects;
        this.shortKeywords = corrects.join(', ');

        this.showEditModal = true;
    },

    openEditCollectionModal(col) {
        this.collectionEditId = col.id;
        this.collectionCourseId = col.course_id;
        this.collectionName = col.name;
        this.collectionDescription = col.description || '';
        this.collectionVisibility = col.visibility || 'shared';
        this.showEditCollectionModal = true;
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
}">

    <!-- Top Header -->
    <div class="bg-white dark:bg-gray-800 p-5 sm:p-6 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex items-center gap-2">
                    @if($viewMode === 'detail')
                        <a href="{{ route('dosen.question-banks.index', array_merge(request()->query(), ['meeting_id' => ''])) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-600 dark:text-gray-300 transition" title="Kembali ke Daftar Modul">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </a>
                    @endif
                    <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-full text-xs font-semibold uppercase tracking-wide">Modul Pengujian</span>
                    <span class="px-2.5 py-0.5 bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 rounded-full text-xs font-medium">Bank Soal v2</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white mt-2 flex items-center gap-2">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    @if($viewMode === 'detail' && $selectedMeeting)
                        Soal Modul {{ $selectedMeeting->meeting_number }}: {{ $selectedMeeting->title }}
                    @else
                        Bank Soal (Question Bank)
                    @endif
                </h1>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    @if($viewMode === 'detail' && $selectedMeeting)
                        {{ $selectedMeeting->course->code ?? '' }} • {{ $selectedMeeting->course->name ?? '' }} — Klik tombol ← untuk kembali ke daftar modul.
                    @else
                        Kelola repositori butir soal terpusat per mata kuliah, koleksi, taksonomi, kolaborasi tim dosen, & random sampling.
                    @endif
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button @click="showGeneratePrePostModal = true" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-xl text-xs transition shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"/></svg>
                    Pre & Post-Test
                </button>
                <button @click="showImportFromQuizModal = true" class="inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium rounded-xl text-xs transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Impor Kuis
                </button>
                <button @click="openCreateModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-xl text-xs transition shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Soal
                </button>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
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
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <div class="text-[11px] text-gray-500 dark:text-gray-400 font-medium">Total Soal</div>
                    <div class="text-xl font-extrabold text-gray-900 dark:text-white">{{ $stats['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div>
                    <div class="text-[11px] text-gray-500 dark:text-gray-400 font-medium">Total Modul</div>
                    <div class="text-xl font-extrabold text-blue-600 dark:text-blue-400">{{ $moduleGroups->count() }}</div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="text-[11px] text-gray-500 dark:text-gray-400 font-medium">Disetujui</div>
                    <div class="text-xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $stats['total'] - $stats['unused'] }}</div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="text-[11px] text-gray-500 dark:text-gray-400 font-medium">Perlu Review</div>
                    <div class="text-xl font-extrabold text-amber-600 dark:text-amber-400">{{ $stats['needs_review'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Collections Bar / Grid -->
    <div class="bg-white dark:bg-gray-800 p-4 sm:p-5 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Koleksi Soal
            </h3>
        </div>

        <div class="flex flex-wrap gap-2">
            <!-- All / Uncategorized Card -->
            <a href="{{ route('dosen.question-banks.index', array_merge(request()->query(), ['collection_id' => ''])) }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border {{ empty($selectedCollectionId) ? 'border-purple-400 bg-purple-50 dark:bg-purple-950/30 text-purple-700 dark:text-purple-300' : 'border-gray-200 dark:border-gray-700/60 bg-gray-50 dark:bg-gray-900/30 text-gray-600 dark:text-gray-400 hover:border-purple-300' }} transition text-xs font-semibold">
                <span>📁</span>
                <span>Semua Soal</span>
                <span class="px-1.5 py-0.5 bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 rounded-full text-[10px] font-bold">{{ $stats['total'] }}</span>
            </a>

            @foreach($collections as $col)
                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border {{ $selectedCollectionId == $col->id ? 'border-purple-400 bg-purple-50 dark:bg-purple-950/30 text-purple-700 dark:text-purple-300' : 'border-gray-200 dark:border-gray-700/60 bg-gray-50 dark:bg-gray-900/30 text-gray-600 dark:text-gray-400 hover:border-purple-300' }} transition group">
                    <a href="{{ route('dosen.question-banks.index', array_merge(request()->query(), ['collection_id' => $col->id])) }}" class="flex items-center gap-1.5">
                        <span>📂</span>
                        <span class="text-xs font-semibold">{{ $col->course->code ?? 'MK' }}</span>
                    </a>
                    <span class="px-1.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full text-[10px] font-bold">{{ $col->questions_count }}</span>
                    <button @click="openEditCollectionModal({{ json_encode($col) }})" class="opacity-0 group-hover:opacity-100 p-0.5 text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition" title="Edit Koleksi">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <form method="GET" action="{{ route('dosen.question-banks.index') }}" class="bg-white dark:bg-gray-800 p-3 sm:p-4 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        @if($selectedMeetingId)
            <input type="hidden" name="meeting_id" value="{{ $selectedMeetingId }}">
        @endif
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-3 items-stretch sm:items-center">
            <div class="relative flex-1 min-w-0">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari teks soal..." class="w-full pl-9 pr-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <select name="course_id" onchange="this.form.submit()" class="px-2.5 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-xs text-gray-900 dark:text-white cursor-pointer">
                    <option value="">Semua MK</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" {{ $selectedCourseId == $c->id ? 'selected' : '' }}>{{ $c->code }}</option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()" class="px-2.5 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-xs text-gray-900 dark:text-white cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="approved" {{ $selectedStatus == 'approved' ? 'selected' : '' }}>✅ Disetujui</option>
                    <option value="needs_review" {{ $selectedStatus == 'needs_review' ? 'selected' : '' }}>⏳ Review</option>
                    <option value="draft" {{ $selectedStatus == 'draft' ? 'selected' : '' }}>📝 Draf</option>
                </select>

                <select name="category" onchange="this.form.submit()" class="px-2.5 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-xs text-gray-900 dark:text-white cursor-pointer">
                    <option value="">Semua Topik</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $selectedCategory == $cat ? 'selected' : '' }}>{{ Str::limit($cat, 25) }}</option>
                    @endforeach
                </select>

                <select name="difficulty" onchange="this.form.submit()" class="px-2.5 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-xs text-gray-900 dark:text-white cursor-pointer">
                    <option value="">Kesulitan</option>
                    <option value="mudah" {{ $selectedDifficulty == 'mudah' ? 'selected' : '' }}>🟢 Mudah</option>
                    <option value="sedang" {{ $selectedDifficulty == 'sedang' ? 'selected' : '' }}>🟡 Sedang</option>
                    <option value="sulit" {{ $selectedDifficulty == 'sulit' ? 'selected' : '' }}>🔴 Sulit</option>
                </select>

                @if($selectedCourseId || $selectedCollectionId || $selectedCategory || $selectedType || $selectedDifficulty || $selectedStatus || $selectedCreatorId || $search)
                    <a href="{{ $selectedMeetingId ? route('dosen.question-banks.index', ['meeting_id' => $selectedMeetingId]) : route('dosen.question-banks.index') }}" class="px-2.5 py-2 text-[11px] text-rose-600 hover:text-rose-700 font-semibold underline">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <!-- Bulk Action Toolbar - Only visible in detail view -->
    <div class="bg-indigo-50 dark:bg-indigo-950/40 p-3 rounded-xl border border-indigo-200 dark:border-indigo-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3" x-show="viewMode === 'detail' && selectedQuestions.length > 0" x-transition>
        <div class="flex items-center gap-3 text-indigo-900 dark:text-indigo-200 font-medium text-sm">
            <span class="w-7 h-7 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold" x-text="selectedQuestions.length"></span>
            <span>Soal Terpilih untuk Aksi Massal</span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button @click="showCopyToQuizModal = true" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition flex items-center gap-1.5 shadow-xs">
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

    <!-- ═══════════════════════════════════════════════════════════════
         VIEW MODE: MODULES TABLE (Default View)
         Shows a compact data table of modules with question counts
         Click a row to see detail questions for that module
         ═══════════════════════════════════════════════════════════════ -->
    @if($viewMode === 'modules')
        @if($moduleGroups->isEmpty())
            <div class="bg-white dark:bg-gray-800 p-12 text-center rounded-2xl border border-gray-200 dark:border-gray-700/60">
                <div class="w-16 h-16 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl flex items-center justify-center mx-auto text-indigo-600 dark:text-indigo-400 mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Tidak Ada Modul Ditemukan</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 max-w-sm mx-auto">Belum ada soal terdaftar di Bank Soal. Silakan tambahkan soal baru atau reset filter.</p>
                <button @click="openCreateModal()" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-semibold hover:bg-indigo-700 transition">
                    + Tambah Soal Pertama
                </button>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700/60 shadow-xs overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        Daftar Modul
                    </h3>
                    <span class="text-[11px] text-gray-400">{{ $moduleGroups->count() }} modul</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 dark:bg-gray-900/50 text-gray-500 dark:text-gray-400 text-[10px] font-semibold uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-2.5">Modul</th>
                                <th class="px-4 py-2.5">Mata Kuliah</th>
                                <th class="px-4 py-2.5 text-center">Total</th>
                                <th class="px-4 py-2.5 text-center">✅</th>
                                <th class="px-4 py-2.5 text-center">⏳</th>
                                <th class="px-4 py-2.5 text-center">📝</th>
                                <th class="px-4 py-2.5 text-center">Kesulitan</th>
                                <th class="px-4 py-2.5 text-center"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                            @forelse($moduleGroups as $mod)
                                <tr class="hover:bg-indigo-50/40 dark:hover:bg-indigo-950/20 transition cursor-pointer group" onclick="window.location='{{ route('dosen.question-banks.index', array_merge(request()->query(), ['meeting_id' => $mod['meeting_id'] ?: ''])) }}'">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-[10px] shrink-0">
                                                @if($mod['meeting_number'])
                                                    M{{ $mod['meeting_number'] }}
                                                @else
                                                    📁
                                                @endif
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition">
                                                    @if($mod['meeting_number'])
                                                        Modul {{ $mod['meeting_number'] }}
                                                    @else
                                                        Umum
                                                    @endif
                                                </div>
                                                <div class="text-[10px] text-gray-500 dark:text-gray-400 leading-tight">{{ Str::limit($mod['meeting_title'], 35) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-1.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded text-[10px] font-bold">
                                            {{ $mod['course_code'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-base font-extrabold text-gray-900 dark:text-white">{{ $mod['total_questions'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[24px] h-6 px-1.5 rounded-full bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 text-[10px] font-bold">{{ $mod['approved_count'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[24px] h-6 px-1.5 rounded-full bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-300 text-[10px] font-bold">{{ $mod['needs_review_count'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[24px] h-6 px-1.5 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-[10px] font-bold">{{ $mod['draft_count'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center gap-0.5">
                                            @if($mod['mudah_count'] > 0)
                                                <span class="px-1 py-0.5 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 rounded text-[10px] font-bold">🟢{{ $mod['mudah_count'] }}</span>
                                            @endif
                                            @if($mod['sedang_count'] > 0)
                                                <span class="px-1 py-0.5 bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 rounded text-[10px] font-bold">🟡{{ $mod['sedang_count'] }}</span>
                                            @endif
                                            @if($mod['sulit_count'] > 0)
                                                <span class="px-1 py-0.5 bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 rounded text-[10px] font-bold">🔴{{ $mod['sulit_count'] }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/50 dark:hover:bg-indigo-900/60 text-indigo-600 dark:text-indigo-300 rounded-lg text-[10px] font-bold transition">
                                            Lihat Soal →
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-xs text-gray-500 dark:text-gray-400">
                                        Tidak ada data modul ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    <!-- ═══════════════════════════════════════════════════════════════
         VIEW MODE: DETAIL (Questions for a specific module)
         Shows full question cards for the selected module
         ═══════════════════════════════════════════════════════════════ -->
    @elseif($viewMode === 'detail')
        @if($questionBanks->isEmpty())
            <div class="bg-white dark:bg-gray-800 p-10 text-center rounded-xl border border-gray-200 dark:border-gray-700/60">
                <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center mx-auto text-indigo-600 dark:text-indigo-400 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-gray-900 dark:text-white">Tidak Ada Soal di Modul Ini</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Silakan tambahkan soal baru ke modul ini.</p>
                <button @click="openCreateModal()" class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-2 bg-indigo-600 text-white rounded-lg text-xs font-semibold hover:bg-indigo-700 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Soal
                </button>
            </div>
        @else
            <div class="flex items-center justify-between px-1">
                <label class="inline-flex items-center gap-2 text-xs font-medium text-gray-600 dark:text-gray-400 cursor-pointer select-none">
                    <input type="checkbox" @change="toggleSelectAll($event)" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-3.5 h-3.5">
                    Pilih Semua
                </label>
                <div class="text-[11px] text-gray-500 dark:text-gray-400">
                    {{ $questionBanks->firstItem() }}–{{ $questionBanks->lastItem() }} dari {{ $questionBanks->total() }} soal
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($questionBanks as $qb)
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700/60 p-4 shadow-xs hover:border-indigo-300 dark:hover:border-indigo-600 transition flex flex-col justify-between relative group">
                        <div>
                            <!-- Header badges & checkbox -->
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div class="flex flex-wrap items-center gap-1">
                                    <input type="checkbox" value="{{ $qb->id }}" x-model="selectedQuestions" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-3.5 h-3.5 mt-0.5">
                                    <span class="px-1.5 py-0.5 bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-300 rounded text-[10px] font-bold">
                                        {{ $qb->course->code ?? 'TMS' }}
                                    </span>
                                    <span class="px-1.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded text-[10px]">
                                        {{ Str::limit($qb->category, 25) }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-1 shrink-0">
                                    @if($qb->status === 'approved')
                                        <span class="px-1.5 py-0.5 bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 rounded-full text-[9px] font-bold">✅</span>
                                    @elseif($qb->status === 'needs_review')
                                        <button @click="openReviewModal({{ json_encode($qb) }})" class="px-1.5 py-0.5 bg-amber-100 dark:bg-amber-950 text-amber-700 dark:text-amber-300 rounded-full text-[9px] font-bold hover:underline">⏳</button>
                                    @elseif($qb->status === 'draft')
                                        <span class="px-1.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-full text-[9px] font-bold">📝</span>
                                    @else
                                        <span class="px-1.5 py-0.5 bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-300 rounded-full text-[9px] font-bold">📦</span>
                                    @endif

                                    @if($qb->difficulty === 'mudah')
                                        <span class="px-1.5 py-0.5 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 rounded-full text-[9px] font-bold">M</span>
                                    @elseif($qb->difficulty === 'sulit')
                                        <span class="px-1.5 py-0.5 bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 rounded-full text-[9px] font-bold">S</span>
                                    @else
                                        <span class="px-1.5 py-0.5 bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 rounded-full text-[9px] font-bold">Sd</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Question Text -->
                            <div class="text-sm font-semibold text-gray-900 dark:text-white mb-2 line-clamp-2 leading-relaxed">
                                {{ $qb->question }}
                            </div>

                            <!-- Options Display (if choice) -->
                            @if(in_array($qb->type, ['single_choice', 'multiple_choice', 'true_false']) && !empty($qb->formatted_options))
                                <div class="space-y-1 mb-3 bg-gray-50 dark:bg-gray-900/50 p-2.5 rounded-lg border border-gray-100 dark:border-gray-800">
                                    @foreach($qb->formatted_options as $opt)
                                        @php
                                            $isCorrect = in_array((string)$opt['id'], array_map('strval', $qb->formatted_correct_answers));
                                        @endphp
                                        <div class="flex items-start gap-1.5 text-[11px] {{ $isCorrect ? 'text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-600 dark:text-gray-400' }}">
                                            <span class="w-3.5 h-3.5 rounded-full border {{ $isCorrect ? 'bg-emerald-500 border-emerald-500 text-white' : 'border-gray-300 dark:border-gray-600 text-gray-400' }} flex items-center justify-center text-[8px] shrink-0 font-bold uppercase mt-0.5">
                                                {{ $opt['id'] }}
                                            </span>
                                            <span class="flex-1 leading-tight">{{ Str::limit($opt['text'], 60) }}</span>
                                            @if($isCorrect)
                                                <svg class="w-3 h-3 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @elseif($qb->type === 'short_answer')
                                <div class="p-2 bg-amber-50 dark:bg-amber-950/30 rounded-lg border border-amber-200 dark:border-amber-900/50 text-[11px] text-amber-800 dark:text-amber-300 mb-3">
                                    <span class="font-bold">Kunci:</span> {{ implode(', ', $qb->formatted_correct_answers) }}
                                </div>
                            @elseif($qb->type === 'essay')
                                <div class="p-2 bg-rose-50 dark:bg-rose-950/30 rounded-lg border border-rose-200 dark:border-rose-900/50 text-[11px] text-rose-800 dark:text-rose-300 mb-3">
                                    <span class="font-bold">Esai:</span> Penilaian manual oleh Dosen.
                                </div>
                            @endif

                            <!-- Explanation -->
                            @if($qb->explanation)
                                <div class="text-[10px] text-gray-500 dark:text-gray-400 italic mb-2 bg-gray-50 dark:bg-gray-700/30 p-2 rounded-lg border-l-2 border-indigo-500 line-clamp-2">
                                    <span class="font-semibold not-italic">Pembahasan:</span> {{ Str::limit($qb->explanation, 80) }}
                                </div>
                            @endif

                            <!-- Meta Info Footer -->
                            <div class="flex items-center justify-between text-[10px] text-gray-400 border-t border-gray-100 dark:border-gray-700/50 pt-2 mb-2">
                                <div class="flex items-center gap-1.5">
                                    <span>{{ $qb->creator->name ?? 'Dosen' }}</span>
                                    <span>• v{{ $qb->version ?? 1 }}</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    @if($qb->difficulty_index !== null)
                                        <span class="px-1 py-0.5 bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 rounded font-semibold" title="P-Value">
                                            P:{{ number_format($qb->difficulty_index, 2) }}
                                        </span>
                                    @endif
                                    @if($qb->discrimination_index !== null)
                                        <span class="px-1 py-0.5 {{ $qb->discrimination_index >= 0.3 ? 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300' : 'bg-rose-50 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300' }} rounded font-semibold" title="D-Index">
                                            D:{{ number_format($qb->discrimination_index, 2) }}
                                        </span>
                                    @endif
                                    <span>{{ $qb->usage_count }}x</span>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Actions -->
                        <div class="pt-2 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between text-[10px] text-gray-500">
                            <span>{{ $qb->weight }} Poin</span>
                            <div class="flex items-center gap-1.5">
                                <button @click="openEditModal({{ json_encode($qb) }})" class="px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/50 dark:hover:bg-indigo-900/60 text-indigo-600 dark:text-indigo-300 font-bold rounded-lg text-[10px] transition flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Edit
                                </button>

                                <div class="relative" x-data="{ openMenu: false }">
                                    <button @click="openMenu = !openMenu" @click.outside="openMenu = false" type="button" class="p-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-600 dark:text-gray-300 rounded-lg transition flex items-center justify-center cursor-pointer" title="Opsi Lainnya">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg>
                                    </button>

                                    <div x-show="openMenu" x-transition x-cloak class="absolute right-0 bottom-full mb-2 w-44 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 py-1 z-30 space-y-0.5">
                                        <button @click="openItemAnalysisModal({{ $qb->id }}); openMenu = false" class="w-full px-3 py-1.5 text-left text-[11px] font-medium text-purple-700 dark:text-purple-300 hover:bg-purple-50 dark:hover:bg-purple-950/40 flex items-center gap-2 transition">
                                            <span>📊</span> Analisis Butir Soal
                                        </button>
                                        <button @click="openReviewModal({{ json_encode($qb) }}); openMenu = false" class="w-full px-3 py-1.5 text-left text-[11px] font-medium text-amber-700 dark:text-amber-300 hover:bg-amber-50 dark:hover:bg-amber-950/40 flex items-center gap-2 transition">
                                            <span>👁</span> Review Soal
                                        </button>
                                        <form method="POST" action="{{ route('dosen.question-banks.duplicate', $qb->id) }}">
                                            @csrf
                                            <button type="submit" @click="openMenu = false" class="w-full px-3 py-1.5 text-left text-[11px] font-medium text-indigo-600 dark:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-950/40 flex items-center gap-2 transition">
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
                                                    class="w-full px-3 py-1.5 text-left text-[11px] font-medium text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 flex items-center gap-2 transition cursor-pointer">
                                                <span>🗑</span> Hapus Soal
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $questionBanks->links() }}
            </div>
        @endif
    @endif

    <!-- MODAL 1: CREATE / EDIT QUESTION -->
    <template x-teleport="body">
        <div x-show="showCreateModal || showEditModal" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 md:p-6 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-2xl max-h-[85vh] sm:max-h-[90vh] flex flex-col overflow-hidden my-auto" @click.outside="showCreateModal = false; showEditModal = false">
            
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white" x-text="editId ? 'Edit Soal Bank Soal' : 'Tambah Soal Baru ke Bank Soal'"></h3>
                <button type="button" @click="showCreateModal = false; showEditModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" :action="editId ? '{{ url('dosen/question-banks') }}/' + editId : '{{ route('dosen.question-banks.store') }}'" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <template x-if="editId">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="p-6 overflow-y-auto space-y-4 flex-1 custom-scrollbar min-h-0">
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Mata Kuliah *</label>
                            <select name="course_id" x-model="courseId" required class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                @foreach($courses as $c)
                                    <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Modul / Pertemuan</label>
                            <select name="course_meeting_id" class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                <option value="">-- Semua / Umum --</option>
                                @foreach($courses as $c)
                                    @foreach($c->meetings as $m)
                                        <option value="{{ $m->id }}">{{ $c->code }} - Modul {{ $m->meeting_number }} ({{ $m->title }})</option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Koleksi (Collection)</label>
                            <select name="collection_id" x-model="collectionId" class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                <option value="">-- Tanpa Koleksi --</option>
                                @foreach($collections as $col)
                                    <option value="{{ $col->id }}">{{ $col->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Topik / Kategori *</label>
                            <input type="text" name="category" x-model="category" required placeholder="Contoh: Modul 1 - Transmisi" class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Status Soal *</label>
                            <select name="status" x-model="status" required class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                <option value="approved">✅ Disetujui (Approved)</option>
                                <option value="needs_review">⏳ Perlu Review</option>
                                <option value="draft">📝 Draf (Draft)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tingkat Kesulitan *</label>
                            <select name="difficulty" x-model="difficulty" required class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                <option value="mudah">🟢 Mudah</option>
                                <option value="sedang">🟡 Sedang</option>
                                <option value="sulit">🔴 Sulit</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Bobot Poin *</label>
                            <input type="number" name="weight" x-model="weight" min="1" required class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Pertanyaan / Soal *</label>
                        <textarea name="question" x-model="question" rows="3" required placeholder="Tuliskan pertanyaan soal di sini..." class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>

                    <div x-show="type === 'single_choice'" class="space-y-2 p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-700">
                        <label class="block text-xs font-bold text-gray-800 dark:text-gray-200 mb-2">Pilihan Jawaban & Kunci Jawaban (Single Choice)</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <span class="text-xs text-gray-500 font-semibold">Opsi A</span>
                                <input type="text" name="option_a" x-model="optionA" placeholder="Jawaban A" class="w-full mt-1 px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-xs">
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 font-semibold">Opsi B</span>
                                <input type="text" name="option_b" x-model="optionB" placeholder="Jawaban B" class="w-full mt-1 px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-xs">
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 font-semibold">Opsi C</span>
                                <input type="text" name="option_c" x-model="optionC" placeholder="Jawaban C" class="w-full mt-1 px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-xs">
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 font-semibold">Opsi D</span>
                                <input type="text" name="option_d" x-model="optionD" placeholder="Jawaban D" class="w-full mt-1 px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-xs">
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Kunci Jawaban Benar</label>
                            <select name="correct_answer" x-model="correctAnswer" class="w-full px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-xs">
                                <option value="a">A</option>
                                <option value="b">B</option>
                                <option value="c">C</option>
                                <option value="d">D</option>
                            </select>
                        </div>
                    </div>

                    <div x-show="type === 'true_false'" class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-700">
                        <label class="block text-xs font-bold text-gray-800 dark:text-gray-200 mb-2">Kunci Jawaban Benar / Salah</label>
                        <select name="correct_answer" x-model="correctAnswer" class="w-full px-3 py-2 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm">
                            <option value="true">Benar (True)</option>
                            <option value="false">Salah (False)</option>
                        </select>
                    </div>

                    <div x-show="type === 'short_answer'" class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-700">
                        <label class="block text-xs font-bold text-gray-800 dark:text-gray-200 mb-1">Kata Kunci Jawaban Benar (Pisahkan dengan koma)</label>
                        <input type="text" name="short_answer_keywords" x-model="shortKeywords" placeholder="Contoh: baja, steel, carbon steel" class="w-full px-3 py-2 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm">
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
</template>

    <!-- MODAL: CREATE / EDIT COLLECTION -->
    <template x-teleport="body">
        <div x-show="showCreateCollectionModal || showEditCollectionModal" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-md flex flex-col overflow-hidden my-auto" @click.outside="showCreateCollectionModal = false; showEditCollectionModal = false">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <h3 class="text-base font-bold text-gray-900 dark:text-white" x-text="collectionEditId ? 'Edit Koleksi Bank Soal' : 'Buat Koleksi Bank Soal Baru'"></h3>
                <button type="button" @click="showCreateCollectionModal = false; showEditCollectionModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" :action="collectionEditId ? '{{ url('dosen/question-bank-collections') }}/' + collectionEditId : '{{ route('dosen.question-bank-collections.store') }}'" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <template x-if="collectionEditId">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="p-6 space-y-4">
                    <template x-if="!collectionEditId">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Mata Kuliah *</label>
                            <select name="course_id" x-model="collectionCourseId" required class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                @foreach($courses as $c)
                                    <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Nama Koleksi *</label>
                        <input type="text" name="name" x-model="collectionName" required placeholder="Contoh: Bank Soal UTS 2026/2027" class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Deskripsi (Opsional)</label>
                        <textarea name="description" x-model="collectionDescription" rows="2" placeholder="Catatan singkat tentang koleksi ini..." class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Akses Visibility *</label>
                        <select name="visibility" x-model="collectionVisibility" required class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                            <option value="shared">👥 Shared (Dapat diakses tim dosen)</option>
                            <option value="private">🔒 Private (Hanya untuk saya)</option>
                        </select>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 rounded-b-2xl">
                    <template x-if="collectionEditId">
                        <button type="button" @click="if(confirm('Hapus koleksi ini? Soal di dalamnya akan dipindahkan ke Tanpa Koleksi.')) { document.getElementById('delete-collection-form').submit(); }" class="px-3 py-2 text-rose-600 hover:text-rose-700 text-xs font-semibold">
                            Hapus Koleksi
                        </button>
                    </template>
                    <div class="flex gap-2 ml-auto">
                        <button type="button" @click="showCreateCollectionModal = false; showEditCollectionModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold rounded-xl shadow-xs">
                    </div>
                </div>
            </form>

            <template x-if="collectionEditId">
                <form id="delete-collection-form" method="POST" :action="`{{ url('dosen/question-bank-collections') }}/` + collectionEditId" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </template>
        </div>
    </div>
</template>

    <!-- MODAL: RANDOM SAMPLING TO QUIZ -->
    <template x-teleport="body">
        <div x-show="showRandomSampleModal" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-md flex flex-col overflow-hidden my-auto" @click.outside="showRandomSampleModal = false">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">🎲 Random Sampling ke Kuis</h3>
                <button type="button" @click="showRandomSampleModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('dosen.question-banks.random-sample') }}" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <div class="p-6 space-y-4">
                    <p class="text-xs text-gray-600 dark:text-gray-400">
                        Tarik N soal acak dari Bank Soal (hanya soal berkategori ✅ Approved) untuk dimasukkan ke Kuis target.
                    </p>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Kuis Tujuan *</label>
                        <select name="quiz_id" required class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                            <option value="">-- Pilih Kuis Tujuan --</option>
                            @foreach($quizzes as $qz)
                                <option value="{{ $qz->id }}">
                                    {{ $qz->meeting->course->code ?? 'MK' }} - {{ $qz->title }} (Pertemuan {{ $qz->meeting->meeting_number ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Sumber Koleksi (Opsional)</label>
                        <select name="collection_id" class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                            <option value="">-- Semua Koleksi --</option>
                            @foreach($collections as $col)
                                <option value="{{ $col->id }}">{{ $col->name }} ({{ $col->questions_count }} soal)</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Jumlah Soal *</label>
                            <input type="number" name="count" value="10" min="1" required class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Kesulitan</label>
                            <select name="difficulty" class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                <option value="">Semua Level</option>
                                <option value="mudah">🟢 Mudah</option>
                                <option value="sedang">🟡 Sedang</option>
                                <option value="sulit">🔴 Sulit</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3 shrink-0 rounded-b-2xl">
                    <button type="button" @click="showRandomSampleModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-xl shadow-xs">
                        🎲 Generate & Masukkan ke Kuis
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: REVIEW QUESTION -->
    <template x-teleport="body">
        <div x-show="showReviewModal" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-md flex flex-col overflow-hidden my-auto" @click.outside="showReviewModal = false">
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

    <!-- MODAL 2: COPY SELECTED TO QUIZ -->
    <template x-teleport="body">
        <div x-show="showCopyToQuizModal" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-md max-h-[85vh] sm:max-h-[90vh] flex flex-col overflow-hidden my-auto" @click.outside="showCopyToQuizModal = false">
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

    <!-- MODAL 3: IMPORT FROM QUIZ -->
    <template x-teleport="body">
        <div x-show="showImportFromQuizModal" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-md max-h-[85vh] sm:max-h-[90vh] flex flex-col overflow-hidden my-auto" @click.outside="showImportFromQuizModal = false">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Impor Soal dari Kuis Terpisah</h3>
                <button type="button" @click="showImportFromQuizModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('dosen.question-banks.import-from-quiz') }}" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Pilih Kuis Sumber *</label>
                        <select name="quiz_id" required class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                            <option value="">-- Pilih Kuis Sumber --</option>
                            @foreach($quizzes as $qz)
                                <option value="{{ $qz->id }}">
                                    {{ $qz->meeting->course->code ?? 'MK' }} - {{ $qz->title }} ({{ $qz->questions_count ?? $qz->questions->count() }} soal)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Simpan ke Mata Kuliah *</label>
                        <select name="course_id" required class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Simpan ke Koleksi (Opsional)</label>
                        <select name="collection_id" class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                            <option value="">-- Tanpa Koleksi --</option>
                            @foreach($collections as $col)
                                <option value="{{ $col->id }}">{{ $col->name }} ({{ $col->course->code ?? '' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Nama Kategori / Topik Baru *</label>
                        <input type="text" name="category" required value="Hasil Impor Kuis" class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tingkat Kesulitan Default *</label>
                        <select name="difficulty" required class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                            <option value="mudah">🟢 Mudah</option>
                            <option value="sedang" selected>🟡 Sedang</option>
                            <option value="sulit">🔴 Sulit</option>
                        </select>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3 shrink-0 rounded-b-2xl">
                    <button type="button" @click="showImportFromQuizModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-xs">
                        Impor ke Bank Soal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: GENERATE PRE & POST-TEST TERPADU -->
    <template x-teleport="body">
        <div x-show="showGeneratePrePostModal" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-lg overflow-hidden my-auto" @click.outside="showGeneratePrePostModal = false">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center bg-white dark:bg-gray-800">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 rounded-lg text-xs font-bold">⚡</span>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Generate Pre-Test & Post-Test Terpadu</h3>
                </div>
                <button type="button" @click="showGeneratePrePostModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('dosen.question-banks.generate-pre-post') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="p-3.5 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 rounded-xl text-xs text-blue-800 dark:text-blue-300 leading-relaxed">
                    <span class="font-bold block mb-1">ℹ️ Ketentuan Pre-Test & Post-Test Riset:</span>
                    Sistem akan memilih butir soal Multiple Choice secara acak & proporsional dari setiap Modul/Pertemuan di Bank Soal. Pre-Test dan Post-Test yang dihasilkan akan memiliki <strong>100% soal yang persis sama (identik)</strong> untuk validitas pengujian Kelas Kontrol vs Kelas Eksperimen.
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Mata Kuliah Target *</label>
                    <select name="course_id" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" required>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Judul Evaluasi / Ujian *</label>
                    <input type="text" name="title" value="Evaluasi Pembelajaran AR 3D" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" placeholder="Misal: Evaluasi Pembelajaran Python" required>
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
                        <span>⚡ Generate Pre & Post-Test</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: ITEM ANALYSIS DETAIL -->
    <template x-teleport="body">
        <div x-show="showItemAnalysisModal" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-2xl max-h-[calc(100vh-100px)] flex flex-col overflow-hidden my-auto" @click.outside="showItemAnalysisModal = false">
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
</template>

</div>
@endsection
