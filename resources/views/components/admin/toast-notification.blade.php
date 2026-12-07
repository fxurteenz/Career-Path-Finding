{{-- คอมโพเนนต์แจ้งเตือนแบบ Toast สำหรับแสดงผลลัพธ์สำเร็จ/ผิดพลาด (F01) --}}
<div x-data="{
        toasts: [],
        addToast(detail) {
            const id = Date.now() + Math.random();
            const toast = {
                id,
                type: detail.type || 'success',
                title: detail.title || (detail.type === 'error' ? 'เกิดข้อผิดพลาด' : 'ดำเนินการสำเร็จ'),
                message: detail.message || ''
            };
            this.toasts.push(toast);
            setTimeout(() => this.removeToast(id), 4500);
        },
        removeToast(id) {
            this.toasts = this.toasts.filter((item) => item.id !== id);
        }
    }"
    @toast.window="addToast($event.detail)"
    class="fixed top-5 right-5 z-50 flex flex-col gap-3 w-full max-w-sm pointer-events-none px-4 sm:px-0">

    <template x-for="toast in toasts" :key="toast.id">
        <div x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-x-6"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 translate-x-6"
            :class="toast.type === 'error'
                ? 'bg-surface border-rose-200 text-rose-950'
                : 'bg-surface border-emerald-200 text-emerald-950'"
            class="pointer-events-auto rounded-2xl border p-4 shadow-soft-lg flex items-start gap-3">

            <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"
                :class="toast.type === 'error' ? 'bg-neon-rose text-neon-rose-text' : 'bg-neon-mint text-neon-mint-text'">
                <template x-if="toast.type === 'error'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </template>
                <template x-if="toast.type !== 'error'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </template>
            </div>

            <div class="flex-1 min-w-0 text-xs">
                <p class="font-bold" x-text="toast.title"></p>
                <p class="text-muted mt-0.5 leading-relaxed" x-text="toast.message"></p>
            </div>

            <button type="button" @click="removeToast(toast.id)"
                class="text-muted hover:text-foreground p-1 rounded-lg transition-colors cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </template>
</div>
