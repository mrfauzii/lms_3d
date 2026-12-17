<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\ArAsset;
use App\Models\User;
use App\Services\GlbCompressorService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArAssetController extends Controller
{
    private function ensureAuth()
    {
        if (!Auth::check()) {
            abort(401, 'Silakan login terlebih dahulu.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureAuth();
        $tab = $request->input('tab', 'my');

        if ($tab === 'shared') {
            $query = ArAsset::where('visibility', 'shared')->with('owner');
        } else {
            $query = ArAsset::where('user_id', Auth::id())->with('owner');
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->filled('category') && $request->input('category') !== 'semua') {
            $query->where('category', $request->input('category'));
        }

        $assets = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        return view('pages.dosen.ar_assets.index', [
            'title' => 'AR Asset Library',
            'assets' => $assets,
            'tab' => $tab,
            'filters' => $request->all(),
        ]);
    }

    public function create()
    {
        return view('pages.dosen.ar_assets.create', [
            'title' => 'Tambah AR Asset Baru',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'marker_image' => ['required', 'file', 'mimes:png,jpg,jpeg', 'max:10240'],
            'pattern_file' => ['required', 'file', 'max:10240'],
            'model_file' => ['required', 'file', 'max:51200'],
            'visibility' => ['required', 'in:private,shared'],
        ]);

        $patternFile = $request->file('pattern_file');
        $patternExt = strtolower($patternFile->getClientOriginalExtension());
        if ($patternExt !== 'patt') {
            return back()->withErrors(['pattern_file' => 'File pattern harus berekstensi .patt'])->withInput();
        }
        if (!$this->isValidPatternFile($patternFile)) {
            return back()->withErrors(['pattern_file' => 'Isi file pattern tidak valid. Pastikan file merupakan pola AR.js (.patt) yang sah.'])->withInput();
        }

        $modelFile = $request->file('model_file');
        $modelExt = strtolower($modelFile->getClientOriginalExtension());
        if (!in_array($modelExt, ['glb', 'gltf'], true)) {
            return back()->withErrors(['model_file' => 'File 3D Model harus berekstensi .glb atau .gltf'])->withInput();
        }
        if (!$this->isValidModelFile($modelFile, $modelExt)) {
            return back()->withErrors(['model_file' => 'Isi file 3D Model corrupt atau bukan format glTF/GLB yang valid.'])->withInput();
        }

        $uploadedPaths = [];
        try {
            $markerPath = $request->file('marker_image')->store('ar_assets/markers', 'public');
            $uploadedPaths[] = $markerPath;

            $patternPath = $patternFile->storeAs('ar_assets/patterns', Str::random(40) . '.patt', 'public');
            $uploadedPaths[] = $patternPath;

            $modelPath = $modelFile->storeAs('ar_assets/models', Str::random(40) . '.' . $modelExt, 'public');
            $uploadedPaths[] = $modelPath;

            $compressionResult = GlbCompressorService::compress($modelPath);

            $asset = DB::transaction(function () use ($validated, $markerPath, $patternPath, $modelPath) {
                return ArAsset::create([
                    'user_id' => Auth::id(),
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'category' => $validated['category'],
                    'marker_image_path' => $markerPath,
                    'pattern_file_path' => $patternPath,
                    'model_file_path' => $modelPath,
                    'visibility' => $validated['visibility'],
                ]);
            });
        } catch (\Throwable $e) {
            foreach ($uploadedPaths as $path) {
                if ($path && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
            Log::error('[ArAssetController::store] Gagal menyimpan AR Asset', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan AR Asset ke database. Silakan coba lagi.'])
                ->withInput();
        }

        $message = "AR Asset '{$asset->title}' berhasil dibuat!";
        if (($compressionResult['status'] ?? '') === 'compressed') {
            $message .= " (File 3D dikompresi sebesar {$compressionResult['savings_percent']}%)";
        }

        return redirect()->route('dosen.ar-assets.show', $asset)->with('success', $message);
    }

    public function show(ArAsset $arAsset)
    {
        $this->authorizeView($arAsset);

        $arAsset->load(['owner', 'materials.meeting.course']);

        return view('pages.dosen.ar_assets.show', [
            'title' => "Detail AR Asset: {$arAsset->title}",
            'asset' => $arAsset,
        ]);
    }

    public function edit(ArAsset $arAsset)
    {
        $this->authorizeOwner($arAsset);

        return view('pages.dosen.ar_assets.edit', [
            'title' => "Edit AR Asset: {$arAsset->title}",
            'asset' => $arAsset,
        ]);
    }

    public function update(Request $request, ArAsset $arAsset)
    {
        $this->authorizeOwner($arAsset);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'marker_image' => ['nullable', 'file', 'mimes:png,jpg,jpeg', 'max:10240'],
            'pattern_file' => ['nullable', 'file', 'max:10240'],
            'model_file' => ['nullable', 'file', 'max:51200'],
            'visibility' => ['required', 'in:private,shared'],
        ]);

        // Validasi konten semua berkas baru terlebih dahulu sebelum menyentuh storage
        $patternExt = null;
        if ($request->hasFile('pattern_file')) {
            $patternFile = $request->file('pattern_file');
            $patternExt = strtolower($patternFile->getClientOriginalExtension());
            if ($patternExt !== 'patt') {
                return back()->withErrors(['pattern_file' => 'File pattern harus berekstensi .patt'])->withInput();
            }
            if (!$this->isValidPatternFile($patternFile)) {
                return back()->withErrors(['pattern_file' => 'Isi file pattern tidak valid. Pastikan file merupakan pola AR.js (.patt) yang sah.'])->withInput();
            }
        }

        $modelExt = null;
        if ($request->hasFile('model_file')) {
            $modelFile = $request->file('model_file');
            $modelExt = strtolower($modelFile->getClientOriginalExtension());
            if (!in_array($modelExt, ['glb', 'gltf'], true)) {
                return back()->withErrors(['model_file' => 'File 3D Model harus berekstensi .glb atau .gltf'])->withInput();
            }
            if (!$this->isValidModelFile($modelFile, $modelExt)) {
                return back()->withErrors(['model_file' => 'Isi file 3D Model corrupt atau bukan format glTF/GLB yang valid.'])->withInput();
            }
        }

        $newPaths = [];
        $oldPathsToDelete = [];
        $compressionInfo = '';

        try {
            if ($request->hasFile('marker_image')) {
                if ($arAsset->marker_image_path) {
                    $oldPathsToDelete[] = $arAsset->marker_image_path;
                }
                $newMarker = $request->file('marker_image')->store('ar_assets/markers', 'public');
                $newPaths[] = $newMarker;
                $arAsset->marker_image_path = $newMarker;
            }

            if ($request->hasFile('pattern_file')) {
                if ($arAsset->pattern_file_path) {
                    $oldPathsToDelete[] = $arAsset->pattern_file_path;
                }
                $newPattern = $request->file('pattern_file')->storeAs('ar_assets/patterns', Str::random(40) . '.patt', 'public');
                $newPaths[] = $newPattern;
                $arAsset->pattern_file_path = $newPattern;
            }

            if ($request->hasFile('model_file')) {
                if ($arAsset->model_file_path) {
                    $oldPathsToDelete[] = $arAsset->model_file_path;
                }
                $newModel = $request->file('model_file')->storeAs('ar_assets/models', Str::random(40) . '.' . $modelExt, 'public');
                $newPaths[] = $newModel;
                $arAsset->model_file_path = $newModel;

                $compressionResult = GlbCompressorService::compress($arAsset->model_file_path);
                if (($compressionResult['status'] ?? '') === 'compressed') {
                    $compressionInfo = " (File 3D dikompresi sebesar {$compressionResult['savings_percent']}%)";
                }
            }

            $arAsset->title = $validated['title'];
            $arAsset->description = $validated['description'] ?? null;
            $arAsset->category = $validated['category'];
            $arAsset->visibility = $validated['visibility'];

            DB::transaction(function () use ($arAsset) {
                $arAsset->save();
            });

            // Hapus berkas lama HANYA setelah database berhasil diperbarui
            foreach ($oldPathsToDelete as $oldPath) {
                if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
        } catch (\Throwable $e) {
            // Rollback berkas baru; berkas lama tetap utuh
            foreach ($newPaths as $newPath) {
                if ($newPath && Storage::disk('public')->exists($newPath)) {
                    Storage::disk('public')->delete($newPath);
                }
            }
            Log::error('[ArAssetController::update] Gagal memperbarui AR Asset', [
                'ar_asset_id' => $arAsset->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['error' => 'Terjadi kesalahan saat memperbarui AR Asset. Data sebelumnya tetap aman.'])
                ->withInput();
        }

        return redirect()->route('dosen.ar-assets.show', $arAsset)->with('success', 'AR Asset berhasil diperbarui!' . $compressionInfo);
    }

    public function destroy(ArAsset $arAsset)
    {
        $this->ensureAuth();
        $this->authorizeOwner($arAsset);

        foreach ([$arAsset->marker_image_path, $arAsset->pattern_file_path, $arAsset->model_file_path] as $filePath) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
        }

        $arAsset->delete();

        return redirect()->route('dosen.ar-assets.index')->with('success', "AR Asset '{$arAsset->title}' berhasil dihapus.");
    }

    public function downloadFile(ArAsset $arAsset, string $type)
    {
        $this->authorizeView($arAsset);

        $pathMap = [
            'marker' => $arAsset->marker_image_path,
            'pattern' => $arAsset->pattern_file_path,
            'model' => $arAsset->model_file_path,
        ];

        if (!isset($pathMap[$type]) || !Storage::disk('public')->exists($pathMap[$type])) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($pathMap[$type]);
    }

    private function authorizeView(ArAsset $arAsset)
    {
        if ($arAsset->visibility !== 'shared' && $arAsset->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk melihat AR Asset ini.');
        }
    }

    private function authorizeOwner(ArAsset $arAsset)
    {
        if ($arAsset->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak untuk mengedit atau menghapus AR Asset ini.');
        }
    }

    /**
     * Validasi isi berkas .patt (matriks angka 0-255 AR.js, hanya digit dan whitespace).
     */
    private function isValidPatternFile(UploadedFile $file): bool
    {
        $realPath = $file->getRealPath();
        if (!$realPath || !is_readable($realPath)) {
            return false;
        }

        $content = @file_get_contents($realPath);
        if (!is_string($content) || trim($content) === '') {
            return false;
        }

        return preg_match('/^[\s0-9]+$/', $content) === 1
            && preg_match('/\d/', $content) === 1;
    }

    /**
     * Validasi integritas struktur biner .glb (magic bytes "glTF", versi 1/2, panjang sesuai)
     * atau struktur JSON .gltf yang memiliki properti asset.version.
     */
    private function isValidModelFile(UploadedFile $file, string $ext): bool
    {
        $realPath = $file->getRealPath();
        if (!$realPath || !is_readable($realPath)) {
            return false;
        }

        if ($ext === 'glb') {
            $fileSize = @filesize($realPath);
            if (!is_int($fileSize) || $fileSize < 12) {
                return false;
            }

            $header = @file_get_contents($realPath, false, null, 0, 12);
            if (!is_string($header) || strlen($header) !== 12) {
                return false;
            }

            $magic = substr($header, 0, 4);
            $version = unpack('V', substr($header, 4, 4))[1] ?? 0;
            $declaredLength = unpack('V', substr($header, 8, 4))[1] ?? 0;

            return $magic === 'glTF'
                && in_array($version, [1, 2], true)
                && $declaredLength === $fileSize;
        }

        if ($ext === 'gltf') {
            $content = @file_get_contents($realPath);
            if (!is_string($content) || trim($content) === '') {
                return false;
            }
            if (stripos($content, '<?php') !== false || stripos($content, '<script') !== false) {
                return false;
            }
            $decoded = json_decode($content, true);

            return json_last_error() === JSON_ERROR_NONE
                && is_array($decoded)
                && isset($decoded['asset'])
                && is_array($decoded['asset'])
                && isset($decoded['asset']['version']);
        }

        return false;
    }
}
