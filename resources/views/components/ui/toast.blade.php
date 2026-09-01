<template x-teleport="body">
    <div x-data="{
        open: false,
        toasts: [],
        currentToast: null,
        timer: null,

        addToast(detail) {
            const toast = {
                id: Date.now() + Math.random(),
                type: detail.type || 'success',
                message: detail.message || 'Tindakan berhasil dilaksanakan.',
                title: detail.title || (detail.type === 'danger' ? 'Gagal!' : (detail.type === 'warning' ? 'Peringatan!' : (detail.type === 'info' ? 'Informasi' : 'Berhasil!')))
            };
            this.toasts.push(toast);
            if (!this.open) {
                this.showNextToast();
            }
        },

        showNextToast() {
            if (this.toasts.length === 0) {
                this.open = false;
                this.currentToast = null;
                return;
            }
            this.currentToast = this.toasts.shift();
            this.open = true;

            if (this.timer) clearTimeout(this.timer);
            this.timer = setTimeout(() => {
                this.closeModal();
            }, 3500);
        },

        closeModal() {
            this.open = false;
            if (this.timer) clearTimeout(this.timer);
            setTimeout(() => {
                this.showNextToast();
            }, 300);
        }
    }"
    @notify.window="addToast($event.detail)"
    x-show="open"
    x-cloak
    class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-4 sm:p-6 bg-black/65 backdrop-blur-md overflow-y-auto"
    @keydown.escape.window="closeModal()">

        <!-- Backdrop Overlay -->
        <div @click="closeModal()" class="fixed inset-0 w-screen h-screen bg-transparent"></div>

        <!-- Centered Notification Card Box -->
        <div x-show="open"
             @click.stop
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 scale-90 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-90 translate-y-4"
             class="relative bg-white dark:bg-gray-800 rounded-3xl border border-gray-200 dark:border-gray-700/80 shadow-2xl w-full max-w-md p-6 sm:p-7 text-center space-y-5 my-auto overflow-hidden">

            <!-- Close Button -->
            <button type="button" @click="closeModal()" class="absolute right-4 top-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1.5 rounded-xl transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <!-- Dynamic Large Icon Badge (Centered) -->
            <template x-if="currentToast">
                <div class="mx-auto w-16 h-16 rounded-2xl flex items-center justify-center shadow-inner"
                     :class="{
                         'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800': currentToast.type === 'success',
                         'bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800': currentToast.type === 'danger',
                         'bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-800': currentToast.type === 'warning',
                         'bg-indigo-100 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800': currentToast.type === 'info' || !currentToast.type
                     }">
                    
                    <!-- Icon SVGs -->
                    <template x-if="currentToast.type === 'success'">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </template>
                    <template x-if="currentToast.type === 'danger'">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </template>
                    <template x-if="currentToast.type === 'warning'">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </template>
                    <template x-if="currentToast.type === 'info' || !currentToast.type">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </template>
                </div>
            </template>

            <!-- Title & Message -->
            <template x-if="currentToast">
                <div class="space-y-2">
                    <h3 class="text-lg sm:text-xl font-extrabold text-gray-900 dark:text-white leading-snug" x-text="currentToast.title"></h3>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 leading-relaxed break-words" x-text="currentToast.message"></p>
                </div>
            </template>

            <!-- OK / Action Button -->
            <div class="pt-2">
                <template x-if="currentToast">
                    <button type="button"
                            @click="closeModal()"
                            class="w-full py-3 px-4 text-white text-xs sm:text-sm font-bold rounded-2xl transition shadow-md cursor-pointer flex items-center justify-center gap-2"
                            :class="{
                                'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/30': currentToast.type === 'success',
                                'bg-rose-600 hover:bg-rose-700 shadow-rose-600/30': currentToast.type === 'danger',
                                'bg-amber-600 hover:bg-amber-700 shadow-amber-600/30': currentToast.type === 'warning',
                                'bg-indigo-600 hover:bg-indigo-700 shadow-indigo-600/30': currentToast.type === 'info' || !currentToast.type
                            }">
                        <span>Mengerti</span>
                    </button>
                </template>
            </div>

        </div>
    </div>
</template>

<!-- Session Flash Listeners -->
@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { type: 'success', title: 'Berhasil!', message: @json(session('success')) }
            }));
        });
    </script>
@endif

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { type: 'danger', title: 'Gagal!', message: @json(session('error')) }
            }));
        });
    </script>
@endif

@if(session('warning'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { type: 'warning', title: 'Peringatan!', message: @json(session('warning')) }
            }));
        });
    </script>
@endif

@if(session('info'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { type: 'info', title: 'Informasi', message: @json(session('info')) }
            }));
        });
    </script>
@endif
