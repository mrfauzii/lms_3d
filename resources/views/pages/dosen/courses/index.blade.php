@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <x-common.breadcrumb :items="[['label' => 'Courses']]" />

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Daftar Mata Kuliah (Courses)</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kelola mata kuliah, 16 pertemuan, materi, AR asset, kuis, tugas, dan absensi.</p>
        </div>
        <a href="{{ route('dosen.courses.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition shadow-xs">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Course Baru
        </a>
    </div>

    <!-- Alert status -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Search & Filter Bar -->
    <form method="GET" action="{{ route('dosen.courses.index') }}" class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search field -->
            <div class="md:col-span-2 space-y-1">
                <label class="text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Cari Course / Kode</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode mata kuliah (ex: TMS101)..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Semester Akademik Filter -->
            <div class="space-y-1">
                <label class="text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Semester Akademik</label>
                <select name="academic_term" class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <option value="semua" {{ request('academic_term') == 'semua' ? 'selected' : '' }}>Semua Semester</option>
                    <option value="ganjil" {{ request('academic_term') == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="genap" {{ request('academic_term') == 'genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>

            <!-- Tahun Ajaran Filter -->
            <div class="space-y-1">
                <label class="text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Tahun Ajaran</label>
                <select name="academic_year" class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <option value="semua" {{ request('academic_year') == 'semua' ? 'selected' : '' }}>Semua Tahun</option>
                    <option value="2024/2025" {{ request('academic_year') == '2024/2025' ? 'selected' : '' }}>2024/2025</option>
                    <option value="2025/2026" {{ request('academic_year') == '2025/2026' ? 'selected' : '' }}>2025/2026</option>
                    <option value="2026/2027" {{ request('academic_year') == '2026/2027' ? 'selected' : '' }}>2026/2027</option>
                </select>
            </div>
        </div>

        <div class="flex justify-end gap-2 pt-2 border-t border-gray-100 dark:border-gray-700">
            <a href="{{ route('dosen.courses.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg transition">
                Reset Filter
            </a>
            <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition">
                Terapkan Filter
            </button>
        </div>
    </form>

    <!-- Courses Grid -->
    @if($courses->isEmpty())
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700/60 p-12 text-center space-y-3">
            <div class="w-16 h-16 bg-blue-50 dark:bg-blue-900/30 text-blue-600 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Tidak ada course ditemukan</h3>
            <p class="text-sm text-gray-500 max-w-md mx-auto">Coba ubah kata kunci pencarian atau filter yang Anda gunakan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $course)
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs hover:shadow-md transition flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="px-2.5 py-1 text-xs font-bold bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-lg">{{ $course->code }}</span>
                            <span class="px-2.5 py-0.5 text-[11px] font-medium rounded-full {{ $course->status === 'published' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300' }}">
                                {{ ucfirst($course->status) }}
                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-gray-900 dark:text-white line-clamp-2">{{ $course->name }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 line-clamp-2">{{ $course->description ?? 'Tidak ada deskripsi.' }}</p>

                        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700/70 space-y-2 text-xs text-gray-600 dark:text-gray-300">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Semester & SKS:</span>
                                <span class="font-medium text-gray-900 dark:text-white">Semester {{ $course->semester_level }} • {{ $course->sks }} SKS</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Tahun & Akademik:</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ ucfirst($course->academic_term) }} {{ $course->academic_year }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Dosen Pengajar:</span>
                                <span class="font-medium text-blue-600 dark:text-blue-400">{{ $course->teacher->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Struktur Pertemuan:</span>
                                <span class="font-bold text-emerald-600 dark:text-emerald-400">16 Pertemuan</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('dosen.courses.edit', $course) }}" class="p-2 text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition" title="Edit Course">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('dosen.courses.destroy', $course) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus course '{{ addslashes($course->name) }}' ini? Data tidak akan dihapus permanen untuk keamanan record." data-ajax-form="true">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-500 hover:text-rose-600 dark:text-gray-400 dark:hover:text-rose-400 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition" title="Hapus Course">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                        <a href="{{ route('dosen.courses.show', $course) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-xs transition shadow-xs">
                            Kelola Course
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $courses->links() }}
        </div>
    @endif
</div>
@endsection
