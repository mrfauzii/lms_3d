@extends('layouts.app')

@push('scripts')
<script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js"></script>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="space-y-4">
        <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 text-xs font-bold bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 rounded-lg uppercase">{{ $asset->category }}</span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">• AR Learning 3D</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $asset->title }}</h1>
                @if($asset->description)
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $asset->description }}</p>
                @endif
            </div>

            <span class="px-3 py-1 text-xs font-semibold bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-300 rounded-xl">
                Pengguna / Viewer AR
            </span>
        </div>
    </div>

    <!-- Main Content Layout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- 3D Model Viewer (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-gray-100 dark:border-gray-700">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        Inspeksi Model 3D Interaktif (.GLB)
                    </h2>
                    @if($asset->model_file_path)
                        <a href="{{ route('student.ar.download', [$asset, 'model']) }}" class="text-xs font-semibold px-3 py-1.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download 3D Model
                        </a>
                    @endif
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
                        <div class="text-center text-gray-400 text-xs">
                            File 3D Model tidak ditemukan.
                        </div>
                    @endif
                </div>
                <p class="text-xs text-gray-400 italic">💡 Putar 360°, zoom, dan inspeksi komponen 3D menggunakan mouse / sentuhan jari pada smartphone.</p>
            </div>
        </div>

        <!-- Sidebar Marker Info (1 col) -->
        <div class="space-y-6">
            <!-- Marker Image Card -->
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
                <div class="flex justify-between items-center pb-2 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="font-bold text-gray-900 dark:text-white text-sm">Marker Image untuk AR</h3>
                    @if($asset->marker_image_path)
                        <a href="{{ route('student.ar.download', [$asset, 'marker']) }}" class="text-xs text-indigo-600 font-semibold hover:underline">Download Marker</a>
                    @endif
                </div>

                <div class="h-48 bg-gray-100 dark:bg-gray-700 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-600 flex items-center justify-center">
                    @if($asset->marker_image_path)
                        <img src="{{ Storage::url($asset->marker_image_path) }}" alt="{{ $asset->title }}" class="w-full h-full object-contain p-2">
                    @else
                        <span class="text-xs text-gray-400">Marker image tidak tersedia</span>
                    @endif
                </div>
                <p class="text-[11px] text-gray-500 dark:text-gray-400">Cetak atau tampilkan marker ini pada layar lain, lalu arahkan kamera AR untuk memicu munculnya objek 3D.</p>
            </div>

            <!-- Pattern Download Card -->
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-3">
                <div class="flex justify-between items-center pb-2 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="font-bold text-gray-900 dark:text-white text-sm">Pattern File (.PATT)</h3>
                    @if($asset->pattern_file_path)
                        <a href="{{ route('student.ar.download', [$asset, 'pattern']) }}" class="text-xs text-indigo-600 font-semibold hover:underline">Download .patt</a>
                    @endif
                </div>
                <p class="text-[11px] text-gray-500 dark:text-gray-400">File pattern AR yang digunakan oleh engine AR kamera.</p>
            </div>
        </div>
    </div>
</div>
@endsection
