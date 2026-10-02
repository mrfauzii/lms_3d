@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <x-common.breadcrumb :items="[['label' => 'Kelola Mata Kuliah']]" />

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2.5">
                <svg class="w-7 h-7 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Kelola Mata Kuliah
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">
                Atur seluruh mata kuliah, penetapan Dosen Pengampu Utama, dan distribusi peserta kelas (Enrollment).
            </p>
        </div>
        <a href="{{ route('admin.courses.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm transition shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Buat Mata Kuliah Baru
        </a>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Filter & Search Form -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
        <form method="GET" action="{{ route('admin.courses.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 items-end">
            <!-- Search -->
            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase mb-1">Cari Mata Kuliah</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Kode atau nama mata kuliah..."
                           class="w-full pl-9 pr-3 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-xs sm:text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Filter Dosen -->
            <div>
                <label class="block text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase mb-1">Dosen Pengampu</label>
                <select name="teacher_id" class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-xs sm:text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    <option value="semua">Semua Dosen</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}" {{ $teacherId == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Semester -->
            <div>
                <label class="block text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase mb-1">Semester</label>
                <select name="academic_term" class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-xs sm:text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    <option value="semua">Semua Term</option>
                    <option value="ganjil" {{ $academicTerm === 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="genap" {{ $academicTerm === 'genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>

            <!-- Filter Actions -->
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs sm:text-sm transition text-center">
                    Filter
                </button>
                <a href="{{ route('admin.courses.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-bold rounded-xl text-xs sm:text-sm transition text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Courses Table Card -->
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/40 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4 sm:px-6">Kode & Nama Mata Kuliah</th>
                        <th class="py-3.5 px-4">Dosen Pengampu</th>
                        <th class="py-3.5 px-4 text-center">SKS / Semester</th>
                        <th class="py-3.5 px-4 text-center">Mahasiswa Terdaftar</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                    @forelse($courses as $c)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition">
                            <!-- Course Name & Code -->
                            <td class="py-3.5 px-4 sm:px-6">
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 text-xs font-bold bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-md">{{ $c->code }}</span>
                                        <span class="font-bold text-gray-900 dark:text-white">{{ $c->name }}</span>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-1 max-w-sm">{{ $c->description ?? 'Tidak ada deskripsi' }}</p>
                                </div>
                            </td>

                            <!-- Teacher -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 font-bold flex items-center justify-center text-xs shrink-0">
                                        {{ strtoupper(substr($c->teacher->name ?? 'D', 0, 1)) }}
                                    </div>
                                    <span class="font-semibold text-gray-800 dark:text-gray-200 text-xs">{{ $c->teacher->name ?? 'Belum Ditentukan' }}</span>
                                </div>
                            </td>

                            <!-- SKS / Semester -->
                            <td class="py-3.5 px-4 text-center text-xs text-gray-600 dark:text-gray-300">
                                <div><strong class="text-gray-900 dark:text-white">{{ $c->sks }} SKS</strong> • Sem. {{ $c->semester_level }}</div>
                                <div class="text-gray-400 text-[11px]">{{ ucfirst($c->academic_term) }} {{ $c->academic_year }}</div>
                            </td>

                            <!-- Mahasiswa Terdaftar -->
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('admin.courses.enrollment', $c) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-950/60 dark:hover:bg-emerald-900/80 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 rounded-xl text-xs font-bold transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    {{ $c->enrolled_students_count }} Mahasiswa
                                </a>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 sm:px-6 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- Kelola Peserta Kelas -->
                                    <a href="{{ route('admin.courses.enrollment', $c) }}"
                                       class="p-2 text-emerald-600 hover:text-emerald-800 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/60 rounded-lg transition" title="Kelola Peserta Kelas">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                    </a>

                                    <!-- Edit -->
                                    <a href="{{ route('admin.courses.edit', $c) }}"
                                       class="p-2 text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-950/60 rounded-lg transition" title="Edit Mata Kuliah">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>

                                    <!-- Delete -->
                                    <form method="POST" action="{{ route('admin.courses.destroy', $c) }}" data-confirm="Apakah Anda yakin ingin menghapus mata kuliah {{ addslashes($c->name) }} beserta seluruh pertemuan, materi, dan kuis di dalamnya?" data-ajax-form="true" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:text-red-800 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/60 rounded-lg transition" title="Hapus Mata Kuliah">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                Tidak ditemukan mata kuliah yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($courses->hasPages())
            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
