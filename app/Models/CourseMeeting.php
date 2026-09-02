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
    public function isUnlockedFor(?User $student): bool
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

        $preTest = $this->quizzes()->where('type', 'pre_test')->first();

        if (!$preTest) {
            return true;
        }

        return QuizAttempt::where('user_id', $student->id)
            ->where('quiz_id', $preTest->id)
            ->whereIn('status', ['completed', 'needs_grading'])
            ->exists();
    }

    /**
     * Get detailed activity progress for a student in this meeting
     */
    public function getActivityProgressFor(?User $student): array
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

        $isUnlocked = $this->isUnlockedFor($student);
        $items = [];
        $totalItems = 0;
        $completedItems = 0;

        // 1. Quizzes (Pre-Test first)
        $allQuizzes = $this->quizzes()->where('status', 'published')->get();
        $preTests = $allQuizzes->where('type', 'pre_test');
        foreach ($preTests as $preTest) {
            $totalItems++;
            $isDone = $preTest->isCompletedBy($student);
            if ($isDone) $completedItems++;

            $items[] = [
                'type' => 'pre_test',
                'title' => 'Pre-Test: ' . $preTest->title,
                'is_completed' => $isDone,
                'model' => $preTest,
            ];
        }

        // 2. Materials
        $materials = $this->materials()->with('arAssets')->get();
        $viewedMaterialIds = MaterialView::where('user_id', $student->id)
            ->whereIn('material_id', $materials->pluck('id'))
            ->pluck('material_id')
            ->toArray();

        foreach ($materials as $mat) {
            $totalItems++;
            $isDone = in_array($mat->id, $viewedMaterialIds);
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
            foreach ($mat->arAssets as $asset) {
                $arAssets->put($asset->id, $asset);
            }
        }

        $viewedArAssetIds = ArAssetView::where('user_id', $student->id)
            ->whereIn('ar_asset_id', $arAssets->keys())
            ->pluck('ar_asset_id')
            ->toArray();

        foreach ($arAssets as $asset) {
            $totalItems++;
            $isDone = in_array($asset->id, $viewedArAssetIds);
            if ($isDone) $completedItems++;

            $items[] = [
                'type' => 'ar_asset',
                'title' => 'Objek 3D & AR: ' . $asset->title,
                'is_completed' => $isDone,
                'model' => $asset,
            ];
        }

        // 4. Assignments
        $assignments = $this->assignments()->where('status', 'published')->get();
        foreach ($assignments as $assign) {
            $totalItems++;
            $isDone = $assign->submissionFor($student) !== null;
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
            $isDone = $qItem->isCompletedBy($student);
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
