<div x-data="{
    toasts: [],
    addToast(detail) {
        const id = Date.now() + Math.random();
        const toast = {
            id: id,
            type: detail.type || 'success',
            message: detail.message || 'Tindakan berhasil dilaksanakan.',
            title: detail.title || (detail.type === 'danger' ? 'Gagal' : (detail.type === 'warning' ? 'Peringatan' : 'Berhasil'))
        };
        this.toasts.push(toast);
        setTimeout(() => {
            this.removeToast(id);
        }, 3500);
    },
    removeToast(id) {
        this.toasts = this.toasts.filter(t => t.id !== id);
    }
}"
@notify.window="addToast($event.detail)"
class="fixed top-5 right-5 z-[100000] flex flex-col gap-2.5 max-w-sm w-full pointer-events-none p-2 sm:p-0">

    <template x-for="toast in toasts" :key="toast.id">
        <div x-transition:enter="transition ease-out duration-300 transform translate-x-4 opacity-0"
             x-transition:enter-end="translate-x-0 opacity-100"
             x-transition:leave="transition ease-in duration-200 transform translate-x-4 opacity-0"
             class="pointer-events-auto flex items-start gap-3 p-4 rounded-2xl border shadow-xl backdrop-blur-md transition-all"
             :class="{
                 'bg-emerald-950/90 dark:bg-emerald-900/90 text-emerald-100 border-emerald-500/30': toast.type === 'success',
                 'bg-rose-950/90 dark:bg-rose-900/90 text-rose-100 border-rose-500/30': toast.type === 'danger',
                 'bg-amber-950/90 dark:bg-amber-900/90 text-amber-100 border-amber-500/30': toast.type === 'warning',
                 'bg-indigo-950/90 dark:bg-indigo-900/90 text-indigo-100 border-indigo-500/30': toast.type === 'info' || !toast.type
             }">

            <!-- Icon -->
            <div class="shrink-0 mt-0.5">
                <template x-if="toast.type === 'success'">
                    <div class="p-1.5 bg-emerald-500/20 text-emerald-300 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </template>
                <template x-if="toast.type === 'danger'">
                    <div class="p-1.5 bg-rose-500/20 text-rose-300 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                </template>
                <template x-if="toast.type === 'warning'">
                    <div class="p-1.5 bg-amber-500/20 text-amber-300 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                </template>
                <template x-if="toast.type === 'info' || !toast.type">
                    <div class="p-1.5 bg-indigo-500/20 text-indigo-300 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </template>
            </div>

            <!-- Content -->
            <div class="flex-1 min-w-0">
                <h4 class="text-xs font-bold uppercase tracking-wider mb-0.5" x-text="toast.title"></h4>
                <p class="text-xs leading-relaxed opacity-90 break-words" x-text="toast.message"></p>
            </div>

            <!-- Close Button -->
            <button @click="removeToast(toast.id)" type="button" class="shrink-0 text-white/60 hover:text-white p-1 rounded-lg transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </template>
</div>
