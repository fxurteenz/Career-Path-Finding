<dialog x-ref="editRole"
    @click="if ($event.target === $el) $el.close()"
    aria-labelledby="edit-role-title"
    class="m-auto max-h-[90dvh] w-11/12 max-w-lg overflow-y-auto rounded-bento border border-border bg-surface p-0 text-foreground shadow-soft-lg backdrop:bg-foreground/50 backdrop:backdrop-blur-xs">
    <div class="p-6">
        {{-- ส่วนหัว Modal แก้ไขตำแหน่งงาน --}}
        <div class="flex items-start justify-between gap-4 border-b border-border pb-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <div>
                    <h2 id="edit-role-title" class="font-heading text-lg font-bold text-foreground">แก้ไขตำแหน่งงาน</h2>
                    <p class="text-xs text-muted">ปรับปรุงชื่อตำแหน่งงานภาษาไทย ภาษาอังกฤษ หรือคำอธิบายตำแหน่งงาน</p>
                </div>
            </div>

            <button type="button" @click="$refs.editRole.close()" aria-label="ปิดหน้าต่าง"
                class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-border bg-canvas text-muted transition-colors hover:bg-surface-hover hover:text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form method="POST" :action="editingRole.update_url" class="mt-5 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="editing_job_role_id" :value="editingRole.id">

            @if ($errors->updateJobRole->any())
                <ul role="alert" class="list-disc space-y-1 rounded-xl border border-rose-200 bg-rose-50 py-3 pl-8 pr-4 text-sm text-rose-800">
                    @foreach ($errors->updateJobRole->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div>
                <label for="edit-role-title-th" class="block text-sm font-semibold text-foreground">
                    ชื่อตำแหน่งงานภาษาไทย <span class="text-rose-500">*</span>
                </label>
                <input id="edit-role-title-th" name="title_th" x-model="editingRole.title_th" required maxlength="150"
                    placeholder="เช่น วิศวกรข้อมูล"
                    class="mt-1.5 min-h-11 w-full rounded-xl border border-border bg-canvas px-3.5 py-2.5 text-sm text-foreground transition-all placeholder:text-muted/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>

            <div>
                <label for="edit-role-title-en" class="block text-sm font-semibold text-foreground">
                    ชื่อตำแหน่งงานภาษาอังกฤษ <span class="text-rose-500">*</span>
                </label>
                <input id="edit-role-title-en" name="title_en" x-model="editingRole.title_en" required maxlength="150"
                    placeholder="เช่น Data Engineer"
                    class="mt-1.5 min-h-11 w-full rounded-xl border border-border bg-canvas px-3.5 py-2.5 font-sans text-sm text-foreground transition-all placeholder:text-muted/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>

            <div>
                <label for="edit-role-description" class="block text-sm font-semibold text-foreground">
                    คำอธิบายตำแหน่งงาน <span class="text-xs font-normal text-muted">(ไม่บังคับ)</span>
                </label>
                <textarea id="edit-role-description" name="description_th" x-model="editingRole.description_th" rows="4" maxlength="16000"
                    placeholder="อธิบายบทบาทหน้าที่หลักและขอบเขตงานของตำแหน่งนี้โดยย่อ..."
                    class="mt-1.5 w-full rounded-xl border border-border bg-canvas px-3.5 py-2.5 text-sm leading-relaxed text-foreground transition-all placeholder:text-muted/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"></textarea>
            </div>

            @include('admin.job-roles.role-skill-priorities', ['isEditing' => true])

            <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-border pt-4">
                <button type="button" @click="$refs.editRole.close()"
                    class="min-h-11 cursor-pointer rounded-full border border-border bg-surface px-5 text-sm font-semibold text-foreground transition-colors hover:border-border-strong hover:bg-surface-hover">
                    ยกเลิก
                </button>
                <button type="submit"
                    class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full bg-primary px-6 text-sm font-semibold text-white shadow-soft-sm transition-all duration-200 hover:bg-primary-hover hover:shadow-soft-md focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>บันทึกการแก้ไข</span>
                </button>
            </div>
        </form>
    </div>
</dialog>
