<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseMeeting;
use App\Models\QuestionBank;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\User;
use App\Services\ItemAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionBankController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        // Get courses where user is owner or co-teacher with question bank & meeting counts
        $allCourseIds = $user->getAllTeachingCourseIds();

        $coursesQuery = Course::with(['teacher', 'meetings'])
            ->withCount([
                'meetings',
                'questionBanks',
                'questionBanks as approved_question_banks_count' => function ($q) {
                    $q->where('status', 'approved');
                },
                'questionBanks as needs_review_question_banks_count' => function ($q) {
                    $q->where('status', 'needs_review');
                }
            ])
            ->orderBy('name');

        if (!empty($allCourseIds)) {
            $courses = (clone $coursesQuery)->whereIn('id', $allCourseIds)->get();
        } else {
            $courses = collect();
        }

        $selectedCourseId = $request->input('course_id');
        if ($selectedCourseId && !in_array((int)$selectedCourseId, array_map('intval', $allCourseIds))) {
            abort(403, 'Anda tidak memiliki akses ke mata kuliah ini.');
        }

        $selectedType = $request->input('type');
        $selectedStatus = $request->input('status');
        $selectedCreatorId = $request->input('created_by');
        $selectedMeetingId = $request->input('meeting_id');
        $search = $request->input('search');

        $selectedCourse = $selectedCourseId ? $courses->firstWhere('id', $selectedCourseId) : null;

        $query = QuestionBank::whereIn('course_id', $allCourseIds)->with(['course', 'meeting', 'creator', 'reviewer']);

        if ($selectedCourseId) {
            $query->where('course_id', $selectedCourseId);
        }

        if ($selectedMeetingId) {
            if ($selectedMeetingId === 'none') {
                $query->whereNull('course_meeting_id');
            } else {
                $query->where('course_meeting_id', $selectedMeetingId);
            }
        }

        if ($selectedType) {
            $query->where('type', $selectedType);
        }

        if ($selectedStatus) {
            $query->where('status', $selectedStatus);
        }

        if ($selectedCreatorId) {
            $query->where('created_by', $selectedCreatorId);
        }

        if ($search) {
            $query->where('question', 'like', "%{$search}%");
        }

        $questionBanks = $query->latest()->paginate(15)->withQueryString();

        // Get meetings from already loaded courses collection
        if ($selectedCourse) {
            $meetings = $selectedCourse->meetings->sortBy('meeting_number')->values();
        } else {
            $meetings = $courses->pluck('meetings')->flatten()->sortBy('meeting_number')->values();
        }

        // Get available quizzes for "Salin ke Kuis" modal (with eager loaded meeting and course)
        $quizzes = !empty($allCourseIds)
            ? Quiz::whereIn('course_id', $allCourseIds)->with(['meeting.course'])->withCount('attempts')->latest()->get()
            : collect();

        // Distinct creators for filter (reusing loaded teachers and creators)
        $creatorIds = !empty($allCourseIds)
            ? QuestionBank::whereIn('course_id', $allCourseIds)->whereNotNull('created_by')->pluck('created_by')->unique()->filter()
            : collect();

        $loadedUsers = $courses->pluck('teacher')->concat($questionBanks->pluck('creator'))->filter()->keyBy('id');
        $missingUserIds = $creatorIds->diff($loadedUsers->keys());
        if ($missingUserIds->isNotEmpty()) {
            $missingUsers = User::whereIn('id', $missingUserIds)->get();
            $creators = $loadedUsers->values()->concat($missingUsers)->unique('id')->values();
        } else {
            $creators = $loadedUsers->unique('id')->values();
        }

        $statsQuery = QuestionBank::whereIn('course_id', $allCourseIds);
        if ($selectedCourseId) {
            $statsQuery->where('course_id', $selectedCourseId);
        }

        $statsRaw = (clone $statsQuery)
            ->selectRaw('
                count(*) as total,
                SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = "needs_review" THEN 1 ELSE 0 END) as needs_review,
                SUM(CASE WHEN status = "draft" THEN 1 ELSE 0 END) as draft
            ')
            ->first();

        $stats = [
            'total' => (int) ($statsRaw->total ?? 0),
            'approved' => (int) ($statsRaw->approved ?? 0),
            'needs_review' => (int) ($statsRaw->needs_review ?? 0),
            'draft' => (int) ($statsRaw->draft ?? 0),
            'total_meetings' => $selectedCourse ? $selectedCourse->meetings_count : (!empty($allCourseIds) ? \App\Models\CourseMeeting::whereIn('course_id', $allCourseIds)->count() : 0),
        ];

        $selectedMeeting = null;
        if ($selectedMeetingId && $selectedMeetingId !== 'none') {
            $selectedMeeting = \App\Models\CourseMeeting::with('course')->find($selectedMeetingId);
        }

        $qbMeetingCounts = !empty($allCourseIds)
            ? QuestionBank::whereIn('course_id', $allCourseIds)
                ->whereNotNull('course_meeting_id')
                ->selectRaw('course_meeting_id, count(*) as total')
                ->groupBy('course_meeting_id')
                ->pluck('total', 'course_meeting_id')
                ->toArray()
            : [];

        $qbGeneralCounts = !empty($allCourseIds)
            ? QuestionBank::whereIn('course_id', $allCourseIds)
                ->whereNull('course_meeting_id')
                ->selectRaw('course_id, count(*) as total')
                ->groupBy('course_id')
                ->pluck('total', 'course_id')
                ->toArray()
            : [];

        $coursesData = $courses->map(function($c) use ($qbGeneralCounts, $qbMeetingCounts) {
            $generalCount = $qbGeneralCounts[$c->id] ?? 0;
            return [
                'id' => (string)$c->id,
                'code' => $c->code,
                'name' => $c->name,
                'general_questions_count' => $generalCount,
                'meetings' => $c->meetings->map(fn($m) => [
                    'id' => (string)$m->id,
                    'meeting_number' => $m->meeting_number,
                    'title' => $m->title,
                    'questions_count' => $qbMeetingCounts[$m->id] ?? 0,
                ])->values()->toArray()
            ];
        })->values()->toArray();

        $quizzesData = $quizzes->map(function($q) {
            $courseId = $q->course_id ?? ($q->meeting->course_id ?? null);
            $typeLabel = match($q->type) {
                'pre_test' => 'PRE-TEST',
                'post_test' => 'POST-TEST',
                default => ($q->meeting ? 'MODUL ' . $q->meeting->meeting_number : 'KUIS GENERAL')
            };

            $hasAttempts = ($q->attempts_count ?? $q->attempts()->count()) > 0;
            $statusLabel = $hasAttempts ? '🔒 Terkunci (Sudah Ada Pengerjaan)' : ($q->status === 'published' ? 'Published' : 'Belum Dipublish / Draft');

            return [
                'id' => (string)$q->id,
                'course_id' => (string)$courseId,
                'course_meeting_id' => (string)($q->course_meeting_id ?? ''),
                'title' => $q->title,
                'type' => $q->type,
                'type_label' => $typeLabel,
                'status' => $q->status,
                'has_attempts' => $hasAttempts,
                'attempts_count' => $q->attempts_count ?? 0,
                'meeting_number' => $q->meeting ? $q->meeting->meeting_number : null,
                'display_label' => "[{$typeLabel}] {$q->title}" . ($q->meeting ? " (Pertemuan {$q->meeting->meeting_number})" : '') . " — ({$statusLabel})",
            ];
        })->values()->toArray();

        return view('pages.dosen.question-banks.index', compact(
            'questionBanks',
            'courses',
            'coursesData',
            'quizzesData',
            'selectedCourse',
            'meetings',
            'quizzes',
            'creators',
            'stats',
            'selectedMeeting',
            'selectedCourseId',
            'selectedType',
            'selectedStatus',
            'selectedCreatorId',
            'selectedMeetingId',
            'search'
        ));
    }

    private function authorizeCourseAccess(int $courseId): void
    {
        if (!Auth::check()) {
            abort(403);
        }
        $user = Auth::user();
        $allCourseIds = array_map('intval', $user->getAllTeachingCourseIds());
        if (!in_array((int)$courseId, $allCourseIds, true)) {
            abort(403, 'Anda tidak memiliki akses ke mata kuliah ini.');
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'course_meeting_id' => ['required', 'exists:course_meetings,id'],
            'status' => ['nullable', 'in:draft,needs_review,approved,archived'],
            'type' => ['nullable', 'string'],
            'question' => ['required', 'string'],
            'explanation' => ['nullable', 'string'],
            'options_text' => ['nullable', 'array'],
            'options_text.*' => ['nullable', 'string'],
            'option_a' => ['nullable', 'string'],
            'option_b' => ['nullable', 'string'],
            'option_c' => ['nullable', 'string'],
            'option_d' => ['nullable', 'string'],
            'correct_answer' => ['nullable', 'string'],
            'correct_answers' => ['nullable', 'array'],
        ]);

        $this->authorizeCourseAccess((int) $validated['course_id']);

        $type = 'single_choice';

        $options = [];
        if (!empty($request->options_text)) {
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

        $correctAnswerKey = strtolower((string)$request->input('correct_answer', 'a'));
        $correctAnswers = [$correctAnswerKey];

        QuestionBank::updateOrCreate([
            'course_id' => $validated['course_id'],
            'question' => $validated['question'],
        ], [
            'course_meeting_id' => $validated['course_meeting_id'] ?? null,
            'status' => $validated['status'] ?? 'approved',
            'type' => 'single_choice',
            'options' => $options,
            'correct_answers' => $correctAnswers,
            'explanation' => $validated['explanation'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Soal berhasil ditambahkan ke Bank Soal!');
    }

    public function update(Request $request, QuestionBank $questionBank)
    {
        $this->authorizeCourseAccess($questionBank->course_id);

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'course_meeting_id' => ['required', 'exists:course_meetings,id'],
            'status' => ['nullable', 'in:draft,needs_review,approved,archived'],
            'type' => ['nullable', 'string'],
            'question' => ['required', 'string'],
            'explanation' => ['nullable', 'string'],
            'options_text' => ['nullable', 'array'],
            'options_text.*' => ['nullable', 'string'],
            'option_a' => ['nullable', 'string'],
            'option_b' => ['nullable', 'string'],
            'option_c' => ['nullable', 'string'],
            'option_d' => ['nullable', 'string'],
            'correct_answer' => ['nullable', 'string'],
            'correct_answers' => ['nullable', 'array'],
        ]);

        $this->authorizeCourseAccess((int) $validated['course_id']);

        $options = [];
        if (!empty($request->options_text)) {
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

        $correctAnswerKey = strtolower((string)$request->input('correct_answer', 'a'));
        $correctAnswers = [$correctAnswerKey];

        $questionBank->update([
            'course_id' => $validated['course_id'],
            'course_meeting_id' => $validated['course_meeting_id'] ?? null,
            'status' => $validated['status'] ?? $questionBank->status,
            'type' => 'single_choice',
            'question' => $validated['question'],
            'options' => $options,
            'correct_answers' => $correctAnswers,
            'explanation' => $validated['explanation'] ?? null,
            'version' => ($questionBank->version ?? 1) + 1,
        ]);

        return back()->with('success', 'Soal Bank Soal berhasil diperbarui!');
    }

    public function destroy(QuestionBank $questionBank)
    {
        $this->authorizeCourseAccess($questionBank->course_id);

        $questionBank->delete();

        return back()->with('success', 'Soal berhasil dihapus dari Bank Soal.');
    }

    public function review(Request $request, QuestionBank $questionBank)
    {
        $this->authorizeCourseAccess($questionBank->course_id);

        $validated = $request->validate([
            'status' => ['required', 'in:approved,needs_review,draft,archived'],
            'review_notes' => ['nullable', 'string'],
        ]);

        $questionBank->update([
            'status' => $validated['status'],
            'review_notes' => $validated['review_notes'] ?? null,
            'reviewed_by' => Auth::id(),
        ]);

        $statusLabel = $questionBank->status_label;
        return back()->with('success', "Status soal berhasil diperbarui menjadi \"{$statusLabel}\"!");
    }

    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:delete,change_status'],
            'question_bank_ids' => ['required', 'array'],
            'question_bank_ids.*' => ['exists:question_banks,id'],
            'target_status' => ['required_if:action,change_status', 'in:draft,needs_review,approved,archived'],
        ]);

        $ids = $validated['question_bank_ids'];
        $allowedCourseIds = array_map('intval', Auth::user()->getAllTeachingCourseIds());
        $hasUnauthorized = QuestionBank::whereIn('id', $ids)
            ->whereNotIn('course_id', $allowedCourseIds)
            ->exists();

        if ($hasUnauthorized) {
            abort(403, 'Anda tidak memiliki akses ke sebagian atau seluruh soal yang dipilih.');
        }

        $count = count($ids);

        switch ($validated['action']) {
            case 'delete':
                QuestionBank::whereIn('id', $ids)->delete();
                return back()->with('success', "Berhasil menghapus {$count} soal dari Bank Soal!");

            case 'change_status':
                QuestionBank::whereIn('id', $ids)->update([
                    'status' => $validated['target_status'],
                    'reviewed_by' => Auth::id(),
                ]);
                return back()->with('success', "Berhasil memperbarui status {$count} soal!");

            default:
                return back()->with('error', 'Aksi tidak valid.');
        }
    }

    public function duplicate(QuestionBank $questionBank)
    {
        $this->authorizeCourseAccess($questionBank->course_id);

        $newQuestion = $questionBank->replicate();
        $newQuestion->question = '[Salinan] ' . $questionBank->question;
        $newQuestion->created_by = Auth::id();
        $newQuestion->usage_count = 0;
        $newQuestion->difficulty_index = null;
        $newQuestion->discrimination_index = null;
        $newQuestion->version = 1;
        $newQuestion->created_at = now();
        $newQuestion->updated_at = now();
        $newQuestion->save();

        return back()->with('success', 'Soal berhasil diduplikasi!');
    }

    public function copyToQuiz(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => ['required', 'exists:quizzes,id'],
            'question_bank_ids' => ['required', 'array'],
            'question_bank_ids.*' => ['exists:question_banks,id'],
        ]);

        $quiz = Quiz::findOrFail($validated['quiz_id']);
        $quizCourseId = $quiz->course_id ?? $quiz->meeting?->course_id;
        if (!$quizCourseId) {
            abort(403, 'Anda tidak memiliki akses ke kuis tujuan.');
        }
        $this->authorizeCourseAccess((int) $quizCourseId);

        $allowedCourseIds = array_map('intval', Auth::user()->getAllTeachingCourseIds());
        $hasUnauthorized = QuestionBank::whereIn('id', $validated['question_bank_ids'])
            ->whereNotIn('course_id', $allowedCourseIds)
            ->exists();
        if ($hasUnauthorized) {
            abort(403, 'Anda tidak memiliki akses ke sebagian atau seluruh soal yang dipilih.');
        }

        $questionBanks = QuestionBank::whereIn('id', $validated['question_bank_ids'])->get();

        $copiedCount = 0;
        foreach ($questionBanks as $qb) {
            $formattedOptions = $qb->formatted_options;
            $optA = $formattedOptions[0]['text'] ?? null;
            $optB = $formattedOptions[1]['text'] ?? null;
            $optC = $formattedOptions[2]['text'] ?? null;
            $optD = $formattedOptions[3]['text'] ?? null;

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'type' => $qb->type,
                'question' => $qb->question,
                'options' => $qb->options,
                'correct_answers' => $qb->correct_answers,
                'explanation' => $qb->explanation,
                'weight' => 1,
                'option_a' => $optA,
                'option_b' => $optB,
                'option_c' => $optC,
                'option_d' => $optD,
                'correct_answer' => $qb->formatted_correct_answers[0] ?? 'a',
            ]);

            $qb->increment('usage_count');
            $qb->update(['last_used_at' => now()]);
            $copiedCount++;
        }

        // Auto equalize quiz question weights to sum 100
        $this->equalizeQuizWeights($quiz);

        return back()->with('success', "Berhasil menyalin {$copiedCount} soal dari Bank Soal ke Kuis \"{$quiz->title}\"!");
    }

    public function randomSample(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => ['nullable', 'exists:quizzes,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'target_type' => ['nullable', 'string', 'in:pre_test,post_test,modul_test'],
            'target_meeting_id' => ['nullable', 'exists:course_meetings,id'],
            'module_counts' => ['nullable', 'array'],
            'module_counts.*' => ['nullable', 'integer', 'min:0'],
            'count' => ['nullable', 'integer', 'min:1'],
            'type' => ['nullable', 'in:single_choice,multiple_choice,true_false,short_answer,essay'],
        ]);

        $this->authorizeCourseAccess((int) $validated['course_id']);

        $quiz = null;
        if (!empty($validated['quiz_id'])) {
            $quiz = Quiz::find($validated['quiz_id']);
            if ($quiz) {
                $quizCourseId = $quiz->course_id ?? $quiz->meeting?->course_id;
                if (!$quizCourseId) {
                    abort(403, 'Anda tidak memiliki akses ke kuis tujuan.');
                }
                $this->authorizeCourseAccess((int) $quizCourseId);
            }
        }

        if (!$quiz) {
            $courseId = $validated['course_id'];
            $targetType = $validated['target_type'] ?? 'modul_test';
            $targetMeetingId = $validated['target_meeting_id'] ?? null;

            // Search for existing quiz for this target
            $qQuery = Quiz::where('course_id', $courseId)->where('type', $targetType);
            if ($targetMeetingId) {
                $qQuery->where('course_meeting_id', $targetMeetingId);
            } else {
                $qQuery->whereNull('course_meeting_id');
            }
            $quiz = $qQuery->first();

            // Create new Quiz automatically if none exists yet
            if (!$quiz) {
                $course = Course::findOrFail($courseId);
                $meeting = $targetMeetingId ? CourseMeeting::find($targetMeetingId) : null;

                $title = match($targetType) {
                    'pre_test' => "Pre-Test - {$course->name}",
                    'post_test' => "Post-Test - {$course->name}",
                    default => ($meeting ? "Kuis Modul {$meeting->meeting_number}: {$meeting->title}" : "Kuis - {$course->name}")
                };

                $quiz = Quiz::create([
                    'course_id' => $courseId,
                    'course_meeting_id' => $targetMeetingId,
                    'title' => $title,
                    'type' => $targetType,
                    'status' => 'draft',
                    'duration_minutes' => 30,
                    'layout' => 'all_in_one',
                    'grading_method' => 'highest',
                    'shuffle_questions' => true,
                    'shuffle_options' => true,
                ]);
            }
        }

        // Lock check: Reject if students have already attempted this quiz
        if ($quiz->attempts()->count() > 0) {
            return back()->with('error', "Kuis \"{$quiz->title}\" sudah memiliki riwayat pengerjaan dari {$quiz->attempts()->count()} mahasiswa dan tidak dapat diubah atau dijadikan target Random Sampling.");
        }

        $selectedQuestions = collect();

        if (!empty($request->input('module_counts'))) {
            foreach ($request->input('module_counts') as $meetingId => $cnt) {
                $cnt = (int)$cnt;
                if ($cnt <= 0) continue;

                $qQuery = QuestionBank::query();
                if ($meetingId === 'none' || $meetingId === 'general') {
                    $qQuery->whereNull('course_meeting_id');
                } else {
                    $qQuery->where('course_meeting_id', $meetingId);
                }

                if (!empty($validated['course_id'])) {
                    $qQuery->where('course_id', $validated['course_id']);
                }

                if (!empty($validated['type'])) {
                    $qQuery->where('type', $validated['type']);
                }

                $modQuestions = $qQuery->inRandomOrder()->limit($cnt)->get();
                $selectedQuestions = $selectedQuestions->merge($modQuestions);
            }
        } else {
            $count = (int)($validated['count'] ?? 10);
            $query = QuestionBank::query();
            if (!empty($validated['course_id'])) {
                $query->where('course_id', $validated['course_id']);
            }
            if (!empty($validated['type'])) {
                $query->where('type', $validated['type']);
            }
            $selectedQuestions = $query->inRandomOrder()->limit($count)->get();
        }

        if ($selectedQuestions->isEmpty()) {
            return back()->with('error', 'Tidak ada soal yang memenuhi kriteria pengacakan ini.');
        }

        $copiedCount = 0;
        foreach ($selectedQuestions as $qb) {
            $formattedOptions = $qb->formatted_options;
            $optA = $formattedOptions[0]['text'] ?? null;
            $optB = $formattedOptions[1]['text'] ?? null;
            $optC = $formattedOptions[2]['text'] ?? null;
            $optD = $formattedOptions[3]['text'] ?? null;

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'type' => $qb->type,
                'question' => $qb->question,
                'options' => $qb->options,
                'correct_answers' => $qb->correct_answers,
                'explanation' => $qb->explanation,
                'weight' => 1,
                'option_a' => $optA,
                'option_b' => $optB,
                'option_c' => $optC,
                'option_d' => $optD,
                'correct_answer' => $qb->formatted_correct_answers[0] ?? 'a',
            ]);

            $qb->increment('usage_count');
            $qb->update(['last_used_at' => now()]);
            $copiedCount++;
        }

        // Ensure quiz status is set to 'draft' (unpublished) so lecturer configures timing first
        $quiz->update(['status' => 'draft']);

        // Auto equalize quiz question weights to sum 100
        $this->equalizeQuizWeights($quiz);

        $targetCourseId = $quiz->course_id ?? ($quiz->meeting->course_id ?? $validated['course_id']);
        $quizCtaUrl = route('dosen.courses.show', $targetCourseId);

        return back()->with('success', "Berhasil menambahkan {$copiedCount} soal acak ke Kuis \"{$quiz->title}\"! Status kuis diset ke Draf (Belum Dipublish) agar Anda dapat mengatur jadwal & waktu pengerjaan terlebih dahulu.")
                     ->with('quiz_cta_url', $quizCtaUrl)
                     ->with('quiz_cta_title', "Atur Waktu & Setting Kuis \"{$quiz->title}\"");
    }

    public function importFile(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'course_meeting_id' => ['required', 'exists:course_meetings,id'],
            'file' => ['required', 'file', 'max:5120'], // max 5MB
        ]);

        $this->authorizeCourseAccess((int) $validated['course_id']);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        $content = file_get_contents($file->getRealPath());

        $importedCount = 0;

        if (in_array($extension, ['txt', 'aiken'])) {
            $importedCount = $this->parseAikenFormat($content, $validated['course_id'], $validated['course_meeting_id'] ?? null);
        } elseif (in_array($extension, ['csv'])) {
            $importedCount = $this->parseCsvFormat($file->getRealPath(), $validated['course_id'], $validated['course_meeting_id'] ?? null);
        } else {
            return back()->with('error', 'Format file tidak didukung. Harap unggah file CSV (.csv) atau Aiken Format (.txt / .aiken).');
        }

        if ($importedCount === 0) {
            return back()->with('error', 'Tidak ada butir soal yang berhasil diimpor. Harap periksa kembali isi dan format file Anda.');
        }

        return back()->with('success', "Berhasil mengimpor {$importedCount} butir soal ke Bank Soal!");
    }

    public function downloadTemplate(Request $request)
    {
        $format = $request->input('format', 'csv');

        if ($format === 'aiken') {
            $content = "Berapakah hasil dari 2 + 3?\nA. 4\nB. 5\nC. 6\nD. 7\nANSWER: B\n\nManakah komponen utama dari mesin transmisi?\nA. Spindle\nB. Gearbox / Roda Gigi\nC. Busu\nD. Rantai\nANSWER: B\n";
            return response($content, 200, [
                'Content-Type' => 'text/plain',
                'Content-Disposition' => 'attachment; filename="template_bank_soal_aiken.txt"',
            ]);
        }

        $csvHeader = "question,option_a,option_b,option_c,option_d,correct_answer,explanation\n";
        $csvSample = "\"Berapakah hasil dari 2 + 2?\",\"3\",\"4\",\"5\",\"6\",\"b\",\"Penjumlahan sederhana 2 tambah 2 sama dengan 4\"\n\"Apa fungsi utama transmisi mesin?\",\"Mengatur kecepatan & torsi\",\"Pengereman\",\"Pendingin\",\"Pencahayaan\",\"a\",\"Fungsi utama transmisi adalah mengatur torsi dan rasio kecepatan\"\n";
        
        return response($csvHeader . $csvSample, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_bank_soal.csv"',
        ]);
    }

    protected function parseAikenFormat(string $content, int $courseId, ?int $meetingId): int
    {
        $blocks = preg_split('/\r?\n\r?\n/', trim($content));
        $imported = 0;

        foreach ($blocks as $block) {
            $lines = array_filter(array_map('trim', explode("\n", $block)));
            if (empty($lines)) continue;

            $questionLines = [];
            $options = [];
            $correctAnswer = 'a';

            foreach ($lines as $line) {
                if (preg_match('/^(ANSWER|JAWABAN):\s*([A-Za-d])/i', $line, $matches)) {
                    $correctAnswer = strtolower($matches[2]);
                } elseif (preg_match('/^([A-Z])[\.\)]\s*(.+)$/i', $line, $matches)) {
                    $optKey = strtolower($matches[1]);
                    $options[] = [
                        'id' => $optKey,
                        'text' => trim($matches[2]),
                    ];
                } else {
                    $questionLines[] = $line;
                }
            }

            $questionText = implode("\n", $questionLines);
            if (empty($questionText) || empty($options)) continue;

            $correctList = [strtolower(trim($correctAnswer ?: 'a'))];

            QuestionBank::updateOrCreate([
                'course_id' => $courseId,
                'question' => $questionText,
            ], [
                'course_meeting_id' => $meetingId,
                'status' => 'approved',
                'type' => 'single_choice',
                'options' => $options,
                'correct_answers' => $correctList,
                'created_by' => Auth::id(),
            ]);

            $imported++;
        }

        return $imported;
    }

    protected function parseCsvFormat(string $filepath, int $courseId, ?int $meetingId): int
    {
        $handle = fopen($filepath, 'r');
        if (!$handle) return 0;

        $header = fgetcsv($handle, 1000, ',');
        if (!$header) {
            fclose($handle);
            return 0;
        }

        $headerMap = array_flip(array_map(fn($h) => strtolower(trim($h)), $header));
        $imported = 0;

        while (($data = fgetcsv($handle, 2000, ',')) !== false) {
            $getCol = fn($key) => isset($headerMap[$key]) && isset($data[$headerMap[$key]]) ? trim($data[$headerMap[$key]]) : null;

            $questionText = $getCol('question') ?? $getCol('soal');
            if (!$questionText) continue;

            $optA = $getCol('option_a') ?? $getCol('opsi_a') ?? $getCol('a');
            $optB = $getCol('option_b') ?? $getCol('opsi_b') ?? $getCol('b');
            $optC = $getCol('option_c') ?? $getCol('opsi_c') ?? $getCol('c');
            $optD = $getCol('option_d') ?? $getCol('opsi_d') ?? $getCol('d');

            $options = array_values(array_filter([
                $optA ? ['id' => 'a', 'text' => $optA] : null,
                $optB ? ['id' => 'b', 'text' => $optB] : null,
                $optC ? ['id' => 'c', 'text' => $optC] : null,
                $optD ? ['id' => 'd', 'text' => $optD] : null,
            ]));

            $correctAnswer = strtolower($getCol('correct_answer') ?? $getCol('kunci') ?? 'a');
            $explanation = $getCol('explanation') ?? $getCol('pembahasan');
            $correctList = [trim($correctAnswer)];

            QuestionBank::updateOrCreate([
                'course_id' => $courseId,
                'question' => $questionText,
            ], [
                'course_meeting_id' => $meetingId,
                'status' => 'approved',
                'type' => 'single_choice',
                'options' => $options,
                'correct_answers' => $correctList,
                'explanation' => $explanation,
                'created_by' => Auth::id(),
            ]);

            $imported++;
        }

        fclose($handle);
        return $imported;
    }

    public function itemAnalysis(QuestionBank $questionBank, ItemAnalysisService $analysisService)
    {
        $this->authorizeCourseAccess($questionBank->course_id);

        $analysis = $analysisService->analyzeQuestion($questionBank);
        $analysisService->recalculateQuestionStats($questionBank);

        return response()->json([
            'question_id' => $questionBank->id,
            'question_text' => $questionBank->question,
            'type' => $questionBank->type,
            'analysis' => $analysis,
        ]);
    }

    private function equalizeQuizWeights(Quiz $quiz): void
    {
        $questions = $quiz->questions;
        $count = $questions->count();
        if ($count === 0) return;

        $targetTotal = 100;
        $baseWeight = (int)floor($targetTotal / $count);
        $remainder = $targetTotal % $count;

        foreach ($questions as $index => $question) {
            $assignedWeight = $baseWeight + ($index < $remainder ? 1 : 0);
            $question->update(['weight' => max(1, $assignedWeight)]);
        }
    }
}
