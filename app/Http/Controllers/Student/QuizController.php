<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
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

        // Randomize questions if configured
        $questions = $quiz->questions;
        if ($quiz->shuffle_questions) {
            $questions = $questions->shuffle();
        }

        $latestAttempt = QuizAttempt::where('user_id', $student->id)
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->first();

        $completedCount = QuizAttempt::where('user_id', $student->id)
            ->where('quiz_id', $quiz->id)
            ->whereIn('status', ['completed', 'needs_grading'])
            ->count();

        $alreadyAttempted = ($quiz->max_attempts > 0 && $completedCount >= $quiz->max_attempts);

        // Directly redirect to review page if already completed
        if ($alreadyAttempted) {
            return redirect()->route('student.quizzes.review', $quiz);
        }

        // Store start time in session for accurate Time Taken calculation
        if (!session()->has("quiz_start_time_{$quiz->id}")) {
            session(["quiz_start_time_{$quiz->id}" => now()->toDateTimeString()]);
        }

        return view('pages.student.quizzes.show', [
            'title' => $quiz->title,
            'quiz' => $quiz,
            'questions' => $questions,
            'meeting' => $meeting,
            'course' => $course,
            'latestAttempt' => $latestAttempt,
            'alreadyAttempted' => $alreadyAttempted,
        ]);
    }

    public function submit(Request $request, Quiz $quiz)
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
                ->with('error', 'Pertemuan ini masih terkunci.');
        }

        $quiz->load('questions');

        // Check max attempts
        $completedCount = QuizAttempt::where('user_id', $student->id)
            ->where('quiz_id', $quiz->id)
            ->whereIn('status', ['completed', 'needs_grading'])
            ->count();

        if ($quiz->max_attempts > 0 && $completedCount >= $quiz->max_attempts) {
            return redirect()->route('student.meetings.show', $meeting)
                ->with('info', "Anda sudah mencapai batas maksimal percobaan quiz ini.");
        }

        $userAnswers = $request->input('answers', []);
        $tabSwitchCount = (int) $request->input('tab_switch_count', 0);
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

        $startTimeSession = session("quiz_start_time_{$quiz->id}");
        $startedAt = $startTimeSession ? \Carbon\Carbon::parse($startTimeSession) : now()->subSeconds(60);
        session()->forget("quiz_start_time_{$quiz->id}");

        $attempt = QuizAttempt::create([
            'user_id' => $student->id,
            'quiz_id' => $quiz->id,
            'score' => $finalScore,
            'user_answers' => $userAnswers,
            'needs_manual_grading' => $hasEssay,
            'tab_switch_count' => $tabSwitchCount,
            'status' => $status,
            'started_at' => $startedAt,
            'completed_at' => now(),
        ]);

        $message = ($quiz->type === 'pre_test')
            ? '✓ Pre-Test selesai! Materi pertemuan sudah dapat diakses.'
            : '✓ Post-Test selesai!';

        if ($quiz->type === 'pre_test') {
            session(["pretest_just_done_{$meeting->id}" => true]);
        }

        if ($hasEssay) {
            $message .= ' Jawaban esai Anda tersimpan dan menunggu penilaian dosen.';
        }

        return redirect()->route('student.quizzes.review', [$quiz, $attempt->id])
            ->with('success', $message);
    }

    public function review(Quiz $quiz, ?QuizAttempt $attempt = null)
    {
        $student = Auth::user();
        $meeting = $quiz->meeting;
        $course = $meeting->course;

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
