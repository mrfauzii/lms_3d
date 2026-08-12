<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function show(Quiz $quiz)
    {
        $student = Auth::user();
        $meeting = $quiz->meeting;
        $course = $meeting->course;

        // Ensure enrollment
        if (!$student->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'Anda belum terdaftar pada course ini.');
        }

        // Ensure meeting is unlocked for non-pre-tests
        if ($quiz->type !== 'pre_test' && !$meeting->isUnlockedFor($student)) {
            return redirect()->route('student.meetings.show', $meeting)
                ->with('error', 'Pertemuan ini masih terkunci. Selesaikan Pre-Test terlebih dahulu.');
        }

        $quiz->load('questions');

        $alreadyAttempted = $quiz->isCompletedBy($student);

        return view('pages.student.quizzes.show', [
            'title' => $quiz->title,
            'quiz' => $quiz,
            'meeting' => $meeting,
            'course' => $course,
            'alreadyAttempted' => $alreadyAttempted,
        ]);
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $student = Auth::user();
        $meeting = $quiz->meeting;
        $course = $meeting->course;

        // Ensure enrollment
        if (!$student->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'Anda belum terdaftar pada course ini.');
        }

        // Ensure meeting is unlocked for non-pre-tests
        if ($quiz->type !== 'pre_test' && !$meeting->isUnlockedFor($student)) {
            return redirect()->route('student.meetings.show', $meeting)
                ->with('error', 'Pertemuan ini masih terkunci.');
        }

        $quiz->load('questions');

        // Check if student already completed max attempts
        $existingAttempts = QuizAttempt::where('user_id', $student->id)
            ->where('quiz_id', $quiz->id)
            ->where('status', 'completed')
            ->count();

        if ($quiz->max_attempts > 0 && $existingAttempts >= $quiz->max_attempts) {
            return redirect()->route('student.meetings.show', $meeting)
                ->with('info', "Anda sudah menyelesaikan quiz ini.");
        }

        // Validate answers
        $answers = $request->input('answers', []);
        $calculatedScore = 0;
        $totalWeight = 0;

        foreach ($quiz->questions as $question) {
            $totalWeight += $question->weight;
            if (isset($answers[$question->id]) && strtolower($answers[$question->id]) === strtolower($question->correct_answer)) {
                $calculatedScore += $question->weight;
            }
        }

        $finalScore = $totalWeight > 0 ? round(($calculatedScore / $totalWeight) * 100) : 0;

        // Record attempt silently (score saved in DB for teacher, hidden from student)
        QuizAttempt::create([
            'user_id' => $student->id,
            'quiz_id' => $quiz->id,
            'score' => $finalScore,
            'status' => 'completed',
            'started_at' => now()->subMinutes($quiz->duration_minutes),
            'completed_at' => now(),
        ]);

        $message = ($quiz->type === 'pre_test')
            ? '✓ Pre-Test selesai! Materi pertemuan sudah dapat diakses.'
            : '✓ Post-Test selesai!';

        return redirect()->route('student.meetings.show', $meeting)->with('success', $message);
    }
}
