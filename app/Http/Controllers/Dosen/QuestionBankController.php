<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\QuestionBank;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;

class QuestionBankController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::orderBy('name')->get();

        $selectedCourseId = $request->input('course_id');
        $selectedCategory = $request->input('category');
        $selectedType = $request->input('type');
        $selectedDifficulty = $request->input('difficulty');
        $search = $request->input('search');

        $query = QuestionBank::with('course');

        if ($selectedCourseId) {
            $query->where('course_id', $selectedCourseId);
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

        if ($search) {
            $query->where('question', 'like', "%{$search}%");
        }

        $questionBanks = $query->latest()->paginate(12)->withQueryString();

        // Get distinct categories for filtering
        $categories = QuestionBank::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->orderBy('category')
            ->pluck('category');

        // Get available quizzes for "Salin ke Kuis" modal
        $quizzes = Quiz::with('meeting.course')->latest()->get();

        $stats = [
            'total' => QuestionBank::count(),
            'single_choice' => QuestionBank::where('type', 'single_choice')->count(),
            'multiple_choice' => QuestionBank::where('type', 'multiple_choice')->count(),
            'true_false' => QuestionBank::where('type', 'true_false')->count(),
            'essay' => QuestionBank::where('type', 'essay')->count(),
            'short_answer' => QuestionBank::where('type', 'short_answer')->count(),
        ];

        return view('pages.dosen.question-banks.index', compact(
            'questionBanks',
            'courses',
            'categories',
            'quizzes',
            'stats',
            'selectedCourseId',
            'selectedCategory',
            'selectedType',
            'selectedDifficulty',
            'search'
        ));
    }

    public function store(Request $request)
    {
        $type = $request->input('type', 'single_choice');

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'category' => ['required', 'string', 'max:255'],
            'difficulty' => ['required', 'in:mudah,sedang,sulit'],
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
            'category' => $validated['category'],
            'difficulty' => $validated['difficulty'],
            'type' => $type,
            'question' => $validated['question'],
            'options' => $options,
            'correct_answers' => $correctAnswers,
            'explanation' => $validated['explanation'] ?? null,
            'weight' => $validated['weight'] ?? 5,
        ]);

        return back()->with('success', 'Soal baru berhasil ditambahkan ke Bank Soal!');
    }

    public function update(Request $request, QuestionBank $questionBank)
    {
        $type = $request->input('type', $questionBank->type ?? 'single_choice');

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'category' => ['required', 'string', 'max:255'],
            'difficulty' => ['required', 'in:mudah,sedang,sulit'],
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
            'category' => $validated['category'],
            'difficulty' => $validated['difficulty'],
            'type' => $type,
            'question' => $validated['question'],
            'options' => $options,
            'correct_answers' => $correctAnswers,
            'explanation' => $validated['explanation'] ?? null,
            'weight' => $validated['weight'] ?? 5,
        ]);

        return back()->with('success', 'Soal Bank Soal berhasil diperbarui!');
    }

    public function destroy(QuestionBank $questionBank)
    {
        $questionBank->delete();

        return back()->with('success', 'Soal berhasil dihapus dari Bank Soal.');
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
            $copiedCount++;
        }

        return back()->with('success', "Berhasil menyalin {$copiedCount} soal dari Bank Soal ke Kuis \"{$quiz->title}\"!");
    }

    /**
     * Import questions from a Quiz into Question Bank
     */
    public function importFromQuiz(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => ['required', 'exists:quizzes,id'],
            'course_id' => ['required', 'exists:courses,id'],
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
                'category' => $validated['category'],
                'difficulty' => $validated['difficulty'],
                'type' => $qq->type ?? 'single_choice',
                'question' => $qq->question,
                'options' => $qq->formatted_options,
                'correct_answers' => $qq->formatted_correct_answers,
                'explanation' => $qq->explanation,
                'weight' => $qq->weight ?? 5,
            ]);
            $importedCount++;
        }

        return back()->with('success', "Berhasil mengimpor {$importedCount} soal dari Kuis \"{$quiz->title}\" ke Bank Soal!");
    }
}
