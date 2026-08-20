<?php

namespace App\Services;

use App\Models\QuestionBank;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use Illuminate\Support\Collection;

class ItemAnalysisService
{
    /**
     * Analyze a single question bank item based on student attempt data across all quizzes.
     */
    public function analyzeQuestion(QuestionBank $questionBank): array
    {
        // 1. Get all QuizQuestions that match this QuestionBank text
        $matchingQuizQuestions = QuizQuestion::where('question', $questionBank->question)->get();

        if ($matchingQuizQuestions->isEmpty()) {
            return [
                'total_attempts' => 0,
                'correct_count' => 0,
                'difficulty_index' => null,
                'difficulty_quality' => 'Belum ada data attempt',
                'discrimination_index' => null,
                'discrimination_quality' => 'Belum ada data attempt',
                'distractors' => [],
                'recommendation' => 'Soal ini belum pernah dikerjakan oleh mahasiswa dalam kuis.',
            ];
        }

        $quizQuestionIds = $matchingQuizQuestions->pluck('id')->toArray();
        $quizIds = $matchingQuizQuestions->pluck('quiz_id')->unique()->toArray();

        // 2. Fetch completed attempts for these quizzes
        $attempts = QuizAttempt::whereIn('quiz_id', $quizIds)
            ->where('status', 'completed')
            ->whereNotNull('user_answers')
            ->get();

        if ($attempts->isEmpty()) {
            return [
                'total_attempts' => 0,
                'correct_count' => 0,
                'difficulty_index' => null,
                'difficulty_quality' => 'Belum ada data attempt',
                'discrimination_index' => null,
                'discrimination_quality' => 'Belum ada data attempt',
                'distractors' => [],
                'recommendation' => 'Belum ada hasil kuis selesai yang menggunakan soal ini.',
            ];
        }

        // 3. Extract student answers for this specific question
        $responses = [];
        foreach ($attempts as $attempt) {
            $userAnswers = $attempt->user_answers ?? [];
            foreach ($matchingQuizQuestions as $qq) {
                if (isset($userAnswers[$qq->id])) {
                    $userAns = $userAnswers[$qq->id];
                    $isCorrect = $qq->evaluateAnswer($userAns);
                    $responses[] = [
                        'attempt_id' => $attempt->id,
                        'user_id' => $attempt->user_id,
                        'quiz_score' => $attempt->score ?? 0,
                        'raw_answer' => $userAns,
                        'is_correct' => $isCorrect === true,
                    ];
                }
            }
        }

        $totalAttempts = count($responses);
        if ($totalAttempts === 0) {
            return [
                'total_attempts' => 0,
                'correct_count' => 0,
                'difficulty_index' => null,
                'difficulty_quality' => 'Belum ada data attempt',
                'discrimination_index' => null,
                'discrimination_quality' => 'Belum ada data attempt',
                'distractors' => [],
                'recommendation' => 'Belum ada jawaban mahasiswa tercatat untuk soal ini.',
            ];
        }

        // 4. Calculate Difficulty Index (P-value = Correct / Total)
        $correctCount = count(array_filter($responses, fn($r) => $r['is_correct']));
        $difficultyIndex = round($correctCount / $totalAttempts, 2);

        $difficultyQuality = match (true) {
            $difficultyIndex >= 0.85 => 'Sangat Mudah',
            $difficultyIndex >= 0.70 => 'Mudah',
            $difficultyIndex >= 0.30 => 'Sedang (Ideal)',
            $difficultyIndex >= 0.15 => 'Sulit',
            default => 'Sangat Sulit',
        };

        // 5. Calculate Discrimination Index (D = P_upper - P_lower)
        $discriminationIndex = $this->calculateDiscrimination($responses);
        $discriminationQuality = match (true) {
            $discriminationIndex === null => 'Data Tidak Cukup',
            $discriminationIndex >= 0.40 => 'Sangat Baik (Daya Pembeda Tinggi)',
            $discriminationIndex >= 0.30 => 'Baik',
            $discriminationIndex >= 0.20 => 'Cukup (Perlu Sedikit Perbaikan)',
            $discriminationIndex >= 0.00 => 'Buruk (Tidak Membedakan Mahasiswa)',
            default => 'Sangat Buruk (Daya Pembeda Negatif)',
        };

        // 6. Distractor Analysis (for single choice & multiple choice)
        $distractors = $this->analyzeDistractorBreakdown($questionBank, $responses);

        // 7. Generate Actionable Recommendation
        $recommendation = $this->generateRecommendation($difficultyIndex, $discriminationIndex, $distractors);

        return [
            'total_attempts' => $totalAttempts,
            'correct_count' => $correctCount,
            'difficulty_index' => $difficultyIndex,
            'difficulty_quality' => $difficultyQuality,
            'discrimination_index' => $discriminationIndex,
            'discrimination_quality' => $discriminationQuality,
            'distractors' => $distractors,
            'recommendation' => $recommendation,
        ];
    }

    /**
     * Recalculate and store difficulty_index & discrimination_index directly on QuestionBank model.
     */
    public function recalculateQuestionStats(QuestionBank $questionBank): void
    {
        $analysis = $this->analyzeQuestion($questionBank);

        if ($analysis['difficulty_index'] !== null) {
            $questionBank->update([
                'difficulty_index' => $analysis['difficulty_index'],
                'discrimination_index' => $analysis['discrimination_index'],
            ]);
        }
    }

    /**
     * Batch recalculate stats for all QuestionBank items associated with a quiz.
     */
    public function recalculateForQuiz(Quiz $quiz): void
    {
        $quiz->load('questions');
        foreach ($quiz->questions as $qq) {
            $matchingBanks = QuestionBank::where('question', $qq->question)->get();
            foreach ($matchingBanks as $qb) {
                $this->recalculateQuestionStats($qb);
            }
        }
    }

    /**
     * Calculate Discrimination Index using Top 27% (Upper) vs Bottom 27% (Lower) method.
     */
    private function calculateDiscrimination(array $responses): ?float
    {
        $n = count($responses);
        if ($n < 4) {
            return null; // Not enough sample size for discrimination calculation
        }

        // Sort responses by overall quiz score descending
        usort($responses, fn($a, $b) => $b['quiz_score'] <=> $a['quiz_score']);

        $groupSize = (int) ceil($n * 0.27);
        if ($groupSize < 1) $groupSize = 1;

        $upperGroup = array_slice($responses, 0, $groupSize);
        $lowerGroup = array_slice($responses, -$groupSize);

        $upperCorrect = count(array_filter($upperGroup, fn($r) => $r['is_correct']));
        $lowerCorrect = count(array_filter($lowerGroup, fn($r) => $r['is_correct']));

        $pUpper = $upperCorrect / $groupSize;
        $pLower = $lowerCorrect / $groupSize;

        return round($pUpper - $pLower, 2);
    }

    /**
     * Analyze distractor choice percentage and effectiveness.
     */
    private function analyzeDistractorBreakdown(QuestionBank $questionBank, array $responses): array
    {
        $options = $questionBank->formatted_options;
        if (empty($options)) return [];

        $totalResponses = count($responses);
        $correctAnswers = array_map('strval', $questionBank->formatted_correct_answers);

        $counts = [];
        foreach ($options as $opt) {
            $counts[(string)$opt['id']] = 0;
        }

        foreach ($responses as $resp) {
            $raw = $resp['raw_answer'];
            if (is_array($raw)) {
                foreach ($raw as $ans) {
                    $key = (string)$ans;
                    if (isset($counts[$key])) $counts[$key]++;
                }
            } else {
                $key = (string)$raw;
                if (isset($counts[$key])) $counts[$key]++;
            }
        }

        $breakdown = [];
        foreach ($options as $opt) {
            $optId = (string)$opt['id'];
            $count = $counts[$optId] ?? 0;
            $percentage = $totalResponses > 0 ? round(($count / $totalResponses) * 100, 1) : 0;
            $isCorrect = in_array($optId, $correctAnswers);

            // A distractor is non-functional if < 5% of students chose it
            $isEffective = $isCorrect ? true : ($percentage >= 5.0);

            $breakdown[] = [
                'id' => $optId,
                'text' => $opt['text'],
                'count' => $count,
                'percentage' => $percentage,
                'is_correct' => $isCorrect,
                'is_effective' => $isEffective,
            ];
        }

        return $breakdown;
    }

    /**
     * Generate automatic pedagogical recommendation based on psychometric indices.
     */
    private function generateRecommendation(float $difficulty, ?float $discrimination, array $distractors): string
    {
        $notes = [];

        if ($difficulty < 0.30) {
            $notes[] = 'Soal ini tergolong sulit bagi mayoritas mahasiswa.';
        } elseif ($difficulty > 0.80) {
            $notes[] = 'Soal ini tergolong terlalu mudah (hampir semua mahasiswa menjawab benar).';
        } else {
            $notes[] = 'Tingkat kesulitan soal berada dalam rentang ideal (0.30 - 0.70).';
        }

        if ($discrimination !== null) {
            if ($discrimination < 0.00) {
                $notes[] = '⚠️ PERHATIAN: Daya pembeda negatif! Mahasiswa berkemampuan rendah justru lebih banyak menjawab benar daripada mahasiswa berkemampuan tinggi. Kunci jawaban atau opsi mungkin membingungkan.';
            } elseif ($discrimination < 0.20) {
                $notes[] = 'Daya pembeda rendah (< 0.20). Soal belum efektif membedakan tingkat pemahaman mahasiswa.';
            } else {
                $notes[] = 'Daya pembeda baik (>= 0.30). Soal mampu membedakan kelompok mahasiswa berkemampuan tinggi dan rendah.';
            }
        }

        $ineffectiveDistractors = array_filter($distractors, fn($d) => !$d['is_correct'] && !$d['is_effective']);
        if (!empty($ineffectiveDistractors)) {
            $labels = implode(', ', array_map(fn($d) => strtoupper($d['id']), $ineffectiveDistractors));
            $notes[] = "Pengecoh opsi [{$labels}] tidak efektif (dipilih < 5% mahasiswa). Disarankan merevisi opsi pilihan tersebut.";
        }

        return implode(' ', $notes);
    }
}
