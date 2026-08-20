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

        $selectedCourseId = $request->input('course_id');
        $selectedCollectionId = $request->input('collection_id');
        $selectedCategory = $request->input('category');
        $selectedType = $request->input('type');
        $selectedDifficulty = $request->input('difficulty');
        $selectedStatus = $request->input('status');
        $selectedCreatorId = $request->input('created_by');
        $search = $request->input('search');

        $query = QuestionBank::with(['course', 'collection', 'creator', 'reviewer']);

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

        return view('pages.dosen.question-banks.index', compact(
            'questionBanks',
            'courses',
            'collections',
            'categories',
            'quizzes',
            'creators',
            'stats',
            'selectedCourseId',
            'selectedCollectionId',
            'selectedCategory',
            'selectedType',
            'selectedDifficulty',
            'selectedStatus',
            'selectedCreatorId',
            'search'
        ));
    }

    public function store(Request $request)
    {
        $type = $request->input('type', 'single_choice');

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'collection_id' => ['nullable', 'exists:question_bank_collections,id'],
            'category' => ['required', 'string', 'max:255'],
            'difficulty' => ['required', 'in:mudah,sedang,sulit'],
            'status' => ['nullable', 'in:draft,needs_review,approved,archived'],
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

        QuestionBank::create([
            'course_id' => $validated['course_id'],
            'collection_id' => $validated['collection_id'] ?? null,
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

        return back()->with('success', 'Soal baru berhasil ditambahkan ke Bank Soal!');
    }

    public function update(Request $request, QuestionBank $questionBank)
    {
        $type = $request->input('type', $questionBank->type ?? 'single_choice');

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'collection_id' => ['nullable', 'exists:question_bank_collections,id'],
            'category' => ['required', 'string', 'max:255'],
            'difficulty' => ['required', 'in:mudah,sedang,sulit'],
            'status' => ['nullable', 'in:draft,needs_review,approved,archived'],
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

        $questionBank->update([
            'course_id' => $validated['course_id'],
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
