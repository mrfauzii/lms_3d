@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{
    showCreateModal: false,
    showEditModal: false,
    showCopyToQuizModal: false,
    showImportFromQuizModal: false,

    // Form state for Create / Edit
    editId: null,
    courseId: '{{ $courses->first()->id ?? '' }}',
    category: 'Sistem Transmisi & Roda Gigi',
    difficulty: 'sedang',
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

    // Selection state for Bulk Copy to Quiz
    selectedQuestions: [],

    openCreateModal() {
        this.editId = null;
        this.category = 'Sistem Transmisi & Roda Gigi';
        this.difficulty = 'sedang';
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
        this.category = item.category || 'Umum';
        this.difficulty = item.difficulty || 'sedang';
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
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-full text-xs font-semibold uppercase tracking-wide">Modul Pengujian</span>
                <span class="px-2.5 py-0.5 bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 rounded-full text-xs font-medium">Teknik Mesin</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2 flex items-center gap-2">
                <svg class="w-7 h-7 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Bank Soal (Question Bank)
            </h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kelola repositori butir soal terpusat per mata kuliah, taksonomi, dan salin ke kuis ujian dengan cepat.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button @click="showImportFromQuizModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 font-medium rounded-xl text-sm transition">
                <svg class="w-4 h-4 text-gray-500 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                Impor dari Kuis
            </button>
            <button @click="openCreateModal()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-xl text-sm transition shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Soal Baru
            </button>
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
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Total Soal</div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['total'] }}</div>
            <div class="text-[11px] text-indigo-600 dark:text-indigo-400 mt-1 font-semibold">Tersimpan</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Pilihan Ganda</div>
            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400 mt-1">{{ $stats['single_choice'] }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Single Choice</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Pilihan Majemuk</div>
            <div class="text-2xl font-bold text-purple-600 dark:text-purple-400 mt-1">{{ $stats['multiple_choice'] }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Multiple Select</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Benar / Salah</div>
            <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ $stats['true_false'] }}</div>
            <div class="text-[11px] text-gray-400 mt-1">True or False</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Isian Singkat</div>
            <div class="text-2xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $stats['short_answer'] }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Short Answer</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Uraian / Esai</div>
            <div class="text-2xl font-bold text-rose-600 dark:text-rose-400 mt-1">{{ $stats['essay'] }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Manual Grading</div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <form method="GET" action="{{ route('dosen.question-banks.index') }}" class="bg-white dark:bg-gray-800 p-4 sm:p-5 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs flex flex-col xl:flex-row gap-3 sm:gap-4 items-stretch xl:items-center justify-between overflow-hidden">
        <div class="relative flex-1 min-w-[240px]">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari teks soal (ex: Roda Gigi, Siklus Otto)..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 shrink-0">
            <!-- Filter Course -->
            <select name="course_id" onchange="this.form.submit()" class="flex-1 sm:flex-none max-w-full min-w-[150px] px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white cursor-pointer">
                <option value="">Semua Mata Kuliah</option>
                @foreach($courses as $c)
                    <option value="{{ $c->id }}" {{ $selectedCourseId == $c->id ? 'selected' : '' }}>
                        {{ $c->code }} - {{ $c->name }}
                    </option>
                @endforeach
            </select>

            <!-- Filter Category -->
            <select name="category" onchange="this.form.submit()" class="flex-1 sm:flex-none max-w-full min-w-[140px] px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white cursor-pointer">
                <option value="">Semua Topik/Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ $selectedCategory == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>

            <!-- Filter Type -->
            <select name="type" onchange="this.form.submit()" class="flex-1 sm:flex-none max-w-full min-w-[130px] px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white cursor-pointer">
                <option value="">Semua Tipe Soal</option>
                <option value="single_choice" {{ $selectedType == 'single_choice' ? 'selected' : '' }}>Pilihan Ganda</option>
                <option value="multiple_choice" {{ $selectedType == 'multiple_choice' ? 'selected' : '' }}>Pilihan Majemuk</option>
                <option value="true_false" {{ $selectedType == 'true_false' ? 'selected' : '' }}>Benar / Salah</option>
                <option value="short_answer" {{ $selectedType == 'short_answer' ? 'selected' : '' }}>Isian Singkat</option>
                <option value="essay" {{ $selectedType == 'essay' ? 'selected' : '' }}>Uraian (Esai)</option>
            </select>

            <!-- Filter Difficulty -->
            <select name="difficulty" onchange="this.form.submit()" class="flex-1 sm:flex-none max-w-full min-w-[120px] px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white cursor-pointer">
                <option value="">Semua Kesulitan</option>
                <option value="mudah" {{ $selectedDifficulty == 'mudah' ? 'selected' : '' }}>🟢 Mudah</option>
                <option value="sedang" {{ $selectedDifficulty == 'sedang' ? 'selected' : '' }}>🟡 Sedang</option>
                <option value="sulit" {{ $selectedDifficulty == 'sulit' ? 'selected' : '' }}>🔴 Sulit</option>
            </select>

            @if($selectedCourseId || $selectedCategory || $selectedType || $selectedDifficulty || $search)
                <a href="{{ route('dosen.question-banks.index') }}" class="px-3 py-2.5 text-xs text-rose-600 hover:text-rose-700 font-semibold underline shrink-0">Reset</a>
            @endif
        </div>
    </form>

    <!-- Bulk Action Toolbar -->
    <div class="bg-indigo-50 dark:bg-indigo-950/40 p-4 rounded-2xl border border-indigo-200 dark:border-indigo-800 flex items-center justify-between" x-show="selectedQuestions.length > 0" x-transition>
        <div class="flex items-center gap-3 text-indigo-900 dark:text-indigo-200 font-medium text-sm">
            <span class="w-7 h-7 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold" x-text="selectedQuestions.length"></span>
            <span>Soal Terpilih untuk Disalin ke Kuis</span>
        </div>
        <button @click="showCopyToQuizModal = true" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition flex items-center gap-2 shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            Salin Ke Kuis Ujian...
        </button>
    </div>

    <!-- Question Cards List -->
    @if($questionBanks->isEmpty())
        <div class="bg-white dark:bg-gray-800 p-12 text-center rounded-2xl border border-gray-200 dark:border-gray-700/60">
            <div class="w-16 h-16 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl flex items-center justify-center mx-auto text-indigo-600 dark:text-indigo-400 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-base font-bold text-gray-900 dark:text-white">Tidak Ada Butir Soal Ditemukan</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 max-w-sm mx-auto">Belum ada soal terdaftar untuk kriteria filter ini. Silakan buat soal baru atau reset filter.</p>
            <button @click="openCreateModal()" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-semibold hover:bg-indigo-700 transition">
                + Tambah Soal Pertama
            </button>
        </div>
    @else
        <div class="flex items-center justify-between px-1">
            <label class="inline-flex items-center gap-2 text-xs font-medium text-gray-600 dark:text-gray-400 cursor-pointer select-none">
                <input type="checkbox" @change="toggleSelectAll($event)" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                Pilih Semua Soal di Halaman Ini
            </label>
            <div class="text-xs text-gray-500 dark:text-gray-400">
                Menampilkan {{ $questionBanks->firstItem() }} - {{ $questionBanks->lastItem() }} dari {{ $questionBanks->total() }} soal
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($questionBanks as $qb)
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700/60 p-5 shadow-xs hover:border-indigo-300 dark:hover:border-indigo-600 transition flex flex-col justify-between relative group">
                    <div>
                        <!-- Header badges & checkbox -->
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" value="{{ $qb->id }}" x-model="selectedQuestions" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4 mt-0.5">
                                <span class="px-2.5 py-1 bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-300 rounded-lg text-[11px] font-bold">
                                    {{ $qb->course->code ?? 'TMS' }}
                                </span>
                                <span class="px-2.5 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-[11px] font-medium">
                                    {{ $qb->category }}
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <!-- Difficulty Badge -->
                                @if($qb->difficulty === 'mudah')
                                    <span class="px-2.5 py-0.5 bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 rounded-full text-[10px] font-bold">🟢 Mudah</span>
                                @elseif($qb->difficulty === 'sulit')
                                    <span class="px-2.5 py-0.5 bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-300 rounded-full text-[10px] font-bold">🔴 Sulit</span>
                                @else
                                    <span class="px-2.5 py-0.5 bg-amber-100 dark:bg-amber-950 text-amber-700 dark:text-amber-300 rounded-full text-[10px] font-bold">🟡 Sedang</span>
                                @endif

                                <!-- Type Badge -->
                                <span class="px-2 py-0.5 bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-300 rounded-full text-[10px] font-semibold">
                                    {{ strtoupper(str_replace('_', ' ', $qb->type)) }}
                                </span>
                            </div>
                        </div>

                        <!-- Question Text -->
                        <div class="text-sm font-semibold text-gray-900 dark:text-white mb-3 line-clamp-3 leading-relaxed">
                            {{ $qb->question }}
                        </div>

                        <!-- Options Display (if choice) -->
                        @if(in_array($qb->type, ['single_choice', 'multiple_choice', 'true_false']) && !empty($qb->formatted_options))
                            <div class="space-y-1.5 mb-4 bg-gray-50 dark:bg-gray-900/50 p-3 rounded-xl border border-gray-100 dark:border-gray-800">
                                @foreach($qb->formatted_options as $opt)
                                    @php
                                        $isCorrect = in_array((string)$opt['id'], array_map('strval', $qb->formatted_correct_answers));
                                    @endphp
                                    <div class="flex items-start gap-2 text-xs {{ $isCorrect ? 'text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-600 dark:text-gray-400' }}">
                                        <span class="w-4 h-4 rounded-full border {{ $isCorrect ? 'bg-emerald-500 border-emerald-500 text-white' : 'border-gray-300 dark:border-gray-600 text-gray-400' }} flex items-center justify-center text-[10px] shrink-0 font-bold uppercase">
                                            {{ $opt['id'] }}
                                        </span>
                                        <span class="flex-1">{{ $opt['text'] }}</span>
                                        @if($isCorrect)
                                            <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @elseif($qb->type === 'short_answer')
                            <div class="p-3 bg-amber-50 dark:bg-amber-950/30 rounded-xl border border-amber-200 dark:border-amber-900/50 text-xs text-amber-800 dark:text-amber-300 mb-4">
                                <span class="font-bold">Kata Kunci Kunci Jawaban:</span> {{ implode(', ', $qb->formatted_correct_answers) }}
                            </div>
                        @elseif($qb->type === 'essay')
                            <div class="p-3 bg-rose-50 dark:bg-rose-950/30 rounded-xl border border-rose-200 dark:border-rose-900/50 text-xs text-rose-800 dark:text-rose-300 mb-4">
                                <span class="font-bold">Uraian / Esai:</span> Jawaban membutuhkan penilaian manual oleh Dosen saat kuis diselesaikan.
                            </div>
                        @endif

                        <!-- Explanation -->
                        @if($qb->explanation)
                            <div class="text-[11px] text-gray-500 dark:text-gray-400 italic mb-3 bg-gray-50 dark:bg-gray-700/30 p-2.5 rounded-lg border-l-2 border-indigo-500">
                                <span class="font-semibold not-italic">Pembahasan:</span> {{ $qb->explanation }}
                            </div>
                        @endif
                    </div>

                    <!-- Footer Actions -->
                    <div class="pt-3 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between text-xs text-gray-500">
                        <span>Bobot Default: <strong class="text-gray-800 dark:text-gray-200">{{ $qb->weight }} Poin</strong></span>
                        <div class="flex items-center gap-2">
                            <button @click="openEditModal({{ json_encode($qb) }})" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg transition">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('dosen.question-banks.destroy', $qb->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus soal ini dari Bank Soal?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 font-medium rounded-lg transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $questionBanks->links() }}
        </div>
    @endif

    <!-- MODAL 1: CREATE / EDIT QUESTION -->
    <div x-show="showCreateModal || showEditModal" class="fixed top-[65px] xl:top-[73px] inset-x-0 bottom-0 z-40 flex items-center justify-center p-3 sm:p-4 md:p-6 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-2xl max-h-[calc(100vh-100px)] sm:max-h-[calc(100vh-110px)] flex flex-col overflow-hidden my-auto" @click.outside="showCreateModal = false; showEditModal = false">
            
            <!-- Modal Header (Pinned Top) -->
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white" x-text="editId ? 'Edit Soal Bank Soal' : 'Tambah Soal Baru ke Bank Soal'"></h3>
                <button type="button" @click="showCreateModal = false; showEditModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Form & Scrollable Body + Pinned Footer -->
            <form method="POST" :action="editId ? '{{ url('dosen/question-banks') }}/' + editId : '{{ route('dosen.question-banks.store') }}'" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <template x-if="editId">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <!-- Scrollable Body Content -->
                <div class="p-6 overflow-y-auto space-y-4 flex-1 custom-scrollbar min-h-0">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Course -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Mata Kuliah *</label>
                            <select name="course_id" x-model="courseId" required class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                @foreach($courses as $c)
                                    <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Category / Topic -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Topik / Kategori *</label>
                            <input type="text" name="category" x-model="category" required placeholder="Contoh: Sistem Transmisi Roda Gigi" class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- Difficulty -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tingkat Kesulitan *</label>
                            <select name="difficulty" x-model="difficulty" required class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                <option value="mudah">🟢 Mudah</option>
                                <option value="sedang">🟡 Sedang</option>
                                <option value="sulit">🔴 Sulit</option>
                            </select>
                        </div>

                        <!-- Question Type -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tipe Soal *</label>
                            <select name="type" x-model="type" required class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                <option value="single_choice">Pilihan Ganda (Single Choice)</option>
                                <option value="multiple_choice">Pilihan Majemuk (Multiple Select)</option>
                                <option value="true_false">Benar / Salah (True or False)</option>
                                <option value="short_answer">Isian Singkat (Short Answer)</option>
                                <option value="essay">Uraian / Esai (Essay)</option>
                            </select>
                        </div>

                        <!-- Default Weight -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Bobot Poin Default *</label>
                            <input type="number" name="weight" x-model="weight" min="1" required class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                        </div>
                    </div>

                    <!-- Question Text -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Pertanyaan / Soal *</label>
                        <textarea name="question" x-model="question" rows="3" required placeholder="Tuliskan pertanyaan soal di sini..." class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>

                    <!-- Single Choice Options -->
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

                    <!-- True / False Options -->
                    <div x-show="type === 'true_false'" class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-700">
                        <label class="block text-xs font-bold text-gray-800 dark:text-gray-200 mb-2">Kunci Jawaban Benar / Salah</label>
                        <select name="correct_answer" x-model="correctAnswer" class="w-full px-3 py-2 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm">
                            <option value="true">Benar (True)</option>
                            <option value="false">Salah (False)</option>
                        </select>
                    </div>

                    <!-- Short Answer Options -->
                    <div x-show="type === 'short_answer'" class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-700">
                        <label class="block text-xs font-bold text-gray-800 dark:text-gray-200 mb-1">Kata Kunci Jawaban Benar (Pisahkan dengan koma)</label>
                        <input type="text" name="short_answer_keywords" x-model="shortKeywords" placeholder="Contoh: baja, steel, carbon steel" class="w-full px-3 py-2 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm">
                        <p class="text-[11px] text-gray-500 mt-1">Sistem akan mencocokkan kata kunci jawaban mahasiswa secara case-insensitive.</p>
                    </div>

                    <!-- Explanation -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Pembahasan / Solusi (Opsional)</label>
                        <textarea name="explanation" x-model="explanation" rows="2" placeholder="Penjelasan singkat mengenai jawaban..." class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white"></textarea>
                    </div>
                </div>

                <!-- Modal Footer (Pinned Bottom) -->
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
    <div x-show="showCopyToQuizModal" class="fixed top-[65px] xl:top-[73px] inset-x-0 bottom-0 z-40 flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-md max-h-[calc(100vh-100px)] sm:max-h-[calc(100vh-110px)] flex flex-col overflow-hidden my-auto" @click.outside="showCopyToQuizModal = false">
            
            <!-- Modal Header (Pinned Top) -->
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Salin Soal ke Kuis Ujian</h3>
                <button type="button" @click="showCopyToQuizModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Form & Scrollable Body + Pinned Footer -->
            <form method="POST" action="{{ route('dosen.question-banks.copy-to-quiz') }}" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <template x-for="id in selectedQuestions" :key="id">
                    <input type="hidden" name="question_bank_ids[]" :value="id">
                </template>

                <div class="p-6 overflow-y-auto space-y-4 flex-1 custom-scrollbar min-h-0">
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

                <!-- Modal Footer (Pinned Bottom) -->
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
    <div x-show="showImportFromQuizModal" class="fixed top-[65px] xl:top-[73px] inset-x-0 bottom-0 z-40 flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-md max-h-[calc(100vh-100px)] sm:max-h-[calc(100vh-110px)] flex flex-col overflow-hidden my-auto" @click.outside="showImportFromQuizModal = false">
            
            <!-- Modal Header (Pinned Top) -->
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Impor Soal dari Kuis Terpisah</h3>
                <button type="button" @click="showImportFromQuizModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Form & Scrollable Body + Pinned Footer -->
            <form method="POST" action="{{ route('dosen.question-banks.import-from-quiz') }}" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <div class="p-6 overflow-y-auto space-y-4 flex-1 custom-scrollbar min-h-0">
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

                <!-- Modal Footer (Pinned Bottom) -->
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

</div>
@endsection
