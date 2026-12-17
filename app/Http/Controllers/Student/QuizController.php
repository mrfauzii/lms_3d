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
    private function authorizeEnrolled(Quiz $quiz): void
    {
        $student = Auth::user();
        $course = $quiz->course ?: $quiz->meeting?->course;

        if (!$course) {
            abort(404, 'Course untuk ujian ini tidak ditemukan.');
        }

        if (!$student || !$student->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'Anda belum terdaftar pada course ini.');
        }
    }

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
        if ($quiz->passcode && session("quiz_passcode_{$quiz->id}") !== $quiz->passcode) {
            return view('pages.student.quizzes.passcode', [
                'title' => 'Verifikasi Kata Sandi Kuis',
                'quiz' => $quiz,
                'meeting' => $meeting,
                'course' => $course,
            ]);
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
        $this->authorizeEnrolled($quiz);
        $student = Auth::user();

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'tab_switch_count' => ['nullable', 'integer', 'min:0'],
        ]);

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

        $answers = $validated['answers'] ?? [];
        $tabSwitchCount = (int) ($validated['tab_switch_count'] ?? 0);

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
        $this->authorizeEnrolled($quiz);
        $student = Auth::user();

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'tab_switch_count' => ['nullable', 'integer', 'min:0'],
        ]);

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
                $redirectRoute = $quiz->meeting
                    ? route('student.meetings.show', $quiz->meeting)
                    : ($quiz->course ? route('student.courses.show', $quiz->course) : route('student.dashboard'));

                return redirect($redirectRoute)
                    ->with('info', "Anda sudah mencapai batas maksimal percobaan quiz ini.");
            }

            $attempt = QuizAttempt::create([
                'user_id' => $student->id,
                'quiz_id' => $quiz->id,
                'status' => 'in_progress',
                'started_at' => now(),
            ]);
        }

        $userAnswers = $validated['answers'] ?? ($attempt->user_answers ?? []);
        $tabSwitchCount = (int) ($validated['tab_switch_count'] ?? ($attempt->tab_switch_count ?? 0));

        return $this->finalizeAttempt($attempt, $quiz, $userAnswers, $tabSwitchCount);
    }

    private function finalizeAttempt(QuizAttempt $attempt, Quiz $quiz, array $userAnswers, int $tabSwitchCount, ?string $customMessage = null)
    {
        $quiz->load('questions');
        $meeting = $quiz->meeting;

        $totalEarnedWeight = 0;
        $totalMaxWeight = 0;

        foreach ($quiz->questions as $question) {
            $totalMaxWeight += $question->weight;
            $userAns = $userAnswers[$question->id] ?? null;

            if ($question->evaluateAnswer($userAns) === true) {
                $totalEarnedWeight += $question->weight;
            }
        }

        $finalScore = $totalMaxWeight > 0 ? round(($totalEarnedWeight / $totalMaxWeight) * 100, 1) : 0;

        $attempt->update([
            'score' => $finalScore,
            'user_answers' => $userAnswers,
            'needs_manual_grading' => false,
            'tab_switch_count' => $tabSwitchCount,
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        if ($quiz->type === 'pre_test' && $meeting) {
            session(["pretest_just_done_{$meeting->id}" => true]);
        }

        $message = $customMessage ?: (($quiz->type === 'pre_test')
            ? '✓ Pre-Test selesai! Materi pertemuan sudah dapat diakses.'
            : '✓ Post-Test selesai!');

        return redirect()->route('student.quizzes.review', [$quiz, $attempt->id])
            ->with('success', $message);
    }

    public function review(Quiz $quiz, ?QuizAttempt $attempt = null)
    {
        $this->authorizeEnrolled($quiz);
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

    public function verifyPasscode(Request $request, Quiz $quiz)
    {
        $student = Auth::user();
        $meeting = $quiz->meeting;
        $course = $quiz->course ?: $meeting?->course;

        if (!$course || !$student->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'Anda belum terdaftar pada course ini.');
        }

        $passcode = $request->input('passcode');
        if ($quiz->passcode && $passcode === $quiz->passcode) {
            session(["quiz_passcode_{$quiz->id}" => $quiz->passcode]);
            return redirect()->route('student.quizzes.show', $quiz);
        }

        return back()->with('error', 'Kata sandi kuis salah. Silakan minta kata sandi ke dosen.');
    }
}
