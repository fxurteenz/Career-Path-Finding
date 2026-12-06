<x-layouts.admin title="จัดการทักษะตำแหน่งงาน (F03)">
    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="font-heading text-xl font-semibold text-foreground">{{ $jobRole->title_th }}</h2>
                <p class="mt-1 text-sm text-muted">{{ $jobRole->description_th }}</p>
            </div>
            <a href="{{ route('admin.job-roles.index') }}" class="rounded-full border border-border bg-surface px-4 py-2.5 text-sm font-semibold text-primary hover:bg-primary-light">กลับไปเลือกตำแหน่งงาน</a>
        </div>

        @php
            $selectedIds = collect(old('skills', $jobRole->skills->modelKeys()))
                ->filter(fn ($id) => is_int($id) || is_string($id));
            $selectedIds = $catalog->pluck('id')->intersect($selectedIds)->values()->map(fn ($id) => (int) $id);
        @endphp

        <form method="POST" action="{{ route('admin.job-roles.skills.update', $jobRole) }}"
            x-data="{ selected: @js($selectedIds), skillToAdd: '' }"
            class="space-y-5 rounded-bento border border-border bg-surface p-5 shadow-soft-sm sm:p-6">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <ul role="alert" class="space-y-1 rounded-xl bg-rose-50 p-3 text-sm text-rose-800">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div>
                <label for="skill-to-add" class="block font-semibold text-foreground">เพิ่มทักษะจากคลัง Bloom</label>
                <div class="mt-2 flex flex-wrap gap-2">
                    <select id="skill-to-add" x-ref="skillPicker" x-model="skillToAdd"
                        class="min-h-11 min-w-0 flex-1 rounded-xl border border-border bg-canvas px-3 text-sm text-foreground sm:max-w-xl">
                        <option value="">เลือกทักษะ</option>
                        @foreach ($catalog as $skill)
                            <option value="{{ $skill->id }}" :disabled="selected.includes({{ $skill->id }})">
                                {{ $skill->code }} · {{ $skill->name_th }}
                            </option>
                        @endforeach
                    </select>
                    <button type="button" :disabled="!skillToAdd || selected.includes(Number(skillToAdd))"
                        @click="if (skillToAdd && !selected.includes(Number(skillToAdd))) { selected.push(Number(skillToAdd)); skillToAdd = ''; $dispatch('admin-toast', { message: 'เพิ่มทักษะในรายการแล้ว กรุณากดบันทึก' }) }"
                        class="min-h-11 rounded-full bg-primary-light px-4 text-sm font-semibold text-primary disabled:opacity-50">
                        เพิ่มทักษะ
                    </button>
                </div>
            </div>

            <div>
                <h3 class="font-heading font-semibold text-foreground">ทักษะที่เลือก</h3>
                <p x-cloak x-show="selected.length === 0" class="mt-3 text-sm text-muted">ยังไม่มีทักษะที่เลือก</p>
                <ul class="mt-2 divide-y divide-border">
                    @foreach ($catalog as $skill)
                        @php($current = $jobRole->skills->find($skill->id))
                        <li x-cloak x-show="selected.includes({{ $skill->id }})" class="flex items-center justify-between gap-3 py-3">
                            <input type="hidden" name="skills[]" value="{{ $skill->id }}" :disabled="!selected.includes({{ $skill->id }})" disabled>
                            <div class="min-w-0">
                                <p class="break-words text-sm font-semibold text-foreground">{{ $skill->code }} · {{ $skill->name_th }}</p>
                                <p class="mt-1 text-xs text-muted">
                                    {{ $current?->pivot->type === 'must_have' ? 'ทักษะจำเป็น' : 'ทักษะเสริม' }}
                                    · Bloom ขั้นต่ำระดับ {{ $current?->pivot->required_level ?? 1 }}
                                    · ความสำคัญ {{ $current?->pivot->importance ?? 1 }}/5
                                </p>
                            </div>
                            <button type="button" @click="selected = selected.filter(id => id !== {{ $skill->id }}); $dispatch('admin-toast', { message: 'นำทักษะออกจากรายการแล้ว กรุณากดบันทึก' }); $nextTick(() => $refs.skillPicker.focus())"
                                aria-label="นำ {{ $skill->code }} ออกจากรายการ"
                                class="min-h-11 shrink-0 rounded-full border border-border px-4 text-sm font-semibold text-primary hover:bg-primary-light">
                                นำออก
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex justify-end">
                <button type="submit" x-cloak class="min-h-11 rounded-full bg-primary px-5 text-sm font-semibold text-white hover:bg-primary-hover">
                    บันทึกทักษะ
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
