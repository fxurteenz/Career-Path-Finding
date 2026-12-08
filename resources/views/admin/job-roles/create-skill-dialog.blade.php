<dialog x-data x-init="if (@js($errors->createBloomSkill->any())) $nextTick(() => $el.showModal())"
    @open-create-bloom-skill.window="$el.showModal()" aria-labelledby="create-bloom-skill-title"
    class="m-auto max-h-[90dvh] w-11/12 max-w-2xl overflow-y-auto rounded-bento border border-border bg-surface p-6 text-foreground shadow-soft-lg backdrop:bg-foreground/50">
    <h2 id="create-bloom-skill-title" class="font-heading text-xl font-semibold">สร้างทักษะใหม่ในคลัง Bloom</h2>

    <form method="POST" action="{{ $jobRole ? route('admin.job-roles.catalog-skills.store', $jobRole) : route('admin.bloom-skills.store') }}" class="mt-4 space-y-4">
        @csrf

        @include('admin.job-roles.catalog-skill-fields')

        <div class="flex flex-wrap justify-end gap-2">
            <button type="button" @click="$el.closest('dialog').close()"
                class="min-h-11 rounded-full border border-border px-4 text-sm font-semibold hover:bg-surface-hover">ยกเลิก</button>
            <button type="submit" class="min-h-11 rounded-full bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover">
                บันทึกลงคลังทักษะ
            </button>
        </div>
    </form>
</dialog>
