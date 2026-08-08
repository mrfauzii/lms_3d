@extends('layouts.app')

@section('content')
<div class="space-y-6">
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
                <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs space-y-4">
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
                            <span class="text-gray-700 dark:text-gray-300">Progress Course</span>
                            <span class="text-indigo-600 dark:text-indigo-400 font-bold text-sm">{{ $data['percentage'] }}%</span>
                        </div>

                        <div class="w-full h-3 bg-gray-200 dark:bg-gray-600 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-600 rounded-full transition-all duration-500" style="width: {{ $data['percentage'] }}%"></div>
                        </div>

                        <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 pt-1">
                            <span>Status: <strong>{{ $data['unlocked_meetings'] }} / {{ $data['total_meetings'] }} pertemuan selesai/terbuka</strong></span>
                            <span>{{ $data['percentage'] == 100 ? '🎉 Course Selesai' : 'Sedang Berlangsung' }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
