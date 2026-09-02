@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <x-common.breadcrumb :items="[['label' => 'Perpustakaan AR Global']]" />

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2.5">
                <svg class="w-7 h-7 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Perpustakaan Asset 3D & AR Global
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">
                Pantau seluruh model 3D (.glb), marker (.png), dan pattern AR yang diunggah oleh para dosen di seluruh mata kuliah.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3.5 py-1.5 bg-purple-50 dark:bg-purple-950/50 border border-purple-200 dark:border-purple-800/60 text-purple-700 dark:text-purple-300 font-bold rounded-xl text-xs">
                Total {{ $stats['total'] }} Model 3D
            </span>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Filter Form -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        <form method="GET" action="{{ route('admin.ar-assets.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 items-end">
            <!-- Search -->
            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase mb-1">Cari Judul Asset</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Contoh: Gearbox, Piston, Bearing..."
                           class="w-full pl-9 pr-3 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-xs sm:text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Filter Kategori -->
            <div>
                <label class="block text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase mb-1">Kategori</label>
                <select name="category" class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-xs sm:text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500">
                    <option value="semua">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Dosen -->
            <div>
                <label class="block text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase mb-1">Dosen Uploader</label>
                <select name="teacher_id" class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-xs sm:text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500">
                    <option value="semua">Semua Dosen</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}" {{ (string)$teacherId === (string)$t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl text-xs sm:text-sm transition text-center shadow-xs">
                    Filter
                </button>
                <a href="{{ route('admin.ar-assets.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-bold rounded-xl text-xs sm:text-sm transition text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- AR Assets Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($assets as $asset)
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-5 shadow-xs flex flex-col justify-between space-y-4 hover:border-purple-400 dark:hover:border-purple-600 transition">
                <!-- Top Section -->
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="w-11 h-11 rounded-xl bg-purple-50 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="px-2.5 py-0.5 text-xs font-bold rounded-md bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300">
                                {{ $asset->category }}
                            </span>
                            <form method="POST" action="{{ route('admin.ar-assets.toggle-visibility', $asset) }}">
                                @csrf
                                <button type="submit" class="px-2 py-0.5 text-[10px] font-bold rounded-md uppercase transition
                                    {{ $asset->visibility === 'shared' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' : 'bg-gray-200 text-gray-700 dark:bg-gray-600 dark:text-gray-300' }}"
                                    title="Klik untuk ubah visibilitas">
                                    {{ $asset->visibility }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-bold text-gray-900 dark:text-white text-base">{{ $asset->title }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2 mt-1">{{ $asset->description ?? 'Tidak ada deskripsi' }}</p>
                    </div>

                    <div class="p-3 bg-gray-50 dark:bg-gray-900/40 rounded-xl space-y-1 text-xs text-gray-600 dark:text-gray-400">
                        <div>Dosen: <strong class="text-gray-900 dark:text-white">{{ $asset->owner?->name ?? 'Dosen' }}</strong></div>
                        <div>Digunakan di: <strong class="text-indigo-600 dark:text-indigo-400">{{ $asset->materials_count }} Materi Perkuliahan</strong></div>
                    </div>
                </div>

                <!-- Bottom Actions -->
                <div class="pt-3 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('admin.ar-assets.download', ['arAsset' => $asset->id, 'type' => 'model']) }}"
                           class="px-2.5 py-1.5 bg-purple-50 hover:bg-purple-100 dark:bg-purple-950/50 dark:hover:bg-purple-900/80 text-purple-700 dark:text-purple-300 rounded-lg text-xs font-bold transition flex items-center gap-1"
                           title="Unduh 3D Model GLB">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            .GLB
                        </a>
                        <a href="{{ route('admin.ar-assets.download', ['arAsset' => $asset->id, 'type' => 'marker']) }}"
                           class="px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-xs font-bold transition"
                           title="Unduh Marker Image">
                            Marker
                        </a>
                        <a href="{{ route('admin.ar-assets.download', ['arAsset' => $asset->id, 'type' => 'pattern']) }}"
                           class="px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-xs font-bold transition"
                           title="Unduh Pattern File">
                            Pattern
                        </a>
                    </div>

                    <form method="POST" action="{{ route('admin.ar-assets.destroy', $asset) }}" data-confirm="Apakah Anda yakin ingin menghapus asset 3D AR '{{ addslashes($asset->title) }}' ini beserta file modelnya dari server?" data-ajax-form="true">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 text-red-600 hover:text-red-800 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/60 rounded-lg transition" title="Hapus Asset">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-sm text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700/60">
                Tidak ditemukan asset 3D AR yang cocok.
            </div>
        @endforelse
    </div>

    @if($assets->hasPages())
        <div class="p-4 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            {{ $assets->links() }}
        </div>
    @endif
</div>
@endsection
