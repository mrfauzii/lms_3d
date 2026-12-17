<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\CourseMeeting;
use App\Models\Material;
use App\Models\ArAsset;
use App\Services\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,csv,zip,rar,png,jpg,jpeg,webp,mp4,webm', 'max:51200'], // max 50MB
            'status' => ['required', 'in:draft,published'],
            'ar_asset_id' => ['nullable', 'exists:ar_assets,id'],
        ]);

        $filePath = null;
        $fileName = null;
        $fileType = null;
        $fileSize = 0;

        try {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $fileName = $file->getClientOriginalName();
                $fileType = strtolower($file->getClientOriginalExtension());
                $fileSize = $file->getSize();
                $filePath = $file->store('materials', 'public');
            }

            DB::transaction(function () use ($meeting, $validated, $filePath, $fileName, $fileType, $fileSize) {
                $material = Material::create([
                    'course_meeting_id' => $meeting->id,
                    'title' => $validated['title'],
                    'description' => HtmlSanitizer::sanitize($validated['description'] ?? null),
                    'file_path' => $filePath,
                    'file_name' => $fileName,
                    'file_type' => $fileType,
                    'file_size' => $fileSize,
                    'status' => $validated['status'],
                ]);

                if (!empty($validated['ar_asset_id'])) {
                    $material->arAssets()->syncWithoutDetaching([$validated['ar_asset_id']]);
                }
            });
        } catch (\Throwable $e) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            Log::error('[MaterialController::store] Gagal menambahkan materi', [
                'meeting_id' => $meeting->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan materi. Silakan coba lagi.'])
                ->withInput();
        }

        return back()->with('success', 'Materi berhasil ditambahkan!');
    }

    public function update(Request $request, Material $material)
    {
        $this->authorizeMaterial($material);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,csv,zip,rar,png,jpg,jpeg,webp,mp4,webm', 'max:51200'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $newFilePath = null;
        $oldFilePath = $material->file_path;

        try {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $material->file_name = $file->getClientOriginalName();
                $material->file_type = strtolower($file->getClientOriginalExtension());
                $material->file_size = $file->getSize();
                $newFilePath = $file->store('materials', 'public');
                $material->file_path = $newFilePath;
            }

            $material->title = $validated['title'];
            $material->description = HtmlSanitizer::sanitize($validated['description'] ?? null);
            $material->status = $validated['status'];

            DB::transaction(function () use ($material) {
                $material->save();
            });

            if ($newFilePath && $oldFilePath && Storage::disk('public')->exists($oldFilePath)) {
                Storage::disk('public')->delete($oldFilePath);
            }
        } catch (\Throwable $e) {
            if ($newFilePath && Storage::disk('public')->exists($newFilePath)) {
                Storage::disk('public')->delete($newFilePath);
            }
            Log::error('[MaterialController::update] Gagal memperbarui materi', [
                'material_id' => $material->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['error' => 'Terjadi kesalahan saat memperbarui materi. Data lama tetap aman.'])
                ->withInput();
        }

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
