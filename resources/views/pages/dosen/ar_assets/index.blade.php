@extends('layouts.app')

@push('scripts')
<script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js"></script>
@endpush

@section('content')
<div class="space-y-6">
    <x-common.breadcrumb :items="[['label' => 'AR Assets Library']]" />

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        <div>
            <span class="px-3 py-1 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-full text-xs font-semibold uppercase tracking-wide">Augmented Reality Library</span>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">AR Assets Library</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kelola marker image, file pattern (.patt), dan 3D Model (.glb/.gltf) untuk pembelajaran interaktif.</p>
        </div>
        <a href="{{ route('dosen.ar-assets.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-xl text-sm transition shadow-xs">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah AR Asset Baru
        </a>
    </div>

    <!-- Alert success -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Category Tabs: My Assets vs Shared Assets -->
    <div class="flex border-b border-gray-200 dark:border-gray-700 gap-6">
        <a href="{{ route('dosen.ar-assets.index', ['tab' => 'my']) }}" class="pb-3 border-b-2 text-sm transition font-bold flex items-center gap-2 {{ $tab === 'my' ? 'border-indigo-600 text-indigo-600 dark:border-indigo-400 dark:text-indigo-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            My Assets (Asset Saya)
        </a>
        <a href="{{ route('dosen.ar-assets.index', ['tab' => 'shared']) }}" class="pb-3 border-b-2 text-sm transition font-bold flex items-center gap-2 {{ $tab === 'shared' ? 'border-indigo-600 text-indigo-600 dark:border-indigo-400 dark:text-indigo-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
            Shared Assets (Shared Dosen Lain)
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <form method="GET" action="{{ route('dosen.ar-assets.index') }}" class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs flex flex-col md:flex-row gap-4 justify-between items-center">
        <input type="hidden" name="tab" value="{{ $tab }}">

        <div class="w-full md:w-1/2 relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama AR Asset (ex: Gear Box, Piston)..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>

        <div class="w-full md:w-auto flex gap-3">
            <select name="category" class="px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                <option value="semua" {{ request('category') == 'semua' ? 'selected' : '' }}>Semua Kategori</option>
                <option value="Transmisi" {{ request('category') == 'Transmisi' ? 'selected' : '' }}>Transmisi</option>
                <option value="Mesin" {{ request('category') == 'Mesin' ? 'selected' : '' }}>Mesin</option>
                <option value="Komponen" {{ request('category') == 'Komponen' ? 'selected' : '' }}>Komponen</option>
                <option value="Lainnya" {{ request('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
            <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition">
                Filter
            </button>
        </div>
    </form>

    <!-- AR Assets Grid Cards -->
    @if($assets->isEmpty())
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700/60 p-12 text-center space-y-3">
            <div class="w-16 h-16 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Tidak ada AR Asset ditemukan</h3>
            <p class="text-sm text-gray-500 max-w-md mx-auto">Upload marker (.png/.jpg), pattern (.patt), dan 3D Model (.glb/.gltf) baru untuk memperkaya perpustakaan AR.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($assets as $asset)
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl overflow-hidden shadow-xs hover:shadow-md transition flex flex-col justify-between group">
                    <div>
                        <!-- Sketchfab-Style 3D Model Interactive Thumbnail -->
                        <div class="h-56 bg-slate-900 relative overflow-hidden flex items-center justify-center border-b border-gray-200 dark:border-gray-700" x-data="{ viewMode: '{{ $asset->model_file_path ? '3d' : 'marker' }}', isPlaying: true, hasAnimation: false }">
                            @if($asset->model_file_path)
                                <div class="w-full h-full relative" x-show="viewMode === '3d'">
                                    <model-viewer
                                        x-ref="viewer"
                                        src="{{ Storage::url($asset->model_file_path) }}"
                                        alt="{{ $asset->title }}"
                                        auto-rotate
                                        autoplay
                                        camera-controls
                                        touch-action="pan-y"
                                        shadow-intensity="1"
                                        poster="{{ $asset->marker_image_path ? Storage::url($asset->marker_image_path) : '' }}"
                                        class="w-full h-full"
                                        style="background-color: #0f172a; --poster-color: transparent;"
                                        @load="hasAnimation = $refs.viewer.availableAnimations && $refs.viewer.availableAnimations.length > 0">
                                    </model-viewer>
                                </div>
                            @endif

                            @if($asset->marker_image_path)
                                <div class="w-full h-full" x-show="viewMode === 'marker' || !{{ $asset->model_file_path ? 'true' : 'false' }}">
                                    <img src="{{ Storage::url($asset->marker_image_path) }}" alt="{{ $asset->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                </div>
                            @elseif(!$asset->model_file_path)
                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            @endif

                            <!-- Mode Switcher Badge (3D vs Marker) (Top Center) -->
                            <div class="absolute top-2 left-1/2 -translate-x-1/2 z-20">
                                @if($asset->model_file_path && $asset->marker_image_path)
                                    <div class="bg-black/75 backdrop-blur-md rounded-lg p-0.5 border border-white/20 flex text-[10px] shadow-xs">
                                        <button type="button" @click.stop="viewMode = '3d'" :class="viewMode === '3d' ? 'bg-indigo-600 text-white font-bold' : 'text-gray-300 hover:text-white'" class="px-2 py-0.5 rounded-md transition flex items-center gap-1">
                                            <span>🧊 3D</span>
                                        </button>
                                        <button type="button" @click.stop="viewMode = 'marker'" :class="viewMode === 'marker' ? 'bg-indigo-600 text-white font-bold' : 'text-gray-300 hover:text-white'" class="px-2 py-0.5 rounded-md transition flex items-center gap-1">
                                            <span>🖼️ Marker</span>
                                        </button>
                                    </div>
                                @elseif($asset->model_file_path)
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-indigo-600/90 text-white backdrop-blur-md flex items-center gap-1 shadow-xs">
                                        🧊 3D Model
                                    </span>
                                @endif
                            </div>

                            <!-- Start / Stop Animation Control Button -->
                            <button
                                x-show="hasAnimation && viewMode === '3d'"
                                x-cloak
                                @click.stop="if (isPlaying) { $refs.viewer.pause(); isPlaying = false; } else { $refs.viewer.play(); isPlaying = true; }"
                                type="button"
                                class="absolute bottom-2 right-2 z-20 px-2.5 py-1 bg-black/75 hover:bg-black/90 text-white rounded-lg border border-white/20 text-[10px] font-bold transition backdrop-blur-md flex items-center gap-1 shadow-md cursor-pointer">
                                <span x-text="isPlaying ? '⏹️ Stop' : '▶️ Start'"></span>
                            </button>
                        </div>

                        <!-- Asset Info -->
                        <div class="p-5 space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-bold text-gray-900 dark:text-white text-base truncate grow">{{ $asset->title }}</h3>
                                <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-md shrink-0 {{ $asset->visibility === 'shared' ? 'bg-emerald-600 text-white' : 'bg-gray-600 text-white' }}">
                                    {{ ucfirst($asset->visibility) }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2">{{ $asset->description ?? 'Tidak ada deskripsi.' }}</p>

                            <div class="pt-2 text-xs text-gray-500 dark:text-gray-400 flex items-center justify-between border-t border-gray-100 dark:border-gray-700">
                                <span>Owner: <strong class="text-indigo-600 dark:text-indigo-400">{{ $asset->owner->name }}</strong></span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div class="p-4 bg-gray-50/70 dark:bg-gray-700/30 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                        <a href="{{ route('dosen.ar-assets.show', $asset) }}" class="inline-flex items-center gap-1 text-xs font-bold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">
                            Detail & Preview 3D →
                        </a>

                        @if($asset->user_id === Auth::id())
                            <div class="flex items-center gap-1">
                                <a href="{{ route('dosen.ar-assets.edit', $asset) }}" class="p-1.5 text-gray-400 hover:text-blue-600" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('dosen.ar-assets.destroy', $asset) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus AR Asset 3D '{{ addslashes($asset->title) }}' ini beserta seluruh filenya?" data-ajax-form="true">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-rose-600" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $assets->links() }}
        </div>
    @endif
</div>
@endsection

