<dialog x-ref="editSkill" x-init="if (@js($errors->getBag('editBloomSkill'.$skill->id)->any())) $nextTick(() => $el.showModal())"
    aria-labelledby="edit-catalog-skill-{{ $skill->id }}"
    class="m-auto max-h-[90dvh] w-11/12 max-w-2xl overflow-y-auto rounded-bento border border-border bg-surface p-6 text-foreground shadow-soft-lg backdrop:bg-foreground/50">
    <h2 id="edit-catalog-skill-{{ $skill->id }}" class="font-heading text-xl font-semibold">แก้ไขทักษะ {{ $skill->code }}</h2>
    <form method="POST" action="{{ route('admin.bloom-skills.update', $skill) }}" class="mt-4 space-y-4">
        @csrf
        @method('PUT')

        @include('admin.job-roles.catalog-skill-fields', [
            'errorBag' => 'editBloomSkill'.$skill->id,
            'values' => $skill->getAttributes(),
            'descriptors' => $skill->levels->pluck('descriptor_th', 'level')->all(),
        ])

        <div class="flex flex-wrap justify-end gap-2">
            <button type="button" @click="$refs.editSkill.close()"
                class="min-h-11 rounded-full border border-border px-4 text-sm font-semibold hover:bg-surface-hover">ยกเลิก</button>
            <button type="submit" class="min-h-11 rounded-full bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover">
                บันทึกการแก้ไข
            </button>
        </div>
    </form>
</dialog>
