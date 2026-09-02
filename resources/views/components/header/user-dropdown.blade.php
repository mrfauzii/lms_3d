@php
    $user = Auth::user();
    $userName = $user->name ?? 'User';
    $userEmail = $user->email ?? 'user@lms.ac.id';
    $userRole = ucfirst($user->role ?? 'User');
    $profileUrl = ($user && $user->isMahasiswa()) ? route('student.profile') : route('profile');
@endphp

<div class="relative" x-data="{
    dropdownOpen: false,
    toggleDropdown() {
        this.dropdownOpen = !this.dropdownOpen;
    },
    closeDropdown() {
        this.dropdownOpen = false;
    }
}" @click.away="closeDropdown()">
    <!-- User Button -->
    <button
        class="flex items-center text-gray-700 dark:text-gray-400 gap-2 cursor-pointer"
        @click.prevent="toggleDropdown()"
        type="button"
    >
        <span class="overflow-hidden rounded-full h-10 w-10 bg-indigo-100 dark:bg-indigo-900/60 text-indigo-700 dark:text-indigo-300 font-bold flex items-center justify-center text-sm border border-indigo-200 dark:border-indigo-800">
            {{ strtoupper(substr($userName, 0, 1)) }}
        </span>

        <div class="hidden sm:block text-left">
            <span class="block font-semibold text-theme-sm text-gray-800 dark:text-white leading-tight">{{ $userName }}</span>
            <span class="block text-[11px] text-gray-500 dark:text-gray-400">{{ $userRole }}</span>
        </div>

        <!-- Chevron Icon -->
        <svg
            class="w-4 h-4 transition-transform duration-200 text-gray-400"
            :class="{ 'rotate-180': dropdownOpen }"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    <!-- Dropdown Start -->
    <div
        x-show="dropdownOpen"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 mt-[17px] flex w-[260px] flex-col rounded-2xl border border-gray-200 bg-white p-4 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900 z-50"
        style="display: none;"
    >
        <!-- User Info Header -->
        <div class="pb-3 border-b border-gray-100 dark:border-gray-800">
            <span class="block font-bold text-gray-900 text-sm dark:text-white truncate">{{ $userName }}</span>
            <span class="block text-xs text-gray-500 dark:text-gray-400 truncate">{{ $userEmail }}</span>
            <span class="mt-1.5 inline-block px-2 py-0.5 text-[10px] font-bold uppercase bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-300 rounded-md">
                Role: {{ $userRole }}
            </span>
        </div>

        <!-- Menu Items -->
        <ul class="flex flex-col gap-1 pt-3 pb-3 border-b border-gray-100 dark:border-gray-800">
            <li>
                <a
                    href="{{ $profileUrl }}"
                    class="flex items-center gap-3 px-3 py-2 font-medium text-gray-700 rounded-xl text-xs hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-white transition"
                >
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Profil Saya
                </a>
            </li>
            @if($user && $user->isMahasiswa())
                <li>
                    <a
                        href="{{ route('student.courses.index') }}"
                        class="flex items-center gap-3 px-3 py-2 font-medium text-gray-700 rounded-xl text-xs hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-white transition"
                    >
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        Course Saya
                    </a>
                </li>
            @else
                <li>
                    <a
                        href="{{ route('dosen.courses.index') }}"
                        class="flex items-center gap-3 px-3 py-2 font-medium text-gray-700 rounded-xl text-xs hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-white transition"
                    >
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        Kelola Course
                    </a>
                </li>
            @endif
        </ul>

        <!-- Functional Sign Out Form -->
        <form method="POST" action="{{ route('logout') }}" data-confirm="Apakah Anda yakin ingin keluar (logout) dari akun LMS 3D Anda?" data-confirm-title="Konfirmasi Keluar" data-confirm-type="warning" class="pt-2">
            @csrf
            <button
                type="submit"
                class="flex items-center w-full gap-3 px-3 py-2.5 font-bold text-rose-600 dark:text-rose-400 rounded-xl text-xs hover:bg-rose-50 dark:hover:bg-rose-950/40 transition cursor-pointer text-left"
            >
                <span class="text-rose-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </span>
                Keluar (Logout)
            </button>
        </form>
    </div>
    <!-- Dropdown End -->
</div>
