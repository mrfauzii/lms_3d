@extends('layouts.app')

@section('content')
@php
    $displayQuestions = isset($questions) ? $questions : $quiz->questions;
    $savedUserAnswers = $attempt->user_answers ?? [];
    $effectiveLayout = (!empty($quiz->layout)) ? $quiz->layout : 'all_in_one';
@endphp

<div class="space-y-6 max-w-4xl mx-auto"
     x-data="{
         tabSwitchCount: {{ $attempt->tab_switch_count ?? 0 }},
         showWarning: false,
         autosaveStatus: 'saved',
         isSubmitting: false,
         saveTimeout: null,
         currentIndex: 0,
         totalQuestions: {{ $displayQuestions->count() }},
         layout: '{{ $effectiveLayout }}',
         answeredMap: {},
         savedAnswers: {{ \Illuminate\Support\Js::from($savedUserAnswers) }},
         timeLeft: {{ $remainingSeconds ?? ($quiz->duration_minutes * 60) }},
         timerText: '',

         init() {
             if (this.savedAnswers && typeof this.savedAnswers === 'object') {
                 Object.keys(this.savedAnswers).forEach(qId => {
                     const val = this.savedAnswers[qId];
                     if (val !== null && val !== '' && (Array.isArray(val) ? val.length > 0 : true)) {
                         this.answeredMap[qId] = true;
                     }
                 });
             }

             let timer = setInterval(() => {
                 if (this.timeLeft <= 0) {
                     clearInterval(timer);
                     this.isSubmitting = true;
                     window.dispatchEvent(new CustomEvent('notify', {
                         detail: { type: 'warning', title: 'Waktu Habis!', message: 'Waktu pengerjaan kuis telah habis! Jawaban Anda di-submit secara otomatis.' }
                     }));
                     const form = document.getElementById('quizForm');
                     if (form) form.submit();
                 } else {
                     this.timeLeft--;
                     let mins = Math.floor(this.timeLeft / 60);
                     let secs = this.timeLeft % 60;
                     this.timerText = (mins < 10 ? '0' : '') + mins + ':' + (secs < 10 ? '0' : '') + secs;
                 }
             }, 1000);

             document.addEventListener('visibilitychange', () => {
                 if (document.hidden && !this.isSubmitting) {
                     this.tabSwitchCount++;
                     this.showWarning = true;
                     this.triggerAutoSave();
                 }
             });

             window.addEventListener('beforeunload', (e) => {
                 if (!this.isSubmitting) {
                     const msg = 'Apakah Anda yakin ingin meninggalkan halaman? Waktu pengerjaan ujian akan terus berjalan.';
                     e.preventDefault();
                     e.returnValue = msg;
                     return msg;
                 }
             });

             document.addEventListener('click', (e) => {
                 if (this.isSubmitting) return;
                 const link = e.target.closest('a');
                 if (!link) return;
                 const href = link.getAttribute('href');
                 if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank') return;
                 e.preventDefault();
                 e.stopPropagation();
                 window.dispatchEvent(new CustomEvent('open-confirm-modal', {
                     detail: {
                         title: 'Tinggalkan Halaman Ujian?',
                         message: 'Apakah Anda yakin ingin meninggalkan halaman? Waktu pengerjaan ujian akan terus berjalan.',
                         confirmText: 'Ya, Tinggalkan Ujian',
                         cancelText: 'Lanjutkan Ujian',
                         type: 'warning',
                         onConfirm: () => {
                             this.isSubmitting = true;
                             window.location.href = href;
                         }
                     }
                 }));
             }, true);
         },

         markAnswered(qId) {
             this.answeredMap[qId] = true;
             this.triggerAutoSave();
         },

         isAnswered(qId) {
             return !!this.answeredMap[qId];
         },

         get answeredCount() {
             return Object.keys(this.answeredMap).length;
         },

         get progressPercent() {
             return this.totalQuestions > 0 ? Math.round((this.answeredCount / this.totalQuestions) * 100) : 0;
         },

         triggerAutoSave() {
             if (this.isSubmitting) return;
             this.autosaveStatus = 'saving';
             if (this.saveTimeout) clearTimeout(this.saveTimeout);
             this.saveTimeout = setTimeout(() => {
                 const form = document.getElementById('quizForm');
                 if (!form) return;
                 const formData = new FormData(form);
                 fetch('{{ route('student.quizzes.auto-save', $quiz) }}', {
                     method: 'POST',
                     headers: {
                         'X-CSRF-TOKEN': '{{ csrf_token() }}',
                         'Accept': 'application/json'
                     },
                     body: formData
                 })
                 .then(res => res.json())
                 .then(data => {
                     if (data.status === 'expired') {
                         this.isSubmitting = true;
                         window.location.href = data.redirect_url;
                     } else if (data.status === 'saved') {
                         this.autosaveStatus = 'saved';
                     } else {
                         this.autosaveStatus = 'error';
                     }
                 })
                 .catch(() => {
                     this.autosaveStatus = 'error';
                 });
             }, 300);
         }
     }">
    <x-common.breadcrumb :items="[
        ['label' => 'Course Saya', 'url' => route('student.courses.index')],
        ['label' => $course->name, 'url' => route('student.courses.show', $course)],
        ['label' => 'Pertemuan ' . ($meeting->meeting_number ?? '1'), 'url' => $meeting ? route('student.meetings.show', $meeting) : '#'],
        ['label' => $quiz->title]
    ]" />

    <!-- Warning Anti-Cheating Toast -->
    <div x-show="showWarning" x-cloak class="p-4 bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 rounded-2xl flex items-center justify-between shadow-md">
        <div class="flex items-center gap-3 text-rose-700 dark:text-rose-300 text-xs font-semibold">
            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>Peringatan: Kamu terdeteksi berpindah tab! (Total Peringatan: <strong x-text="tabSwitchCount"></strong>x). Aktivitas dicatat sistem.</span>
        </div>
        <button type="button" @click="showWarning = false" class="text-rose-400 hover:text-rose-600 font-bold text-base">&times;</button>
    </div>

    <!-- Header Card with Live Countdown Timer & Realtime Autosave Status -->
    <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 text-xs font-bold uppercase tracking-wider {{ $quiz->type === 'pre_test' ? 'bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300' : ($quiz->type === 'post_test' ? 'bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300' : 'bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300') }} rounded-lg">
                    {{ $quiz->type_label }}
                </span>
                <span class="text-xs text-gray-500 dark:text-gray-400">• {{ $course->name }}</span>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <!-- REALTIME AUTOSAVE BADGE -->
                @if(!$alreadyAttempted)
                    <div class="px-3 py-1.5 rounded-xl text-xs font-bold flex items-center gap-1.5 transition border"
                         :class="{
                             'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800': autosaveStatus === 'saved',
                             'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800': autosaveStatus === 'saving',
                             'bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800': autosaveStatus === 'error'
                         }">
                        <template x-if="autosaveStatus === 'saved'">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Jawaban tersimpan</span>
                            </span>
                        </template>
                        <template x-if="autosaveStatus === 'saving'">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 animate-spin text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                <span>Menyimpan...</span>
                            </span>
                        </template>
                        <template x-if="autosaveStatus === 'error'">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>Gagal menyimpan</span>
                            </span>
                        </template>
                    </div>

                    <!-- LIVE TIMER BADGE -->
                    <div class="flex items-center gap-2 px-4 py-2 bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-700 dark:text-rose-300 shadow-xs">
                        <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-xs font-bold uppercase tracking-wider">Sisa Waktu:</span>
                        <span class="text-base font-black font-mono" x-text="timerText">--:--</span>
                    </div>
                @endif
            </div>
        </div>

        <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $quiz->title }}</h1>
        @if($quiz->description)
            <p class="text-xs text-gray-600 dark:text-gray-400">{{ $quiz->description }}</p>
        @endif
    </div>

    @if($alreadyAttempted)
        <!-- ALREADY ATTEMPTED CARD -->
        <div class="p-8 bg-white dark:bg-gray-800 border border-emerald-200 dark:border-emerald-800 rounded-2xl text-center space-y-4 shadow-xs">
            <div class="w-16 h-16 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                ✓ {{ $quiz->type_label }} Selesai
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 max-w-md mx-auto">
                Kamu telah menyelesaikan evaluasi kuis ini.
            </p>

            <div class="pt-2 flex justify-center gap-3">
                <a href="{{ route('student.quizzes.review', $quiz) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs rounded-xl transition shadow-xs">
                    💡 Lihat Hasil
                </a>
                @if($meeting)
                    <a href="{{ route('student.meetings.show', $meeting) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 text-gray-700 dark:text-gray-200 font-semibold text-xs rounded-xl transition">
                        Masuk ke Pertemuan →
                    </a>
                @endif
            </div>
        </div>
    @else
        <!-- QUIZ TAKER FORM -->
        <form id="quizForm" method="POST" action="{{ route('student.quizzes.submit', $quiz) }}" class="space-y-6">
            @csrf
            <input type="hidden" name="tab_switch_count" :value="tabSwitchCount">

            <!-- Question Navigation Grid with Answered/Unanswered Indicator -->
            <div class="p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 block">Navigasi Nomor Soal:</span>
                    <div class="flex items-center gap-3">
                        <!-- Answered Progress Counter -->
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold" :class="answeredCount === totalQuestions ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-500 dark:text-gray-400'">
                                <span x-text="answeredCount"></span>/<span x-text="totalQuestions"></span> Terjawab
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-1.5 overflow-hidden">
                    <div class="h-1.5 rounded-full transition-all duration-500 ease-out"
                         :class="answeredCount === totalQuestions ? 'bg-emerald-500' : 'bg-indigo-500'"
                         :style="'width: ' + progressPercent + '%'"></div>
                </div>

                <!-- Navigation Buttons -->
                <div class="flex flex-wrap gap-2">
                    @foreach($displayQuestions as $index => $q)
                        <button type="button"
                                @click="currentIndex = {{ $index }}"
                                :class="{
                                    'bg-emerald-500 text-white hover:bg-emerald-600 shadow-xs': isAnswered('{{ $q->id }}'),
                                    'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-600': !isAnswered('{{ $q->id }}'),
                                    'ring-2 ring-indigo-400 dark:ring-indigo-500': currentIndex === {{ $index }}
                                }"
                                class="w-9 h-9 rounded-lg font-bold text-xs flex items-center justify-center transition-all duration-200 cursor-pointer">
                            {{ $index + 1 }}
                        </button>
                    @endforeach
                </div>

                <!-- Legend -->
                <div class="flex flex-wrap items-center gap-4 pt-1 border-t border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded bg-emerald-500 inline-block"></span>
                        <span class="text-[10px] text-gray-500 dark:text-gray-400 font-medium">Sudah Dijawab</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded bg-gray-200 dark:bg-gray-700 inline-block"></span>
                        <span class="text-[10px] text-gray-500 dark:text-gray-400 font-medium">Belum Dijawab</span>
                    </div>
                </div>
            </div>

            <!-- Questions Render List -->
            <div class="space-y-6">
                @foreach($displayQuestions as $index => $q)
                    @php
                        $options = $q->formatted_options;
                        if ($quiz->shuffle_options && is_array($options)) {
                            shuffle($options);
                        }
                        $type = $q->type ?? 'single_choice';
                        $savedAns = $savedUserAnswers[$q->id] ?? null;
                    @endphp

                    <div x-show="layout === 'all_in_one' || currentIndex === {{ $index }}"
                         x-transition
                         class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-4"
                         :class="isAnswered('{{ $q->id }}') ? 'border-l-4 !border-l-emerald-500' : ''">
                        <div class="flex items-start gap-3">
                            <span class="w-7 h-7 rounded-lg font-extrabold text-xs flex items-center justify-center shrink-0 transition-colors duration-300"
                                  :class="isAnswered('{{ $q->id }}') ? 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-300' : 'bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-300'">
                                {{ $index + 1 }}
                            </span>
                            <div class="space-y-1 pt-0.5 flex-1">
                                @if(($type ?? '') !== 'single_choice')
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 uppercase">
                                        {{ str_replace('_', ' ', $type) }}
                                    </span>
                                @endif
                                <h3 class="text-sm font-bold text-gray-900 dark:text-white">{{ $q->question }}</h3>
                            </div>
                            <!-- Answered Indicator Badge -->
                            <span x-show="isAnswered('{{ $q->id }}')" x-transition
                                  class="shrink-0 px-2 py-0.5 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 text-[10px] font-bold rounded-md">
                                ✓ Terjawab
                            </span>
                        </div>

                        <!-- Options per type -->
                        <div class="pl-10 space-y-2">
                            @if($type === 'single_choice')
                                @foreach($options as $opt)
                                    <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer transition"
                                           @click="markAnswered('{{ $q->id }}')">
                                        <input type="radio" name="answers[{{ $q->id }}]" value="{{ $opt['id'] }}"
                                               {{ (string)$savedAns === (string)$opt['id'] ? 'checked' : '' }}
                                               @change="markAnswered('{{ $q->id }}')"
                                               class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 dark:border-gray-600">
                                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase w-4">{{ $opt['id'] }}.</span>
                                        <span class="text-xs text-gray-800 dark:text-gray-200">{{ $opt['text'] }}</span>
                                    </label>
                                @endforeach

                            @elseif($type === 'multiple_choice')
                                @php
                                    $savedAnsArr = is_array($savedAns) ? $savedAns : [];
                                @endphp
                                <p class="text-[11px] text-gray-400 italic mb-2">*Pilih satu atau lebih jawaban yang benar</p>
                                @foreach($options as $opt)
                                    <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer transition"
                                           @click="markAnswered('{{ $q->id }}')">
                                        <input type="checkbox" name="answers[{{ $q->id }}][]" value="{{ $opt['id'] }}"
                                               {{ in_array($opt['id'], $savedAnsArr) ? 'checked' : '' }}
                                               @change="markAnswered('{{ $q->id }}')"
                                               class="w-4 h-4 text-indigo-600 rounded focus:ring-indigo-500 border-gray-300 dark:border-gray-600">
                                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase w-4">{{ $opt['id'] }}.</span>
                                        <span class="text-xs text-gray-800 dark:text-gray-200">{{ $opt['text'] }}</span>
                                    </label>
                                @endforeach

                            @elseif($type === 'true_false')
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 cursor-pointer transition"
                                           @click="markAnswered('{{ $q->id }}')">
                                        <input type="radio" name="answers[{{ $q->id }}]" value="true"
                                               {{ (string)$savedAns === 'true' ? 'checked' : '' }}
                                               @change="markAnswered('{{ $q->id }}')"
                                               class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 border-gray-300">
                                        <span class="text-xs font-bold text-emerald-700 dark:text-emerald-400">✓ BENAR (TRUE)</span>
                                    </label>
                                    <label class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-rose-50 dark:hover:bg-rose-950/30 cursor-pointer transition"
                                           @click="markAnswered('{{ $q->id }}')">
                                        <input type="radio" name="answers[{{ $q->id }}]" value="false"
                                               {{ (string)$savedAns === 'false' ? 'checked' : '' }}
                                               @change="markAnswered('{{ $q->id }}')"
                                               class="w-4 h-4 text-rose-600 focus:ring-rose-500 border-gray-300">
                                        <span class="text-xs font-bold text-rose-700 dark:text-rose-400">✕ SALAH (FALSE)</span>
                                    </label>
                                </div>

                            @elseif($type === 'short_answer')
                                <div class="pt-1">
                                    <input type="text" name="answers[{{ $q->id }}]" placeholder="Ketikkan jawaban singkat Anda..."
                                           value="{{ is_string($savedAns) ? $savedAns : '' }}"
                                           @input="if ($event.target.value.trim()) markAnswered('{{ $q->id }}')"
                                           class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                                </div>

                            @elseif($type === 'essay')
                                <div class="pt-1">
                                    <textarea name="answers[{{ $q->id }}]" rows="4" placeholder="Ketikkan uraian/penjelasan jawaban Anda secara lengkap..."
                                              @input="if ($event.target.value.trim()) markAnswered('{{ $q->id }}')"
                                              class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">{{ is_string($savedAns) ? $savedAns : '' }}</textarea>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Bottom Navigation & Submit Bar -->
            <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-4">
                <!-- Unanswered Warning -->
                <div x-show="answeredCount < totalQuestions" x-transition
                     class="p-3 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 rounded-xl flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span class="text-xs font-semibold text-amber-800 dark:text-amber-200">
                        Masih ada <strong x-text="totalQuestions - answeredCount"></strong> soal yang belum dijawab. Pastikan semua soal terisi sebelum mengirim jawaban.
                    </span>
                </div>

                <div class="flex justify-between items-center">
                    <template x-if="layout === 'one_per_page'">
                        <div class="flex gap-2">
                            <button type="button" @click="if (currentIndex > 0) currentIndex--" :disabled="currentIndex === 0" class="px-4 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-xs font-semibold rounded-xl hover:bg-gray-200 disabled:opacity-50">
                                ← Sebelumnya
                            </button>
                            <button type="button" @click="if (currentIndex < totalQuestions - 1) currentIndex++" :disabled="currentIndex === totalQuestions - 1" class="px-4 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-xs font-semibold rounded-xl hover:bg-gray-200 disabled:opacity-50">
                                Selanjutnya →
                            </button>
                        </div>
                    </template>

                    <template x-if="layout === 'all_in_one'">
                        <span class="text-xs text-gray-500" x-text="answeredCount === totalQuestions ? '✅ Seluruh soal telah dijawab. Siap untuk dikirim!' : 'Pastikan seluruh pertanyaan telah dijawab dengan teliti.'"></span>
                    </template>

                    <button type="button"
                            @click="isSubmitting = true; $dispatch('open-confirm-modal', {
                                title: 'Konfirmasi Kirim Jawaban Kuis',
                                message: answeredCount < totalQuestions
                                    ? 'Peringatan: Masih ada ' + (totalQuestions - answeredCount) + ' soal yang belum dijawab. Apakah Anda tetap ingin mengirimkan jawaban?'
                                    : 'Apakah Anda yakin ingin mengirimkan seluruh jawaban kuis ini? Jawaban yang sudah dikirim tidak dapat diubah kembali.',
                                confirmText: 'Ya, Kirim Sekarang',
                                cancelText: 'Tinjau Kembali',
                                type: 'primary',
                                formId: 'quizForm'
                            })"
                            class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl transition shadow-md flex items-center gap-2 cursor-pointer">
                        Submit Jawaban Kuis
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </div>
            </div>
        </form>
    @endif
</div>
@endsection
