<template x-teleport="body">
    <div x-data="{
        open: false,
        title: 'Konfirmasi Tindakan',
        message: 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
        confirmText: 'Ya, Lanjutkan',
        cancelText: 'Batal',
        type: 'primary',
        onConfirmCallback: null,
        targetFormId: null,
        targetFormElement: null,

        handleConfirmModal(detail) {
            this.title = detail.title || 'Konfirmasi Tindakan';
            this.message = detail.message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            this.confirmText = detail.confirmText || 'Ya, Lanjutkan';
            this.cancelText = detail.cancelText || 'Batal';
            this.type = detail.type || 'primary';
            this.onConfirmCallback = detail.onConfirm || null;
            this.targetFormId = detail.formId || null;
            this.targetFormElement = detail.form || null;
            this.open = true;
        },

        executeConfirm() {
            this.open = false;
            if (typeof this.onConfirmCallback === 'function') {
                this.onConfirmCallback();
            } else {
                const form = this.targetFormElement || (this.targetFormId ? document.getElementById(this.targetFormId) : null);
                if (form) {
                    form.dataset.confirmed = 'true';
                    form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
                }
            }
        }
    }"
    @open-confirm-modal.window="handleConfirmModal($event.detail)"
    x-show="open"
    x-cloak
    class="modal fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-4 bg-black/65 backdrop-blur-md overflow-y-auto"
    @keydown.escape.window="open = false">

        <!-- Backdrop overlay -->
        <div @click="open = false" class="fixed inset-0 w-screen h-screen bg-transparent"></div>

    <!-- Modal Card Box -->
    <div class="relative bg-white dark:bg-gray-800 rounded-3xl border border-gray-200 dark:border-gray-700/80 shadow-2xl w-full max-w-md p-6 sm:p-7 space-y-5 text-center my-auto overflow-hidden"
         @click.stop
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95">

        <!-- Close Button -->
        <button type="button" @click="open = false" class="absolute right-4 top-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-xl transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <!-- Icon Header Badge -->
        <div class="mx-auto w-16 h-16 rounded-2xl flex items-center justify-center shadow-inner"
             :class="{
                 'bg-indigo-100 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400': type === 'primary' || type === 'info',
                 'bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400': type === 'danger',
                 'bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400': type === 'warning',
                 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400': type === 'success'
             }">
            
            <!-- Dynamic Icons -->
            <template x-if="type === 'primary' || type === 'info'">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </template>
            <template x-if="type === 'danger'">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </template>
            <template x-if="type === 'warning'">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </template>
            <template x-if="type === 'success'">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </template>
        </div>

        <!-- Title & Message -->
        <div class="space-y-2">
            <h3 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white leading-snug" x-text="title"></h3>
            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 leading-relaxed" x-text="message"></p>
        </div>

        <!-- Action Buttons -->
        <div class="pt-2 grid grid-cols-2 gap-3">
            <button type="button"
                    @click="open = false"
                    class="w-full py-2.5 px-4 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-xs sm:text-sm font-semibold rounded-xl transition cursor-pointer"
                    x-text="cancelText">
            </button>
            <button type="button"
                    @click="executeConfirm()"
                    class="w-full py-2.5 px-4 text-white text-xs sm:text-sm font-bold rounded-xl transition shadow-md cursor-pointer flex items-center justify-center gap-2"
                    :class="{
                        'bg-indigo-600 hover:bg-indigo-700': type === 'primary' || type === 'info',
                        'bg-rose-600 hover:bg-rose-700': type === 'danger',
                        'bg-amber-600 hover:bg-amber-700': type === 'warning',
                        'bg-emerald-600 hover:bg-emerald-700': type === 'success'
                    }"
                    x-text="confirmText">
            </button>
        </div>

    </div>
</div>
</template>
