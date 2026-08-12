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
                    <div class="text-xs text-gray-800 dark:text-gray-200 leading-relaxed prose dark:prose-invert max-w-none">{!! $assignment->instructions !!}</div>
                </div>
            @endif

            @if($assignment->file_path)
                <div class="pt-2">
                    <label class="text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider block mb-1">File Lampiran Soal / Panduan:</label>
                    <a href="{{ route('student.assignments.download', $assignment) }}" target="_blank" class="inline-flex items-center gap-3 p-3 bg-red-50/80 dark:bg-red-950/40 border border-red-200 dark:border-red-800/60 rounded-xl hover:bg-red-100 dark:hover:bg-red-950/70 hover:shadow-xs transition group cursor-pointer">
                        <div class="w-10 h-10 bg-red-100 dark:bg-red-950/60 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-800/80 rounded-xl flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM9.5 11.5C9.5 12.3 8.8 13 8 13H7V15H5.5V9H8C8.8 9 9.5 9.7 9.5 10.5V11.5ZM14.5 13.5C14.5 14.3 13.8 15 13 15H10.5V9H13C13.8 9 14.5 9.7 14.5 10.5V13.5ZM18.5 10.5H16.5V11.7H18V13H16.5V15H15V9H18.5V10.5ZM7 10.5H8V11.5H7V10.5ZM12 10.5H13V13.5H12V10.5Z"/>
                            </svg>
                        </div>
                        <div class="grow min-w-0 text-left">
                            <span class="text-xs font-bold text-gray-900 dark:text-white group-hover:text-red-600 dark:group-hover:text-red-400 transition flex items-center gap-1.5 truncate">
                                <span class="truncate">{{ $assignment->file_name ?? 'Lampiran_Soal.pdf' }}</span>
                                <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </span>
                            <span class="text-[11px] text-gray-500 dark:text-gray-400 block truncate">Klik untuk lihat / preview PDF di tab baru ↗</span>
                        </div>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Submission Form Section (Requirement 15, 16) -->
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs"
        x-data="{ type: '{{ old('submission_type', $submission->submission_type ?? 'pdf') }}' }">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2 px-6 pt-6">
            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0l-4-4m4 4v12"/></svg>
            {{ $submission ? 'Perbarui Submission Jawaban' : 'Kirim Jawaban Tugas' }}
        </h2>

        <form method="POST" action="{{ route('student.assignments.submit', $assignment) }}" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            <!-- Format Switcher Radio Buttons (PDF or Online Text ONLY) -->
            <div>
                <label class="text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider block mb-2">Pilih Tipe Pengumpulan</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="p-3 border rounded-xl flex items-center gap-3 cursor-pointer transition" :class="type === 'pdf' ? 'border-indigo-600 bg-indigo-50/50 dark:bg-indigo-950/30' : 'border-gray-200 dark:border-gray-700'">
                        <input type="radio" name="submission_type" value="pdf" x-model="type" class="text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <div class="font-bold text-xs text-gray-900 dark:text-white">Upload File PDF</div>
                            <div class="text-[11px] text-gray-500">Kirim laporan/jawaban format PDF</div>
                        </div>
                    </label>

                    <label class="p-3 border rounded-xl flex items-center gap-3 cursor-pointer transition" :class="type === 'text' ? 'border-indigo-600 bg-indigo-50/50 dark:bg-indigo-950/30' : 'border-gray-200 dark:border-gray-700'">
                        <input type="radio" name="submission_type" value="text" x-model="type" class="text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <div class="font-bold text-xs text-gray-900 dark:text-white">Online Text</div>
                            <div class="text-[11px] text-gray-500">Tulis uraian jawaban langsung</div>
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

                @if($submission && $submission->submission_type === 'pdf' && $submission->file_path)
                    <div class="pt-3 border-t border-gray-200 dark:border-gray-600">
                        <label class="text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider block mb-1">File PDF Terunggah Saat Ini:</label>
                        <a href="{{ Storage::url($submission->file_path) }}" target="_blank" class="inline-flex items-center gap-3 p-3 bg-white dark:bg-gray-800 border border-indigo-200 dark:border-indigo-800 rounded-xl hover:border-indigo-500 hover:shadow-xs transition group cursor-pointer">
                            <div class="w-9 h-9 bg-red-100 dark:bg-red-950/60 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-800/80 rounded-lg flex items-center justify-center shrink-0 shadow-xs">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM9.5 11.5C9.5 12.3 8.8 13 8 13H7V15H5.5V9H8C8.8 9 9.5 9.7 9.5 10.5V11.5ZM14.5 13.5C14.5 14.3 13.8 15 13 15H10.5V9H13C13.8 9 14.5 9.7 14.5 10.5V13.5ZM18.5 10.5H16.5V11.7H18V13H16.5V15H15V9H18.5V10.5ZM7 10.5H8V11.5H7V10.5ZM12 10.5H13V13.5H12V10.5Z"/>
                                </svg>
                            </div>
                            <div class="grow min-w-0 text-left">
                                <span class="text-xs font-bold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition flex items-center gap-1.5 truncate">
                                    <span class="truncate">{{ $submission->file_name ?? 'Jawaban_Tugas.pdf' }}</span>
                                    <svg class="w-3.5 h-3.5 text-indigo-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </span>
                                <span class="text-[10px] text-gray-500 dark:text-gray-400 block truncate">Klik untuk lihat / preview PDF di tab baru ↗</span>
                            </div>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Online Text Editor Block -->
            <div x-show="type === 'text'" class="p-4 bg-gray-50 dark:bg-gray-700/40 border border-gray-200 dark:border-gray-600 rounded-xl">
                <x-form.rich-editor name="content" label="Uraian Jawaban Online Text" :value="$submission->content ?? ''" placeholder="Tuliskan analisis, uraian, atau jawaban tugas Anda secara lengkap di sini..." height="min-h-[200px]" />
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
