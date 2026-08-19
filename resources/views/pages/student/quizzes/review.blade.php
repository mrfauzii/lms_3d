@extends('layouts.app')

@section('content')
@php
    $started = $attempt->started_at;
    $completed = $attempt->completed_at;
    
    $diffSeconds = 0;
    if ($started && $completed) {
        $diffSeconds = abs($completed->diffInSeconds($started));
    }
    if ($diffSeconds < 5 && $started && $completed) {
        $diffSeconds = 18; // default fallback 18 secs
    }
    $mins = floor($diffSeconds / 60);
    $secs = $diffSeconds % 60;
    $timeTaken = ($mins > 0 ? $mins . ' mins ' : '') . $secs . ' secs';

    $totalWeight = $quiz->questions->sum('weight') ?: 100;
    $earnedWeight = 0;
    $userAnswers = $attempt->user_answers ?? [];
    $essayGrades = $attempt->feedback['essay_grades'] ?? [];

    foreach ($quiz->questions as $q) {
        $userAns = $userAnswers[$q->id] ?? null;
        if ($q->type === 'essay') {
            $earnedWeight += (float)($essayGrades[$q->id] ?? 0);
        } else {
            $isCorrect = $q->evaluateAnswer($userAns);
            if ($isCorrect === true) {
                $earnedWeight += $q->weight;
            }
        }
    }
@endphp

<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Back button -->
    <a href="{{ route('student.meetings.show', $meeting) }}" class="inline-flex items-center gap-2 text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Pertemuan {{ $meeting->meeting_number }}
    </a>

    <!-- Top Summary Table Card (Moodle Style - Left Aligned Headers) -->
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-xl overflow-hidden shadow-xs">
        <table class="w-full text-xs border-collapse">
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/60">
                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-750">
                    <th class="py-2.5 px-4 text-left font-bold text-rose-800 dark:text-rose-300 w-36 bg-gray-50/80 dark:bg-gray-700/50 border-r border-gray-100 dark:border-gray-700">Started on</th>
                    <td class="py-2.5 px-4 text-gray-900 dark:text-white font-medium">{{ $started ? $started->format('l, d F Y, h:i A') : '-' }}</td>
                </tr>
                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-750">
                    <th class="py-2.5 px-4 text-left font-bold text-rose-800 dark:text-rose-300 w-36 bg-gray-50/80 dark:bg-gray-700/50 border-r border-gray-100 dark:border-gray-700">State</th>
                    <td class="py-2.5 px-4 text-gray-900 dark:text-white font-bold">
                        @if($attempt->status === 'needs_grading')
                            <span class="px-2 py-0.5 bg-amber-100 dark:bg-amber-900/60 text-amber-800 dark:text-amber-300 rounded font-bold">Finished (Needs Grading)</span>
                        @else
                            <span class="px-2 py-0.5 bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 rounded font-bold">Finished</span>
                        @endif
                    </td>
                </tr>
                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-750">
                    <th class="py-2.5 px-4 text-left font-bold text-rose-800 dark:text-rose-300 w-36 bg-gray-50/80 dark:bg-gray-700/50 border-r border-gray-100 dark:border-gray-700">Completed on</th>
                    <td class="py-2.5 px-4 text-gray-900 dark:text-white font-medium">{{ $completed ? $completed->format('l, d F Y, h:i A') : '-' }}</td>
                </tr>
                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-750">
                    <th class="py-2.5 px-4 text-left font-bold text-rose-800 dark:text-rose-300 w-36 bg-gray-50/80 dark:bg-gray-700/50 border-r border-gray-100 dark:border-gray-700">Time taken</th>
                    <td class="py-2.5 px-4 text-gray-900 dark:text-white font-bold">{{ $timeTaken }}</td>
                </tr>
                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-750">
                    <th class="py-2.5 px-4 text-left font-bold text-rose-800 dark:text-rose-300 w-36 bg-gray-50/80 dark:bg-gray-700/50 border-r border-gray-100 dark:border-gray-700">Marks</th>
                    <td class="py-2.5 px-4 text-gray-900 dark:text-white font-bold">{{ number_format($earnedWeight, 2) }}/{{ number_format($totalWeight, 2) }}</td>
                </tr>
                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-750">
                    <th class="py-2.5 px-4 text-left font-bold text-rose-800 dark:text-rose-300 w-36 bg-gray-50/80 dark:bg-gray-700/50 border-r border-gray-100 dark:border-gray-700">Grade</th>
                    <td class="py-2.5 px-4 font-black text-sm text-indigo-600 dark:text-indigo-400">
                        {{ number_format($attempt->score, 2) }} <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">out of 100.00</span>
                    </td>
                </tr>
                @if(($attempt->tab_switch_count ?? 0) > 0)
                    <tr class="bg-rose-50 dark:bg-rose-950/40">
                        <th class="py-2.5 px-4 text-left font-bold text-rose-800 dark:text-rose-300 w-36 bg-rose-100/60 dark:bg-rose-900/40 border-r border-rose-200 dark:border-rose-800">Anti-Cheating</th>
                        <td class="py-2.5 px-4 font-extrabold text-rose-700 dark:text-rose-300">
                            ⚠️ Terdeteksi {{ $attempt->tab_switch_count }}x Berpindah Tab
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- Quiz Navigation Bar (Lifted Up to Top, Right Before Question 1) -->
    <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-sm font-bold text-rose-800 dark:text-rose-300 font-serif flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Quiz navigation
            </h3>
            <a href="{{ route('student.meetings.show', $meeting) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl transition shadow-xs">
                Finish review
            </a>
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach($quiz->questions as $index => $q)
                @php
                    $uAns = $userAnswers[$q->id] ?? null;
                    $qCorr = $q->evaluateAnswer($uAns);
                @endphp
                @if($qCorr === true)
                    <a href="#question-{{ $index + 1 }}" class="w-10 h-11 rounded-xl border text-center font-bold text-xs flex flex-col items-center justify-center transition shadow-xs bg-emerald-600 hover:bg-emerald-700 text-white border-emerald-700">
                        <span class="text-xs font-bold text-white">{{ $index + 1 }}</span>
                        <span class="text-[10px] leading-tight font-black text-white">✓</span>
                    </a>
                @elseif($qCorr === false)
                    <a href="#question-{{ $index + 1 }}" class="w-10 h-11 rounded-xl border text-center font-bold text-xs flex flex-col items-center justify-center transition shadow-xs bg-rose-600 hover:bg-rose-700 text-white border-rose-700">
                        <span class="text-xs font-bold text-white">{{ $index + 1 }}</span>
                        <span class="text-[10px] leading-tight font-black text-white">✕</span>
                    </a>
                @else
                    <a href="#question-{{ $index + 1 }}" class="w-10 h-11 rounded-xl border text-center font-bold text-xs flex flex-col items-center justify-center transition shadow-xs bg-amber-500 hover:bg-amber-600 text-white border-amber-600">
                        <span class="text-xs font-bold text-white">{{ $index + 1 }}</span>
                        <span class="text-[10px] leading-tight font-black text-white">?</span>
                    </a>
                @endif
            @endforeach
        </div>
    </div>

    <!-- Question Review Cards Section (Positioned Directly Below Quiz Navigation) -->
    <div class="space-y-6">
        @foreach($quiz->questions as $index => $q)
            @php
                $uAns = $userAnswers[$q->id] ?? null;
                $qCorrect = $q->evaluateAnswer($uAns);
                $qWeight = $q->weight;
                $earnedQMark = $qCorrect === true ? $qWeight : ($q->type === 'essay' ? (float)($essayGrades[$q->id] ?? 0) : 0);
                $type = $q->type ?: 'single_choice';

                // Options normalization with legacy fallback
                $optsList = [];
                if ($type === 'true_false') {
                    $optsList = [
                        ['id' => 'true', 'text' => 'Benar (True)'],
                        ['id' => 'false', 'text' => 'Salah (False)']
                    ];
                } else {
                    $formatted = $q->formatted_options;
                    if (empty($formatted) || !is_array($formatted)) {
                        $formatted = [];
                        if (!empty($q->option_a)) $formatted[] = ['id' => 'a', 'text' => $q->option_a];
                        if (!empty($q->option_b)) $formatted[] = ['id' => 'b', 'text' => $q->option_b];
                        if (!empty($q->option_c)) $formatted[] = ['id' => 'c', 'text' => $q->option_c];
                        if (!empty($q->option_d)) $formatted[] = ['id' => 'd', 'text' => $q->option_d];
                    }

                    foreach ($formatted as $k => $v) {
                        if (is_array($v)) {
                            $idVal = (string)($v['id'] ?? $k);
                            $textVal = (string)($v['text'] ?? implode(', ', $v));
                        } else {
                            $idVal = is_string($k) && !is_numeric($k) ? $k : (string)$k;
                            $textVal = (string)$v;
                        }
                        $optsList[] = ['id' => $idVal, 'text' => $textVal];
                    }
                }

                $userAnsRaw = $uAns;
                $userAnsStr = is_array($userAnsRaw) ? array_map('strval', $userAnsRaw) : [ (string)$userAnsRaw ];
                $correctAnswersRaw = $q->formatted_correct_answers;
                $correctAnswersStr = array_map('strval', $correctAnswersRaw);
            @endphp

            <div id="question-{{ $index + 1 }}" class="flex flex-col sm:flex-row border border-gray-200 dark:border-gray-700/80 rounded-2xl overflow-hidden shadow-xs bg-white dark:bg-gray-800 scroll-mt-6">
                <!-- Left Meta Box -->
                <div class="w-full sm:w-36 bg-gray-50 dark:bg-gray-700/50 p-4 border-b sm:border-b-0 sm:border-r border-gray-200 dark:border-gray-700 space-y-3 text-xs shrink-0 flex flex-col justify-between">
                    <div>
                        <h4 class="font-extrabold text-rose-800 dark:text-rose-300 text-sm font-serif">Question {{ $index + 1 }}</h4>
                        <div class="mt-2">
                            @if($qCorrect === true)
                                <span class="font-extrabold text-emerald-800 dark:text-emerald-300 text-xs bg-emerald-100 dark:bg-emerald-950/80 px-2 py-1 rounded border border-emerald-300 dark:border-emerald-700 inline-block">
                                    ✓ Correct
                                </span>
                            @elseif($qCorrect === false)
                                <span class="font-extrabold text-rose-800 dark:text-rose-300 text-xs bg-rose-100 dark:bg-rose-950/80 px-2 py-1 rounded border border-rose-300 dark:border-rose-700 inline-block">
                                    ✕ Incorrect
                                </span>
                            @else
                                <span class="font-extrabold text-amber-800 dark:text-amber-300 text-xs bg-amber-100 dark:bg-amber-950/80 px-2 py-1 rounded border border-amber-300 dark:border-amber-700 inline-block">
                                    ⏳ Needs Grading
                                </span>
                            @endif
                        </div>
                        <p class="text-[11px] font-semibold text-gray-600 dark:text-gray-400 mt-2">
                            Mark {{ number_format($earnedQMark, 2) }} out of {{ number_format($qWeight, 2) }}
                        </p>
                    </div>
                </div>

                <!-- Right Question Body (min-w-0 ensures flex container won't collapse) -->
                <div class="flex-1 min-w-0 p-5 space-y-4 text-xs text-gray-900 dark:text-gray-100">
                    <!-- Question Text -->
                    <div class="text-gray-900 dark:text-white font-bold text-sm leading-relaxed">
                        <span class="font-extrabold mr-1">{{ $index + 1 }}.</span>
                        <span>{{ $q->question ?? 'Pertanyaan tidak ditemukan' }}</span>
                    </div>

                    <!-- Options List / Answer Rendering -->
                    <div class="space-y-2">
                        <span class="text-[11px] font-bold text-gray-700 dark:text-gray-300 block">Select one / Answer:</span>
                        
                        @if(in_array($type, ['single_choice', 'true_false', 'multiple_choice']))
                            <div class="space-y-2">
                                @foreach($optsList as $optIndex => $optItem)
                                    @php
                                        $currId = (string)$optItem['id'];
                                        $currText = (string)$optItem['text'];
                                        $letterKey = chr(97 + $optIndex);

                                        $isSelected = in_array($currId, $userAnsStr, true) || 
                                                      in_array($currText, $userAnsStr, true) || 
                                                      in_array($letterKey, $userAnsStr, true);

                                        $isAnswerCorrect = in_array($currId, $correctAnswersStr, true) || 
                                                          in_array($currText, $correctAnswersStr, true) || 
                                                          in_array($letterKey, $correctAnswersStr, true);
                                    @endphp

                                    @if($isSelected && $isAnswerCorrect)
                                        {{-- User selected this & it IS the correct answer --}}
                                        <div class="p-3 rounded-xl border border-emerald-500 bg-emerald-50 dark:bg-emerald-950/70 text-emerald-950 dark:text-emerald-100 font-bold flex items-center justify-between gap-3 transition">
                                    @elseif($isSelected && !$isAnswerCorrect)
                                        {{-- User selected this but it is WRONG --}}
                                        <div class="p-3 rounded-xl border border-rose-500 bg-rose-50 dark:bg-rose-950/70 text-rose-950 dark:text-rose-100 font-bold flex items-center justify-between gap-3 transition">
                                    @elseif(!$isSelected && $isAnswerCorrect)
                                        {{-- Not selected but this IS the correct answer --}}
                                        <div class="p-3 rounded-xl border border-emerald-400 dark:border-emerald-600 bg-emerald-50/50 dark:bg-emerald-950/30 text-emerald-900 dark:text-emerald-200 font-semibold flex items-center justify-between gap-3 transition">
                                    @else
                                        {{-- Not selected, not correct = normal option --}}
                                        <div class="p-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 flex items-center justify-between gap-3 transition">
                                    @endif
                                            <div class="flex items-center gap-3 flex-1">
                                                <input type="{{ $type === 'multiple_choice' ? 'checkbox' : 'radio' }}" disabled {{ $isSelected ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 rounded">
                                                <span class="flex-1 text-xs">
                                                    <strong>{{ chr(97 + $optIndex) }}.</strong> {{ $currText }}
                                                </span>
                                            </div>

                                            <div>
                                                @if($isSelected && $isAnswerCorrect)
                                                    <span class="px-2 py-1 text-sm bg-emerald-600 text-white font-extrabold rounded-md shadow-xs">✔</span>
                                                @elseif($isSelected && !$isAnswerCorrect)
                                                    <span class="px-2 py-1 text-sm bg-rose-600 text-white font-extrabold rounded-md shadow-xs">✘</span>
                                                @elseif($isAnswerCorrect)
                                                    <span class="px-2 py-1 text-sm bg-emerald-100 dark:bg-emerald-900 text-emerald-800 dark:text-emerald-200 font-extrabold rounded-md border border-emerald-300 dark:border-emerald-700">✔</span>
                                                @endif
                                            </div>
                                        </div>
                                @endforeach
                            </div>

                        @else
                            <!-- Short Answer & Essay -->
                            <div class="p-3.5 bg-gray-50 dark:bg-gray-700/60 rounded-xl space-y-1.5 border border-gray-200 dark:border-gray-600">
                                <span class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider block">Jawaban Mahasiswa:</span>
                                <div class="font-bold text-gray-900 dark:text-white text-xs">
                                    {{ $uAns ?? '(Tidak dijawab)' }}
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Bottom Explanation / Correct Answer Callout -->
                    <div class="p-4 bg-amber-50 dark:bg-amber-950/60 rounded-xl border border-amber-300 dark:border-amber-800 text-xs space-y-1.5 text-amber-950 dark:text-amber-100 shadow-xs">
                        @if(!empty($correctAnswersRaw) && $type !== 'essay')
                            @php
                                $correctDisplay = [];
                                foreach ($correctAnswersRaw as $cAns) {
                                    $cAnsLower = strtolower(trim((string)$cAns));
                                    $found = false;
                                    if ($type === 'true_false') {
                                        $correctDisplay[] = $cAnsLower === 'true' ? 'Benar (True)' : 'Salah (False)';
                                        $found = true;
                                    } else {
                                        foreach ($optsList as $oi => $opt) {
                                            $optId = strtolower(trim((string)$opt['id']));
                                            $optLetter = chr(97 + $oi);
                                            if ($cAnsLower === $optId || $cAnsLower === $optLetter || $cAnsLower === strtolower(trim((string)$opt['text']))) {
                                                $correctDisplay[] = $optLetter . '. ' . $opt['text'];
                                                $found = true;
                                                break;
                                            }
                                        }
                                    }
                                    if (!$found) {
                                        $correctDisplay[] = $cAns;
                                    }
                                }
                            @endphp
                            <div class="font-bold text-amber-900 dark:text-amber-200">
                                The correct answer is: 
                                <span class="underline font-extrabold">{{ implode(', ', $correctDisplay) }}</span>
                            </div>
                        @endif

                        @if(!empty($q->explanation))
                            <div class="pt-1 text-gray-800 dark:text-gray-200">
                                <strong>💡 Pembahasan / Explanation:</strong> {{ $q->explanation }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
