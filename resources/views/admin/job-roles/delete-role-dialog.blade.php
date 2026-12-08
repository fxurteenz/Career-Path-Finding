<dialog x-ref="deleteRole"
    @click="if ($event.target === $el) $el.close()"
    aria-labelledby="delete-role-title"
    class="m-auto max-h-[90dvh] w-11/12 max-w-md overflow-y-auto rounded-bento border border-border bg-surface p-0 text-foreground shadow-soft-lg backdrop:bg-foreground/50 backdrop:backdrop-blur-xs">
    <div class="p-6">
        {{-- ส่วนหัว Modal ยืนยันการลบตำแหน่งงาน --}}
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-neon-rose/60 text-neon-rose-text">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 id="delete-role-title" class="font-heading text-lg font-bold text-foreground">ยืนยันการลบตำแหน่งงาน</h2>
                    <p class="mt-1 text-sm leading-relaxed text-muted">
                        ต้องการลบตำแหน่งงาน
                        <strong class="font-semibold text-foreground" x-text="deletingRole.title_th"></strong>
                        และรายการทักษะที่ผูกไว้ใช่หรือไม่?
                    </p>
                </div>
            </div>

            <button type="button" @click="$refs.deleteRole.close()" aria-label="ปิดหน้าต่าง"
                class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-border bg-canvas text-muted transition-colors hover:bg-surface-hover hover:text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50/70 p-3.5 text-xs leading-relaxed text-rose-800">
            การลบตำแหน่งงานนี้ไม่สามารถย้อนกลับได้ เรซูเม่และรายการคัดเลือกที่อ้างถึงตำแหน่งงานนี้จะไม่มีตำแหน่งเป้าหมาย
        </div>

        <form method="POST" :action="deletingRole.destroy_url" class="mt-6 flex flex-wrap items-center justify-end gap-2.5 border-t border-border pt-4">
            @csrf
            @method('DELETE')

            <button type="button" @click="$refs.deleteRole.close()" autofocus
                class="min-h-11 cursor-pointer rounded-full border border-border bg-surface px-5 text-sm font-semibold text-foreground transition-colors hover:border-border-strong hover:bg-surface-hover">
                ยกเลิก
            </button>
            <button type="submit"
                class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full bg-rose-600 px-5 text-sm font-semibold text-white shadow-soft-sm transition-colors hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-200">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                <span>ลบตำแหน่งงาน</span>
            </button>
        </form>
    </div>
</dialog>
