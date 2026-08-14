@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-3xl mx-auto">
    <!-- Back button -->
    <a href="{{ route('student.meetings.show', $meeting) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Pertemuan {{ $meeting->meeting_number }}
    </a>

    <!-- Header Card -->
    <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 text-xs font-bold uppercase tracking-wider {{ $quiz->type === 'pre_test' ? 'bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-300' : 'bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300' }} rounded-lg">
                    {{ $quiz->type === 'pre_test' ? 'Pre-Test' : 'Post-Test' }}
                </span>
                <span class="text-xs text-gray-500 dark:text-gray-400">• {{ $course->name }}</span>
            </div>

            <!-- Status Score Badge -->
            @if($attempt->status === 'needs_grading')
                <span class="px-3 py-1 bg-amber-100 dark:bg-amber-900/60 text-amber-700 dark:text-amber-300 text-xs font-bold rounded-xl flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Menunggu Penilaian Esai
                </span>
            @else
                <div class="text-right">
                    <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wider block">Nilai Akhir</span>
                    <span class="text-2xl font-black text-indigo-600 dark:text-indigo-400">{{ $attempt->score }} <span class="text-xs font-semibold text-gray-400">/ 100</span></span>
                </div>
            @endif
        </div>

        <h1 class="text-xl font-bold text-gray-900 dark:text-white">{{ $quiz->title }} — Hasil & Pembahasan</h1>

        <div class="pt-2 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400 border-t border-gray-100 dark:border-gray-700">
            <span>Diselesaikan pada: <strong>{{ $attempt->completed_at ? $attempt->completed_at->format('d M Y, H:i') : '-' }}</strong></span>
            <span>Jumlah Soal: <strong>{{ $quiz->questions->count() }} Pertanyaan</strong></span>
        </div>
    </div>

    <!-- Questions Breakdown & Review -->
    <div class="space-y-6">
        @php $userAnswers = $attempt->user_answers ?? []; @endphp

        @foreach($quiz->questions as $index => $q)
            @php
                $userAns = $userAnswers[$q->id] ?? null;
                $isCorrect = $q->evaluateAnswer($userAns);
                $typeLabels = [
                    'single_choice' => 'Pilihan Ganda',
                    'multiple_choice' => 'Jawaban Berganda',
                    'true_false' => 'Benar / Salah',
                    'short_answer' => 'Isian Singkat',
                    'essay' => 'Esai / Uraian',
                ];
            @endphp

            <div class="p-6 bg-white dark:bg-gray-800 border rounded-2xl shadow-xs space-y-4 {{ $isCorrect === true ? 'border-emerald-200 dark:border-emerald-900/50' : ($isCorrect === false ? 'border-rose-200 dark:border-rose-900/50' : 'border-amber-200 dark:border-amber-900/50') }}">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="w-7 h-7 rounded-lg bg-gray-100 dark:bg-gray-700 font-extrabold text-xs flex items-center justify-center shrink-0 text-gray-700 dark:text-gray-300">
                            {{ $index + 1 }}
                        </span>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                                    {{ $typeLabels[$q->type] ?? 'Soal' }}
                                </span>
                                <span class="text-[10px] text-gray-400">Bobot: {{ $q->weight }} Poin</span>
                            </div>
                            <h3 class="text-sm font-bold text-gray-900 dark:text-white">{{ $q->question }}</h3>
                        </div>
                    </div>

                    <!-- Evaluation Badge -->
                    @if($isCorrect === true)
                        <span class="px-2.5 py-1 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 text-xs font-bold rounded-lg shrink-0 flex items-center gap-1">
                            ✓ Benar
                        </span>
                    @elseif($isCorrect === false)
                        <span class="px-2.5 py-1 bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 text-xs font-bold rounded-lg shrink-0 flex items-center gap-1">
                            ✕ Salah
                        </span>
                    @else
                        <span class="px-2.5 py-1 bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 text-xs font-bold rounded-lg shrink-0 flex items-center gap-1">
                            ⏳ Menunggu Penilaian
                        </span>
                    @endif
                </div>

                <!-- Answer Display per Question Type -->
                <div class="pl-10 space-y-3 text-xs">
                    <div class="p-3 bg-gray-50 dark:bg-gray-700/40 rounded-xl space-y-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block">Jawaban Kamu:</span>
                        <div class="font-semibold text-gray-800 dark:text-gray-200">
                            @if(is_array($userAns))
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($userAns as $ansVal)
                                        <li>{{ $ansVal }}</li>
                                    @endforeach
                                </ul>
                            @elseif($userAns !== null && $userAns !== '')
                                @if($q->type === 'true_false')
                                    {{ $userAns === 'true' ? 'Benar (True)' : 'Salah (False)' }}
                                @else
                                    {{ $userAns }}
                                @endif
                            @else
                                <span class="text-gray-400 italic">Tidak dijawab</span>
                            @endif
                        </div>
                    </div>

                    @if($q->type !== 'essay' && !empty($q->formatted_correct_answers))
                        <div class="p-3 bg-emerald-50/50 dark:bg-emerald-950/20 rounded-xl space-y-1 border border-emerald-100 dark:border-emerald-900/30">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 block">Kunci Jawaban Benar:</span>
                            <div class="font-semibold text-emerald-800 dark:text-emerald-300">
                                @if($q->type === 'true_false')
                                    {{ ($q->formatted_correct_answers[0] ?? '') === 'true' ? 'Benar (True)' : 'Salah (False)' }}
                                @else
                                    {{ implode(', ', $q->formatted_correct_answers) }}
                                @endif
                            </div>
                        </div>
                    @endif

                    @if(!empty($q->explanation))
                        <div class="p-3 bg-indigo-50/50 dark:bg-indigo-950/20 rounded-xl space-y-1 border border-indigo-100 dark:border-indigo-900/30">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 block">💡 Pembahasan / Explanation:</span>
                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $q->explanation }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Navigation Back -->
    <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex justify-between items-center">
        <a href="{{ route('student.meetings.show', $meeting) }}" class="px-6 py-2.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-semibold text-xs rounded-xl transition">
            ← Kembali ke Pertemuan
        </a>
    </div>
</div>
@endsection
