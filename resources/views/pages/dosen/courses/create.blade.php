@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('dosen.courses.index') }}" class="p-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-600 hover:text-blue-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Buat Course Baru</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400">16 Pertemuan pembelajaran akan dibuat secara otomatis setelah course disimpan.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 rounded-xl text-sm space-y-1">
            <p class="font-bold">Terjadi kesalahan validasi input:</p>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dosen.courses.store') }}" method="POST" class="bg-white dark:bg-gray-800 p-6 md:p-8 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama MK -->
            <div class="md:col-span-2 space-y-1.5">
                <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama Mata Kuliah *</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Teknik Mesin Dasar" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Kode MK -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Kode Mata Kuliah *</label>
                <input type="text" name="code" value="{{ old('code') }}" placeholder="Contoh: TMS101" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Dosen Pengajar (Read-only) -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Dosen Pengajar</label>
                <input type="text" value="{{ Auth::user()->name }} (Otomatis Login)" readonly class="w-full px-4 py-2.5 bg-gray-100 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-600 dark:text-gray-400 cursor-not-allowed">
            </div>

            <!-- Semester (1-8) -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Semester *</label>
                <select name="semester_level" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                    @for($s = 1; $s <= 8; $s++)
                        <option value="{{ $s }}" {{ old('semester_level') == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                    @endfor
                </select>
            </div>

            <!-- SKS -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Bobot SKS *</label>
                <select name="sks" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                    @for($sks = 1; $sks <= 6; $sks++)
                        <option value="{{ $sks }}" {{ old('sks', 3) == $sks ? 'selected' : '' }}>{{ $sks }} SKS</option>
                    @endfor
                </select>
            </div>

            <!-- Semester Akademik -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Semester Akademik *</label>
                <select name="academic_term" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <option value="ganjil" {{ old('academic_term') == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="genap" {{ old('academic_term') == 'genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>

            <!-- Tahun Ajaran -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Tahun Ajaran *</label>
                <input type="text" name="academic_year" value="{{ old('academic_year', '2026/2027') }}" placeholder="Contoh: 2026/2027" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Status -->
            <div class="md:col-span-2 space-y-1.5">
                <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Status Publikasi *</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 text-sm text-gray-800 dark:text-gray-200 cursor-pointer">
                        <input type="radio" name="status" value="published" {{ old('status', 'published') === 'published' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                        <span>Published (Aktif)</span>
                    </label>
                    <label class="flex items-center gap-2 text-sm text-gray-800 dark:text-gray-200 cursor-pointer">
                        <input type="radio" name="status" value="draft" {{ old('status') === 'draft' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                        <span>Draft</span>
                    </label>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2 space-y-1.5">
                <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Deskripsi Course</label>
                <textarea name="description" rows="4" placeholder="Tuliskan deskripsi singkat mengenai fokus mata kuliah ini..." class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3">
            <a href="{{ route('dosen.courses.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl text-sm transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-sm transition shadow-xs">
                Simpan & Generate 16 Pertemuan
            </button>
        </div>
    </form>
</div>
@endsection
