@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <!-- Back Button -->
    <a href="{{ route('student.meetings.show', $meeting) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Pertemuan {{ $meeting->meeting_number }}
    </a>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Validation Errors Alert -->
    @if ($errors->any())
        <div class="p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 rounded-xl text-sm space-y-1">
            <h4 class="font-bold">Gagal Pengiriman Tugas:</h4>
            <ul class="list-disc list-inside text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Assignment Info Card -->
    <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 border-b border-gray-100 dark:border-gray-700 pb-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 text-xs font-bold bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 rounded-lg">Tugas Pembelajaran</span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">• {{ $course->name }}</span>
                </div>
                <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $assignment->title }}</h1>
            </div>

            <!-- Status Indicator (Requirement 17) -->
            <div>
                @if($submission)
                    <div class="bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 p-3 rounded-xl text-right">
                        <span class="px-3 py-1 text-xs font-bold bg-emerald-600 text-white rounded-lg inline-flex items-center gap-1">
                            ✓ Submitted
                        </span>
                        <p class="text-[11px] text-emerald-700 dark:text-emerald-300 font-medium mt-1">
                            Submitted at: {{ $submission->submitted_at ? $submission->submitted_at->format('d M Y, H:i') : '-' }}
                        </p>
                    </div>
                @else
                    <span class="px-3 py-1.5 text-xs font-semibold bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300 rounded-lg inline-flex items-center gap-1">
                        Belum Mengirimkan Tugas
                    </span>
                @endif
            </div>
        </div>

        <!-- Details & Instructions -->
        <div class="space-y-3">
            <div class="flex items-center gap-6 text-xs text-gray-500 dark:text-gray-400">
                <span>Deadline: <strong class="text-gray-800 dark:text-gray-200">{{ $assignment->deadline ? $assignment->deadline->format('d M Y, H:i') : 'Tanpa Batas Waktu' }}</strong></span>
            </div>

            @if($assignment->instructions)
                <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl space-y-1">
                    <h3 class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Instruksi Tugas</h3>
                    <p class="text-xs text-gray-800 dark:text-gray-200 leading-relaxed whitespace-pre-line">{{ $assignment->instructions }}</p>
                </div>
            @endif

            @if($assignment->file_path)
                <div class="pt-2">
                    <a href="{{ route('student.assignments.download', $assignment) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-300 hover:bg-indigo-100 text-xs font-semibold rounded-xl transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Download Lampiran Soal ({{ $assignment->file_name ?? 'File Lampiran' }})
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Submission Form Section (Requirement 15, 16) -->
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl p-6 shadow-xs space-y-6"
        x-data="{ type: '{{ old('submission_type', $submission->submission_type ?? 'pdf') }}' }">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0l-4-4m4 4v12"/></svg>
            {{ $submission ? 'Perbarui Submission Jawaban' : 'Kirim Jawaban Tugas' }}
        </h2>

        <form method="POST" action="{{ route('student.assignments.submit', $assignment) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Format Switcher Radio Buttons (PDF or Online Text ONLY) -->
            <div class="space-y-2">
                <label class="text-xs font-semibold text-gray-700 dark:text-gray-300">Pilih Jenis Submission (PDF / Online Text Saja):</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="p-4 rounded-xl border cursor-pointer flex items-center gap-3 transition"
                        :class="type === 'pdf' ? 'border-indigo-600 bg-indigo-50/50 dark:bg-indigo-900/30 dark:border-indigo-500' : 'border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/30'">
                        <input type="radio" name="submission_type" value="pdf" x-model="type" class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <span class="text-xs font-bold text-gray-900 dark:text-white block">📄 Upload File PDF</span>
                            <span class="text-[11px] text-gray-500 dark:text-gray-400">Unggah file dokumen jawaban berupa PDF (.pdf)</span>
                        </div>
                    </label>

                    <label class="p-4 rounded-xl border cursor-pointer flex items-center gap-3 transition"
                        :class="type === 'text' ? 'border-indigo-600 bg-indigo-50/50 dark:bg-indigo-900/30 dark:border-indigo-500' : 'border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/30'">
                        <input type="radio" name="submission_type" value="text" x-model="type" class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <span class="text-xs font-bold text-gray-900 dark:text-white block">✏️ Online Text</span>
                            <span class="text-[11px] text-gray-500 dark:text-gray-400">Tuliskan uraian jawaban langsung pada halaman</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- PDF Upload Input Block -->
            <div x-show="type === 'pdf'" class="space-y-3 p-4 bg-gray-50 dark:bg-gray-700/40 border border-gray-200 dark:border-gray-600 rounded-xl">
                <label class="text-xs font-bold text-gray-800 dark:text-gray-200 block">Pilih File PDF Jawaban</label>
                <input type="file" name="pdf_file" accept="application/pdf"
                    class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer">
                <p class="text-[11px] text-amber-600 dark:text-amber-400">⚠️ Hanya menerima file dengan ekstensi <strong>.pdf</strong> (MIME: application/pdf). Maksimal ukuran file 10MB.</p>

                @if($submission && $submission->submission_type === 'pdf' && $submission->file_name)
                    <div class="pt-2 text-xs text-gray-600 dark:text-gray-300">
                        File terunggah saat ini: <strong class="text-indigo-600 dark:text-indigo-400">{{ $submission->file_name }}</strong>
                    </div>
                @endif
            </div>

            <!-- Online Text Editor Block -->
            <div x-show="type === 'text'" class="space-y-3 p-4 bg-gray-50 dark:bg-gray-700/40 border border-gray-200 dark:border-gray-600 rounded-xl">
                <label class="text-xs font-bold text-gray-800 dark:text-gray-200 block">Uraian Jawaban Online Text</label>
                <textarea name="content" rows="8" placeholder="Tuliskan analisis, uraian, atau jawaban tugas Anda secara lengkap di sini..."
                    class="w-full p-4 text-xs rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('content', $submission->content ?? '') }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl transition shadow-md flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ $submission ? 'Perbarui Submission' : 'Kirim Submission' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
