<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArAsset;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArAssetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $category = $request->query('category');
        $visibility = $request->query('visibility');
        $teacherId = $request->query('teacher_id');

        $query = ArAsset::with(['owner', 'materials.meeting.course'])->withCount('materials');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($category) && $category !== 'semua') {
            $query->where('category', $category);
        }

        if (!empty($visibility) && $visibility !== 'semua') {
            $query->where('visibility', $visibility);
        }

        if (!empty($teacherId) && $teacherId !== 'semua' && is_numeric($teacherId)) {
            $query->where('user_id', (int) $teacherId);
        }

        $assets = $query->latest()->paginate(12)->withQueryString();
        $teachers = User::where('role', 'dosen')->orderBy('name')->get();
        $categories = ArAsset::whereNotNull('category')->where('category', '!=', '')->distinct()->pluck('category')->filter()->values();

        $stats = [
            'total' => ArAsset::count(),
            'shared' => ArAsset::where('visibility', 'shared')->count(),
            'private' => ArAsset::where('visibility', 'private')->count(),
            'categories_count' => $categories->count(),
        ];

        return view('pages.admin.ar-assets.index', compact('assets', 'teachers', 'categories', 'stats', 'search', 'category', 'visibility', 'teacherId'));
    }

    public function toggleVisibility(ArAsset $arAsset)
    {
        $newVisibility = $arAsset->visibility === 'shared' ? 'private' : 'shared';
        $arAsset->update(['visibility' => $newVisibility]);

        return back()->with('success', "Status visibilitas asset '{$arAsset->title}' diubah menjadi {$newVisibility}.");
    }

    public function download(ArAsset $arAsset, string $type)
    {
        $filePath = match ($type) {
            'marker' => $arAsset->marker_image_path,
            'pattern' => $arAsset->pattern_file_path,
            'model' => $arAsset->model_file_path,
            default => null,
        };

        if (!$filePath || !Storage::disk('public')->exists($filePath)) {
            return back()->with('error', 'File tidak ditemukan di server.');
        }

        return Storage::disk('public')->download($filePath);
    }

    public function destroy(ArAsset $arAsset)
    {
        $title = $arAsset->title;

        // Optionally remove storage files
        if ($arAsset->marker_image_path) Storage::disk('public')->delete($arAsset->marker_image_path);
        if ($arAsset->pattern_file_path) Storage::disk('public')->delete($arAsset->pattern_file_path);
        if ($arAsset->model_file_path) Storage::disk('public')->delete($arAsset->model_file_path);

        $arAsset->delete();

        return back()->with('success', "AR Asset '{$title}' berhasil dihapus dari sistem.");
    }
}
