<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\CourseMeeting;
use App\Models\Material;
use App\Models\ArAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    private function authorizeMeeting(CourseMeeting $meeting): void
    {
        if (!\Illuminate\Support\Facades\Auth::check()) {
            abort(403);
        }
        $user = \Illuminate\Support\Facades\Auth::user();
        $course = $meeting->course;
        if (!$course || ($course->teacher_id !== $user->id && !$course->isTeacher($user))) {
            abort(403, 'Anda tidak memiliki akses ke mata kuliah ini.');
        }
    }

    private function authorizeMaterial(Material $material): void
    {
        if (!\Illuminate\Support\Facades\Auth::check()) {
            abort(403);
        }
        $user = \Illuminate\Support\Facades\Auth::user();
        $course = $material->meeting?->course;
        if (!$course || ($course->teacher_id !== $user->id && !$course->isTeacher($user))) {
            abort(403, 'Anda tidak memiliki akses ke materi mata kuliah ini.');
        }
    }

    public function store(Request $request, CourseMeeting $meeting)
    {
        $this->authorizeMeeting($meeting);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:51200'], // max 50MB
            'status' => ['required', 'in:draft,published'],
        ]);

        $filePath = null;
        $fileName = null;
        $fileType = null;
        $fileSize = 0;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $fileType = strtolower($file->getClientOriginalExtension());
            $fileSize = $file->getSize();
            $filePath = $file->store('materials', 'public');
        }

        $material = Material::create([
            'course_meeting_id' => $meeting->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'status' => $validated['status'],
        ]);

        if ($request->filled('ar_asset_id')) {
            $material->arAssets()->syncWithoutDetaching([$request->input('ar_asset_id')]);
        }

        return back()->with('success', 'Materi berhasil ditambahkan!');
    }

    public function update(Request $request, Material $material)
    {
        $this->authorizeMaterial($material);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:51200'],
            'status' => ['required', 'in:draft,published'],
        ]);

        if ($request->hasFile('file')) {
            if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
                Storage::disk('public')->delete($material->file_path);
            }
            $file = $request->file('file');
            $material->file_name = $file->getClientOriginalName();
            $material->file_type = strtolower($file->getClientOriginalExtension());
            $material->file_size = $file->getSize();
            $material->file_path = $file->store('materials', 'public');
        }

        $material->title = $validated['title'];
        $material->description = $validated['description'] ?? null;
        $material->status = $validated['status'];
        $material->save();

        return back()->with('success', 'Materi berhasil diperbarui!');
    }

    public function destroy(Material $material)
    {
        $this->authorizeMaterial($material);

        if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }

    public function attachAr(Request $request, Material $material)
    {
        $this->authorizeMaterial($material);

        $request->validate([
            'ar_asset_id' => ['required', 'exists:ar_assets,id'],
        ]);

        $material->arAssets()->syncWithoutDetaching([$request->input('ar_asset_id')]);

        return back()->with('success', 'AR Asset berhasil dihubungkan ke materi!');
    }

    public function detachAr(Material $material, ArAsset $arAsset)
    {
        $this->authorizeMaterial($material);

        $material->arAssets()->detach($arAsset->id);

        return back()->with('success', 'AR Asset berhasil dilepas dari materi.');
    }

    public function download(Material $material)
    {
        $this->authorizeMaterial($material);

        if (!$material->file_path || !Storage::disk('public')->exists($material->file_path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        $fullPath = Storage::disk('public')->path($material->file_path);
        $mimeType = Storage::disk('public')->mimeType($material->file_path) ?: 'application/pdf';

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . ($material->file_name ?? basename($material->file_path)) . '"',
        ]);
    }
}
