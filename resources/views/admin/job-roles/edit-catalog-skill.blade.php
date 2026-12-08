<x-layouts.admin title="แก้ไขทักษะ Bloom (F03)">
    <form method="POST" action="{{ route('admin.bloom-skills.update', $skill) }}"
        class="mx-auto max-w-2xl space-y-4 rounded-bento border border-border bg-surface p-6 shadow-soft-sm">
        @csrf
        @method('PUT')

        <h2 class="font-heading text-xl font-semibold text-foreground">แก้ไขทักษะ {{ $skill->code }}</h2>
        @include('admin.job-roles.catalog-skill-fields', [
            'errorBag' => 'editBloomSkill'.$skill->id,
            'values' => $skill->getAttributes(),
            'descriptors' => $skill->levels->pluck('descriptor_th', 'level')->all(),
        ])

        <div class="flex flex-wrap items-center justify-between gap-2">
            <a href="{{ route('admin.bloom-skills.index') }}"
                class="inline-flex min-h-11 items-center rounded-full border border-border px-4 text-sm font-semibold text-primary hover:bg-primary-light">กลับไปคลังทักษะ</a>
            <button type="submit" class="min-h-11 rounded-full bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover">บันทึกการแก้ไข</button>
        </div>
    </form>
</x-layouts.admin>
