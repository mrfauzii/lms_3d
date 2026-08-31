@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <x-common.breadcrumb :pageTitle="'Dashboard'" />

    <!-- Header Banner -->
    <div class="p-6 bg-linear-to-r from-blue-600 to-indigo-700 rounded-2xl text-white shadow-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <span class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-semibold tracking-wide uppercase">LMS Teknik Mesin + AR</span>
            <h1 class="text-2xl md:text-3xl font-bold mt-2">Selamat Datang, {{ Auth::user()->name }} 👋</h1>
            <p class="text-blue-100 text-sm mt-1">Kelola pembelajaran, materi 3D AR, kuis, tugas, dan presensi mahasiswa secara terpadu.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('dosen.courses.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-blue-700 hover:bg-blue-50 font-medium rounded-xl text-sm transition shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Buat Course Baru
            </a>
            <a href="{{ route('dosen.ar-assets.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-800/60 hover:bg-blue-800 text-white font-medium rounded-xl text-sm transition border border-white/20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Upload AR Asset
            </a>
        </div>
    </div>

    <!-- Alert success/error -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Metrics Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Course</p>
                <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalCourses }}</h3>
                <span class="text-xs text-blue-600 dark:text-blue-400 font-medium mt-1 inline-block">Mata Kuliah Aktif</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
        </div>

        <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Mahasiswa</p>
                <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalStudents }}</h3>
                <span class="text-xs text-emerald-600 dark:text-emerald-400 font-medium mt-1 inline-block">Terdaftar di Kelas</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </div>

        <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Shared AR Assets</p>
                <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $sharedArAssets }}</h3>
                <span class="text-xs text-purple-600 dark:text-purple-400 font-medium mt-1 inline-block">Dapat Digunakan Bersama</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
            </div>
        </div>
    </div>

    <!-- Main Content Area: Recent Courses & Recent AR Assets -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Courses List Card (2 cols) -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Mata Kuliah Terbaru
                </h2>
                <a href="{{ route('dosen.courses.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400">Lihat Semua →</a>
            </div>

            @if($courses->isEmpty())
                <div class="text-center py-8 text-gray-500 dark:text-gray-400 text-sm">
                    Belum ada mata kuliah. Klik tombol <span class="font-semibold text-blue-600">Buat Course Baru</span> untuk memulai.
                </div>
            @else
                <div class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($courses as $c)
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-gray-50/50 dark:hover:bg-gray-700/30 px-3 rounded-xl transition">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 text-xs font-semibold bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-md">{{ $c->code }}</span>
                                    <h3 class="font-semibold text-gray-900 dark:text-white text-base">{{ $c->name }}</h3>
                                </div>
                                <div class="flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    <span>Semester {{ $c->semester_level }} ({{ $c->sks }} SKS)</span>
                                    <span>•</span>
                                    <span>{{ ucfirst($c->academic_term) }} {{ $c->academic_year }}</span>
                                    <span>•</span>
                                    <span class="text-emerald-600 dark:text-emerald-400 font-medium">16 Pertemuan</span>
                                </div>
                            </div>
                            <a href="{{ route('dosen.courses.show', $c) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 dark:bg-gray-700 hover:bg-blue-600 hover:text-white text-gray-700 dark:text-gray-200 text-xs font-medium rounded-lg transition self-start sm:self-center">
                                Kelola Course
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Recent AR Assets Sidebar Card (1 col) -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    AR Asset Terbaru
                </h2>
                <a href="{{ route('dosen.ar-assets.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Library →</a>
            </div>

            @if($recentArAssets->isEmpty())
                <div class="text-center py-8 text-gray-500 dark:text-gray-400 text-sm">
                    Belum ada AR Asset. Upload marker dan file .glb 3D model Anda.
                </div>
            @else
                <div class="space-y-3">
                    @foreach($recentArAssets as $asset)
                        <a href="{{ route('dosen.ar-assets.show', $asset) }}" class="p-3 border border-gray-100 dark:border-gray-700 rounded-xl flex items-center gap-3 hover:border-indigo-300 dark:hover:border-indigo-600 transition block group">
                            <div class="w-12 h-12 rounded-lg bg-gray-100 dark:bg-gray-700 overflow-hidden shrink-0 flex items-center justify-center">
                                @if($asset->marker_image_path)
                                    <img src="{{ Storage::url($asset->marker_image_path) }}" alt="{{ $asset->title }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-gray-900 dark:text-white text-sm truncate group-hover:text-indigo-600 transition">{{ $asset->title }}</h4>
                                <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    <span class="px-1.5 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-[10px] uppercase font-bold">{{ $asset->category }}</span>
                                    <span>•</span>
                                    <span class="{{ $asset->visibility === 'shared' ? 'text-emerald-600 font-medium' : 'text-gray-400' }}">{{ ucfirst($asset->visibility) }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
