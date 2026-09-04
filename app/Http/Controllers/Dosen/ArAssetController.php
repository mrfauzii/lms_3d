<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\ArAsset;
use App\Models\User;
use App\Services\GlbCompressorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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

        $patternExt = strtolower($request->file('pattern_file')->getClientOriginalExtension());
        if ($patternExt !== 'patt') {
            return back()->withErrors(['pattern_file' => 'File pattern harus berekstensi .patt'])->withInput();
        }

        $modelExt = strtolower($request->file('model_file')->getClientOriginalExtension());
        if (!in_array($modelExt, ['glb', 'gltf'])) {
            return back()->withErrors(['model_file' => 'File 3D Model harus berekstensi .glb atau .gltf'])->withInput();
        }

        $markerPath = $request->file('marker_image')->store('ar_assets/markers', 'public');
        $patternPath = $request->file('pattern_file')->store('ar_assets/patterns', 'public');
        $modelPath = $request->file('model_file')->store('ar_assets/models', 'public');

        $compressionResult = GlbCompressorService::compress($modelPath);

        $asset = ArAsset::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'],
            'marker_image_path' => $markerPath,
            'pattern_file_path' => $patternPath,
            'model_file_path' => $modelPath,
            'visibility' => $validated['visibility'],
        ]);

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

        if ($request->hasFile('marker_image')) {
            if (Storage::disk('public')->exists($arAsset->marker_image_path)) {
                Storage::disk('public')->delete($arAsset->marker_image_path);
            }
            $arAsset->marker_image_path = $request->file('marker_image')->store('ar_assets/markers', 'public');
        }

        if ($request->hasFile('pattern_file')) {
            $patternExt = strtolower($request->file('pattern_file')->getClientOriginalExtension());
            if ($patternExt !== 'patt') {
                return back()->withErrors(['pattern_file' => 'File pattern harus berekstensi .patt'])->withInput();
            }
            if (Storage::disk('public')->exists($arAsset->pattern_file_path)) {
                Storage::disk('public')->delete($arAsset->pattern_file_path);
            }
            $arAsset->pattern_file_path = $request->file('pattern_file')->store('ar_assets/patterns', 'public');
        }

        $compressionInfo = '';
        if ($request->hasFile('model_file')) {
            $modelExt = strtolower($request->file('model_file')->getClientOriginalExtension());
            if (!in_array($modelExt, ['glb', 'gltf'])) {
                return back()->withErrors(['model_file' => 'File 3D Model harus berekstensi .glb atau .gltf'])->withInput();
            }
            if (Storage::disk('public')->exists($arAsset->model_file_path)) {
                Storage::disk('public')->delete($arAsset->model_file_path);
            }
            $arAsset->model_file_path = $request->file('model_file')->store('ar_assets/models', 'public');
            $compressionResult = GlbCompressorService::compress($arAsset->model_file_path);
            if (($compressionResult['status'] ?? '') === 'compressed') {
                $compressionInfo = " (File 3D dikompresi sebesar {$compressionResult['savings_percent']}%)";
            }
        }

        $arAsset->title = $validated['title'];
        $arAsset->description = $validated['description'] ?? null;
        $arAsset->category = $validated['category'];
        $arAsset->visibility = $validated['visibility'];
        $arAsset->save();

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
}
