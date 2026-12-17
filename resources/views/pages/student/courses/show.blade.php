@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{
    activeMeeting: 1,
    active3dModal: null,
    activeMarkerModal: null,
    open3dModal(asset) {
        this.active3dModal = asset;
        this.logArInteraction(asset.id, 'preview_3d');
    },
    close3dModal() {
        this.active3dModal = null;
    },
    openMarkerModal(asset) {
        this.activeMarkerModal = asset;
        this.logArInteraction(asset.id, 'preview_marker');
    },
    closeMarkerModal() {
        this.activeMarkerModal = null;
    },
    logArInteraction(assetId, type) {
        fetch('/student/ar/' + assetId + '/log-interaction', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ type: type })
        }).catch(err => console.log(err));
    }
}">
    <x-common.breadcrumb :items="[
        ['label' => 'Course Saya', 'url' => route('student.courses.index')],
        ['label' => $course->name]
    ]" />

    <!-- Flash Alert Success/Error -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Course Header Info Card -->
    <div class="p-6 sm:p-8 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-gray-100 dark:border-gray-700 pb-6">
            <div class="space-y-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-1 text-xs font-bold bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-lg">{{ $course->code }}</span>
                    <span class="px-2.5 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg">Semester {{ $course->semester_level }}</span>
                    <span class="px-2.5 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg">{{ $course->sks }} SKS</span>
                    <span class="px-2.5 py-1 text-xs font-semibold bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-lg">Tahun Ajaran {{ $course->academic_year }} ({{ ucfirst($course->academic_term) }})</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white">{{ $course->name }}</h1>
                <p class="text-xs text-gray-500 dark:text-gray-400">Dosen Pengajar: <strong class="text-indigo-600 dark:text-indigo-400">{{ $course->teacher->name ?? 'Dosen LMS' }}</strong></p>
            </div>

            <!-- Progress Box -->
            <div class="w-full md:w-64 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-xl border border-gray-200 dark:border-gray-600 space-y-2 shrink-0">
                <div class="flex justify-between text-xs font-semibold">
                    <span class="text-gray-600 dark:text-gray-300">Progress Course</span>
                    <span class="text-indigo-600 dark:text-indigo-400 font-bold">{{ $progressPercentage }}%</span>
                </div>
                <div class="w-full h-2.5 bg-gray-200 dark:bg-gray-600 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full transition-all duration-500" style="width: {{ $progressPercentage }}%"></div>
                </div>
                <p class="text-[11px] text-gray-400 text-right">{{ $unlockedMeetings }} / {{ $totalMeetings }} pertemuan terbuka</p>
            </div>
        </div>

        @if($course->description)
            <div class="space-y-1">
                <h3 class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Deskripsi Mata Kuliah</h3>
                <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">{{ $course->description }}</p>
            </div>
        @endif
    </div>

    <!-- Meetings Accordion List Section -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Daftar Pertemuan Pembelajaran ({{ $totalMeetings }} Pertemuan)
            </h2>
            <span class="text-xs text-gray-400 font-medium hidden sm:inline">Klik baris pertemuan untuk membuka/menutup dropdown</span>
        </div>

        <div class="space-y-4">
            @foreach($meetingsStatus as $item)
                @php
                    $m = $item['meeting'];
                    $isUnlocked = $item['is_unlocked'];
                    $statusLabel = $item['status_label'];
                    $actProg = $item['activity_progress'];
                    $preTest = $item['preTest'];
                    $postTest = $item['postTest'];
                    $assignmentsWithStatus = $item['assignmentsWithStatus'];
                @endphp

                <div class="bg-white dark:bg-gray-800 border-2 {{ $isUnlocked ? 'border-gray-200 dark:border-gray-700/60' : 'border-gray-200 dark:border-gray-700/40 bg-gray-50/50 dark:bg-gray-800/50' }} rounded-2xl shadow-xs overflow-hidden transition">
                    
                    <!-- Accordion Header Bar -->
                    <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 cursor-pointer hover:bg-gray-50/80 dark:hover:bg-gray-700/40 select-none transition"
                         @click="activeMeeting = (activeMeeting === {{ $m->meeting_number }} ? null : {{ $m->meeting_number }})">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl font-bold text-sm flex items-center justify-center shrink-0 transition"
                                 :class="activeMeeting === {{ $m->meeting_number }} ? 'bg-indigo-600 text-white shadow-xs' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300'">
                                P{{ $m->meeting_number }}
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-base">Pertemuan {{ $m->meeting_number }}: {{ $m->clean_title }}</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-1">{{ $m->description ?? 'Modul dan aktivitas pembelajaran interaktif untuk Pertemuan ' . $m->meeting_number . '.' }}</p>
                            </div>
                        </div>

                        <!-- Summary Badges & Expand Chevron -->
                        <div class="flex items-center gap-2 flex-wrap">
                            @if($m->materials->count() > 0)
                                <span class="px-2.5 py-0.5 text-[11px] font-semibold bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-md">
                                    {{ $m->materials->count() }} Materi
                                </span>
                            @endif
                            @if($m->quizzes->count() > 0)
                                <span class="px-2.5 py-0.5 text-[11px] font-semibold bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-md">
                                    {{ $m->quizzes->count() }} Kuis
                                </span>
                            @endif
                            @if($m->assignments->count() > 0)
                                <span class="px-2.5 py-0.5 text-[11px] font-semibold bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded-md">
                                    {{ $m->assignments->count() }} Tugas
                                </span>
                            @endif

                            <!-- Lock Status / Progress Badge -->
                            @if($statusLabel === 'completed')
                                <span class="px-2.5 py-0.5 text-[11px] font-bold bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 rounded-md">
                                    ✓ Selesai
                                </span>
                            @elseif(!$isUnlocked)
                                <span class="px-2.5 py-0.5 text-[11px] font-bold bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 rounded-md flex items-center gap-1">
                                    🔒 Pre-Test Required
                                </span>
                            @endif

                            <svg class="w-5 h-5 text-gray-400 transition-transform duration-200" :class="activeMeeting === {{ $m->meeting_number }} ? 'rotate-180 text-indigo-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    <!-- Accordion Content Body (Dropdown Detail) -->
                    <div x-show="activeMeeting === {{ $m->meeting_number }}" x-collapse x-cloak class="p-6 border-t border-gray-100 dark:border-gray-700/60 bg-gray-50/30 dark:bg-gray-900/20 space-y-6">
                        @if(!$isUnlocked)
                            <!-- LOCKED GATE SCREEN -->
                            <div class="p-6 sm:p-8 bg-white dark:bg-gray-800 border-2 border-dashed border-amber-300 dark:border-amber-700/60 rounded-2xl text-center space-y-4 max-w-xl mx-auto shadow-xs">
                                <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </div>

                                <div class="space-y-1">
                                    <h3 class="text-base font-bold text-gray-900 dark:text-white">🔒 Pertemuan Terkunci</h3>
                                    <p class="text-xs text-gray-600 dark:text-gray-300">
                                        Pre-Test wajib diselesaikan sebelum kamu dapat mengakses materi pada pertemuan ini.
                                    </p>
                                </div>

                                @if($preTest)
                                    <div>
                                        <a href="{{ route('student.quizzes.show', $preTest) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl transition shadow-xs">
                                            Mulai Pre-Test Sekarang
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @else
                            <!-- UNLOCKED MEETING DETAIL CONTENT -->
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                
                                <!-- Left Column: Materi Pembelajaran & AR Assets (2 cols) -->
                                <div class="lg:col-span-2 space-y-6">
                                    @if($m->materials->count() > 0)
                                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
                                            <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                                Materi Pembelajaran
                                            </h2>

                                            <div class="space-y-6 divide-y divide-gray-100 dark:divide-gray-700">
                                                @foreach($m->materials as $mat)
                                                    <div class="pt-6 first:pt-0 space-y-4">
                                                        <!-- Material Title & Rich Description -->
                                                        <div class="space-y-1.5">
                                                            <h3 class="text-xl sm:text-2xl font-extrabold text-gray-900 dark:text-white tracking-tight">{{ $mat->title }}</h3>
                                                            @if($mat->description)
                                                                <div class="material-description-content mt-2">{!! \App\Services\HtmlSanitizer::sanitize($mat->description) !!}</div>
                                                            @endif
                                                        </div>

                                                        <!-- File PDF Download Card -->
                                                        @if($mat->file_path)
                                                            @php $isMatViewed = \App\Models\MaterialView::where('user_id', Auth::id())->where('material_id', $mat->id)->exists(); @endphp
                                                            <div class="mt-3 mb-1">
                                                                <a href="{{ route('student.materials.download', $mat) }}" target="_blank" class="flex items-center gap-4 p-4 {{ $isMatViewed ? 'bg-emerald-50/90 dark:bg-emerald-950/40 border-emerald-300 dark:border-emerald-800' : 'bg-indigo-50/90 dark:bg-indigo-950/50 border-indigo-200 dark:border-indigo-800/60' }} border rounded-2xl hover:shadow-sm transition group cursor-pointer w-full max-w-2xl">
                                                                    <div class="w-12 h-12 {{ $isMatViewed ? 'bg-emerald-100 dark:bg-emerald-900/60 text-emerald-600 dark:text-emerald-400 border-emerald-300' : 'bg-indigo-100 dark:bg-indigo-900/60 text-indigo-600 dark:text-indigo-400 border-indigo-200' }} border rounded-xl flex items-center justify-center shrink-0 shadow-2xs">
                                                                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                                                            <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM9.5 11.5C9.5 12.3 8.8 13 8 13H7V15H5.5V9H8C8.8 9 9.5 9.7 9.5 10.5V11.5ZM14.5 13.5C14.5 14.3 13.8 15 13 15H10.5V9H13C13.8 9 14.5 9.7 14.5 10.5V13.5ZM18.5 10.5H16.5V11.7H18V13H16.5V15H15V9H18.5V10.5ZM7 10.5H8V11.5H7V10.5ZM12 10.5H13V13.5H12V10.5Z"/>
                                                                        </svg>
                                                                    </div>
                                                                    <div class="grow min-w-0 text-left space-y-0.5">
                                                                        <div class="flex items-center justify-between gap-2">
                                                                            <span class="text-xs sm:text-sm font-extrabold text-gray-900 dark:text-white group-hover:text-indigo-600 transition flex items-center gap-2 truncate">
                                                                                <span class="truncate">{{ $mat->file_name ?? ('Dokumen_Materi.' . ($mat->file_type ?? 'file')) }}</span>
                                                                                <svg class="w-4 h-4 text-indigo-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                                            </span>
                                                                            @if($isMatViewed)
                                                                                <span class="px-2 py-0.5 text-[10px] font-extrabold bg-emerald-100 dark:bg-emerald-900/60 text-emerald-700 dark:text-emerald-300 rounded-md shrink-0">
                                                                                    ✓ Sudah Dibaca / Unduh
                                                                                </span>
                                                                            @endif
                                                                        </div>
                                                                        <span class="text-[11px] font-medium text-gray-500 dark:text-gray-400 block truncate">Klik untuk lihat / download {{ strtoupper($mat->file_type ?? 'File') }} di tab baru ↗</span>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        @endif

                                                        <!-- AR MARKER & 3D MODELS DIRECTLY BELOW MATERIAL -->
                                                        @if($mat->arAssets->count() > 0)
                                                            <div class="p-4 bg-purple-50/70 dark:bg-purple-950/40 border border-purple-200 dark:border-purple-800/60 rounded-2xl space-y-4">
                                                                <div class="flex items-center justify-between">
                                                                    <span class="text-xs font-extrabold text-purple-800 dark:text-purple-300 flex items-center gap-2">
                                                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                                                        AR Learning Objects Disertakan
                                                                    </span>
                                                                    <span class="text-[11px] font-semibold text-purple-600 dark:text-purple-400">({{ $mat->arAssets->count() }} Object 3D & Marker)</span>
                                                                </div>

                                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                                    @foreach($mat->arAssets as $arAsset)
                                                                        @php $isArViewed = \App\Models\ArAssetView::where('user_id', Auth::id())->where('ar_asset_id', $arAsset->id)->exists(); @endphp
                                                                        <div class="p-4 bg-white dark:bg-gray-800 rounded-2xl border {{ $isArViewed ? 'border-emerald-300 dark:border-emerald-800' : 'border-purple-200 dark:border-purple-800/60' }} shadow-sm space-y-3">
                                                                            <div class="flex items-center justify-between">
                                                                                <div class="flex items-center gap-1.5">
                                                                                    <span class="px-2.5 py-0.5 text-[11px] font-bold bg-purple-100 dark:bg-purple-900/60 text-purple-700 dark:text-purple-300 rounded-lg uppercase">{{ $arAsset->category }}</span>
                                                                                    @if($isArViewed)
                                                                                        <span class="px-2 py-0.5 text-[10px] font-extrabold bg-emerald-100 dark:bg-emerald-900/60 text-emerald-700 dark:text-emerald-300 rounded-md">
                                                                                            ✓ Selesai (3D/AR)
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                                <a href="{{ route('student.ar.download', [$arAsset, 'marker']) }}" class="text-[11px] font-semibold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1">
                                                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                                                    Download Marker
                                                                                </a>
                                                                            </div>

                                                                            <h4 class="text-sm font-extrabold text-gray-900 dark:text-white">{{ $arAsset->title }}</h4>

                                                                            <!-- Interactive HD Marker Image Preview Container -->
                                                                            <div @click="openMarkerModal({
                                                                                    id: '{{ $arAsset->id }}',
                                                                                    title: '{{ addslashes($arAsset->title) }}',
                                                                                    markerUrl: '{{ Storage::url($arAsset->marker_image_path) }}',
                                                                                    patternUrl: '{{ Storage::url($arAsset->pattern_file_path) }}',
                                                                                    modelUrl: '{{ Storage::url($arAsset->model_file_path) }}',
                                                                                    downloadUrl: '{{ route('student.ar.download', [$arAsset, 'marker']) }}'
                                                                                 })" 
                                                                                 class="group relative w-full h-56 sm:h-64 bg-slate-950 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 flex items-center justify-center p-1 shadow-inner cursor-pointer select-none">
                                                                                
                                                                                @if($arAsset->marker_image_path)
                                                                                    <img src="{{ Storage::url($arAsset->marker_image_path) }}" 
                                                                                         alt="Marker {{ $arAsset->title }}" 
                                                                                         class="w-full h-full object-contain p-1.5 transition-transform duration-300 group-hover:scale-105 group-hover:blur-[2px]">

                                                                                    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center p-4">
                                                                                        <span class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-extrabold text-xs rounded-xl shadow-xl border border-purple-400/40 transform -translate-y-1 group-hover:translate-y-0 transition-all duration-300 flex items-center gap-2">
                                                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                                                                            Perbesar Marker
                                                                                        </span>
                                                                                    </div>
                                                                                @else
                                                                                    <span class="text-xs text-gray-400">Marker Image Tidak Tersedia</span>
                                                                                @endif
                                                                            </div>

                                                                            @if($arAsset->description)
                                                                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $arAsset->description }}</p>
                                                                            @endif

                                                                            <!-- Action Buttons -->
                                                                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-gray-100 dark:border-gray-700/60">
                                                                                <a href="{{ route('student.ar.camera-frame', ['pattern' => Storage::url($arAsset->pattern_file_path), 'model' => Storage::url($arAsset->model_file_path), 'ar_asset_id' => $arAsset->id]) }}"
                                                                                   target="_blank"
                                                                                   @click="logArInteraction('{{ $arAsset->id }}', 'ar_scan')"
                                                                                   class="w-full py-2.5 px-3 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl transition shadow-xs flex items-center justify-center gap-1.5 cursor-pointer">
                                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                                                                                    Scan AR (Kamera) ↗
                                                                                </a>

                                                                                <button @click="open3dModal({
                                                                                    id: '{{ $arAsset->id }}',
                                                                                    title: '{{ addslashes($arAsset->title) }}',
                                                                                    modelUrl: '{{ Storage::url($arAsset->model_file_path) }}',
                                                                                    markerUrl: '{{ Storage::url($arAsset->marker_image_path) }}'
                                                                                })" type="button" class="w-full py-2.5 px-3 bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 font-bold text-xs rounded-xl transition border border-indigo-200 dark:border-indigo-800 flex items-center justify-center gap-1.5 cursor-pointer">
                                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                                                                    View 3D (Popup)
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs text-center">
                                            <p class="text-xs text-gray-400 italic">Belum ada materi pembelajaran untuk pertemuan ini.</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- Right Column: Quizzes, Assignments, Checklist (1 col) -->
                                <div class="space-y-6">
                                    <!-- Quizzes Card -->
                                    @if($m->quizzes->count() > 0)
                                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
                                            <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                                Kerjakan Soal
                                            </h2>

                                            <div class="space-y-3">
                                                @foreach($m->quizzes as $qItem)
                                                    @php
                                                        $isQDone = $qItem->isCompletedBy(Auth::user());
                                                        $qTypeLabel = match($qItem->type) {
                                                            'pre_test' => 'Pre-Test',
                                                            'modul_test' => 'Modul Test',
                                                            'post_test' => 'Post-Test',
                                                            default => strtoupper(str_replace('_', ' ', $qItem->type))
                                                        };
                                                        $qBadgeClass = match($qItem->type) {
                                                            'pre_test' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300',
                                                            'modul_test' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300',
                                                            'post_test' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300',
                                                            default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'
                                                        };
                                                        $activeAttempt = \App\Models\QuizAttempt::where('user_id', auth()->id())
                                                            ->where('quiz_id', $qItem->id)
                                                            ->where('status', 'in_progress')
                                                            ->first();
                                                    @endphp
                                                    <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-xl space-y-2">
                                                        <div class="flex justify-between items-center gap-2">
                                                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-md {{ $qBadgeClass }}">
                                                                {{ $qTypeLabel }}
                                                            </span>
                                                            @if($isQDone)
                                                                <span class="px-2 py-0.5 text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300 rounded-md shrink-0">
                                                                    ✓ Selesai
                                                                </span>
                                                            @elseif($activeAttempt)
                                                                <span class="px-2 py-0.5 text-[11px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300 rounded-md shrink-0 animate-pulse">
                                                                    ▶️ Sedang Dikerjakan
                                                                </span>
                                                            @else
                                                                <span class="px-2 py-0.5 text-[11px] font-semibold bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300 rounded-md shrink-0">
                                                                    Belum Dikerjakan
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <h3 class="text-xs font-bold text-gray-900 dark:text-white">{{ $qItem->title }}</h3>
                                                        <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                                            ⏱️ {{ $qItem->duration_minutes }} Menit • {{ $qItem->questions->count() }} Soal
                                                        </p>
                                                        <a href="{{ $isQDone ? route('student.quizzes.review', $qItem) : route('student.quizzes.show', $qItem) }}" class="w-full inline-flex justify-center items-center gap-1 text-xs font-semibold px-3 py-2 {{ $isQDone ? 'bg-emerald-600 hover:bg-emerald-700' : ($activeAttempt ? 'bg-amber-500 hover:bg-amber-600 font-bold' : 'bg-indigo-600 hover:bg-indigo-700') }} text-white rounded-lg transition shadow-2xs">
                                                            {{ $isQDone ? '💡 Lihat Hasil' : ($activeAttempt ? '▶️ Lanjutkan Pengerjaan' : 'Mulai Pengerjaan →') }}
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Assignments Card -->
                                    @if($assignmentsWithStatus->count() > 0)
                                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
                                            <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                Tugas Pertemuan
                                            </h2>

                                            <div class="space-y-3">
                                                @foreach($assignmentsWithStatus as $assignItem)
                                                    @php
                                                        $assign = $assignItem['assignment'];
                                                        $isSubmitted = $assignItem['is_submitted'];
                                                        $submission = $assignItem['submission'];
                                                    @endphp
                                                    <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-xl space-y-3">
                                                        <div class="flex justify-between items-start">
                                                            <h3 class="text-xs font-bold text-gray-900 dark:text-white">{{ $assign->title }}</h3>
                                                            @if($isSubmitted)
                                                                <span class="px-2 py-0.5 text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300 rounded-md shrink-0">
                                                                    ✓ Submitted
                                                                </span>
                                                            @else
                                                                <span class="px-2 py-0.5 text-[11px] font-semibold bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300 rounded-md shrink-0">
                                                                    Belum Submit
                                                                </span>
                                                            @endif
                                                        </div>

                                                        <p class="text-[11px] text-gray-500 dark:text-gray-400">Deadline: <strong>{{ $assign->deadline ? $assign->deadline->format('d M Y, H:i') : '-' }}</strong></p>

                                                        <a href="{{ route('student.assignments.show', $assign) }}" class="w-full inline-flex justify-center text-xs font-semibold px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition shadow-xs">
                                                            {{ $isSubmitted ? 'Lihat Submission' : 'Buka & Submit Tugas' }}
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <!-- COMPACT ACTIVITY CHECKLIST CARD -->
                                    @if($isUnlocked && isset($actProg))
                                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-5 shadow-xs space-y-3">
                                            <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-700 pb-3">
                                                <h3 class="text-sm font-extrabold text-gray-900 dark:text-white flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    Checklist Pertemuan
                                                </h3>
                                                <span class="px-2 py-0.5 text-[11px] font-bold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 rounded-md">
                                                    {{ $actProg['completed_items'] }}/{{ $actProg['total_items'] }} ({{ $actProg['percentage'] }}%)
                                                </span>
                                            </div>

                                            <!-- Progress Bar -->
                                            <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-2 overflow-hidden">
                                                <div class="bg-indigo-600 h-full transition-all duration-300" style="width: {{ $actProg['percentage'] }}%"></div>
                                            </div>

                                            <!-- Simple Checklist Items List -->
                                            <div class="space-y-1.5 pt-1">
                                                @foreach($actProg['items'] as $chkItem)
                                                    <div class="p-2 rounded-lg text-xs flex items-center justify-between gap-2 {{ $chkItem['is_completed'] ? 'bg-emerald-50/50 dark:bg-emerald-950/20 text-emerald-900 dark:text-emerald-200' : 'bg-gray-50 dark:bg-gray-700/40 text-gray-600 dark:text-gray-400' }}">
                                                        <div class="flex items-center gap-2 min-w-0">
                                                            <span class="w-4 h-4 rounded-full {{ $chkItem['is_completed'] ? 'bg-emerald-500 text-white' : 'bg-gray-300 dark:bg-gray-600 text-gray-500' }} text-[9px] font-extrabold flex items-center justify-center shrink-0">
                                                                {{ $chkItem['is_completed'] ? '✓' : '' }}
                                                            </span>
                                                            <span class="truncate text-[11px] font-medium" title="{{ $chkItem['title'] }}">{{ $chkItem['title'] }}</span>
                                                        </div>
                                                        <span class="text-[10px] font-bold shrink-0 {{ $chkItem['is_completed'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-400' }}">
                                                            {{ $chkItem['is_completed'] ? 'Selesai' : 'Belum' }}
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- POPUP MODAL 1: VIEW 3D MODEL INTERACTIVE POPUP -->
    <template x-teleport="body">
        <div x-show="active3dModal !== null" x-cloak class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center bg-black/75 backdrop-blur-md p-3 sm:p-4 overflow-y-auto">
            <div @click.away="close3dModal()" class="relative bg-white dark:bg-gray-800 rounded-3xl max-w-3xl w-full p-6 space-y-4 shadow-2xl border border-gray-200 dark:border-gray-700 my-auto overflow-hidden">
                <!-- Close Button -->
                <button @click="close3dModal()" type="button" class="absolute right-4 top-4 text-gray-400 hover:text-gray-600 dark:hover:text-white p-1.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 text-xs font-bold bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-lg">Model 3D Interaktif</span>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="active3dModal ? active3dModal.title : ''"></h3>
                </div>

                <!-- Interactive Model Viewer Container -->
                <div class="h-[420px] w-full bg-slate-900 rounded-xl overflow-hidden relative flex items-center justify-center border border-gray-700 shadow-inner" x-data="{ isPlaying: true, hasAnimation: false }">
                    <model-viewer
                        x-ref="viewer"
                        :src="active3dModal ? active3dModal.modelUrl : ''"
                        :alt="active3dModal ? active3dModal.title : 'Model 3D'"
                        auto-rotate
                        autoplay
                        camera-controls
                        touch-action="pan-y"
                        shadow-intensity="1"
                        exposure="1"
                        loading="lazy"
                        class="w-full h-full"
                        style="width: 100%; height: 100%; min-height: 400px; background-color: #0f172a;"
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
                </div>
                <div class="flex justify-between items-center text-xs text-gray-500 dark:text-gray-300">
                    <span>💡 Gunakan kursor mouse / sentuhan layar HP untuk memutar 360°, zoom, dan pan.</span>
                    <button @click="close3dModal()" type="button" class="px-4 py-1.5 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 font-bold rounded-lg transition">Tutup</button>
                </div>
            </div>
        </div>
    </template>

    <!-- POPUP MODAL 2: HD MARKER LIGHTBOX MODAL -->
    <template x-teleport="body">
        <div x-show="activeMarkerModal !== null" x-cloak class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center bg-black/80 backdrop-blur-md p-3 sm:p-6 overflow-y-auto">
            <div @click.away="closeMarkerModal()" class="relative bg-white dark:bg-gray-800 rounded-3xl max-w-2xl w-full p-6 space-y-5 shadow-2xl border border-gray-200 dark:border-gray-700 my-auto overflow-hidden">
                
                <!-- Close Button -->
                <button @click="closeMarkerModal()" type="button" class="absolute right-4 top-4 text-gray-400 hover:text-gray-600 dark:hover:text-white p-1.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <!-- Modal Header -->
                <div class="flex items-center gap-2 pr-8">
                    <span class="px-2.5 py-0.5 text-xs font-extrabold bg-purple-100 dark:bg-purple-900/60 text-purple-800 dark:text-purple-200 rounded-lg uppercase">Marker HD</span>
                    <h3 class="text-lg font-extrabold text-gray-900 dark:text-white" x-text="activeMarkerModal ? activeMarkerModal.title : ''"></h3>
                </div>

                <!-- Large High Definition Marker Preview Display -->
                <div class="w-full bg-slate-900 dark:bg-slate-950 rounded-2xl p-4 sm:p-6 border border-slate-200 dark:border-slate-800 flex flex-col items-center justify-center gap-3 shadow-inner">
                    <div class="w-full max-w-[420px] aspect-square bg-white p-2 rounded-xl border-4 border-slate-800 shadow-2xl overflow-hidden flex items-center justify-center">
                        <img :src="activeMarkerModal ? activeMarkerModal.markerUrl : ''" 
                             :alt="activeMarkerModal ? activeMarkerModal.title : 'Marker HD'"
                             class="w-full h-full object-contain">
                    </div>
                    <span class="text-xs font-extrabold text-purple-900 dark:text-purple-200 bg-purple-100 dark:bg-purple-950/90 px-3.5 py-1.5 rounded-full border border-purple-300 dark:border-purple-600/50 flex items-center gap-1.5 shadow-xs text-center">
                        💡 Siap Dinisikan: Arahkan Kamera HP ke Gambar Marker di Atas
                    </span>
                </div>

                <!-- Panduan 3 Langkah Scan AR -->
                <div class="grid grid-cols-3 gap-2 text-center p-3.5 bg-purple-50 dark:bg-purple-900/40 rounded-2xl border border-purple-200 dark:border-purple-700/60 text-xs">
                    <div class="space-y-1">
                        <span class="w-6 h-6 rounded-full bg-purple-600 text-white font-black inline-flex items-center justify-center text-xs shadow-xs">1</span>
                        <p class="font-extrabold text-gray-900 dark:text-white text-[12px]">Tampilkan Marker</p>
                        <p class="text-[11px] font-medium text-gray-600 dark:text-purple-200">Di layar laptop ini atau cetak</p>
                    </div>
                    <div class="space-y-1">
                        <span class="w-6 h-6 rounded-full bg-purple-600 text-white font-black inline-flex items-center justify-center text-xs shadow-xs">2</span>
                        <p class="font-extrabold text-gray-900 dark:text-white text-[12px]">Buka Kamera AR</p>
                        <p class="text-[11px] font-medium text-gray-600 dark:text-purple-200">Gunakan browser HP Anda</p>
                    </div>
                    <div class="space-y-1">
                        <span class="w-6 h-6 rounded-full bg-purple-600 text-white font-black inline-flex items-center justify-center text-xs shadow-xs">3</span>
                        <p class="font-extrabold text-gray-900 dark:text-white text-[12px]">Scan & Lihat 3D</p>
                        <p class="text-[11px] font-medium text-gray-600 dark:text-purple-200">Arahkan kamera ke marker</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap sm:flex-nowrap items-center justify-between gap-2 pt-2 border-t border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <!-- Open AR Camera Tab Button -->
                        <a :href="activeMarkerModal ? ('/student/ar/camera-frame?pattern=' + encodeURIComponent(activeMarkerModal.patternUrl) + '&model=' + encodeURIComponent(activeMarkerModal.modelUrl) + '&ar_asset_id=' + activeMarkerModal.id) : '#'"
                           target="_blank"
                           @click="if(activeMarkerModal) logArInteraction(activeMarkerModal.id, 'ar_scan')"
                           class="py-2.5 px-4 bg-purple-600 hover:bg-purple-700 text-white font-extrabold text-xs rounded-xl transition shadow-sm flex items-center justify-center gap-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                            📷 Buka Kamera AR ↗
                        </a>

                        <!-- Download Marker Button -->
                        <a :href="activeMarkerModal ? activeMarkerModal.downloadUrl : '#'"
                           class="py-2.5 px-4 bg-indigo-50 dark:bg-indigo-900/60 hover:bg-indigo-100 dark:hover:bg-indigo-900 text-indigo-700 dark:text-indigo-200 font-extrabold text-xs rounded-xl transition border border-indigo-200 dark:border-indigo-700 flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            📥 Download PNG
                        </a>
                    </div>

                    <button @click="closeMarkerModal()" type="button" class="py-2.5 px-5 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-extrabold text-xs rounded-xl transition cursor-pointer w-full sm:w-auto">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </template>
</div>
@endsection
