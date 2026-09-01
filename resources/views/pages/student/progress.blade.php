@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <x-common.breadcrumb :items="[['label' => 'Progress Pembelajaran']]" />

    <!-- Header Card -->
    <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Progress Pembelajaran Saya</h1>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Pantau perkembangan penyelesaian materi dan pertemuan pada setiap mata kuliah.</p>
    </div>

    <!-- Progress Cards List -->
    @if($progressData->isEmpty())
        <div class="p-12 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 text-center space-y-3">
            <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada course yang terdaftar.</p>
        </div>
    @else
        <div class="space-y-6">
            @foreach($progressData as $data)
                @php $c = $data['course']; @endphp
                <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-4"
                     x-data="{ showDetails: false }">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 text-xs font-bold bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-md">{{ $c->code }}</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Semester {{ $c->semester_level }} • {{ $c->sks }} SKS</span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mt-1">{{ $c->name }}</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Dosen: <strong>{{ $c->teacher->name ?? 'Dosen LMS' }}</strong></p>
                        </div>

                        <a href="{{ route('student.courses.show', $c) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition shadow-xs">
                            Buka Detail Course
                        </a>
                    </div>

                    <!-- Visual Progress Bar -->
                    <div class="p-4 bg-gray-50 dark:bg-gray-700/40 rounded-xl space-y-2 border border-gray-200 dark:border-gray-600">
                        <div class="flex justify-between text-xs font-semibold">
                            <span class="text-gray-700 dark:text-gray-300">Progress Aktivitas Course</span>
                            <span class="text-indigo-600 dark:text-indigo-400 font-bold text-sm">{{ $data['percentage'] }}%</span>
                        </div>

                        <div class="w-full h-3 bg-gray-200 dark:bg-gray-600 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-blue-500 via-indigo-600 to-emerald-500 rounded-full transition-all duration-500" style="width: {{ $data['percentage'] }}%"></div>
                        </div>

                        <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 pt-1">
                            <span>Status: <strong>{{ $data['completed_items'] ?? 0 }} / {{ $data['total_items'] ?? 0 }} aktivitas selesai</strong> ({{ $data['unlocked_meetings'] }} / {{ $data['total_meetings'] }} pertemuan terbuka)</span>
                            <span>{{ $data['percentage'] == 100 ? '🎉 Course Selesai' : 'Sedang Berlangsung' }}</span>
                        </div>
                    </div>

                    <!-- Per-Meeting Breakdown Accordion Dropdown -->
                    @if(!empty($data['meetings_breakdown']))
                        <div class="border-t border-gray-100 dark:border-gray-700/60 pt-3">
                            <button type="button"
                                    @click="showDetails = !showDetails"
                                    class="w-full flex items-center justify-between py-2.5 px-4 bg-gray-50 hover:bg-gray-100 dark:bg-gray-750 dark:hover:bg-gray-700 rounded-xl transition border border-gray-200 dark:border-gray-700 text-xs font-bold text-gray-700 dark:text-gray-300 cursor-pointer shadow-2xs">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 01-2-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                    RINCIAN PROGRESS PER PERTEMUAN ({{ count($data['meetings_breakdown']) }} Pertemuan)
                                </span>
                                <span class="flex items-center gap-1.5 text-xs text-indigo-600 dark:text-indigo-400 font-bold">
                                    <span x-text="showDetails ? 'Sembunyikan Rincian' : 'Tampilkan Rincian'"></span>
                                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': showDetails }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>

                            <div x-show="showDetails" x-collapse x-cloak class="mt-3">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach($data['meetings_breakdown'] as $mBreak)
                                        @php
                                            $meetingObj = $mBreak['meeting'];
                                            $mProg = $mBreak['progress'];
                                        @endphp
                                        <div class="p-3 bg-gray-50/70 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-700 flex flex-col justify-between space-y-2">
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs font-bold text-gray-900 dark:text-white">Pertemuan {{ $meetingObj->meeting_number }}</span>
                                                @if($mProg['status_label'] === 'completed')
                                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300 rounded-md">✓ Selesai</span>
                                                @elseif($mProg['status_label'] === 'in_progress')
                                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300 rounded-md">🔓 Sedang Berlangsung</span>
                                                @else
                                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400 rounded-md">🔒 Terkunci</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-gray-600 dark:text-gray-300 truncate">{{ $meetingObj->title }}</p>
                                            @if($mProg['is_unlocked'] && $mProg['total_items'] > 0)
                                                <div class="space-y-1">
                                                    <div class="w-full h-1.5 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                                        <div class="h-full bg-indigo-600 rounded-full" style="width: {{ $mProg['percentage'] }}%"></div>
                                                    </div>
                                                    <span class="text-[10px] text-gray-500 dark:text-gray-400 block text-right">{{ $mProg['completed_items'] }}/{{ $mProg['total_items'] }} Aktivitas ({{ $mProg['percentage'] }}%)</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
