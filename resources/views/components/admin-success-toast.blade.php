<div x-data="{
    message: @js(session('success')),
    timer: null,
    show(message) {
        clearTimeout(this.timer)
        this.message = message
        this.timer = setTimeout(() => { this.message = null }, 3000)
    }
}"
    x-init="if (message) show(message)"
    @admin-toast.window="show($event.detail.message)"
    x-cloak x-show="message" x-transition.opacity
    class="fixed right-4 top-20 z-50 flex w-88 max-w-[calc(100%-2rem)] items-start gap-4 rounded-bento border border-emerald-900 bg-emerald-600 px-5 py-4 text-white shadow-soft-lg">
    <span aria-hidden="true" class="flex size-10 shrink-0 items-center justify-center rounded-full bg-white text-xl font-bold text-emerald-800">✓</span>
    <div role="status" class="min-w-0 flex-1">
        <p class="font-heading text-lg font-semibold">สำเร็จ</p>
        <p class="text-sm" x-text="message"></p>
    </div>
    <button type="button" @click="clearTimeout(timer); message = null" aria-label="ปิดการแจ้งเตือน"
        class="flex size-11 shrink-0 items-center justify-center rounded-full text-2xl leading-none text-white hover:bg-white/20">
        <span aria-hidden="true">×</span>
    </button>
</div>
