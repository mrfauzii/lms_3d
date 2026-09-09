<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseMeeting extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'meeting_number',
        'title',
        'description',
        'is_pretest_required',
    ];

    protected $casts = [
        'is_pretest_required' => 'boolean',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function materials()
    {
        return $this->hasMany(Material::class, 'course_meeting_id');
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'course_meeting_id');
    }

    public function preTest()
    {
        return $this->hasOne(Quiz::class, 'course_meeting_id')->where('type', 'pre_test');
    }

    public function postTest()
    {
        return $this->hasOne(Quiz::class, 'course_meeting_id')->where('type', 'post_test');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'course_meeting_id');
    }

    public function attendanceSession()
    {
        return $this->hasOne(AttendanceSession::class, 'course_meeting_id');
    }

    public function questionBanks()
    {
        return $this->hasMany(QuestionBank::class, 'course_meeting_id');
    }

    /**
     * Get clean title without duplicate "Pertemuan X:" prefix
     */
    public function getCleanTitleAttribute(): string
    {
        if (empty($this->title)) {
            return "Topik & Pembahasan Ke-{$this->meeting_number}";
        }
        return trim(preg_replace('/^Pertemuan\s+\d+:\s*/i', '', $this->title));
    }

    /**
     * Check if meeting is unlocked for a given student.
     * Only Pertemuan 1 requires Pre-Test completion if pre-test exists/required.
     * Pertemuan 2-16 can always be directly accessed.
     */
    /**
     * Check if meeting is unlocked for a given student.
     * Only Pertemuan 1 requires Pre-Test completion if pre-test exists/required.
     * Pertemuan 2-16 can always be directly accessed.
     */
    public function isUnlockedFor(?User $student, ?array $prefetchedData = null): bool
    {
        if (!$student) {
            return false;
        }

        // Pertemuan 2-16 selalu dapat diakses langsung
        if ($this->meeting_number > 1) {
            return true;
        }

        if (!$this->is_pretest_required) {
            return true;
        }

        $allQuizzes = $this->relationLoaded('quizzes') 
            ? $this->quizzes 
            : $this->quizzes()->get();

        $preTest = $allQuizzes->firstWhere('type', 'pre_test');

        if (!$preTest) {
            return true;
        }

        if ($prefetchedData && isset($prefetchedData['completed_quiz_ids'])) {
            return isset($prefetchedData['completed_quiz_ids'][$preTest->id]);
        }

        return QuizAttempt::where('user_id', $student->id)
            ->where('quiz_id', $preTest->id)
            ->whereIn('status', ['completed', 'needs_grading'])
            ->exists();
    }

    /**
     * Build lightweight prefetched data arrays for a student to eliminate in-loop N+1 queries.
     */
    public static function buildPrefetchedDataForStudent(?User $student): array
    {
        if (!$student) {
            return [
                'completed_quiz_ids' => [],
                'material_view_ids' => [],
                'ar_asset_view_ids' => [],
                'submitted_assignment_ids' => [],
            ];
        }

        $completedQuizIds = QuizAttempt::where('user_id', $student->id)
            ->whereIn('status', ['completed', 'needs_grading'])
            ->pluck('quiz_id')
            ->toArray();

        $materialViewIds = MaterialView::where('user_id', $student->id)
            ->pluck('material_id')
            ->toArray();

        $arAssetViewIds = ArAssetView::where('user_id', $student->id)
            ->pluck('ar_asset_id')
            ->toArray();

        $submittedAssignmentIds = AssignmentSubmission::where('user_id', $student->id)
            ->pluck('assignment_id')
            ->toArray();

        return [
            'completed_quiz_ids' => array_flip($completedQuizIds),
            'material_view_ids' => array_flip($materialViewIds),
            'ar_asset_view_ids' => array_flip($arAssetViewIds),
            'submitted_assignment_ids' => array_flip($submittedAssignmentIds),
        ];
    }

    /**
     * Get detailed activity progress for a student in this meeting
     */
    public function getActivityProgressFor(?User $student, ?array $prefetchedData = null): array
    {
        if (!$student) {
            return [
                'is_unlocked' => false,
                'total_items' => 0,
                'completed_items' => 0,
                'percentage' => 0,
                'status_label' => 'locked',
                'items' => [],
            ];
        }

        $isUnlocked = $this->isUnlockedFor($student, $prefetchedData);
        $items = [];
        $totalItems = 0;
        $completedItems = 0;

        // Use relation if loaded, else query published quizzes
        $allQuizzes = $this->relationLoaded('quizzes')
            ? $this->quizzes->filter(fn($q) => $q->status === 'published')
            : $this->quizzes()->where('status', 'published')->get();

        // 1. Quizzes (Pre-Test first)
        $preTests = $allQuizzes->where('type', 'pre_test');
        foreach ($preTests as $preTest) {
            $totalItems++;
            $isDone = ($prefetchedData && isset($prefetchedData['completed_quiz_ids']))
                ? isset($prefetchedData['completed_quiz_ids'][$preTest->id])
                : $preTest->isCompletedBy($student);

            if ($isDone) $completedItems++;

            $items[] = [
                'type' => 'pre_test',
                'title' => 'Pre-Test: ' . $preTest->title,
                'is_completed' => $isDone,
                'model' => $preTest,
            ];
        }

        // 2. Materials
        $materials = $this->relationLoaded('materials')
            ? $this->materials
            : $this->materials()->with('arAssets')->get();

        if ($prefetchedData && isset($prefetchedData['material_view_ids'])) {
            $viewedMaterialMap = $prefetchedData['material_view_ids'];
        } else {
            $viewedMaterialIds = MaterialView::where('user_id', $student->id)
                ->whereIn('material_id', $materials->pluck('id'))
                ->pluck('material_id')
                ->toArray();
            $viewedMaterialMap = array_flip($viewedMaterialIds);
        }

        foreach ($materials as $mat) {
            $totalItems++;
            $isDone = isset($viewedMaterialMap[$mat->id]);
            if ($isDone) $completedItems++;

            $typeLabel = 'Materi';
            if ($mat->file_type) {
                $typeLabel .= ' (' . strtoupper($mat->file_type) . ')';
            }

            $items[] = [
                'type' => 'material',
                'title' => $typeLabel . ': ' . $mat->title,
                'is_completed' => $isDone,
                'model' => $mat,
            ];
        }

        // 3. AR Assets (unique per meeting)
        $arAssets = collect();
        foreach ($materials as $mat) {
            $assets = $mat->relationLoaded('arAssets') ? $mat->arAssets : $mat->arAssets()->get();
            foreach ($assets as $asset) {
                $arAssets->put($asset->id, $asset);
            }
        }

        if ($prefetchedData && isset($prefetchedData['ar_asset_view_ids'])) {
            $viewedArAssetMap = $prefetchedData['ar_asset_view_ids'];
        } else {
            $viewedArAssetIds = ArAssetView::where('user_id', $student->id)
                ->whereIn('ar_asset_id', $arAssets->keys())
                ->pluck('ar_asset_id')
                ->toArray();
            $viewedArAssetMap = array_flip($viewedArAssetIds);
        }

        foreach ($arAssets as $asset) {
            $totalItems++;
            $isDone = isset($viewedArAssetMap[$asset->id]);
            if ($isDone) $completedItems++;

            $items[] = [
                'type' => 'ar_asset',
                'title' => 'Objek 3D & AR: ' . $asset->title,
                'is_completed' => $isDone,
                'model' => $asset,
            ];
        }

        // 4. Assignments
        $assignments = $this->relationLoaded('assignments')
            ? $this->assignments->filter(fn($a) => $a->status === 'published')
            : $this->assignments()->where('status', 'published')->get();

        foreach ($assignments as $assign) {
            $totalItems++;
            $isDone = ($prefetchedData && isset($prefetchedData['submitted_assignment_ids']))
                ? isset($prefetchedData['submitted_assignment_ids'][$assign->id])
                : ($assign->submissionFor($student) !== null);

            if ($isDone) $completedItems++;

            $items[] = [
                'type' => 'assignment',
                'title' => 'Tugas: ' . $assign->title,
                'is_completed' => $isDone,
                'model' => $assign,
            ];
        }

        // 5. Other Quizzes (Post-Test, Modul Test)
        $otherQuizzes = $allQuizzes->where('type', '!=', 'pre_test');
        foreach ($otherQuizzes as $qItem) {
            $totalItems++;
            $isDone = ($prefetchedData && isset($prefetchedData['completed_quiz_ids']))
                ? isset($prefetchedData['completed_quiz_ids'][$qItem->id])
                : $qItem->isCompletedBy($student);

            if ($isDone) $completedItems++;

            $qPrefix = match($qItem->type) {
                'post_test' => 'Post-Test: ',
                default => 'Modul Test: ',
            };

            $items[] = [
                'type' => $qItem->type,
                'title' => $qPrefix . $qItem->title,
                'is_completed' => $isDone,
                'model' => $qItem,
            ];
        }

        $percentage = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : ($isUnlocked ? 100 : 0);

        $statusLabel = 'locked';
        if ($isUnlocked) {
            if ($totalItems > 0 && $completedItems === $totalItems) {
                $statusLabel = 'completed';
            } else {
                $statusLabel = 'in_progress';
            }
        }

        return [
            'is_unlocked' => $isUnlocked,
            'total_items' => $totalItems,
            'completed_items' => $completedItems,
            'percentage' => $percentage,
            'status_label' => $statusLabel,
            'items' => $items,
        ];
    }
}
