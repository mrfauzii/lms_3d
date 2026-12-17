<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseMeeting;
use App\Models\QuestionBank;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    private function authorizeCourse(?Course $course): void
    {
        if (!\Illuminate\Support\Facades\Auth::check()) {
            abort(403);
        }
        $user = \Illuminate\Support\Facades\Auth::user();
        if (!$course || ($course->teacher_id !== $user->id && !$course->isTeacher($user))) {
            abort(403, 'Anda tidak memiliki akses ke mata kuliah ini.');
        }
    }

    private function authorizeMeeting(CourseMeeting $meeting): void
    {
        $this->authorizeCourse($meeting->course);
    }

    private function authorizeQuiz(?Quiz $quiz): void
    {
        if (!$quiz) {
            abort(403, 'Anda tidak memiliki akses ke kuis mata kuliah ini.');
        }
        $this->authorizeCourse($quiz->course ?? $quiz->meeting?->course);
    }

    public function store(Request $request, CourseMeeting $meeting)
    {
        $this->authorizeMeeting($meeting);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:modul_test'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'max_attempts' => ['required', 'integer', 'min:1'],
            'layout' => ['nullable', 'in:all_in_one,one_per_page'],
            'grading_method' => ['nullable', 'in:highest,average,latest'],
            'passcode' => ['nullable', 'string', 'max:50'],
            'available_at' => ['nullable', 'date'],
            'expired_at' => ['nullable', 'date'],
            'shuffle_questions' => ['nullable', 'boolean'],
            'shuffle_options' => ['nullable', 'boolean'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $quiz = Quiz::create([
            'course_meeting_id' => $meeting->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'duration_minutes' => $validated['duration_minutes'],
            'max_attempts' => $validated['max_attempts'],
            'layout' => $validated['layout'] ?? 'all_in_one',
            'grading_method' => $validated['grading_method'] ?? 'highest',
            'passcode' => $validated['passcode'] ?? null,
            'available_at' => $validated['available_at'] ?? null,
            'expired_at' => $validated['expired_at'] ?? null,
            'shuffle_questions' => $request->boolean('shuffle_questions'),
            'shuffle_options' => $request->boolean('shuffle_options'),
            'status' => $validated['status'],
        ]);

        // 1. Process Random Sampling from Question Bank
        if ($request->input('source_type') === 'random' && (int)$request->input('random_count') > 0) {
            $count = (int)$request->input('random_count');
            $qbQuery = QuestionBank::where('course_id', $meeting->course_id)
                ->where(function($q) use ($meeting) {
                    $q->where('course_meeting_id', $meeting->id)
                      ->orWhereNull('course_meeting_id');
                });
            
            $selectedQb = $qbQuery->inRandomOrder()->limit($count)->get();
            foreach ($selectedQb as $qb) {
                $formattedOptions = $qb->formatted_options;
                QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'type' => $qb->type,
                    'question' => $qb->question,
                    'options' => $qb->options,
                    'correct_answers' => $qb->correct_answers,
                    'explanation' => $qb->explanation,
                    'weight' => 1,
                    'option_a' => $formattedOptions[0]['text'] ?? null,
                    'option_b' => $formattedOptions[1]['text'] ?? null,
                    'option_c' => $formattedOptions[2]['text'] ?? null,
                    'option_d' => $formattedOptions[3]['text'] ?? null,
                    'correct_answer' => $qb->formatted_correct_answers[0] ?? 'a',
                ]);
            }
            if ($selectedQb->isNotEmpty()) {
                QuestionBank::whereIn('id', $selectedQb->pluck('id'))->update([
                    'usage_count' => \Illuminate\Support\Facades\DB::raw('usage_count + 1'),
                    'last_used_at' => now(),
                ]);
            }
        }

        // 2. Process specific selected Question Bank IDs
        if ($request->input('source_type') === 'selected' && $request->has('question_bank_ids') && is_array($request->input('question_bank_ids'))) {
            $selectedQb = QuestionBank::whereIn('id', $request->input('question_bank_ids'))->get();
            foreach ($selectedQb as $qb) {
                $formattedOptions = $qb->formatted_options;
                QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'type' => $qb->type,
                    'question' => $qb->question,
                    'options' => $qb->options,
                    'correct_answers' => $qb->correct_answers,
                    'explanation' => $qb->explanation,
                    'weight' => 1,
                    'option_a' => $formattedOptions[0]['text'] ?? null,
                    'option_b' => $formattedOptions[1]['text'] ?? null,
                    'option_c' => $formattedOptions[2]['text'] ?? null,
                    'option_d' => $formattedOptions[3]['text'] ?? null,
                    'correct_answer' => $qb->formatted_correct_answers[0] ?? 'a',
                ]);
            }
            if ($selectedQb->isNotEmpty()) {
                QuestionBank::whereIn('id', $selectedQb->pluck('id'))->update([
                    'usage_count' => \Illuminate\Support\Facades\DB::raw('usage_count + 1'),
                    'last_used_at' => now(),
                ]);
            }
        }

        // 1. Process imported file if uploaded during quiz creation
        if ($request->hasFile('import_file') || $request->hasFile('file')) {
            $file = $request->file('import_file') ?: $request->file('file');
            if ($file->isValid()) {
                $this->parseAndImportFile($file, $quiz);
            }
        }

        // 2. Process array of questions if submitted from dynamic multi-soal builder
        if ($request->has('questions') && is_array($request->input('questions'))) {
            foreach ($request->input('questions') as $qData) {
                if (empty($qData['question'])) continue;
                $qType = $qData['type'] ?? 'single_choice';
                $qText = $qData['question'];
                $qWeight = (int)($qData['weight'] ?? 1);
                $qExp = $qData['explanation'] ?? null;

                $options = null;
                $correctAnswers = [];

                if ($qType === 'single_choice') {
                    $optA = $qData['option_a'] ?? '';
                    $optB = $qData['option_b'] ?? '';
                    $optC = $qData['option_c'] ?? '';
                    $optD = $qData['option_d'] ?? '';
                    $options = array_values(array_filter([
                        ['id' => 'a', 'text' => $optA],
                        ['id' => 'b', 'text' => $optB],
                        ['id' => 'c', 'text' => $optC],
                        ['id' => 'd', 'text' => $optD],
                    ], fn($opt) => !empty($opt['text'])));
                    $correctAnswers = [$qData['correct_answer'] ?? 'a'];
                } elseif ($qType === 'multiple_choice') {
                    $optsText = (array)($qData['options_text'] ?? []);
                    $options = [];
                    foreach ($optsText as $idx => $txt) {
                        if (trim((string)$txt) !== '') {
                            $key = chr(97 + $idx);
                            $options[] = ['id' => $key, 'text' => trim($txt)];
                        }
                    }
                    $correctAnswers = array_values((array)($qData['correct_answers'] ?? []));
                } elseif ($qType === 'true_false') {
                    $options = [
                        ['id' => 'true', 'text' => 'Benar (True)'],
                        ['id' => 'false', 'text' => 'Salah (False)'],
                    ];
                    $correctAnswers = [$qData['correct_answer'] ?? 'true'];
                } elseif ($qType === 'short_answer') {
                    $raw = $qData['short_answer_keywords'] ?? '';
                    $correctAnswers = array_values(array_filter(array_map('trim', explode(',', $raw))));
                }

                QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'type' => $qType,
                    'question' => $qText,
                    'options' => $options,
                    'correct_answers' => $correctAnswers,
                    'explanation' => $qExp,
                    'weight' => max(1, $qWeight),
                    'option_a' => $qData['option_a'] ?? ($options[0]['text'] ?? null),
                    'option_b' => $qData['option_b'] ?? ($options[1]['text'] ?? null),
                    'option_c' => $qData['option_c'] ?? ($options[2]['text'] ?? null),
                    'option_d' => $qData['option_d'] ?? ($options[3]['text'] ?? null),
                    'correct_answer' => $correctAnswers[0] ?? 'a',
                ]);
            }
        }

        // 3. Process initial single question if provided
        if ($request->filled('initial_question')) {
            $qType = $request->input('initial_type', 'single_choice');
            $qQuestion = $request->input('initial_question');
            $qWeight = (int)$request->input('initial_weight', 1);
            $qExp = $request->input('initial_explanation');

            $options = null;
            $correctAnswers = [];

            if ($qType === 'single_choice') {
                $optA = $request->input('initial_option_a');
                $optB = $request->input('initial_option_b');
                $optC = $request->input('initial_option_c');
                $optD = $request->input('initial_option_d');
                $options = array_values(array_filter([
                    ['id' => 'a', 'text' => $optA ?? ''],
                    ['id' => 'b', 'text' => $optB ?? ''],
                    ['id' => 'c', 'text' => $optC ?? ''],
                    ['id' => 'd', 'text' => $optD ?? ''],
                ], fn($opt) => !empty($opt['text'])));
                $correctAnswers = [$request->input('initial_correct_answer', 'a')];
            } elseif ($qType === 'multiple_choice') {
                $optsText = (array)$request->input('initial_options_text', []);
                $options = [];
                foreach ($optsText as $idx => $txt) {
                    if (trim((string)$txt) !== '') {
                        $key = chr(97 + $idx);
                        $options[] = ['id' => $key, 'text' => trim($txt)];
                    }
                }
                $correctAnswers = array_values((array)$request->input('initial_correct_answers', []));
            } elseif ($qType === 'true_false') {
                $options = [
                    ['id' => 'true', 'text' => 'Benar (True)'],
                    ['id' => 'false', 'text' => 'Salah (False)'],
                ];
                $correctAnswers = [$request->input('initial_correct_answer', 'true')];
            } elseif ($qType === 'short_answer') {
                $raw = $request->input('initial_short_answer_keywords', '');
                $correctAnswers = array_values(array_filter(array_map('trim', explode(',', $raw))));
            }

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'type' => $qType,
                'question' => $qQuestion,
                'options' => $options,
                'correct_answers' => $correctAnswers,
                'explanation' => $qExp,
                'weight' => max(1, $qWeight),
                'option_a' => $request->input('initial_option_a'),
                'option_b' => $request->input('initial_option_b'),
                'option_c' => $request->input('initial_option_c'),
                'option_d' => $request->input('initial_option_d'),
                'correct_answer' => $correctAnswers[0] ?? 'a',
            ]);
        }

        // Auto-balance question weights to total 100 points if questions exist
        $allQs = $quiz->questions;
        $totalQ = $allQs->count();
        if ($totalQ > 0) {
            $baseWeight = (int)floor(100 / $totalQ);
            $remainder = 100 % $totalQ;
            foreach ($allQs as $index => $q) {
                $q->update(['weight' => max(1, $baseWeight + ($index < $remainder ? 1 : 0))]);
            }
        }

        $typeLabel = strtoupper(str_replace('_', ' ', $quiz->type));
        $avgW = $totalQ > 0 ? round(100 / $totalQ, 1) : 0;
        return back()->with('success', "Kuis ({$typeLabel}) berhasil dibuat dengan {$totalQ} soal (Total Nilai: 100 Poin, ~{$avgW} Poin/Soal)!");
    }

    public function update(Request $request, Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:pre_test,modul_test,post_test'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'max_attempts' => ['required', 'integer', 'min:1'],
            'layout' => ['nullable', 'in:all_in_one,one_per_page'],
            'grading_method' => ['nullable', 'in:highest,average,latest'],
            'passcode' => ['nullable', 'string', 'max:50'],
            'available_at' => ['nullable', 'date'],
            'expired_at' => ['nullable', 'date'],
            'shuffle_questions' => ['nullable', 'boolean'],
            'shuffle_options' => ['nullable', 'boolean'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $quiz->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'duration_minutes' => $validated['duration_minutes'],
            'max_attempts' => $validated['max_attempts'],
            'layout' => $validated['layout'] ?? 'all_in_one',
            'grading_method' => $validated['grading_method'] ?? 'highest',
            'passcode' => $validated['passcode'] ?? null,
            'available_at' => $validated['available_at'] ?? null,
            'expired_at' => $validated['expired_at'] ?? null,
            'shuffle_questions' => $request->boolean('shuffle_questions'),
            'shuffle_options' => $request->boolean('shuffle_options'),
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Kuis berhasil diperbarui!');
    }

    public function destroy(Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);

        $quiz->delete();

        return back()->with('success', 'Kuis berhasil dihapus.');
    }

    public function syncQuestions(Request $request, Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);

        $quiz->questions()->delete();

        $meeting = $quiz->meeting;
        $courseId = $quiz->course_id ?? $meeting?->course_id;

        if ($request->input('source_type') === 'random' && (int)$request->input('random_count') > 0) {
            $count = (int)$request->input('random_count');
            
            if (in_array($quiz->type, ['pre_test', 'post_test'])) {
                // Stratified Round-Robin Balanced Sampling across all course meetings
                $meetingsWithQb = CourseMeeting::where('course_id', $courseId)
                    ->orderBy('meeting_number')
                    ->get();
                
                $selectedQbIds = [];
                $meetingQbPools = [];

                foreach ($meetingsWithQb as $mItem) {
                    $pool = QuestionBank::where('course_id', $courseId)
                        ->where('course_meeting_id', $mItem->id)
                        ->inRandomOrder()
                        ->pluck('id')
                        ->toArray();
                    if (!empty($pool)) {
                        $meetingQbPools[$mItem->id] = $pool;
                    }
                }

                $generalPool = QuestionBank::where('course_id', $courseId)
                    ->whereNull('course_meeting_id')
                    ->inRandomOrder()
                    ->pluck('id')
                    ->toArray();
                if (!empty($generalPool)) {
                    $meetingQbPools['general'] = $generalPool;
                }

                while (count($selectedQbIds) < $count) {
                    $addedInRound = false;
                    foreach ($meetingQbPools as $mId => &$pool) {
                        if (!empty($pool)) {
                            $selectedQbIds[] = array_shift($pool);
                            $addedInRound = true;
                            if (count($selectedQbIds) >= $count) {
                                break;
                            }
                        }
                    }
                    if (!$addedInRound) {
                        break;
                    }
                }

                $selectedQb = QuestionBank::whereIn('id', $selectedQbIds)->get();
            } else {
                $qbQuery = QuestionBank::where('course_id', $courseId);
                if ($meeting) {
                    $qbQuery->where(function($q) use ($meeting) {
                        $q->where('course_meeting_id', $meeting->id)
                          ->orWhereNull('course_meeting_id');
                    });
                }
                $selectedQb = $qbQuery->inRandomOrder()->limit($count)->get();
            }

            foreach ($selectedQb as $qb) {
                $formattedOptions = $qb->formatted_options;
                QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'type' => $qb->type,
                    'question' => $qb->question,
                    'options' => $qb->options,
                    'correct_answers' => $qb->correct_answers,
                    'explanation' => $qb->explanation,
                    'weight' => 1,
                    'option_a' => $formattedOptions[0]['text'] ?? null,
                    'option_b' => $formattedOptions[1]['text'] ?? null,
                    'option_c' => $formattedOptions[2]['text'] ?? null,
                    'option_d' => $formattedOptions[3]['text'] ?? null,
                    'correct_answer' => $qb->formatted_correct_answers[0] ?? 'a',
                ]);
            }
            if ($selectedQb->isNotEmpty()) {
                QuestionBank::whereIn('id', $selectedQb->pluck('id'))->update([
                    'usage_count' => \Illuminate\Support\Facades\DB::raw('usage_count + 1'),
                    'last_used_at' => now(),
                ]);
            }
        }

        if ($request->input('source_type') === 'selected' && $request->has('question_bank_ids') && is_array($request->input('question_bank_ids'))) {
            $selectedQb = QuestionBank::whereIn('id', $request->input('question_bank_ids'))->get();
            foreach ($selectedQb as $qb) {
                $formattedOptions = $qb->formatted_options;
                QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'type' => $qb->type,
                    'question' => $qb->question,
                    'options' => $qb->options,
                    'correct_answers' => $qb->correct_answers,
                    'explanation' => $qb->explanation,
                    'weight' => 1,
                    'option_a' => $formattedOptions[0]['text'] ?? null,
                    'option_b' => $formattedOptions[1]['text'] ?? null,
                    'option_c' => $formattedOptions[2]['text'] ?? null,
                    'option_d' => $formattedOptions[3]['text'] ?? null,
                    'correct_answer' => $qb->formatted_correct_answers[0] ?? 'a',
                ]);
            }
        }

        // Update settings if provided
        if ($request->has('duration_minutes')) {
            $quiz->duration_minutes = max(1, (int)$request->input('duration_minutes'));
        }
        if ($request->has('max_attempts')) {
            $quiz->max_attempts = max(1, (int)$request->input('max_attempts'));
        }
        if ($request->has('shuffle_questions')) {
            $quiz->shuffle_questions = $request->boolean('shuffle_questions');
        }
        if ($request->has('shuffle_options')) {
            $quiz->shuffle_options = $request->boolean('shuffle_options');
        }

        // Update is_pretest_required on course meeting 1 only
        $isPretestReq = $request->boolean('is_pretest_required');
        CourseMeeting::where('course_id', $courseId)
            ->where('meeting_number', 1)
            ->update([
                'is_pretest_required' => $isPretestReq,
            ]);
        CourseMeeting::where('course_id', $courseId)
            ->where('meeting_number', '!=', 1)
            ->update([
                'is_pretest_required' => false,
            ]);

        $preTestStatus = $request->input('pre_test_status', $quiz->type === 'pre_test' ? $request->input('status') : null);
        $postTestStatus = $request->input('post_test_status', $quiz->type === 'post_test' ? $request->input('status') : null);

        $preAvailableAt = $request->has('pre_test_available_at') ? $request->input('pre_test_available_at') : ($quiz->type === 'pre_test' ? $request->input('available_at') : null);
        $preExpiredAt = $request->has('pre_test_expired_at') ? $request->input('pre_test_expired_at') : ($quiz->type === 'pre_test' ? $request->input('expired_at') : null);
        $postAvailableAt = $request->has('post_test_available_at') ? $request->input('post_test_available_at') : ($quiz->type === 'post_test' ? $request->input('available_at') : null);
        $postExpiredAt = $request->has('post_test_expired_at') ? $request->input('post_test_expired_at') : ($quiz->type === 'post_test' ? $request->input('expired_at') : null);

        if ($quiz->type === 'pre_test') {
            if ($preTestStatus && in_array($preTestStatus, ['draft', 'published'])) {
                $quiz->status = $preTestStatus;
            }
            if ($request->has('pre_test_available_at') || ($quiz->type === 'pre_test' && $request->has('available_at'))) {
                $quiz->available_at = $preAvailableAt ? $preAvailableAt : null;
            }
            if ($request->has('pre_test_expired_at') || ($quiz->type === 'pre_test' && $request->has('expired_at'))) {
                $quiz->expired_at = $preExpiredAt ? $preExpiredAt : null;
            }
        } elseif ($quiz->type === 'post_test') {
            if ($postTestStatus && in_array($postTestStatus, ['draft', 'published'])) {
                $quiz->status = $postTestStatus;
            }
            if ($request->has('post_test_available_at') || ($quiz->type === 'post_test' && $request->has('available_at'))) {
                $quiz->available_at = $postAvailableAt ? $postAvailableAt : null;
            }
            if ($request->has('post_test_expired_at') || ($quiz->type === 'post_test' && $request->has('expired_at'))) {
                $quiz->expired_at = $postExpiredAt ? $postExpiredAt : null;
            }
        }
        $quiz->save();

        // Auto-sync identical questions & settings between Pre-Test and Post-Test
        if ($quiz->type === 'pre_test') {
            $m1 = CourseMeeting::where('course_id', $courseId)->where('meeting_number', 1)->first();
            if ($m1 && !$quiz->course_meeting_id) {
                $quiz->course_meeting_id = $m1->id;
                $quiz->save();
            }

            $postTest = Quiz::where('course_id', $courseId)->where('type', 'post_test')->first();
            if ($postTest) {
                $m16 = CourseMeeting::where('course_id', $courseId)->where('meeting_number', 16)->first();
                if ($m16 && !$postTest->course_meeting_id) {
                    $postTest->course_meeting_id = $m16->id;
                }
                $postTest->parent_quiz_id = $quiz->id;
                $postTest->duration_minutes = $quiz->duration_minutes;
                $postTest->max_attempts = $quiz->max_attempts;
                $postTest->shuffle_questions = $quiz->shuffle_questions;
                $postTest->shuffle_options = $quiz->shuffle_options;

                if ($postTestStatus && in_array($postTestStatus, ['draft', 'published'])) {
                    $postTest->status = $postTestStatus;
                }
                if ($request->has('post_test_available_at')) {
                    $postTest->available_at = $postAvailableAt ? $postAvailableAt : null;
                }
                if ($request->has('post_test_expired_at')) {
                    $postTest->expired_at = $postExpiredAt ? $postExpiredAt : null;
                }
                $postTest->save();
                $postTest->syncQuestionsFromParent();
            }
        } elseif ($quiz->type === 'post_test') {
            $m16 = CourseMeeting::where('course_id', $courseId)->where('meeting_number', 16)->first();
            if ($m16 && !$quiz->course_meeting_id) {
                $quiz->course_meeting_id = $m16->id;
                $quiz->save();
            }

            $preTest = Quiz::where('course_id', $courseId)->where('type', 'pre_test')->first();
            if ($preTest) {
                $m1 = CourseMeeting::where('course_id', $courseId)->where('meeting_number', 1)->first();
                if ($m1 && !$preTest->course_meeting_id) {
                    $preTest->course_meeting_id = $m1->id;
                    $preTest->save();
                }

                if ($preTestStatus && in_array($preTestStatus, ['draft', 'published'])) {
                    $preTest->status = $preTestStatus;
                }
                if ($request->has('pre_test_available_at')) {
                    $preTest->available_at = $preAvailableAt ? $preAvailableAt : null;
                }
                if ($request->has('pre_test_expired_at')) {
                    $preTest->expired_at = $preExpiredAt ? $preExpiredAt : null;
                }
                $preTest->save();
                $quiz->parent_quiz_id = $preTest->id;
                $quiz->save();
                $quiz->syncQuestionsFromParent();
            }
        }

        return back()->with('success', 'Daftar soal kuis berhasil diperbarui & disinkronkan (100% identik)!');
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);

        $type = $request->input('type', 'single_choice');

        $validated = $request->validate([
            'type' => ['required', 'in:single_choice,multiple_choice,true_false,short_answer,essay'],
            'question' => ['required', 'string'],
            'weight' => ['required', 'integer', 'min:1'],
            'explanation' => ['nullable', 'string'],
            'options_text' => ['nullable', 'array'],
            'options_text.*' => ['nullable', 'string'],
            'option_a' => ['nullable', 'string'],
            'option_b' => ['nullable', 'string'],
            'option_c' => ['nullable', 'string'],
            'option_d' => ['nullable', 'string'],
            'correct_answer' => ['nullable', 'string'],
            'correct_answers' => ['nullable', 'array'],
            'short_answer_keywords' => ['nullable', 'string'],
        ]);

        $options = null;
        $correctAnswers = [];

        if ($type === 'single_choice') {
            if (!empty($request->options_text)) {
                $options = [];
                foreach ($request->options_text as $idx => $txt) {
                    if (trim((string)$txt) !== '') {
                        $key = chr(97 + $idx);
                        $options[] = ['id' => $key, 'text' => trim($txt)];
                    }
                }
            } else {
                $options = array_values(array_filter([
                    ['id' => 'a', 'text' => $validated['option_a'] ?? ''],
                    ['id' => 'b', 'text' => $validated['option_b'] ?? ''],
                    ['id' => 'c', 'text' => $validated['option_c'] ?? ''],
                    ['id' => 'd', 'text' => $validated['option_d'] ?? ''],
                ], fn($opt) => !empty($opt['text'])));
            }
            $correctAnswers = [$request->input('correct_answer') ?: ($request->input('correct_answers')[0] ?? 'a')];
        } elseif ($type === 'multiple_choice') {
            $options = [];
            if (!empty($request->options_text)) {
                foreach ($request->options_text as $idx => $txt) {
                    if (trim((string)$txt) !== '') {
                        $key = chr(97 + $idx);
                        $options[] = ['id' => $key, 'text' => trim($txt)];
                    }
                }
            }
            $correctAnswers = array_values((array) $request->input('correct_answers', []));
        } elseif ($type === 'true_false') {
            $options = [
                ['id' => 'true', 'text' => 'Benar (True)'],
                ['id' => 'false', 'text' => 'Salah (False)'],
            ];
            $correctAnswers = [$request->input('correct_answer', 'true')];
        } elseif ($type === 'short_answer') {
            $options = null;
            $raw = $request->input('short_answer_keywords', '');
            $correctAnswers = array_values(array_filter(array_map('trim', explode(',', $raw))));
        } elseif ($type === 'essay') {
            $options = null;
            $correctAnswers = [];
        }

        QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'type' => $type,
            'question' => $validated['question'],
            'options' => $options,
            'correct_answers' => $correctAnswers,
            'explanation' => $validated['explanation'] ?? null,
            'weight' => $validated['weight'] ?? 1,
            'option_a' => $validated['option_a'] ?? ($options[0]['text'] ?? null),
            'option_b' => $validated['option_b'] ?? ($options[1]['text'] ?? null),
            'option_c' => $validated['option_c'] ?? ($options[2]['text'] ?? null),
            'option_d' => $validated['option_d'] ?? ($options[3]['text'] ?? null),
            'correct_answer' => $correctAnswers[0] ?? 'a',
        ]);

        $this->syncChildPostTests($quiz);

        return back()->with('success', 'Soal kuis (' . strtoupper(str_replace('_', ' ', $type)) . ') berhasil ditambahkan!');
    }

    public function updateQuestion(Request $request, QuizQuestion $question)
    {
        $this->authorizeQuiz($question->quiz);

        $type = $request->input('type', $question->type ?? 'single_choice');

        $validated = $request->validate([
            'type' => ['required', 'in:single_choice,multiple_choice,true_false,short_answer,essay'],
            'question' => ['required', 'string'],
            'weight' => ['required', 'integer', 'min:1'],
            'explanation' => ['nullable', 'string'],
            'options_text' => ['nullable', 'array'],
            'options_text.*' => ['nullable', 'string'],
            'option_a' => ['nullable', 'string'],
            'option_b' => ['nullable', 'string'],
            'option_c' => ['nullable', 'string'],
            'option_d' => ['nullable', 'string'],
            'correct_answer' => ['nullable', 'string'],
            'correct_answers' => ['nullable', 'array'],
            'short_answer_keywords' => ['nullable', 'string'],
        ]);

        $options = null;
        $correctAnswers = [];

        if ($type === 'single_choice') {
            if (!empty($request->options_text)) {
                $options = [];
                foreach ($request->options_text as $idx => $txt) {
                    if (trim((string)$txt) !== '') {
                        $key = chr(97 + $idx);
                        $options[] = ['id' => $key, 'text' => trim($txt)];
                    }
                }
            } else {
                $options = array_values(array_filter([
                    ['id' => 'a', 'text' => $validated['option_a'] ?? ''],
                    ['id' => 'b', 'text' => $validated['option_b'] ?? ''],
                    ['id' => 'c', 'text' => $validated['option_c'] ?? ''],
                    ['id' => 'd', 'text' => $validated['option_d'] ?? ''],
                ], fn($opt) => !empty($opt['text'])));
            }
            $correctAnswers = [$request->input('correct_answer') ?: ($request->input('correct_answers')[0] ?? 'a')];
        } elseif ($type === 'multiple_choice') {
            $options = [];
            if (!empty($request->options_text)) {
                foreach ($request->options_text as $idx => $txt) {
                    if (trim((string)$txt) !== '') {
                        $key = chr(97 + $idx);
                        $options[] = ['id' => $key, 'text' => trim($txt)];
                    }
                }
            }
            $correctAnswers = array_values((array) $request->input('correct_answers', []));
        } elseif ($type === 'true_false') {
            $options = [
                ['id' => 'true', 'text' => 'Benar (True)'],
                ['id' => 'false', 'text' => 'Salah (False)'],
            ];
            $correctAnswers = [$request->input('correct_answer', 'true')];
        } elseif ($type === 'short_answer') {
            $options = null;
            $raw = $request->input('short_answer_keywords', '');
            $correctAnswers = array_values(array_filter(array_map('trim', explode(',', $raw))));
        } elseif ($type === 'essay') {
            $options = null;
            $correctAnswers = [];
        }

        $question->update([
            'type' => $type,
            'question' => $validated['question'],
            'options' => $options,
            'correct_answers' => $correctAnswers,
            'explanation' => $validated['explanation'] ?? null,
            'weight' => $validated['weight'] ?? 1,
            'option_a' => $validated['option_a'] ?? ($options[0]['text'] ?? null),
            'option_b' => $validated['option_b'] ?? ($options[1]['text'] ?? null),
            'option_c' => $validated['option_c'] ?? ($options[2]['text'] ?? null),
            'option_d' => $validated['option_d'] ?? ($options[3]['text'] ?? null),
            'correct_answer' => $correctAnswers[0] ?? 'a',
        ]);

        $this->syncChildPostTests($question->quiz);

        return back()->with('success', 'Soal kuis berhasil diperbarui!');
    }

    public function destroyQuestion(QuizQuestion $question)
    {
        $quiz = $question->quiz;
        $this->authorizeQuiz($quiz);

        $question->delete();
        if ($quiz) {
            $this->syncChildPostTests($quiz);
        }

        return back()->with('success', 'Soal berhasil dihapus.');
    }

    public function gradeAttempt(Request $request, QuizAttempt $attempt)
    {
        $this->authorizeQuiz($attempt->quiz);

        $quiz = $attempt->quiz->load('questions');
        $essayGrades = $request->input('essay_grades', []); // [question_id => score]
        $feedbackComments = $request->input('feedback_comments', []); // [question_id => text]

        $userAnswers = $attempt->user_answers ?? [];
        $totalEarnedWeight = 0;
        $totalMaxWeight = 0;
        $hasPendingEssay = false;

        foreach ($quiz->questions as $q) {
            $totalMaxWeight += $q->weight;
            $userAns = $userAnswers[$q->id] ?? null;

            if ($q->type === 'essay') {
                if (isset($essayGrades[$q->id])) {
                    $earned = min((float)$essayGrades[$q->id], $q->weight);
                    $totalEarnedWeight += max(0, $earned);
                } else {
                    $hasPendingEssay = true;
                }
            } else {
                $eval = $q->evaluateAnswer($userAns);
                if ($eval === true) {
                    $totalEarnedWeight += $q->weight;
                }
            }
        }

        $finalScore = $totalMaxWeight > 0 ? round(($totalEarnedWeight / $totalMaxWeight) * 100, 1) : 0;

        $attempt->update([
            'score' => $finalScore,
            'feedback' => [
                'comments' => $feedbackComments,
                'essay_grades' => $essayGrades,
            ],
            'needs_manual_grading' => $hasPendingEssay,
            'status' => $hasPendingEssay ? 'needs_grading' : 'completed',
        ]);

        // Auto recalculate question bank item analysis for this quiz
        app(\App\Services\ItemAnalysisService::class)->recalculateForQuiz($quiz);

        return back()->with('success', 'Penilaian kuis berhasil diperbarui!');
    }

    public function exportResults(Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);

        $quiz->load(['attempts.student', 'questions']);
        $filename = 'Rekap_Kuis_' . \Illuminate\Support\Str::slug($quiz->title) . '_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($quiz) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'No',
                'Nama Mahasiswa',
                'Email',
                'Nilai Akhir',
                'Status Penilaian',
                'Peringatan Pindah Tab',
                'Waktu Mulai',
                'Waktu Selesai',
            ]);

            foreach ($quiz->attempts as $index => $attempt) {
                fputcsv($file, [
                    $index + 1,
                    $attempt->student->name ?? 'N/A',
                    $attempt->student->email ?? 'N/A',
                    $attempt->score ?? 0,
                    $attempt->status === 'needs_grading' ? 'Perlu Penilaian Esai' : 'Selesai',
                    $attempt->tab_switch_count ?? 0,
                    $attempt->started_at ? $attempt->started_at->format('d/m/Y H:i') : '-',
                    $attempt->completed_at ? $attempt->completed_at->format('d/m/Y H:i') : '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export complete research matrix (Pre-Test, Modul Tests 1..N, Post-Test, N-Gain) to CSV
     */
    public function exportResearchMatrix(Course $course)
    {
        $this->authorizeCourse($course);

        $course->load(['meetings.quizzes', 'students', 'preTest', 'postTest']);
        $filename = 'Matriks_Riset_Evaluasi_' . \Illuminate\Support\Str::slug($course->code . '_' . $course->name) . '_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($course) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            $columns = [
                'No',
                'NIM',
                'Nama Mahasiswa',
                'Email',
                'Kelompok Perlakuan',
                'Pre-Test',
            ];

            foreach ($course->meetings as $meeting) {
                $columns[] = 'Modul ' . $meeting->meeting_number;
            }

            $columns[] = 'Post-Test';
            $columns[] = 'Delta (Post - Pre)';
            $columns[] = 'N-Gain Score (%)';

            fputcsv($file, $columns);

            $preTest = $course->preTest ?: Quiz::whereIn('course_meeting_id', $course->meetings->pluck('id'))->where('type', 'pre_test')->first();
            $postTest = $course->postTest ?: Quiz::whereIn('course_meeting_id', $course->meetings->pluck('id'))->where('type', 'post_test')->first();

            foreach ($course->students as $index => $student) {
                $group = ucfirst($student->pivot->group ?? 'Eksperimen');
                $preScore = $preTest ? $preTest->getFinalScoreFor($student) : null;
                $postScore = $postTest ? $postTest->getFinalScoreFor($student) : null;

                $row = [
                    $index + 1,
                    $student->nim ?? 'N/A',
                    $student->name,
                    $student->email,
                    $group,
                    $preScore !== null ? round($preScore, 1) : '-',
                ];

                foreach ($course->meetings as $meeting) {
                    $modulQuiz = Quiz::where('course_meeting_id', $meeting->id)
                        ->where('type', 'modul_test')
                        ->first();
                    $modulScore = $modulQuiz ? $modulQuiz->getFinalScoreFor($student) : null;
                    $row[] = $modulScore !== null ? round($modulScore, 1) : '-';
                }

                $row[] = $postScore !== null ? round($postScore, 1) : '-';

                // Delta & N-Gain Calculation
                if ($preScore !== null && $postScore !== null) {
                    $delta = $postScore - $preScore;
                    $row[] = round($delta, 1);

                    if (100 - $preScore > 0) {
                        $nGain = ($postScore - $preScore) / (100 - $preScore);
                        $row[] = round($nGain * 100, 1) . '%';
                    } else {
                        $row[] = '100%';
                    }
                } else {
                    $row[] = '-';
                    $row[] = '-';
                }

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importQuestions(Request $request, Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $importedCount = $this->parseAndImportFile($request->file('file'), $quiz);
        $this->syncChildPostTests($quiz);

        return back()->with('success', "Berhasil mengimpor {$importedCount} soal ke kuis!");
    }

    private function parseAndImportFile($file, Quiz $quiz): int
    {
        $content = file_get_contents($file->getRealPath());
        $lines = explode("\n", str_replace("\r", "", $content));
        $importedCount = 0;

        if (!empty($lines) && str_contains(strtolower($lines[0]), 'question') && str_contains(strtolower($lines[0]), 'option')) {
            $data = array_map('str_getcsv', $lines);
            $header = array_map('trim', array_shift($data));

            foreach ($data as $row) {
                if (count($row) < 3) continue;
                $rowData = array_combine(array_slice($header, 0, count($row)), $row);
                if (empty($rowData['question'])) continue;

                $qText = trim($rowData['question']);
                $type = $rowData['type'] ?? 'single_choice';
                $optA = $rowData['option_a'] ?? '';
                $optB = $rowData['option_b'] ?? '';
                $optC = $rowData['option_c'] ?? '';
                $optD = $rowData['option_d'] ?? '';
                $correctAns = strtolower(trim($rowData['correct_answer'] ?? 'a'));
                $weight = (int)($rowData['weight'] ?? 1);
                $explanation = $rowData['explanation'] ?? null;

                $options = array_values(array_filter([
                    ['id' => 'a', 'text' => $optA],
                    ['id' => 'b', 'text' => $optB],
                    ['id' => 'c', 'text' => $optC],
                    ['id' => 'd', 'text' => $optD],
                ], fn($o) => !empty($o['text'])));

                QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'type' => $type,
                    'question' => $qText,
                    'options' => $options,
                    'correct_answers' => [$correctAns],
                    'explanation' => $explanation,
                    'weight' => max(1, $weight),
                    'option_a' => $optA,
                    'option_b' => $optB,
                    'option_c' => $optC,
                    'option_d' => $optD,
                    'correct_answer' => $correctAns,
                ]);
                $importedCount++;
            }
        } else {
            $currentQ = null;
            $options = [];
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;

                if (preg_match('/^([A-D])[\.\)]\s*(.+)$/i', $line, $matches)) {
                    $key = strtolower($matches[1]);
                    $options[] = ['id' => $key, 'text' => trim($matches[2])];
                } elseif (preg_match('/^ANSWER:\s*([A-D])/i', $line, $matches)) {
                    $correctAns = strtolower($matches[1]);
                    if ($currentQ && !empty($options)) {
                        QuizQuestion::create([
                            'quiz_id' => $quiz->id,
                            'type' => 'single_choice',
                            'question' => $currentQ,
                            'options' => $options,
                            'correct_answers' => [$correctAns],
                            'weight' => 1,
                            'option_a' => $options[0]['text'] ?? null,
                            'option_b' => $options[1]['text'] ?? null,
                            'option_c' => $options[2]['text'] ?? null,
                            'option_d' => $options[3]['text'] ?? null,
                            'correct_answer' => $correctAns,
                        ]);
                        $importedCount++;
                    }
                    $currentQ = null;
                    $options = [];
                } else {
                    if ($currentQ === null) {
                        $currentQ = $line;
                    }
                }
            }
        }

        return $importedCount;
    }

    public function equalizeWeights(Request $request, Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);

        $targetTotal = (int)$request->input('target_total', 100);
        if ($targetTotal < 1) {
            $targetTotal = 100;
        }

        $questions = $quiz->questions;
        $count = $questions->count();

        if ($count === 0) {
            return back()->with('error', 'Kuis ini belum memiliki soal untuk dibobotkan.');
        }

        $baseWeight = (int)floor($targetTotal / $count);
        $remainder = $targetTotal % $count;

        foreach ($questions as $index => $question) {
            $assignedWeight = $baseWeight + ($index < $remainder ? 1 : 0);
            $question->update(['weight' => max(1, $assignedWeight)]);
        }

        $avgStr = round($targetTotal / $count, 1);
        $this->syncChildPostTests($quiz);

        return back()->with('success', "Berhasil meratakan bobot {$count} soal menjadi Total Nilai Maksimum {$targetTotal} Poin (Rata-rata ~{$avgStr} poin per soal)!");
    }

    private function syncChildPostTests(Quiz $quiz): void
    {
        if ($quiz->type === 'pre_test') {
            $childPostTests = Quiz::where('parent_quiz_id', $quiz->id)->get();
            foreach ($childPostTests as $postTest) {
                $postTest->syncQuestionsFromParent();
            }
        }
    }
}
