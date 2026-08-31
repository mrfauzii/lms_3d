@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <x-common.breadcrumb :items="[['label' => 'Course Saya']]" />

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Course Saya</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Daftar mata kuliah yang terdaftar dan dapat kamu ikuti.</p>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-5 shadow-xs">
        <form method="GET" action="{{ route('student.courses.index') }}" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            <!-- Search input -->
            <div class="space-y-1 sm:col-span-2">
                <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Cari Mata Kuliah</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode mata kuliah..."
                        class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Term Filter -->
            <div class="space-y-1">
                <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Semester</label>
                <select name="academic_term" class="w-full px-3 py-2 text-xs rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    <option value="semua">Semua Semester</option>
                    <option value="ganjil" {{ request('academic_term') === 'ganjil' ? 'selected' : '' }}>Semester Ganjil</option>
                    <option value="genap" {{ request('academic_term') === 'genap' ? 'selected' : '' }}>Semester Genap</option>
                </select>
            </div>

            <!-- Year Filter -->
            <div class="space-y-1 flex items-end gap-2">
                <div class="grow">
                    <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Tahun Ajaran</label>
                    <select name="academic_year" class="w-full px-3 py-2 text-xs rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="semua">Semua Tahun</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year }}" {{ request('academic_year') === $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition shrink-0 h-[34px]">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Course Grid -->
    @if($courses->isEmpty())
        <div class="p-12 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 text-center space-y-3">
            <svg class="w-12 h-12 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            <h3 class="text-base font-bold text-gray-700 dark:text-gray-300">Tidak ada course ditemukan</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">Coba ubah kata kunci pencarian atau filter Anda.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $c)
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs hover:shadow-md transition space-y-4 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="px-2.5 py-1 text-xs font-bold bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-300 rounded-lg">{{ $c->code }}</span>
                            <span class="px-2.5 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg">Semester {{ $c->semester_level }} • {{ $c->sks }} SKS</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white line-clamp-1">{{ $c->name }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Dosen: <strong class="text-gray-700 dark:text-gray-300">{{ $c->teacher->name ?? 'Dosen LMS' }}</strong></p>
                        <p class="text-xs text-gray-400">Tahun Ajaran: {{ $c->academic_year }} ({{ ucfirst($c->academic_term) }})</p>
                        @if($c->description)
                            <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2 mt-1">{{ $c->description }}</p>
                        @endif
                    </div>

                    <!-- Progress Bar -->
                    <div class="space-y-2 pt-3 border-t border-gray-100 dark:border-gray-700">
                        <div class="flex justify-between text-xs font-medium">
                            <span class="text-gray-500 dark:text-gray-400">Progress Pembelajaran</span>
                            <span class="text-indigo-600 dark:text-indigo-400 font-bold">{{ $c->progress_percentage }}%</span>
                        </div>
                        <div class="w-full h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full transition-all duration-500" style="width: {{ $c->progress_percentage }}%"></div>
                        </div>
                        <p class="text-[11px] text-gray-400 text-right">{{ $c->unlocked_count }} / {{ $c->total_meetings_count }} pertemuan terbuka</p>

                        <a href="{{ route('student.courses.show', $c) }}" class="w-full mt-3 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs rounded-xl transition shadow-xs">
                            Buka Detail Course
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $courses->links() }}
        </div>
    @endif
</div>
@endsection
