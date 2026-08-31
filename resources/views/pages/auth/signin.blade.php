@extends('layouts.fullscreen-layout')

@section('content')
<div class="min-h-screen w-full bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 flex flex-col justify-between overflow-hidden relative font-sans transition-colors duration-300">
    
    <!-- Background Ambient Glow Effects -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-indigo-500/10 dark:bg-indigo-600/20 rounded-full filter blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-500/10 dark:bg-purple-600/20 rounded-full filter blur-[120px] pointer-events-none"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 min-h-screen w-full relative z-10">
        
        <!-- Left Side: Form Section (5 Cols Desktop) -->
        <div class="lg:col-span-5 xl:col-span-4 p-6 sm:p-10 lg:p-12 flex flex-col justify-between bg-white/95 dark:bg-gray-950/95 backdrop-blur-xl border-r border-gray-200 dark:border-gray-800/80 shadow-2xl relative transition-colors duration-300">
            
            <!-- Top Header: Logo & Theme Switcher Button -->
            <div class="flex items-center justify-between gap-4">
                <a href="/" class="group flex items-center gap-2">
                    <img src="{{ asset('images/logo/lms-teknik-mesin-logo.png') }}" 
                         alt="LMS Teknik Mesin Logo" 
                         class="h-12 w-auto object-contain dark:hidden transition-transform duration-300 group-hover:scale-105" />
                    <img src="{{ asset('images/logo/lms-teknik-mesin-logo-dark.png') }}" 
                         alt="LMS Teknik Mesin Logo Dark" 
                         class="h-12 w-auto object-contain hidden dark:block transition-transform duration-300 group-hover:scale-105" />
                </a>

                <!-- Light / Dark Theme Switcher Button -->
                <button type="button" 
                        @click.prevent="$store.theme.toggle()" 
                        class="p-2.5 rounded-2xl bg-gray-100 hover:bg-gray-200 dark:bg-gray-800/80 dark:hover:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 transition cursor-pointer shadow-xs flex items-center justify-center"
                        title="Ganti Mode Terang / Gelap">
                    <!-- Sun Icon for Dark Mode (Switches to Light) -->
                    <svg class="hidden dark:block w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <!-- Moon Icon for Light Mode (Switches to Dark) -->
                    <svg class="dark:hidden w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
            </div>

            <!-- Form Content Body -->
            <div class="my-auto py-8 space-y-6 max-w-md w-full mx-auto">
                
                <!-- Welcome Title -->
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 dark:bg-indigo-500/20 border border-indigo-500/20 text-indigo-600 dark:text-indigo-400 text-xs font-bold uppercase tracking-wider">
                        <span>👋 Autentikasi Pengguna</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                        Selamat Datang Kembali!
                    </h1>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                        Masuk ke portal LMS 3D & Augmented Reality Jurusan Teknik Mesin.
                    </p>
                </div>

                <!-- Quick Demo Login Buttons -->
                <div class="p-4 rounded-2xl bg-gray-50 dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 space-y-3 shadow-inner">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 flex items-center gap-1.5">
                            <span>⚡ Login Cepat Akun Demo</span>
                        </span>
                        <span class="text-[10px] bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-300 font-semibold px-2 py-0.5 rounded-full border border-indigo-500/20 dark:border-indigo-500/30">Auto Fill</span>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-2">
                        <form method="POST" action="{{ route('signin') }}" class="w-full">
                            @csrf
                            <input type="hidden" name="email" value="admin@lms.ac.id">
                            <input type="hidden" name="password" value="password">
                            <button type="submit" class="w-full py-2 px-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white rounded-xl text-xs font-bold transition shadow-md hover:shadow-purple-500/20 flex flex-col items-center gap-1 cursor-pointer group">
                                <span class="text-base group-hover:scale-110 transition-transform">👑</span>
                                <span class="truncate">Admin</span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('signin') }}" class="w-full">
                            @csrf
                            <input type="hidden" name="email" value="dosen@lms.ac.id">
                            <input type="hidden" name="password" value="password">
                            <button type="submit" class="w-full py-2 px-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white rounded-xl text-xs font-bold transition shadow-md hover:shadow-emerald-500/20 flex flex-col items-center gap-1 cursor-pointer group">
                                <span class="text-base group-hover:scale-110 transition-transform">👨‍🏫</span>
                                <span class="truncate">Dosen</span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('signin') }}" class="w-full">
                            @csrf
                            <input type="hidden" name="email" value="student1@lms.ac.id">
                            <input type="hidden" name="password" value="password">
                            <button type="submit" class="w-full py-2 px-2 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white rounded-xl text-xs font-bold transition shadow-md hover:shadow-blue-500/20 flex flex-col items-center gap-1 cursor-pointer group">
                                <span class="text-base group-hover:scale-110 transition-transform">🎓</span>
                                <span class="truncate">Mahasiswa</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Divider -->
                <div class="relative flex items-center justify-center">
                    <div class="w-full border-t border-gray-200 dark:border-gray-800"></div>
                    <span class="absolute bg-white dark:bg-gray-950 px-3 text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider transition-colors duration-300">
                        atau masuk dengan email
                    </span>
                </div>

                <!-- Error Alert -->
                @if ($errors->any())
                    <div class="p-3.5 bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 text-rose-700 dark:text-rose-300 rounded-xl text-xs flex items-start gap-2.5 animate-shake">
                        <svg class="w-5 h-5 shrink-0 text-rose-500 dark:text-rose-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <div class="flex-1">
                            <span class="font-bold block mb-0.5">Gagal Masuk</span>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                <!-- Form Login -->
                <form method="POST" action="{{ route('signin') }}" class="space-y-4">
                    @csrf
                    
                    <!-- Email Input -->
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                            Email <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@lms.ac.id"
                                   class="w-full pl-11 pr-4 py-3 bg-gray-50 dark:bg-gray-900/80 border border-gray-300 dark:border-gray-700/80 rounded-2xl text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all shadow-xs dark:shadow-inner" />
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div class="space-y-1" x-data="{ showPassword: false }">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                Kata Sandi <span class="text-rose-500">*</span>
                            </label>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input :type="showPassword ? 'text' : 'password'" name="password" required placeholder="••••••••"
                                   class="w-full pl-11 pr-11 py-3 bg-gray-50 dark:bg-gray-900/80 border border-gray-300 dark:border-gray-700/80 rounded-2xl text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all shadow-xs dark:shadow-inner" />
                            <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition cursor-pointer">
                                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a10.025 10.025 0 0110.123 3.937M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember & Options -->
                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-300 cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-800 text-indigo-600 focus:ring-indigo-500/50 w-4 h-4">
                            <span>Ingat Sesi Saya</span>
                        </label>
                        <span class="text-gray-400 dark:text-gray-500 italic">LMS Teknik Mesin</span>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-bold rounded-2xl text-sm transition shadow-lg shadow-indigo-600/30 hover:shadow-indigo-500/40 flex items-center justify-center gap-2 cursor-pointer group">
                            <span>Masuk ke Akun Saya</span>
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer Text -->
            <div class="pt-4 text-center text-xs text-gray-400 dark:text-gray-500 border-t border-gray-200 dark:border-gray-800/60">
                <p>&copy; {{ date('Y') }} LMS 3D Jurusan Teknik Mesin. All rights reserved.</p>
            </div>

        </div>

        <!-- Right Side: Hero Campus Building Photo Side (7 Cols Desktop) -->
        <div class="lg:col-span-7 xl:col-span-8 relative hidden lg:flex flex-col justify-end p-12 overflow-hidden group">
            
            <!-- Campus Building Background Image with Effects -->
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/campus-building.png') }}" 
                     alt="Gedung Jurusan Teknik Mesin Campus" 
                     class="w-full h-full object-cover transform scale-105 group-hover:scale-100 transition-transform duration-1000 ease-out" />
                
                <!-- Multi-layer Gradient Overlays for Cinematic Depth (Supporting Light & Dark Mode) -->
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-gray-900/60 to-indigo-950/30 dark:from-gray-950 dark:via-gray-900/70 dark:to-indigo-950/50"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-white/20 dark:from-gray-950 via-transparent to-transparent"></div>
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-indigo-500/20 via-transparent to-transparent"></div>
            </div>

            <!-- Floating Badges Top Right -->
            <div class="absolute top-8 right-8 z-10 flex items-center gap-3">
                <div class="px-3.5 py-1.5 rounded-full bg-white/20 dark:bg-white/10 backdrop-blur-md border border-white/30 dark:border-white/20 text-white text-xs font-bold flex items-center gap-2 shadow-lg">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    <span>Server Status: Online</span>
                </div>
            </div>

            <!-- Floating Glassmorphism Hero Card (Bottom Left Over Photo) -->
            <div class="relative z-10 max-w-2xl bg-white/75 dark:bg-gray-900/70 backdrop-blur-xl border border-white/40 dark:border-white/10 p-8 rounded-3xl shadow-2xl space-y-5 animate-fade-in-up transition-colors duration-300">
                
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-600/20 dark:bg-indigo-500/30 border border-indigo-500/30 dark:border-indigo-400/40 text-indigo-900 dark:text-indigo-200 text-xs font-bold shadow-md">
                    <span>🎮 Interactive 3D Models & Markerless WebAR</span>
                </div>

                <div class="space-y-2">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight leading-tight">
                        Platform Pembelajaran Digital Berbasis Simulasi 3D & Augmented Reality
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-700 dark:text-gray-300 leading-relaxed">
                        Memvisualisasikan komponen mekanikal kompleks, simulasi manufaktur, dan pengujian laboratorium secara langsung melalui peramban Web & Smartphone tanpa perlu instalasi aplikasi tambahan.
                    </p>
                </div>

                <!-- Feature Badges Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-2">
                    <div class="p-3 rounded-2xl bg-white/60 dark:bg-white/5 border border-gray-200/60 dark:border-white/10 text-center hover:bg-white/90 dark:hover:bg-white/10 transition shadow-xs">
                        <div class="text-lg mb-1">🧊</div>
                        <div class="text-[11px] font-bold text-gray-900 dark:text-white">Model 3D 360°</div>
                        <div class="text-[9px] text-gray-600 dark:text-gray-400">Rotasi & Zoom</div>
                    </div>
                    <div class="p-3 rounded-2xl bg-white/60 dark:bg-white/5 border border-gray-200/60 dark:border-white/10 text-center hover:bg-white/90 dark:hover:bg-white/10 transition shadow-xs">
                        <div class="text-lg mb-1">📱</div>
                        <div class="text-[11px] font-bold text-gray-900 dark:text-white">WebAR Scanner</div>
                        <div class="text-[9px] text-gray-600 dark:text-gray-400">Marker Tracking</div>
                    </div>
                    <div class="p-3 rounded-2xl bg-white/60 dark:bg-white/5 border border-gray-200/60 dark:border-white/10 text-center hover:bg-white/90 dark:hover:bg-white/10 transition shadow-xs">
                        <div class="text-lg mb-1">📊</div>
                        <div class="text-[11px] font-bold text-gray-900 dark:text-white">Bank Soal Riset</div>
                        <div class="text-[9px] text-gray-600 dark:text-gray-400">Analisis Psikometrik</div>
                    </div>
                    <div class="p-3 rounded-2xl bg-white/60 dark:bg-white/5 border border-gray-200/60 dark:border-white/10 text-center hover:bg-white/90 dark:hover:bg-white/10 transition shadow-xs">
                        <div class="text-lg mb-1">⚡</div>
                        <div class="text-[11px] font-bold text-gray-900 dark:text-white">Pre & Post-Test</div>
                        <div class="text-[9px] text-gray-600 dark:text-gray-400">Evaluasi Otomatis</div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>
@endsection
