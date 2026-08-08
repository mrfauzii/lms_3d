@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tugas Saya</h1>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Daftar seluruh tugas pembelajaran dari course yang kamu ikuti.</p>
    </div>

    <!-- Assignments List -->
    @if($assignments->isEmpty())
        <div class="p-12 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 text-center space-y-3">
            <svg class="w-12 h-12 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <h3 class="text-base font-bold text-gray-700 dark:text-gray-300">Belum Ada Tugas</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">Tidak ada tugas pembelajaran aktif saat ini.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($assignments as $assign)
                @php $sub = $assign->submissions->first(); @endphp
                <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 text-[11px] font-bold bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-md">
                                {{ $assign->meeting->course->code }} • Pertemuan {{ $assign->meeting->meeting_number }}
                            </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $assign->meeting->course->name }}</span>
                        </div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ $assign->title }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Deadline: <strong>{{ $assign->deadline ? $assign->deadline->format('d M Y, H:i') : '-' }}</strong></p>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        @if($sub)
                            <div class="text-right">
                                <span class="px-3 py-1 text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300 rounded-lg inline-flex items-center gap-1">
                                    ✓ Submitted
                                </span>
                                <p class="text-[10px] text-gray-400 mt-1">Submitted at: {{ $sub->submitted_at ? $sub->submitted_at->format('d M Y, H:i') : '-' }}</p>
                            </div>
                        @else
                            <span class="px-3 py-1 text-xs font-semibold bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300 rounded-lg">
                                Belum Submit
                            </span>
                        @endif

                        <a href="{{ route('student.assignments.show', $assign) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition shadow-xs">
                            {{ $sub ? 'Lihat Detail' : 'Submit Tugas' }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $assignments->links() }}
        </div>
    @endif
</div>
@endsection
