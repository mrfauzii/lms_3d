<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ArAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArViewerController extends Controller
{
    public function show(ArAsset $arAsset)
    {
        $student = Auth::user();

        // Check if student has access via enrolled course materials or shared visibility
        $hasAccess = ($arAsset->visibility === 'shared');
        if (!$hasAccess && $student) {
            $hasAccess = $arAsset->materials()->whereHas('meeting.course.students', function ($q) use ($student) {
                $q->where('users.id', $student->id);
            })->exists();
        }

        if (!$hasAccess) {
            abort(403, 'Anda tidak memiliki akses untuk melihat AR Asset ini.');
        }

        // Record 3D preview interaction
        if ($student) {
            \App\Models\ArAssetView::firstOrCreate([
                'user_id' => $student->id,
                'ar_asset_id' => $arAsset->id,
                'interaction_type' => 'preview_3d',
            ]);
        }

        $arAsset->load(['materials.meeting.course', 'owner']);

        return view('pages.student.ar.show', [
            'title' => "AR Learning: {$arAsset->title}",
            'asset' => $arAsset,
        ]);
    }

    public function logInteraction(Request $request, ArAsset $arAsset)
    {
        $student = Auth::user();
        if (!$student) {
            return response()->json(['success' => false], 401);
        }

        $hasAccess = ($arAsset->visibility === 'shared')
            || $arAsset->materials()->whereHas('meeting.course.students', function ($q) use ($student) {
                $q->where('users.id', $student->id);
            })->exists();

        if (!$hasAccess) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses ke AR Asset ini.'], 403);
        }

        $validated = $request->validate([
            'type' => ['nullable', 'in:preview_3d,ar_scan,download'],
        ]);

        $type = $validated['type'] ?? 'preview_3d';

        \App\Models\ArAssetView::firstOrCreate([
            'user_id' => $student->id,
            'ar_asset_id' => $arAsset->id,
            'interaction_type' => $type,
        ]);

        return response()->json(['success' => true]);
    }

    public function downloadFile(ArAsset $arAsset, string $type)
    {
        $student = Auth::user();

        $hasAccess = ($arAsset->visibility === 'shared');
        if (!$hasAccess && $student) {
            $hasAccess = $arAsset->materials()->whereHas('meeting.course.students', function ($q) use ($student) {
                $q->where('users.id', $student->id);
            })->exists();
        }

        if (!$hasAccess) {
            abort(403);
        }

        $filePath = match ($type) {
            'marker' => $arAsset->marker_image_path,
            'pattern' => $arAsset->pattern_file_path,
            'model' => $arAsset->model_file_path,
            default => null,
        };

        if (!$filePath || !Storage::disk('public')->exists($filePath)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($filePath, basename($filePath));
    }

    public function cameraFrame(Request $request)
    {
        $student = Auth::user();
        $arAssetId = $request->query('ar_asset_id');

        if ($arAssetId) {
            $arAsset = ArAsset::find($arAssetId);
            if ($arAsset) {
                $hasAccess = ($arAsset->visibility === 'shared') || $arAsset->materials()->whereHas('meeting.course.students', function ($q) use ($student) {
                    $q->where('users.id', $student->id);
                })->exists();

                if (!$hasAccess) {
                    abort(403, 'Anda tidak memiliki akses ke AR Asset ini.');
                }
            }
        }

        if ($student && $arAssetId) {
            \App\Models\ArAssetView::firstOrCreate([
                'user_id' => $student->id,
                'ar_asset_id' => $arAssetId,
                'interaction_type' => 'ar_scan',
            ]);
        }

        $patternParam = $request->query('pattern');
        $modelParam = $request->query('model');

        $patternUrl = null;
        if (!empty($patternParam)) {
            if (str_starts_with($patternParam, 'http://') || str_starts_with($patternParam, 'https://')) {
                $patternUrl = $patternParam;
            } elseif (str_starts_with($patternParam, '/storage/')) {
                $patternUrl = asset(ltrim($patternParam, '/'));
            } else {
                $patternUrl = asset('storage/' . ltrim($patternParam, '/'));
            }
        }

        $modelUrl = null;
        if (!empty($modelParam)) {
            if (str_starts_with($modelParam, 'http://') || str_starts_with($modelParam, 'https://')) {
                $modelUrl = $modelParam;
            } elseif (str_starts_with($modelParam, '/storage/')) {
                $modelUrl = asset(ltrim($modelParam, '/'));
            } else {
                $modelUrl = asset('storage/' . ltrim($modelParam, '/'));
            }
        }

        return view('pages.student.ar.camera-frame', [
            'patternUrl' => $patternUrl,
            'modelUrl' => $modelUrl,
        ]);
    }
}
