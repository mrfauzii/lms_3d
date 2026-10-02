@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <x-common.breadcrumb :pageTitle="'Dashboard'" />

    <!-- Header Banner -->
    <div class="p-6 md:p-8 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 rounded-2xl text-white shadow-lg relative overflow-hidden flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="relative z-10 space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-semibold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Pusat Kontrol Administrator
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold">Selamat Datang, {{ Auth::user()->name }} 🛡️</h1>
            <p class="text-blue-100 text-xs md:text-sm max-w-2xl">
                Pantau seluruh ekosistem LMS 3D & AR Teknik Mesin: manajemen pengguna, mata kuliah, perpustakaan model 3D, serta aktivitas pembelajaran mahasiswa.
            </p>
        </div>
        <div class="relative z-10 flex flex-wrap gap-2.5">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-indigo-700 hover:bg-blue-50 font-bold rounded-xl text-sm transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Kelola Pengguna
            </a>
            <a href="{{ route('admin.courses.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-900/50 hover:bg-indigo-900 text-white font-bold rounded-xl text-sm transition border border-white/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Mata Kuliah
            </a>
        </div>
        <div class="absolute right-0 bottom-0 opacity-10 pointer-events-none transform translate-x-6 translate-y-6">
            <svg class="w-64 h-64 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zm0 9l2.5-1.25L12 8.5l-2.5 1.25L12 11zm0 3.5l-5-2.5L2 14.5l10 5 10-5-5-2.5-5 2.5z"/></svg>
        </div>
    </div>

    <!-- Alert success/error -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- System Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Users Card -->
        <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Pengguna</p>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $totalUsers }}</h3>
                <div class="flex items-center gap-2 mt-1.5 text-xs text-gray-500 dark:text-gray-400 font-medium">
                    <span class="text-indigo-600 dark:text-indigo-400 font-bold">{{ $totalDosen }} Dosen</span> • 
                    <span class="text-emerald-600 dark:text-emerald-400 font-bold">{{ $totalStudents }} Mhs</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </div>

        <!-- Total Courses Card -->
        <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Mata Kuliah</p>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $totalCourses }}</h3>
                <span class="text-xs text-blue-600 dark:text-blue-400 font-medium mt-1 inline-block">Aktif di Sistem</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
        </div>

        <!-- Total 3D AR Assets Card -->
        <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Asset 3D & AR</p>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $totalArAssets }}</h3>
                <div class="flex items-center gap-2 mt-1.5 text-xs text-gray-500 dark:text-gray-400 font-medium">
                    <span class="text-purple-600 dark:text-purple-400 font-bold">{{ $sharedArAssets }} Shared</span> • 
                    <span>{{ $privateArAssets }} Privat</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>

        <!-- Total Learning Interactions Card -->
        <div class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aktivitas Mahasiswa</p>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $totalQuizAttempts + $totalSubmissions + $totalArViews }}</h3>
                <div class="flex items-center gap-1.5 mt-1.5 text-xs text-emerald-600 dark:text-emerald-400 font-medium">
                    <span>{{ $totalQuizAttempts }} Kuis • {{ $totalSubmissions }} Tugas</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"/></svg>
            </div>
        </div>
    </div>

    <!-- Main Grid: Recent Users & Recent Courses -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Courses Overview (2 cols) -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Mata Kuliah & Mahasiswa Terdaftar
                </h2>
                <a href="{{ route('admin.courses.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Kelola Semua →</a>
            </div>

            @if($recentCourses->isEmpty())
                <div class="text-center py-8 text-gray-500 dark:text-gray-400 text-sm">
                    Belum ada mata kuliah terdaftar.
                </div>
            @else
                <div class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($recentCourses as $c)
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-gray-50/50 dark:hover:bg-gray-700/30 px-3 rounded-xl transition">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 text-xs font-bold bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-md">{{ $c->code }}</span>
                                    <h3 class="font-bold text-gray-900 dark:text-white text-sm sm:text-base">{{ $c->name }}</h3>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                    <span>Pengampu: <strong>{{ $c->teacher->name ?? 'Belum Ditentukan' }}</strong></span>
                                    <span>•</span>
                                    <span>Semester {{ $c->semester_level }} ({{ $c->sks }} SKS)</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-2.5 py-1 bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60 rounded-lg text-xs font-bold">
                                    {{ $c->enrolled_students_count }} Mahasiswa
                                </span>
                                <a href="{{ route('admin.courses.enrollment', $c) }}" class="p-2 text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition" title="Kelola Peserta Kelas">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Users Distribution & Recent Users (1 col) -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Pengguna Terbaru
                </h2>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-purple-600 hover:text-purple-700 dark:text-purple-400">Lihat Semua →</a>
            </div>

            <div class="space-y-3">
                @foreach($recentUsers as $u)
                    <div class="p-3 bg-gray-50 dark:bg-gray-700/40 rounded-xl flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-indigo-100 dark:bg-indigo-900/60 text-indigo-700 dark:text-indigo-300 font-bold flex items-center justify-center text-xs">
                                {{ strtoupper(substr($u->name, 0, 2)) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 dark:text-white text-xs">{{ $u->name }}</h4>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400 truncate max-w-[140px]">{{ $u->email }}</p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-md uppercase
                            {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300' :
                              ($u->role === 'dosen' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300' :
                              'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300') }}">
                            {{ $u->role }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Secondary Grid: Recent AR Assets & Activity Logs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- AR Assets Library Card -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Asset 3D & AR Global Terkini
                </h2>
                <a href="{{ route('admin.ar-assets.index') }}" class="text-xs font-bold text-purple-600 hover:text-purple-700 dark:text-purple-400">Lihat Semua →</a>
            </div>

            <div class="space-y-3">
                @forelse($recentArAssets as $asset)
                    <div class="p-3.5 bg-gray-50 dark:bg-gray-700/40 rounded-xl flex items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <h4 class="font-bold text-gray-900 dark:text-white text-sm">{{ $asset->title }}</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                Diupload oleh: <strong class="text-gray-700 dark:text-gray-300">{{ $asset->owner->name ?? '-' }}</strong> • Kategori: <strong>{{ $asset->category }}</strong>
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 text-[11px] font-bold rounded-md {{ $asset->visibility === 'shared' ? 'bg-purple-100 text-purple-700 dark:bg-purple-900/50 dark:text-purple-300' : 'bg-gray-200 text-gray-700 dark:bg-gray-600 dark:text-gray-300' }}">
                                {{ ucfirst($asset->visibility) }}
                            </span>
                            <a href="{{ route('admin.ar-assets.download', ['arAsset' => $asset->id, 'type' => 'model']) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition" title="Download Model .glb">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 dark:text-gray-400 text-center py-4">Belum ada asset 3D AR.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Learning Activity Logs -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    Aktivitas Pembelajaran Terkini
                </h2>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 dark:text-emerald-400">Laporan Lengkap →</a>
            </div>

            <div class="space-y-3">
                @forelse($recentAttempts as $attempt)
                    <div class="p-3 bg-gray-50 dark:bg-gray-700/40 rounded-xl flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 dark:text-white">{{ $attempt->student->name ?? 'Mahasiswa' }}</p>
                                <p class="text-gray-500 dark:text-gray-400">Menyelesaikan Kuis: <strong>{{ $attempt->quiz->title ?? '-' }}</strong></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-extrabold text-emerald-600 dark:text-emerald-400">{{ $attempt->score ?? 0 }} Poin</span>
                            <p class="text-[10px] text-gray-400">{{ $attempt->completed_at ? $attempt->completed_at->diffForHumans() : '-' }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 dark:text-gray-400 text-center py-4">Belum ada data aktivitas pengerjaan kuis.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
