@extends('layouts.app')

@push('scripts')
<script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js"></script>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Back button & Header -->
    <div class="space-y-4">
        <a href="{{ route('dosen.ar-assets.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke AR Assets Library
        </a>

        <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <span class="px-2.5 py-1 text-xs font-bold bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-lg uppercase">{{ $asset->category }}</span>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $asset->title }}</h1>
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $asset->visibility === 'shared' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' }}">
                        {{ ucfirst($asset->visibility) }}
                    </span>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                    Pemilik Asset: <strong class="text-indigo-600 dark:text-indigo-400">{{ $asset->owner->name }}</strong> • Dibuat: {{ $asset->created_at->format('d M Y, H:i') }} • Diperbarui: {{ $asset->updated_at->format('d M Y, H:i') }}
                </p>
            </div>

            @if($asset->user_id === Auth::id())
                <div class="flex gap-2">
                    <a href="{{ route('dosen.ar-assets.edit', $asset) }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-xs font-medium rounded-xl transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit Asset
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Alert success/error -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Main Content Layout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- 3D Model Viewer & Preview (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-gray-100 dark:border-gray-700">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        Preview Interaktif Model 3D (.GLB / .GLTF)
                    </h2>
                    <a href="{{ route('dosen.ar-assets.download', [$asset, 'model']) }}" class="text-xs font-semibold px-3 py-1.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        Download 3D Model
                    </a>
                </div>

                <!-- Model Viewer Component -->
                <div class="h-96 w-full bg-gray-900 rounded-xl overflow-hidden relative flex items-center justify-center border border-gray-700" x-data="{ isPlaying: true, hasAnimation: false }">
                    @if($asset->model_file_path)
                        <model-viewer
                            x-ref="viewer"
                            src="{{ Storage::url($asset->model_file_path) }}"
                            alt="{{ $asset->title }}"
                            auto-rotate
                            autoplay
                            camera-controls
                            shadow-intensity="1"
                            class="w-full h-full"
                            style="background-color: #111827;"
                            @load="hasAnimation = $refs.viewer.availableAnimations && $refs.viewer.availableAnimations.length > 0">
                        </model-viewer>

                        <!-- Start / Stop Animation Control Button -->
                        <button
                            x-show="hasAnimation"
                            x-cloak
                            @click="if (isPlaying) { $refs.viewer.pause(); isPlaying = false; } else { $refs.viewer.play(); isPlaying = true; }"
                            type="button"
                            class="absolute bottom-3 right-3 z-20 px-3.5 py-1.5 bg-black/75 hover:bg-black/90 text-white rounded-xl border border-white/20 text-xs font-bold transition backdrop-blur-md flex items-center gap-1.5 shadow-lg cursor-pointer">
                            <span x-text="isPlaying ? '⏹️ Stop Animasi' : '▶️ Start Animasi'"></span>
                        </button>
                    @else
                        <div class="text-center text-gray-400 text-sm">
                            File 3D Model tidak ditemukan.
                        </div>
                    @endif
                </div>
                <p class="text-xs text-gray-400 italic">💡 Gunakan kursor/mouse untuk memutar 360°, melakukan zoom, dan menginspeksi komponen model 3D.</p>
            </div>

            <!-- Material Usage List -->
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    Materi Course yang Menggunakan Asset Ini ({{ $asset->materials->count() }})
                </h2>

                @if($asset->materials->isEmpty())
                    <p class="text-xs text-gray-400 italic">AR Asset ini belum dihubungkan ke materi course mana pun.</p>
                @else
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($asset->materials as $mat)
                            <div class="py-3 flex items-center justify-between">
                                <div>
                                    <h4 class="font-bold text-gray-900 dark:text-white text-sm">{{ $mat->title }}</h4>
                                    <span class="text-xs text-gray-500">Mata Kuliah: <strong>{{ $mat->meeting->course->name }}</strong> • Pertemuan {{ $mat->meeting->meeting_number }}</span>
                                </div>
                                <a href="{{ route('dosen.courses.show', $mat->meeting->course) }}" class="text-xs text-blue-600 font-medium hover:underline">Buka Course →</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar Files (Marker & Pattern) (1 col) -->
        <div class="space-y-6">
            <!-- Marker Image Card -->
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
                <div class="flex justify-between items-center pb-2 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="font-bold text-gray-900 dark:text-white text-base">Marker Image</h3>
                    <a href="{{ route('dosen.ar-assets.download', [$asset, 'marker']) }}" class="text-xs text-indigo-600 font-semibold hover:underline">Download</a>
                </div>

                <div class="h-56 bg-gray-100 dark:bg-gray-700 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-600 flex items-center justify-center">
                    @if($asset->marker_image_path)
                        <img src="{{ Storage::url($asset->marker_image_path) }}" alt="{{ $asset->title }}" class="w-full h-full object-contain p-2">
                    @else
                        <span class="text-xs text-gray-400">Preview marker tidak tersedia</span>
                    @endif
                </div>
            </div>

            <!-- Pattern File (.patt) Card -->
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-3">
                <div class="flex justify-between items-center pb-2 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="font-bold text-gray-900 dark:text-white text-base">Pattern File (.PATT)</h3>
                    <a href="{{ route('dosen.ar-assets.download', [$asset, 'pattern']) }}" class="text-xs text-indigo-600 font-semibold hover:underline">Download .patt</a>
                </div>
                <p class="text-xs text-gray-500">File pattern AR (.patt) digunakan oleh AR engine (seperti AR.js / MindAR) untuk mengenali marker fisik pada kamera.</p>
                <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl border border-gray-200 dark:border-gray-600 text-xs font-mono truncate text-gray-700 dark:text-gray-300">
                    {{ basename($asset->pattern_file_path) }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
