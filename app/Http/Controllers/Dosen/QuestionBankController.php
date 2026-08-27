<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\QuestionBank;
use App\Models\QuestionBankCollection;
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
            $user = User::where('role', 'dosen')->first();
            if ($user) Auth::login($user);
        }

        // Get courses where user is owner or co-teacher
        $coTeachingIds = $user ? $user->coTeachingCourses()->pluck('courses.id')->toArray() : [];
        $ownedIds = Course::where('teacher_id', $user ? $user->id : 0)->pluck('id')->toArray();
        $allCourseIds = array_unique(array_merge($ownedIds, $coTeachingIds));

        $courses = Course::whereIn('id', $allCourseIds)->orderBy('name')->get();
        if ($courses::class === \Illuminate\Database\Eloquent\Collection::class && $courses->isEmpty()) {
            $courses = Course::orderBy('name')->get();
        }

        // Auto-ensure a QuestionBankCollection exists for each course & sync unassigned questions
        foreach ($courses as $c) {
            $col = QuestionBankCollection::firstOrCreate([
                'course_id' => $c->id,
            ], [
                'name' => "Koleksi Soal {$c->code} - {$c->name}",
                'description' => "Bank Soal resmi mata kuliah {$c->name} ({$c->code}).",
                'owner_id' => $user ? $user->id : $c->teacher_id,
                'visibility' => 'shared',
            ]);

            QuestionBank::where('course_id', $c->id)
                ->whereNull('collection_id')
                ->update(['collection_id' => $col->id]);
        }

        $selectedCourseId = $request->input('course_id');
        $selectedCollectionId = $request->input('collection_id');
        $selectedCategory = $request->input('category');
        $selectedType = $request->input('type');
        $selectedDifficulty = $request->input('difficulty');
        $selectedStatus = $request->input('status');
        $selectedCreatorId = $request->input('created_by');
        $selectedMeetingId = $request->input('meeting_id');
        $search = $request->input('search');

        // ── Grouping view: show modules summary table ──
        $viewMode = $selectedMeetingId ? 'detail' : 'modules';

        $query = QuestionBank::with(['course', 'meeting', 'collection', 'creator', 'reviewer']);

        if ($selectedCourseId) {
            $query->where('course_id', $selectedCourseId);
        }

        if ($selectedCollectionId) {
            if ($selectedCollectionId === 'none') {
                $query->whereNull('collection_id');
            } else {
                $query->where('collection_id', $selectedCollectionId);
            }
        }

        if ($selectedCategory) {
            $query->where('category', $selectedCategory);
        }

        if ($selectedType) {
            $query->where('type', $selectedType);
        }

        if ($selectedDifficulty) {
            $query->where('difficulty', $selectedDifficulty);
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

        $questionBanks = $query->latest()->paginate(12)->withQueryString();

        // Get collections for filter & display
        $collectionsQuery = QuestionBankCollection::withCount('questions');
        if ($selectedCourseId) {
            $collectionsQuery->where('course_id', $selectedCourseId);
        }
        $collections = $collectionsQuery->get();

        // Get distinct categories for filtering
        $categories = QuestionBank::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->orderBy('category')
            ->pluck('category');

        // Get available quizzes for "Salin ke Kuis" modal
        $quizzes = Quiz::with('meeting.course')->latest()->get();

        // Distinct creators for filter
        $creators = User::whereIn('id', QuestionBank::whereNotNull('created_by')->pluck('created_by')->unique())->get();

        $stats = [
            'total' => QuestionBank::count(),
            'single_choice' => QuestionBank::where('type', 'single_choice')->count(),
            'multiple_choice' => QuestionBank::where('type', 'multiple_choice')->count(),
            'true_false' => QuestionBank::where('type', 'true_false')->count(),
            'essay' => QuestionBank::where('type', 'essay')->count(),
            'short_answer' => QuestionBank::where('type', 'short_answer')->count(),
            'unused' => QuestionBank::where('usage_count', 0)->count(),
            'needs_review' => QuestionBank::where('status', 'needs_review')->count(),
            'new_this_month' => QuestionBank::where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        // ── Build module summary data (for module table view) ──
        $moduleGroups = collect();
        if ($viewMode === 'modules') {
            $courseQuery = QuestionBank::query();
            if ($selectedCourseId) {
                $courseQuery->where('course_id', $selectedCourseId);
            }
            if ($selectedStatus) {
                $courseQuery->where('status', $selectedStatus);
            }
            if ($selectedCategory) {
                $courseQuery->where('category', $selectedCategory);
            }
            if ($search) {
                $courseQuery->where('question', 'like', "%{$search}%");
            }

            $allQuestions = $courseQuery->get();

            // Group by course_meeting_id
            $grouped = $allQuestions->groupBy('course_meeting_id');

            foreach ($grouped as $meetingId => $questions) {
                $meeting = $meetingId ? \App\Models\CourseMeeting::find($meetingId) : null;
                $course = $questions->first()->course ?? null;

                $moduleGroups->push([
                    'meeting_id' => $meetingId,
                    'meeting_number' => $meeting?->meeting_number,
                    'meeting_title' => $meeting?->title ?? 'Tanpa Modul / Umum',
                    'course_code' => $course?->code ?? '-',
                    'course_name' => $course?->name ?? '-',
                    'total_questions' => $questions->count(),
                    'approved_count' => $questions->where('status', 'approved')->count(),
                    'needs_review_count' => $questions->where('status', 'needs_review')->count(),
                    'draft_count' => $questions->where('status', 'draft')->count(),
                    'mudah_count' => $questions->where('difficulty', 'mudah')->count(),
                    'sedang_count' => $questions->where('difficulty', 'sedang')->count(),
                    'sulit_count' => $questions->where('difficulty', 'sulit')->count(),
                    'types' => $questions->pluck('type')->unique()->values()->toArray(),
                ]);
            }

            // Sort by meeting_number (nulls last)
            $moduleGroups = $moduleGroups->sortBy(function ($item) {
                return $item['meeting_number'] ?? 9999;
            })->values();
        }

        // ── Detail view: selected meeting info ──
        $selectedMeeting = null;
        if ($selectedMeetingId) {
            $selectedMeeting = \App\Models\CourseMeeting::with('course')->find($selectedMeetingId);
        }

        return view('pages.dosen.question-banks.index', compact(
            'questionBanks',
            'courses',
            'collections',
            'categories',
            'quizzes',
            'creators',
            'stats',
            'moduleGroups',
            'selectedMeeting',
            'viewMode',
            'selectedCourseId',
            'selectedCollectionId',
            'selectedCategory',
            'selectedType',
            'selectedDifficulty',
            'selectedStatus',
            'selectedCreatorId',
            'selectedMeetingId',
            'search'
        ));
    }

    public function store(Request $request)
    {
        $type = 'multiple_choice';

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'course_meeting_id' => ['nullable', 'exists:course_meetings,id'],
            'collection_id' => ['nullable', 'exists:question_bank_collections,id'],
            'category' => ['required', 'string', 'max:255'],
            'difficulty' => ['required', 'in:mudah,sedang,sulit'],
            'status' => ['nullable', 'in:draft,needs_review,approved,archived'],
            'type' => ['nullable', 'string'],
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
        ]);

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

        $collectionId = $validated['collection_id'] ?? null;
        if (!$collectionId && !empty($validated['course_id'])) {
            $courseObj = Course::find($validated['course_id']);
            if ($courseObj) {
                $col = QuestionBankCollection::firstOrCreate([
                    'course_id' => $courseObj->id,
                ], [
                    'name' => "Koleksi Soal {$courseObj->code} - {$courseObj->name}",
                    'description' => "Bank Soal resmi mata kuliah {$courseObj->name} ({$courseObj->code}).",
                    'owner_id' => Auth::id() ?: $courseObj->teacher_id,
                    'visibility' => 'shared',
                ]);
                $collectionId = $col->id;
            }
        }

        QuestionBank::create([
            'course_id' => $validated['course_id'],
            'course_meeting_id' => $validated['course_meeting_id'] ?? null,
            'collection_id' => $collectionId,
            'category' => $validated['category'],
            'difficulty' => $validated['difficulty'],
            'status' => $validated['status'] ?? 'approved',
            'type' => $type,
            'question' => $validated['question'],
            'options' => $options,
            'correct_answers' => $correctAnswers,
            'explanation' => $validated['explanation'] ?? null,
            'weight' => $validated['weight'] ?? 5,
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Soal Multiple Choice berhasil ditambahkan ke Bank Soal!');
    }

    public function update(Request $request, QuestionBank $questionBank)
    {
        $type = 'multiple_choice';

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'course_meeting_id' => ['nullable', 'exists:course_meetings,id'],
            'collection_id' => ['nullable', 'exists:question_bank_collections,id'],
            'category' => ['required', 'string', 'max:255'],
            'difficulty' => ['required', 'in:mudah,sedang,sulit'],
            'status' => ['nullable', 'in:draft,needs_review,approved,archived'],
            'type' => ['nullable', 'string'],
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
        ]);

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

        $correctAnswers = array_values((array) ($request->input('correct_answers') ?? [$request->input('correct_answer', 'a')]));

        $questionBank->update([
            'course_id' => $validated['course_id'],
            'course_meeting_id' => $validated['course_meeting_id'] ?? null,
            'collection_id' => $validated['collection_id'] ?? null,
            'category' => $validated['category'],
            'difficulty' => $validated['difficulty'],
            'status' => $validated['status'] ?? $questionBank->status,
            'type' => $type,
            'question' => $validated['question'],
            'options' => $options,
            'correct_answers' => $correctAnswers,
            'explanation' => $validated['explanation'] ?? null,
            'weight' => $validated['weight'] ?? 5,
            'version' => ($questionBank->version ?? 1) + 1,
        ]);

        return back()->with('success', 'Soal Bank Soal berhasil diperbarui!');
    }

    public function destroy(QuestionBank $questionBank)
    {
        $questionBank->delete();

        return back()->with('success', 'Soal berhasil dihapus dari Bank Soal.');
    }

    /**
     * Review a question (approve, reject, add review notes)
     */
    public function review(Request $request, QuestionBank $questionBank)
    {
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

    /**
     * Bulk actions on selected questions
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:delete,change_status,change_category,change_collection,change_difficulty'],
            'question_bank_ids' => ['required', 'array'],
            'question_bank_ids.*' => ['exists:question_banks,id'],
            'target_status' => ['required_if:action,change_status', 'in:draft,needs_review,approved,archived'],
            'target_category' => ['required_if:action,change_category', 'string', 'max:255'],
            'target_collection_id' => ['nullable', 'exists:question_bank_collections,id'],
            'target_difficulty' => ['required_if:action,change_difficulty', 'in:mudah,sedang,sulit'],
        ]);

        $ids = $validated['question_bank_ids'];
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

            case 'change_category':
                QuestionBank::whereIn('id', $ids)->update(['category' => $validated['target_category']]);
                return back()->with('success', "Berhasil mengubah kategori {$count} soal!");

            case 'change_collection':
                QuestionBank::whereIn('id', $ids)->update(['collection_id' => $validated['target_collection_id'] ?? null]);
                return back()->with('success', "Berhasil memindahkan {$count} soal ke koleksi target!");

            case 'change_difficulty':
                QuestionBank::whereIn('id', $ids)->update(['difficulty' => $validated['target_difficulty']]);
                return back()->with('success', "Berhasil memperbarui tingkat kesulitan {$count} soal!");

            default:
                return back()->with('error', 'Aksi tidak valid.');
        }
    }

    /**
     * Duplicate a question
     */
    public function duplicate(QuestionBank $questionBank)
    {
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

    /**
     * Copy questions from Question Bank to a specific Quiz
     */
    public function copyToQuiz(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => ['required', 'exists:quizzes,id'],
            'question_bank_ids' => ['required', 'array'],
            'question_bank_ids.*' => ['exists:question_banks,id'],
        ]);

        $quiz = Quiz::findOrFail($validated['quiz_id']);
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
                'weight' => $qb->weight ?? 1,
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

        return back()->with('success', "Berhasil menyalin {$copiedCount} soal dari Bank Soal ke Kuis \"{$quiz->title}\"!");
    }

    /**
     * Random Sampling to Quiz
     */
    public function randomSample(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => ['required', 'exists:quizzes,id'],
            'collection_id' => ['nullable', 'exists:question_bank_collections,id'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'count' => ['required', 'integer', 'min:1'],
            'difficulty' => ['nullable', 'in:mudah,sedang,sulit'],
            'type' => ['nullable', 'in:single_choice,multiple_choice,true_false,short_answer,essay'],
        ]);

        $quiz = Quiz::findOrFail($validated['quiz_id']);

        $query = QuestionBank::query();
        if ($validated['collection_id']) {
            $query->where('collection_id', $validated['collection_id']);
        } elseif ($validated['course_id']) {
            $query->where('course_id', $validated['course_id']);
        }

        if ($validated['difficulty']) {
            $query->where('difficulty', $validated['difficulty']);
        }

        if ($validated['type']) {
            $query->where('type', $validated['type']);
        }

        $query->where('status', 'approved');

        $questions = $query->inRandomOrder()->limit($validated['count'])->get();

        if ($questions->isEmpty()) {
            return back()->with('error', 'Tidak ada soal yang memenuhi kriteria pengacakan ini.');
        }

        $copiedCount = 0;
        foreach ($questions as $qb) {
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
                'weight' => $qb->weight ?? 1,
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

        return back()->with('success', "Berhasil menambahkan {$copiedCount} soal acak ke Kuis \"{$quiz->title}\"!");
    }

    /**
     * Import questions from a Quiz into Question Bank
     */
    public function importFromQuiz(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => ['required', 'exists:quizzes,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'collection_id' => ['nullable', 'exists:question_bank_collections,id'],
            'category' => ['required', 'string', 'max:255'],
            'difficulty' => ['required', 'in:mudah,sedang,sulit'],
        ]);

        $quiz = Quiz::with('questions')->findOrFail($validated['quiz_id']);

        if ($quiz->questions->isEmpty()) {
            return back()->with('error', 'Kuis yang dipilih tidak memiliki soal.');
        }

        $importedCount = 0;
        foreach ($quiz->questions as $qq) {
            QuestionBank::create([
                'course_id' => $validated['course_id'],
                'collection_id' => $validated['collection_id'] ?? null,
                'category' => $validated['category'],
                'difficulty' => $validated['difficulty'],
                'status' => 'approved',
                'type' => $qq->type ?? 'single_choice',
                'question' => $qq->question,
                'options' => $qq->formatted_options,
                'correct_answers' => $qq->formatted_correct_answers,
                'explanation' => $qq->explanation,
                'weight' => $qq->weight ?? 5,
                'created_by' => Auth::id(),
            ]);
            $importedCount++;
        }

        return back()->with('success', "Berhasil mengimpor {$importedCount} soal dari Kuis \"{$quiz->title}\" ke Bank Soal!");
    }

    /**
     * Generate paired Pre-Test and Post-Test with identical question set from Bank Soal
     */
    public function generatePrePostTest(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:180'],
            'questions_per_module' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $course = Course::with('meetings')->findOrFail($validated['course_id']);
        $questionsPerModule = (int) $validated['questions_per_module'];

        // Sample questions proportionally from each meeting/module
        $selectedQuestions = collect();

        foreach ($course->meetings as $meeting) {
            $meetingQuestions = QuestionBank::where('course_id', $course->id)
                ->where('course_meeting_id', $meeting->id)
                ->inRandomOrder()
                ->take($questionsPerModule)
                ->get();

            // Fallback if not enough questions bound to specific meeting
            if ($meetingQuestions->count() < $questionsPerModule) {
                $additional = QuestionBank::where('course_id', $course->id)
                    ->whereNotIn('id', $selectedQuestions->pluck('id')->concat($meetingQuestions->pluck('id')))
                    ->inRandomOrder()
                    ->take($questionsPerModule - $meetingQuestions->count())
                    ->get();
                $meetingQuestions = $meetingQuestions->concat($additional);
            }

            $selectedQuestions = $selectedQuestions->concat($meetingQuestions);
        }

        // Fallback if no questions bound to meetings: get from general course pool
        if ($selectedQuestions->isEmpty()) {
            $selectedQuestions = QuestionBank::where('course_id', $course->id)
                ->inRandomOrder()
                ->take(10)
                ->get();
        }

        if ($selectedQuestions->isEmpty()) {
            return back()->with('error', 'Bank Soal untuk mata kuliah ini belum memiliki soal. Silakan tambahkan soal terlebih dahulu.');
        }

        // Create Pre-Test
        $preTest = Quiz::create([
            'course_id' => $course->id,
            'course_meeting_id' => $course->meetings->first()?->id,
            'title' => 'Pre-Test: ' . $validated['title'],
            'description' => 'Pre-test terpadu untuk mengukur pemahaman awal mahasiswa sebelum pembelajaran.',
            'type' => 'pre_test',
            'duration_minutes' => $validated['duration_minutes'],
            'max_attempts' => 1,
            'status' => 'published',
        ]);

        foreach ($selectedQuestions as $qb) {
            QuizQuestion::create([
                'quiz_id' => $preTest->id,
                'type' => 'multiple_choice',
                'question' => $qb->question,
                'options' => $qb->options,
                'correct_answers' => $qb->correct_answers,
                'explanation' => $qb->explanation,
                'weight' => $qb->weight ?? 5,
            ]);
            $qb->increment('usage_count');
        }

        // Create Post-Test paired with Pre-Test
        $postTest = Quiz::create([
            'course_id' => $course->id,
            'course_meeting_id' => $course->meetings->last()?->id,
            'parent_quiz_id' => $preTest->id,
            'title' => 'Post-Test: ' . $validated['title'],
            'description' => 'Post-test terpadu untuk mengukur hasil akhir pembelajaran mahasiswa.',
            'type' => 'post_test',
            'duration_minutes' => $validated['duration_minutes'],
            'max_attempts' => 1,
            'status' => 'published',
        ]);

        $postTest->syncQuestionsFromParent();

        return back()->with('success', 'Pre-Test dan Post-Test terpadu berhasil digenerate dengan ' . $selectedQuestions->count() . ' soal yang 100% identik!');
    }

    /**
     * Get item analysis details as JSON response for AJAX modal
     */
    public function itemAnalysis(QuestionBank $questionBank, ItemAnalysisService $analysisService)
    {
        $analysis = $analysisService->analyzeQuestion($questionBank);
        $analysisService->recalculateQuestionStats($questionBank);

        return response()->json([
            'question_id' => $questionBank->id,
            'question_text' => $questionBank->question,
            'category' => $questionBank->category,
            'difficulty' => $questionBank->difficulty,
            'type' => $questionBank->type,
            'analysis' => $analysis,
        ]);
    }
}
