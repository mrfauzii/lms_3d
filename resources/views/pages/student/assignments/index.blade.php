@extends('layouts.app')

@section('content')
<div class="space-y-10 pb-8">
    <x-common.breadcrumb :items="[['label' => 'Tugas Saya']]" />

    <!-- Header -->
    <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <span class="px-3 py-1 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-full text-xs font-semibold uppercase tracking-wide">Tugas & Evaluasi</span>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Tugas Saya</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kelola dan pantau pengumpulan tugas dari seluruh mata kuliah terdaftar.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3.5 py-2 bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800 text-amber-700 dark:text-amber-300 rounded-xl text-xs font-bold flex items-center gap-1.5 shadow-2xs">
                ⏳ Belum Submit: {{ $pendingAssignments->count() }}
            </span>
            <span class="px-3.5 py-2 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-xs font-bold flex items-center gap-1.5 shadow-2xs">
                ✓ Submitted: {{ $submittedAssignments->count() }}
            </span>
        </div>
    </div>

    <!-- CARD SECTION 1: TUGAS BELUM SUBMIT (BAGIAN ATAS) -->
    <div class="bg-white dark:bg-gray-800 border-2 border-amber-300/80 dark:border-amber-700/60 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6 mt-8">
        <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-300 flex items-center justify-center font-bold text-base shadow-2xs">
                    ⏳
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Tugas Belum Submit</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Daftar tugas yang belum kamu kumpulkan dan perlu segera diselesaikan.</p>
                </div>
            </div>
            <span class="px-3 py-1 text-xs font-bold bg-amber-100 dark:bg-amber-900/50 text-amber-800 dark:text-amber-300 rounded-xl">
                {{ $pendingAssignments->count() }} Tugas Pending
            </span>
        </div>

        @if($pendingAssignments->isEmpty())
            <div class="p-10 text-center bg-gray-50/60 dark:bg-gray-700/20 rounded-2xl border border-dashed border-gray-200 dark:border-gray-700 space-y-2">
                <svg class="w-12 h-12 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h4 class="text-sm font-bold text-gray-800 dark:text-gray-200">Semua Tugas Sudah Dikirimkan!</h4>
                <p class="text-xs text-gray-500 dark:text-gray-400">Tidak ada tugas pending yang belum kamu kumpulkan saat ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($pendingAssignments as $assign)
                    <div class="p-6 bg-amber-50/40 dark:bg-gray-700/40 border border-amber-200/80 dark:border-amber-800/60 rounded-2xl space-y-4 flex flex-col justify-between hover:border-amber-400 dark:hover:border-amber-600 transition shadow-xs">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 text-[11px] font-bold uppercase rounded-md bg-amber-100 dark:bg-amber-900/60 text-amber-800 dark:text-amber-300">
                                    {{ $assign->meeting->course->code }} • Pertemuan {{ $assign->meeting->meeting_number }}
                                </span>
                                <span class="px-2.5 py-1 text-[11px] font-bold bg-rose-100 text-rose-800 dark:bg-rose-900/60 dark:text-rose-300 rounded-md">
                                    Belum Submit
                                </span>
                            </div>
                            <h3 class="font-bold text-gray-900 dark:text-white text-base leading-snug">{{ $assign->title }}</h3>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Mata Kuliah: <strong>{{ $assign->meeting->course->name }}</strong></p>
                        </div>

                        <div class="pt-3 border-t border-amber-200/60 dark:border-gray-700 flex items-center justify-between gap-3">
                            <div class="text-xs">
                                <span class="text-gray-500 dark:text-gray-400 block text-[11px]">Tanggal Deadline:</span>
                                <strong class="text-rose-600 dark:text-rose-400 font-bold text-sm">{{ $assign->deadline ? $assign->deadline->format('d M Y, H:i') : '-' }}</strong>
                            </div>

                            <a href="{{ route('student.assignments.show', $assign) }}" class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl transition inline-flex items-center gap-1 shrink-0 shadow-xs">
                                Detail Tugas →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- CARD SECTION 2: TUGAS SUDAH SUBMITTED (BAGIAN BAWAH) -->
    <div class="bg-white dark:bg-gray-800 border-2 border-emerald-300/80 dark:border-emerald-700/60 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6 mt-10">
        <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 flex items-center justify-center font-bold text-base shadow-2xs">
                    ✓
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Tugas Sudah Submitted</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Riwayat tugas yang telah berhasil kamu kirimkan.</p>
                </div>
            </div>
            <span class="px-3 py-1 text-xs font-bold bg-emerald-100 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-300 rounded-xl">
                {{ $submittedAssignments->count() }} Selesai
            </span>
        </div>

        @if($submittedAssignments->isEmpty())
            <div class="p-10 text-center bg-gray-50/60 dark:bg-gray-700/20 rounded-2xl border border-dashed border-gray-200 dark:border-gray-700 space-y-2">
                <svg class="w-12 h-12 text-gray-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h4 class="text-sm font-bold text-gray-700 dark:text-gray-300">Belum Ada Tugas Dikirimkan</h4>
                <p class="text-xs text-gray-500 dark:text-gray-400">Tugas yang sudah kamu submit akan muncul di bagian ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($submittedAssignments as $assign)
                    @php $sub = $assign->submissions->first(); @endphp
                    <div class="p-6 bg-emerald-50/30 dark:bg-gray-700/40 border border-emerald-200/80 dark:border-emerald-800/60 rounded-2xl space-y-4 flex flex-col justify-between hover:border-emerald-400 dark:hover:border-emerald-600 transition shadow-xs">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 text-[11px] font-bold uppercase rounded-md bg-indigo-100 dark:bg-indigo-900/60 text-indigo-700 dark:text-indigo-300">
                                    {{ $assign->meeting->course->code }} • Pertemuan {{ $assign->meeting->meeting_number }}
                                </span>
                                <span class="px-2.5 py-1 text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-300 rounded-md flex items-center gap-1">
                                    ✓ Submitted
                                </span>
                            </div>
                            <h3 class="font-bold text-gray-900 dark:text-white text-base leading-snug">{{ $assign->title }}</h3>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Mata Kuliah: <strong>{{ $assign->meeting->course->name }}</strong></p>
                        </div>

                        <div class="pt-3 border-t border-emerald-200/60 dark:border-gray-700 flex items-center justify-between gap-3">
                            <div class="text-xs">
                                <span class="text-gray-500 dark:text-gray-400 block text-[11px]">Tanggal Submit:</span>
                                <strong class="text-emerald-600 dark:text-emerald-400 font-bold text-sm">{{ $sub && $sub->submitted_at ? $sub->submitted_at->format('d M Y, H:i') : '-' }}</strong>
                            </div>

                            <a href="{{ route('student.assignments.show', $assign) }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition inline-flex items-center gap-1 shrink-0 shadow-xs">
                                Detail Tugas →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
