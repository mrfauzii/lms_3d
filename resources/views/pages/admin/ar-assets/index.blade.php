@extends('layouts.app')

@push('scripts')
<script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js"></script>
@endpush

@section('content')
<div class="space-y-6" x-data="{
    is3DModalOpen: false,
    selectedAsset: null,
    modalViewMode: '3d',
    isModalPlaying: true,
    hasModalAnimation: false,

    open3DModal(assetData) {
        this.selectedAsset = assetData;
        this.modalViewMode = assetData.hasModel ? '3d' : 'marker';
        this.isModalPlaying = true;
        this.hasModalAnimation = false;
        this.is3DModalOpen = true;
        document.body.classList.add('overflow-hidden');
    },

    close3DModal() {
        this.is3DModalOpen = false;
        this.selectedAsset = null;
        document.body.classList.remove('overflow-hidden');
    }
}" @keydown.escape.window="if(is3DModalOpen) close3DModal()">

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
            @php
                // Format data untuk modal viewer
                $materialsList = $asset->materials->map(function($mat) {
                    return [
                        'id' => $mat->id,
                        'title' => $mat->title,
                        'meeting_number' => $mat->meeting->meeting_number ?? '-',
                        'meeting_title' => $mat->meeting->title ?? '',
                        'course_id' => $mat->meeting->course->id ?? null,
                        'course_name' => $mat->meeting->course->name ?? 'Mata Kuliah',
                        'course_code' => $mat->meeting->course->code ?? '',
                    ];
                })->values();

                $assetJsonData = [
                    'id' => $asset->id,
                    'title' => $asset->title,
                    'category' => $asset->category,
                    'description' => $asset->description ?? 'Tidak ada deskripsi tambahan.',
                    'visibility' => $asset->visibility,
                    'owner_name' => $asset->owner?->name ?? 'Dosen',
                    'created_at' => $asset->created_at->format('d M Y, H:i'),
                    'hasModel' => (bool)$asset->model_file_path,
                    'model_url' => $asset->model_file_path ? Storage::url($asset->model_file_path) : null,
                    'marker_url' => $asset->marker_image_path ? Storage::url($asset->marker_image_path) : null,
                    'pattern_filename' => $asset->pattern_file_path ? basename($asset->pattern_file_path) : null,
                    'download_model_url' => route('admin.ar-assets.download', ['arAsset' => $asset->id, 'type' => 'model']),
                    'download_marker_url' => route('admin.ar-assets.download', ['arAsset' => $asset->id, 'type' => 'marker']),
                    'download_pattern_url' => route('admin.ar-assets.download', ['arAsset' => $asset->id, 'type' => 'pattern']),
                    'materials' => $materialsList,
                    'materials_count' => $asset->materials_count,
                ];
            @endphp

            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-5 shadow-xs flex flex-col justify-between space-y-4 hover:border-purple-400 dark:hover:border-purple-600 transition group">
                <!-- Top Section -->
                <div class="space-y-3.5">
                    <!-- Top header: category & visibility -->
                    <div class="flex items-start justify-between gap-3">
                        <div class="w-11 h-11 rounded-xl bg-purple-50 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0 group-hover:scale-105 transition">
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

                    <!-- Title & description -->
                    <div>
                        <h3 class="font-bold text-gray-900 dark:text-white text-base group-hover:text-purple-600 dark:group-hover:text-purple-400 transition">{{ $asset->title }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2 mt-1">{{ $asset->description ?? 'Tidak ada deskripsi' }}</p>
                    </div>

                    <!-- Uploader info -->
                    <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                        <span>Dosen Pengunggah:</span>
                        <strong class="text-gray-800 dark:text-gray-200 font-semibold">{{ $asset->owner?->name ?? 'Dosen' }}</strong>
                    </div>

                    <!-- DETAIL PENGGUNAAN PADA MATA KULIAH & MATERI -->
                    <div class="p-3.5 bg-gray-50/80 dark:bg-gray-900/50 rounded-xl border border-gray-100 dark:border-gray-700/60 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                Digunakan Pada:
                            </span>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ $asset->materials_count > 0 ? 'bg-indigo-100 dark:bg-indigo-900/60 text-indigo-700 dark:text-indigo-300' : 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400' }}">
                                {{ $asset->materials_count }} Materi
                            </span>
                        </div>

                        @if($asset->materials->isEmpty())
                            <p class="text-xs text-gray-400 italic">Belum ditautkan ke materi perkuliahan mana pun.</p>
                        @else
                            <div class="space-y-1.5 max-h-36 overflow-y-auto pr-1 text-xs">
                                @foreach($asset->materials->take(3) as $mat)
                                    <div class="p-2 rounded-lg bg-white dark:bg-gray-800 border border-gray-200/70 dark:border-gray-700/60 space-y-0.5">
                                        <div class="flex items-center gap-1.5 font-bold text-gray-900 dark:text-white truncate">
                                            <span class="px-1.5 py-0.2 text-[10px] bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 rounded font-bold shrink-0">
                                                {{ $mat->meeting->course->code ?? 'MK' }}
                                            </span>
                                            <span class="truncate" title="{{ $mat->meeting->course->name ?? '-' }}">{{ $mat->meeting->course->name ?? '-' }}</span>
                                        </div>
                                        <div class="text-[11px] text-gray-500 dark:text-gray-400 flex items-center gap-1">
                                            <span class="text-indigo-600 dark:text-indigo-400 font-medium">P{{ $mat->meeting->meeting_number ?? '-' }}:</span>
                                            <span class="truncate font-medium text-gray-700 dark:text-gray-300" title="{{ $mat->title }}">{{ $mat->title }}</span>
                                        </div>
                                    </div>
                                @endforeach

                                @if($asset->materials->count() > 3)
                                    <button type="button" @click="open3DModal({{ json_encode($assetJsonData) }})" class="w-full text-center text-[11px] font-bold text-purple-600 hover:text-purple-700 dark:text-purple-400 py-1 hover:underline">
                                        + Lihat {{ $asset->materials->count() - 3 }} materi lainnya di popup →
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Bottom Actions -->
                <div class="pt-3 border-t border-gray-100 dark:border-gray-700 space-y-2.5">
                    <!-- Tombol View Model Pop-up 3D -->
                    <button type="button"
                            @click="open3DModal({{ json_encode($assetJsonData) }})"
                            class="w-full py-2 px-3 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold rounded-xl text-xs transition shadow-xs flex items-center justify-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>Preview 3D & Detail</span>
                    </button>

                    <!-- Download & Delete Controls -->
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1">
                            <a href="{{ route('admin.ar-assets.download', ['arAsset' => $asset->id, 'type' => 'model']) }}"
                               class="px-2 py-1 bg-purple-50 hover:bg-purple-100 dark:bg-purple-950/50 dark:hover:bg-purple-900/80 text-purple-700 dark:text-purple-300 rounded-lg text-[11px] font-bold transition flex items-center gap-1"
                               title="Unduh 3D Model GLB">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                .GLB
                            </a>
                            <a href="{{ route('admin.ar-assets.download', ['arAsset' => $asset->id, 'type' => 'marker']) }}"
                               class="px-2 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-[11px] font-bold transition"
                               title="Unduh Marker Image">
                                Marker
                            </a>
                            <a href="{{ route('admin.ar-assets.download', ['arAsset' => $asset->id, 'type' => 'pattern']) }}"
                               class="px-2 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-[11px] font-bold transition"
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

    <!-- 3D MODEL & DETAIL INTERACTIVE MODAL POPUP -->
    <div x-show="is3DModalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        <!-- Backdrop Blur -->
        <div x-show="is3DModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity"
             @click="close3DModal()"></div>

        <!-- Modal Container -->
        <div class="flex min-h-full items-center justify-center p-3 sm:p-5 text-center">
            <div x-show="is3DModalOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-gray-800 text-left shadow-2xl transition-all w-full max-w-5xl border border-gray-200 dark:border-gray-700 flex flex-col max-h-[90vh]">

                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between bg-gray-50/50 dark:bg-gray-900/40">
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-purple-100 dark:bg-purple-900/60 text-purple-700 dark:text-purple-300 uppercase tracking-wider" x-text="selectedAsset?.category || 'Kategori'"></span>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="selectedAsset?.title || 'Detail Model 3D AR'"></h3>
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-md uppercase"
                              :class="selectedAsset?.visibility === 'shared' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' : 'bg-gray-200 text-gray-700 dark:bg-gray-600 dark:text-gray-300'"
                              x-text="selectedAsset?.visibility"></span>
                    </div>
                    <button type="button" @click="close3DModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-2 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Modal Body: 2 Columns (Viewer on Left, Detail on Right) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 overflow-y-auto grow divide-y lg:divide-y-0 lg:divide-x divide-gray-200 dark:divide-gray-700">
                    
                    <!-- Left: Interactive 3D Model / Marker Viewer (7 cols) -->
                    <div class="lg:col-span-7 bg-slate-950 p-4 flex flex-col justify-between relative min-h-[380px] lg:min-h-[500px]">
                        <!-- Top Switcher (3D vs Marker) -->
                        <div class="flex items-center justify-between gap-2 z-20 mb-2">
                            <div class="bg-black/60 backdrop-blur-md rounded-xl p-1 border border-white/10 flex text-xs">
                                <button type="button"
                                        @click="modalViewMode = '3d'"
                                        :class="modalViewMode === '3d' ? 'bg-purple-600 text-white font-bold' : 'text-gray-300 hover:text-white'"
                                        class="px-3 py-1 rounded-lg transition flex items-center gap-1.5">
                                    <span>🧊 3D Interaktif</span>
                                </button>
                                <button type="button"
                                        @click="modalViewMode = 'marker'"
                                        :class="modalViewMode === 'marker' ? 'bg-purple-600 text-white font-bold' : 'text-gray-300 hover:text-white'"
                                        class="px-3 py-1 rounded-lg transition flex items-center gap-1.5">
                                    <span>🖼️ Marker AR</span>
                                </button>
                            </div>

                            <span class="text-[11px] text-gray-400 font-medium hidden sm:inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
                                Drag untuk memutar 360° • Scroll untuk zoom
                            </span>
                        </div>

                        <!-- 3D Canvas Container -->
                        <div class="w-full h-full relative rounded-2xl overflow-hidden bg-radial from-slate-900 to-black flex items-center justify-center border border-white/10 grow">
                            
                            <!-- 3D Mode -->
                            <template x-if="modalViewMode === '3d' && selectedAsset?.hasModel">
                                <div class="w-full h-full relative">
                                    <model-viewer
                                        x-ref="modalViewer"
                                        :src="selectedAsset?.model_url"
                                        :alt="selectedAsset?.title"
                                        auto-rotate
                                        autoplay
                                        camera-controls
                                        touch-action="pan-y"
                                        shadow-intensity="1.5"
                                        shadow-softness="0.8"
                                        exposure="1.1"
                                        class="w-full h-full"
                                        style="background-color: #030712; width: 100%; height: 100%; min-height: 380px;"
                                        @load="hasModalAnimation = $refs.modalViewer.availableAnimations && $refs.modalViewer.availableAnimations.length > 0">
                                    </model-viewer>

                                    <!-- Animation Play/Pause Control -->
                                    <button
                                        x-show="hasModalAnimation"
                                        x-cloak
                                        @click="if (isModalPlaying) { $refs.modalViewer.pause(); isModalPlaying = false; } else { $refs.modalViewer.play(); isModalPlaying = true; }"
                                        type="button"
                                        class="absolute bottom-4 right-4 z-20 px-3 py-1.5 bg-black/75 hover:bg-black/90 text-white rounded-xl border border-white/20 text-xs font-bold transition backdrop-blur-md flex items-center gap-1.5 shadow-lg cursor-pointer">
                                        <span x-text="isModalPlaying ? '⏹️ Hentikan Gerak 3D' : '▶️ Putar Animasi 3D'"></span>
                                    </button>
                                </div>
                            </template>

                            <!-- Marker Image Mode -->
                            <template x-if="modalViewMode === 'marker'">
                                <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center">
                                    <template x-if="selectedAsset?.marker_url">
                                        <img :src="selectedAsset?.marker_url" :alt="selectedAsset?.title" class="max-h-72 max-w-full object-contain rounded-xl shadow-md border border-white/20">
                                    </template>
                                    <template x-if="!selectedAsset?.marker_url">
                                        <div class="text-gray-400 text-xs italic">Marker image tidak tersedia untuk asset ini.</div>
                                    </template>
                                </div>
                            </template>

                            <template x-if="modalViewMode === '3d' && !selectedAsset?.hasModel">
                                <div class="text-gray-400 text-xs italic">File model 3D .GLB tidak ditemukan.</div>
                            </template>
                        </div>

                        <!-- Viewer Footer Notice -->
                        <div class="mt-2 text-center text-[11px] text-gray-500">
                            Rendering Engine: Google Model-Viewer v3.4.0 (WebGL / WebXR Compatible)
                        </div>
                    </div>

                    <!-- Right: Metadata & Detailed Usage List (5 cols) -->
                    <div class="lg:col-span-5 p-6 space-y-5 bg-white dark:bg-gray-800 overflow-y-auto">
                        
                        <!-- Description & Owner -->
                        <div class="space-y-3">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-400">Deskripsi Asset</h4>
                            <p class="text-sm text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/40 p-3.5 rounded-xl border border-gray-100 dark:border-gray-700" x-text="selectedAsset?.description"></p>
                            
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div class="p-3 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-100 dark:border-gray-700">
                                    <span class="text-gray-400 block text-[11px]">Dosen Pengunggah:</span>
                                    <strong class="text-gray-900 dark:text-white font-bold" x-text="selectedAsset?.owner_name"></strong>
                                </div>
                                <div class="p-3 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-100 dark:border-gray-700">
                                    <span class="text-gray-400 block text-[11px]">Tanggal Upload:</span>
                                    <strong class="text-gray-900 dark:text-white font-bold" x-text="selectedAsset?.created_at"></strong>
                                </div>
                            </div>
                        </div>

                        <!-- DETAIL LENGKAP PENGGUNAAN MATA KULIAH & MATERI -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    Mata Kuliah & Materi Terkait
                                </h4>
                                <span class="text-xs font-extrabold text-indigo-600 dark:text-indigo-400" x-text="(selectedAsset?.materials_count || 0) + ' Terhubung'"></span>
                            </div>

                            <template x-if="!selectedAsset?.materials || selectedAsset.materials.length === 0">
                                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-900/40 border border-gray-100 dark:border-gray-700 text-center text-xs text-gray-400 italic">
                                    AR Asset ini belum dihubungkan ke materi pada mata kuliah mana pun.
                                </div>
                            </template>

                            <template x-if="selectedAsset?.materials && selectedAsset.materials.length > 0">
                                <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                                    <template x-for="mat in selectedAsset.materials" :key="mat.id">
                                        <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-200/80 dark:border-gray-700/80 flex items-start justify-between gap-2">
                                            <div class="space-y-1">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="px-1.5 py-0.5 text-[10px] font-bold bg-indigo-100 dark:bg-indigo-900/60 text-indigo-700 dark:text-indigo-300 rounded" x-text="mat.course_code"></span>
                                                    <span class="font-bold text-gray-900 dark:text-white text-xs" x-text="mat.course_name"></span>
                                                </div>
                                                <div class="text-xs text-gray-600 dark:text-gray-300 flex items-center gap-1">
                                                    <span class="font-semibold text-indigo-600 dark:text-indigo-400" x-text="'Pertemuan ' + mat.meeting_number + ':'"></span>
                                                    <span x-text="mat.title"></span>
                                                </div>
                                            </div>
                                            <a :href="'/admin/courses/' + mat.course_id + '/enrollment'" class="p-1.5 text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition" title="Lihat Kelas">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                            </a>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <!-- Download Files Bundle -->
                        <div class="space-y-2 pt-2 border-t border-gray-100 dark:border-gray-700">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-400">Unduh Paket File AR</h4>
                            <div class="grid grid-cols-3 gap-2">
                                <a :href="selectedAsset?.download_model_url"
                                   class="py-2.5 px-3 bg-purple-50 hover:bg-purple-100 dark:bg-purple-950/50 dark:hover:bg-purple-900/80 text-purple-700 dark:text-purple-300 font-bold rounded-xl text-xs text-center border border-purple-200 dark:border-purple-800 transition flex flex-col items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    <span>Model 3D (.GLB)</span>
                                </a>
                                <a :href="selectedAsset?.download_marker_url"
                                   class="py-2.5 px-3 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-bold rounded-xl text-xs text-center border border-gray-200 dark:border-gray-600 transition flex flex-col items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>Marker (.PNG)</span>
                                </a>
                                <a :href="selectedAsset?.download_pattern_url"
                                   class="py-2.5 px-3 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-bold rounded-xl text-xs text-center border border-gray-200 dark:border-gray-600 transition flex flex-col items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Pattern (.PATT)</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-3.5 border-t border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/40 flex justify-end">
                    <button type="button" @click="close3DModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 font-bold rounded-xl text-xs transition">
                        Tutup Jendela
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
