<dialog x-ref="details" aria-labelledby="catalog-skill-{{ $skill->id }}"
    @click.self="
        const rect = $el.getBoundingClientRect();
        if ($event.clientX < rect.left || $event.clientX > rect.right || $event.clientY < rect.top || $event.clientY > rect.bottom) $el.close();
    "
    class="m-auto max-h-[90dvh] w-11/12 max-w-2xl overflow-y-auto rounded-bento border border-border bg-surface p-6 text-foreground shadow-soft-lg backdrop:bg-foreground/50">
    <div>
        <p class="text-sm font-semibold text-primary">{{ $skill->code }}</p>
        <h2 id="catalog-skill-{{ $skill->id }}" tabindex="-1" autofocus
            class="break-words font-heading text-xl font-semibold">{{ $skill->name_th }}</h2>
        <p class="text-sm text-muted">{{ $skill->name_en }}</p>
    </div>

    <div class="mt-5 space-y-5">
        <section>
            <h3 class="font-semibold">ทักษะนี้คืออะไร</h3>
            <p class="mt-1 whitespace-pre-line break-words text-sm text-muted">{{ $skill->description_th }}</p>
        </section>

        <section>
            <h3 class="font-semibold">คำอธิบายตามระดับ Bloom</h3>
            <dl class="mt-2 grid gap-2">
                @forelse ($skill->levels->sortBy('level') as $level)
                    <div class="rounded-xl border border-border bg-canvas p-3">
                        <dt class="text-sm font-semibold">ระดับ {{ $level->level }}</dt>
                        <dd class="mt-1 whitespace-pre-line break-words text-sm text-muted">{{ $level->descriptor_th }}</dd>
                    </div>
                @empty
                    <div class="text-sm text-muted"><dt>ระดับ Bloom</dt><dd>ยังไม่มีคำอธิบายระดับ</dd></div>
                @endforelse
            </dl>
        </section>

        <section>
            <h3 class="font-semibold">ตำแหน่งงานที่ใช้ทักษะนี้</h3>
            <ul class="mt-2 divide-y divide-border">
                @forelse ($skill->jobRoles->sortBy('title_en') as $relatedRole)
                    <li class="py-2 text-sm">
                        <p class="font-semibold">{{ $relatedRole->title_th }} ({{ $relatedRole->title_en }})</p>
                        <p class="text-muted">
                            {{ $relatedRole->pivot->type === 'must_have' ? 'ทักษะหลัก' : 'ทักษะรอง' }}
                            · Bloom ขั้นต่ำระดับ {{ $relatedRole->pivot->required_level }}
                            · ความสำคัญ {{ $relatedRole->pivot->importance }}/5
                        </p>
                    </li>
                @empty
                    <li class="text-sm text-muted">ยังไม่มีตำแหน่งงานที่ใช้ทักษะนี้</li>
                @endforelse
            </ul>
        </section>
    </div>
</dialog>
