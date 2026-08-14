@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-3xl mx-auto">
    <!-- Back button -->
    <a href="{{ route('student.meetings.show', $meeting) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Pertemuan {{ $meeting->meeting_number }}
    </a>

    <!-- Header Card -->
    <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-3">
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-1 text-xs font-bold uppercase tracking-wider {{ $quiz->type === 'pre_test' ? 'bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-300' : 'bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300' }} rounded-lg">
                {{ $quiz->type === 'pre_test' ? 'Pre-Test Pembelajaran' : 'Post-Test Pembelajaran' }}
            </span>
            <span class="text-xs text-gray-500 dark:text-gray-400">• {{ $course->name }}</span>
        </div>
        <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $quiz->title }}</h1>
        @if($quiz->description)
            <p class="text-xs text-gray-600 dark:text-gray-400">{{ $quiz->description }}</p>
        @endif

        <div class="pt-2 flex items-center gap-4 text-xs text-gray-500 dark:text-gray-400 border-t border-gray-100 dark:border-gray-700">
            <span>Durasi: <strong>{{ $quiz->duration_minutes }} Menit</strong></span>
            <span>Jumlah Soal: <strong>{{ $quiz->questions->count() }} Pertanyaan</strong></span>
        </div>
    </div>

    @if($alreadyAttempted)
        <!-- ALREADY ATTEMPTED CARD -->
        <div class="p-8 bg-white dark:bg-gray-800 border border-emerald-200 dark:border-emerald-800 rounded-2xl text-center space-y-4 shadow-xs">
            <div class="w-16 h-16 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                ✓ {{ $quiz->type === 'pre_test' ? 'Pre-Test Selesai' : 'Post-Test Selesai' }}
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 max-w-md mx-auto">
                Kamu telah menyelesaikan evaluasi kuis ini.
            </p>

            <div class="pt-2 flex justify-center gap-3">
                <a href="{{ route('student.quizzes.review', $quiz) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs rounded-xl transition shadow-xs">
                    💡 Lihat Hasil & Pembahasan
                </a>
                <a href="{{ route('student.meetings.show', $meeting) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 text-gray-700 dark:text-gray-200 font-semibold text-xs rounded-xl transition">
                    Masuk ke Pertemuan →
                </a>
            </div>
        </div>
    @else
        <!-- QUIZ TAKER FORM (Supports 5 Question Types) -->
        <form method="POST" action="{{ route('student.quizzes.submit', $quiz) }}" class="space-y-6">
            @csrf

            <div class="space-y-6">
                @foreach($quiz->questions as $index => $q)
                    @php
                        $options = $q->formatted_options;
                        $type = $q->type ?? 'single_choice';
                    @endphp

                    <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-4">
                        <div class="flex items-start gap-3">
                            <span class="w-7 h-7 rounded-lg bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-300 font-extrabold text-xs flex items-center justify-center shrink-0">
                                {{ $index + 1 }}
                            </span>
                            <div class="space-y-1 pt-0.5">
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 uppercase">
                                    {{ str_replace('_', ' ', $type) }}
                                </span>
                                <h3 class="text-sm font-bold text-gray-900 dark:text-white">{{ $q->question }}</h3>
                            </div>
                        </div>

                        <!-- Options / Inputs depending on type -->
                        <div class="pl-10 space-y-2">
                            @if($type === 'single_choice')
                                @foreach($options as $opt)
                                    <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer transition">
                                        <input type="radio" name="answers[{{ $q->id }}]" value="{{ $opt['id'] }}" class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 dark:border-gray-600" required>
                                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase w-4">{{ $opt['id'] }}.</span>
                                        <span class="text-xs text-gray-800 dark:text-gray-200">{{ $opt['text'] }}</span>
                                    </label>
                                @endforeach

                            @elseif($type === 'multiple_choice')
                                <p class="text-[11px] text-gray-400 italic mb-2">*Pilih satu atau lebih jawaban yang benar</p>
                                @foreach($options as $opt)
                                    <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer transition">
                                        <input type="checkbox" name="answers[{{ $q->id }}][]" value="{{ $opt['id'] }}" class="w-4 h-4 text-indigo-600 rounded focus:ring-indigo-500 border-gray-300 dark:border-gray-600">
                                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase w-4">{{ $opt['id'] }}.</span>
                                        <span class="text-xs text-gray-800 dark:text-gray-200">{{ $opt['text'] }}</span>
                                    </label>
                                @endforeach

                            @elseif($type === 'true_false')
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 cursor-pointer transition">
                                        <input type="radio" name="answers[{{ $q->id }}]" value="true" class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 border-gray-300" required>
                                        <span class="text-xs font-bold text-emerald-700 dark:text-emerald-400">✓ BENAR (TRUE)</span>
                                    </label>
                                    <label class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-rose-50 dark:hover:bg-rose-950/30 cursor-pointer transition">
                                        <input type="radio" name="answers[{{ $q->id }}]" value="false" class="w-4 h-4 text-rose-600 focus:ring-rose-500 border-gray-300" required>
                                        <span class="text-xs font-bold text-rose-700 dark:text-rose-400">✕ SALAH (FALSE)</span>
                                    </label>
                                </div>

                            @elseif($type === 'short_answer')
                                <div class="pt-1">
                                    <input type="text" name="answers[{{ $q->id }}]" required placeholder="Ketikkan jawaban singkat Anda..." class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                                </div>

                            @elseif($type === 'essay')
                                <div class="pt-1">
                                    <textarea name="answers[{{ $q->id }}]" rows="4" required placeholder="Ketikkan uraian/penjelasan jawaban Anda secara lengkap..." class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-xs text-gray-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Submit Button -->
            <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex justify-between items-center">
                <span class="text-xs text-gray-500">Pastikan seluruh pertanyaan telah dijawab dengan teliti.</span>
                <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl transition shadow-md flex items-center gap-2">
                    Submit Jawaban Kuis
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </button>
            </div>
        </form>
    @endif
</div>
@endsection
