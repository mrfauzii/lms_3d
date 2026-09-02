<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function show(Request $request, Quiz $quiz)
    {
        $student = Auth::user();
        $meeting = $quiz->meeting;
        $course = $quiz->course ?: $meeting?->course;

        if (!$course) {
            abort(404, 'Course untuk ujian ini tidak ditemukan.');
        }

        // Ensure enrollment
        if (!$student->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'Anda belum terdaftar pada course ini.');
        }

        // Ensure meeting is unlocked for non-pre-tests if meeting-bound
        if ($quiz->type !== 'pre_test' && $meeting && !$meeting->isUnlockedFor($student)) {
            return redirect()->route('student.meetings.show', $meeting)
                ->with('error', 'Pertemuan ini masih terkunci. Selesaikan Pre-Test terlebih dahulu.');
        }

        // Check availability schedule
        if (!$quiz->isAvailable()) {
            return redirect()->route('student.meetings.show', $meeting)
                ->with('error', 'Kuis ini tidak tersedia atau jadwal pengerjaan telah berakhir.');
        }

        // Passcode verification
        if ($quiz->passcode) {
            $submittedPasscode = $request->input('passcode') ?? session("quiz_passcode_{$quiz->id}");
            if ($submittedPasscode === $quiz->passcode) {
                session(["quiz_passcode_{$quiz->id}" => $quiz->passcode]);
            } else {
                if ($request->isMethod('post')) {
                    return back()->with('error', 'Kata sandi kuis salah. Silakan minta kata sandi ke dosen.');
                }
                return view('pages.student.quizzes.passcode', [
                    'title' => 'Verifikasi Kata Sandi Kuis',
                    'quiz' => $quiz,
                    'meeting' => $meeting,
                    'course' => $course,
                ]);
            }
        }

        $quiz->load('questions');

        // Check for an active in_progress attempt
        $attempt = QuizAttempt::where('user_id', $student->id)
            ->where('quiz_id', $quiz->id)
            ->where('status', 'in_progress')
            ->latest()
            ->first();

        $durationSeconds = ($quiz->duration_minutes ?: 30) * 60;

        if ($attempt) {
            $startedAt = $attempt->started_at ? Carbon::parse($attempt->started_at) : now();
            $elapsedSeconds = now()->timestamp - $startedAt->timestamp;
            $remainingSeconds = $durationSeconds - $elapsedSeconds;

            // If time ran out while browser was closed, perform server auto-submit
            if ($remainingSeconds <= 0) {
                return $this->finalizeAttempt($attempt, $quiz, $attempt->user_answers ?? [], $attempt->tab_switch_count ?? 0, 'Auto-submit: Waktu pengerjaan telah habis.');
            }
        } else {
            // Check completed attempts vs max_attempts
            $completedCount = QuizAttempt::where('user_id', $student->id)
                ->where('quiz_id', $quiz->id)
                ->whereIn('status', ['completed', 'needs_grading'])
                ->count();

            $alreadyAttempted = ($quiz->max_attempts > 0 && $completedCount >= $quiz->max_attempts);

            if ($alreadyAttempted) {
                return redirect()->route('student.quizzes.review', $quiz);
            }

            // Create new in_progress attempt
            $attempt = QuizAttempt::create([
                'user_id' => $student->id,
                'quiz_id' => $quiz->id,
                'status' => 'in_progress',
                'started_at' => now(),
                'user_answers' => [],
            ]);

            $remainingSeconds = $durationSeconds;
        }

        // Randomize questions if configured
        $questions = $quiz->questions;
        if ($quiz->shuffle_questions) {
            $questions = $questions->shuffle();
        }

        return view('pages.student.quizzes.show', [
            'title' => $quiz->title,
            'quiz' => $quiz,
            'questions' => $questions,
            'meeting' => $meeting,
            'course' => $course,
            'attempt' => $attempt,
            'remainingSeconds' => max(0, $remainingSeconds),
            'alreadyAttempted' => false,
        ]);
    }

    public function autoSave(Request $request, Quiz $quiz)
    {
        $student = Auth::user();

        $attempt = QuizAttempt::where('user_id', $student->id)
            ->where('quiz_id', $quiz->id)
            ->where('status', 'in_progress')
            ->latest()
            ->first();

        if (!$attempt) {
            return response()->json(['status' => 'error', 'message' => 'No active attempt found.'], 404);
        }

        $durationSeconds = ($quiz->duration_minutes ?: 30) * 60;
        $startedAt = $attempt->started_at ? Carbon::parse($attempt->started_at) : now();
        $elapsedSeconds = now()->timestamp - $startedAt->timestamp;
        $remainingSeconds = $durationSeconds - $elapsedSeconds;

        $answers = $request->input('answers', []);
        $tabSwitchCount = (int) $request->input('tab_switch_count', 0);

        if ($remainingSeconds <= 0) {
            $this->finalizeAttempt($attempt, $quiz, $answers, $tabSwitchCount, 'Auto-submit: Waktu pengerjaan telah habis.');
            return response()->json([
                'status' => 'expired',
                'redirect_url' => route('student.quizzes.review', [$quiz, $attempt->id])
            ]);
        }

        $attempt->update([
            'user_answers' => $answers,
            'tab_switch_count' => $tabSwitchCount,
        ]);

        return response()->json([
            'status' => 'saved',
            'remaining_seconds' => max(0, $remainingSeconds),
            'last_saved_at' => now()->format('H:i:s'),
        ]);
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $student = Auth::user();

        $attempt = QuizAttempt::where('user_id', $student->id)
            ->where('quiz_id', $quiz->id)
            ->where('status', 'in_progress')
            ->latest()
            ->first();

        if (!$attempt) {
            // Fallback: check if latest completed attempt exists or create new
            $completedCount = QuizAttempt::where('user_id', $student->id)
                ->where('quiz_id', $quiz->id)
                ->whereIn('status', ['completed', 'needs_grading'])
                ->count();

            if ($quiz->max_attempts > 0 && $completedCount >= $quiz->max_attempts) {
                return redirect()->route('student.meetings.show', $quiz->meeting)
                    ->with('info', "Anda sudah mencapai batas maksimal percobaan quiz ini.");
            }

            $attempt = QuizAttempt::create([
                'user_id' => $student->id,
                'quiz_id' => $quiz->id,
                'status' => 'in_progress',
                'started_at' => now(),
            ]);
        }

        $userAnswers = $request->input('answers', $attempt->user_answers ?? []);
        $tabSwitchCount = (int) $request->input('tab_switch_count', $attempt->tab_switch_count ?? 0);

        return $this->finalizeAttempt($attempt, $quiz, $userAnswers, $tabSwitchCount);
    }

    private function finalizeAttempt(QuizAttempt $attempt, Quiz $quiz, array $userAnswers, int $tabSwitchCount, ?string $customMessage = null)
    {
        $quiz->load('questions');
        $meeting = $quiz->meeting;

        $totalEarnedWeight = 0;
        $totalMaxWeight = 0;
        $hasEssay = false;

        foreach ($quiz->questions as $question) {
            $totalMaxWeight += $question->weight;
            $userAns = $userAnswers[$question->id] ?? null;

            $eval = $question->evaluateAnswer($userAns);
            if ($eval === true) {
                $totalEarnedWeight += $question->weight;
            } elseif ($eval === null) {
                $hasEssay = true;
            }
        }

        $finalScore = $totalMaxWeight > 0 ? round(($totalEarnedWeight / $totalMaxWeight) * 100, 1) : 0;
        $status = $hasEssay ? 'needs_grading' : 'completed';

        $attempt->update([
            'score' => $finalScore,
            'user_answers' => $userAnswers,
            'needs_manual_grading' => $hasEssay,
            'tab_switch_count' => $tabSwitchCount,
            'status' => $status,
            'completed_at' => now(),
        ]);

        if ($quiz->type === 'pre_test' && $meeting) {
            session(["pretest_just_done_{$meeting->id}" => true]);
        }

        $message = $customMessage ?: (($quiz->type === 'pre_test')
            ? '✓ Pre-Test selesai! Materi pertemuan sudah dapat diakses.'
            : '✓ Post-Test selesai!');

        if ($hasEssay && !$customMessage) {
            $message .= ' Jawaban esai Anda tersimpan dan menunggu penilaian dosen.';
        }

        return redirect()->route('student.quizzes.review', [$quiz, $attempt->id])
            ->with('success', $message);
    }

    public function review(Quiz $quiz, ?QuizAttempt $attempt = null)
    {
        $student = Auth::user();
        $meeting = $quiz->meeting;
        $course = $meeting?->course ?: $quiz->course;

        if (!$attempt || $attempt->user_id !== $student->id) {
            $attempt = QuizAttempt::where('user_id', $student->id)
                ->where('quiz_id', $quiz->id)
                ->latest()
                ->firstOrFail();
        }

        $quiz->load('questions');

        return view('pages.student.quizzes.review', [
            'title' => 'Hasil & Pembahasan Kuis',
            'quiz' => $quiz,
            'attempt' => $attempt,
            'meeting' => $meeting,
            'course' => $course,
        ]);
    }
}
