@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('dosen.ar-assets.show', $asset) }}" class="p-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-600 hover:text-indigo-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit AR Asset: {{ $asset->title }}</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400">Perbarui informasi atau ganti file AR Asset.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 rounded-xl text-sm space-y-1">
            <p class="font-bold">Terjadi kesalahan validasi upload:</p>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dosen.ar-assets.update', $asset) }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 p-6 md:p-8 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs space-y-6">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <!-- Judul Asset -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama AR Asset *</label>
                <input type="text" name="title" value="{{ old('title', $asset->title) }}" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            </div>

            <!-- Kategori & Visibility -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Kategori *</label>
                    <select name="category" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                        <option value="Transmisi" {{ old('category', $asset->category) == 'Transmisi' ? 'selected' : '' }}>Transmisi</option>
                        <option value="Mesin" {{ old('category', $asset->category) == 'Mesin' ? 'selected' : '' }}>Mesin</option>
                        <option value="Komponen" {{ old('category', $asset->category) == 'Komponen' ? 'selected' : '' }}>Komponen</option>
                        <option value="Lainnya" {{ old('category', $asset->category) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Visibility / Hak Akses *</label>
                    <div class="flex gap-4 pt-2">
                        <label class="flex items-center gap-2 text-sm text-gray-800 dark:text-gray-200 cursor-pointer">
                            <input type="radio" name="visibility" value="shared" {{ old('visibility', $asset->visibility) === 'shared' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                            <span>Shared (Dosen Lain Bisa Pakai)</span>
                        </label>
                        <label class="flex items-center gap-2 text-sm text-gray-800 dark:text-gray-200 cursor-pointer">
                            <input type="radio" name="visibility" value="private" {{ old('visibility', $asset->visibility) === 'private' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                            <span>Private (Hanya Saya)</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Deskripsi Asset</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">{{ old('description', $asset->description) }}</textarea>
            </div>

            <!-- FILE UPLOAD BOXES (OPTIONAL UPDATE) -->
            <div class="pt-4 border-t border-gray-100 dark:border-gray-700 space-y-4">
                <h3 class="font-bold text-gray-900 dark:text-white text-sm">Ganti File AR Component (Kosongkan jika tidak ingin mengganti)</h3>

                <!-- 1. Marker Image -->
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-600 space-y-1.5">
                    <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider block">Ganti Marker Image (.png, .jpg)</label>
                    <input type="file" name="marker_image" accept="image/png,image/jpeg,image/jpg" class="w-full px-3 py-2 bg-white dark:bg-gray-800 border rounded-lg text-xs">
                </div>

                <!-- 2. Pattern File (.patt) -->
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-600 space-y-1.5">
                    <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider block">Ganti Pattern File (.patt)</label>
                    <input type="file" name="pattern_file" class="w-full px-3 py-2 bg-white dark:bg-gray-800 border rounded-lg text-xs">
                </div>

                <!-- 3. 3D Model (.glb / .gltf) -->
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-600 space-y-1.5">
                    <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider block">Ganti 3D Model (.glb atau .gltf)</label>
                    <input type="file" name="model_file" accept=".glb,.gltf" class="w-full px-3 py-2 bg-white dark:bg-gray-800 border rounded-lg text-xs">
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3">
            <a href="{{ route('dosen.ar-assets.show', $asset) }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl text-sm transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-sm transition shadow-xs">
                Perbarui AR Asset
            </button>
        </div>
    </form>
</div>
@endsection
