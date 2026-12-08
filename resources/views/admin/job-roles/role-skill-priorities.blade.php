@php
    $priorityOptions = $priorityCatalog->map(fn ($skill) => [
        'id' => (int) $skill->id,
        'code' => $skill->code,
        'name' => $skill->name_th,
        'search' => mb_strtolower(implode(' ', [$skill->code, $skill->name_th, $skill->name_en])),
    ])->values();
    $createPriorities = $errors->createJobRole->any()
        ? collect(old('skill_priorities'))->filter(fn ($row) => is_array($row))->pluck('importance', 'skill_id')->filter()->all()
        : [];
    $createTypes = $errors->createJobRole->any()
        ? collect(old('skill_priorities'))->filter(fn ($row) => is_array($row))
            ->pluck('type', 'skill_id')->filter(fn ($type) => in_array($type, ['must_have', 'nice_to_have'], true))->all()
        : [];
    $priorityMode = $isEditing ? 'edit' : 'create';
@endphp

<fieldset class="space-y-2">
    <legend class="font-heading text-sm font-semibold text-foreground">ความสำคัญของทักษะ</legend>
    <p class="text-xs text-muted">เลือกคะแนน 1–5 โดย 5 สำคัญที่สุด กำหนดประเภททักษะได้จากตัวเลือกใต้ชื่อทักษะ</p>

    @if ($priorityCatalog->isEmpty())
        <p class="text-sm text-muted">ยังไม่มีทักษะในคลัง Bloom</p>
    @else
        <div x-data="{
                query: '',
                open: false,
                options: @js($priorityOptions),
                draftPriorities: @js((object) $createPriorities),
                draftTypes: @js((object) $createTypes),
                get types() {
                    return @js($isEditing) ? editingRole.types : this.draftTypes;
                },
                get priorities() {
                    return @js($isEditing) ? editingRole.priorities : this.draftPriorities;
                },
                get matches() {
                    const query = this.query.trim().toLowerCase();
                    return this.options.filter(skill => this.priorities[skill.id] == null && skill.search.includes(query));
                },
                selectSkill(id) {
                    this.priorities[id] = 1;
                    this.types[id] ??= 'nice_to_have';
                    this.query = '';
                    this.open = false;
                    this.$nextTick(() => this.$refs['priority' + id].focus());
                },
            }">
            <div class="relative" @click.outside="open = false"
                @keydown.escape="if (open) { $event.preventDefault(); $refs.search.focus(); open = false; }">
                <label for="{{ $priorityMode }}-priority-search" class="sr-only">ค้นหาทักษะ</label>
                <input id="{{ $priorityMode }}-priority-search" x-ref="search" x-model="query" type="search"
                    autocomplete="off" placeholder="ค้นหาจากรหัสหรือชื่อทักษะ"
                    @focus="open = true" @click="open = true" @input="open = true"
                    @keydown.down.prevent="open = true; $nextTick(() => $refs.results.querySelector('button')?.focus())"
                    :aria-expanded="open.toString()" aria-controls="{{ $priorityMode }}-priority-results"
                    class="min-h-11 w-full rounded-xl border border-border bg-canvas px-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20">

                <div id="{{ $priorityMode }}-priority-results" x-ref="results" x-cloak x-show="open"
                    class="absolute inset-x-0 top-full z-10 mt-1 max-h-44 overflow-y-auto rounded-xl border border-border bg-surface p-1 shadow-soft-md">
                    <p x-show="matches.length === 0" class="px-3 py-2 text-sm text-muted">ไม่พบทักษะที่เพิ่มได้</p>
                    <template x-for="skill in matches" :key="skill.id">
                        <button type="button" @click="selectSkill(skill.id)"
                            class="block w-full rounded-xl px-3 py-2 text-left text-sm text-foreground hover:bg-surface-hover focus:bg-surface-hover">
                            <span class="font-semibold text-primary" x-text="skill.code"></span>
                            <span x-text="skill.name"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="mt-2 max-h-60 divide-y divide-border overflow-y-auto">
                @foreach ($priorityCatalog as $skill)
                    @if ($isEditing)
                        <input type="hidden" name="removed_priority_skills[]" value="{{ $skill->id }}" disabled
                            :disabled="priorities[{{ $skill->id }}] !== null">
                    @endif
                    <div x-cloak x-show="priorities[{{ $skill->id }}] != null"
                        class="space-y-2 py-3 text-sm text-foreground">
                        <p class="break-words">
                            <span class="font-semibold text-primary">{{ $skill->code }}</span>
                            {{ $skill->name_th }}
                        </p>
                        <div class="flex flex-wrap items-center gap-2">
                            <select name="skill_priorities[{{ $skill->id }}][type]"
                                :value="types[{{ $skill->id }}] ?? 'nice_to_have'"
                                @change="types[{{ $skill->id }}] = $event.target.value"
                                :disabled="priorities[{{ $skill->id }}] == null" disabled
                                aria-label="ประเภทของทักษะ {{ $skill->code }}"
                                class="min-h-10 max-w-full rounded-full border border-border bg-surface px-2 text-xs text-foreground">
                                <option value="must_have">ทักษะหลัก</option>
                                <option value="nice_to_have" selected>ทักษะเสริม</option>
                            </select>
                            <input type="hidden" name="skill_priorities[{{ $skill->id }}][skill_id]" value="{{ $skill->id }}"
                                :disabled="priorities[{{ $skill->id }}] == null" disabled>
                            <select name="skill_priorities[{{ $skill->id }}][importance]" x-ref="priority{{ $skill->id }}"
                                x-model.number="priorities[{{ $skill->id }}]" :disabled="priorities[{{ $skill->id }}] == null" disabled
                                aria-label="ความสำคัญของ {{ $skill->code }}"
                                class="min-h-10 w-16 shrink-0 rounded-xl border border-border bg-surface px-2 text-sm">
                                @for ($importance = 1; $importance <= 5; $importance++)
                                    <option value="{{ $importance }}">{{ $importance }}/5</option>
                                @endfor
                            </select>
                            <button type="button"
                                @click="priorities[{{ $skill->id }}] = null; $refs.search.focus(); open = false"
                                aria-label="นำ {{ $skill->code }} ออกจากตำแหน่งงาน"
                                class="min-h-10 shrink-0 rounded-full border border-border px-3 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                                นำออก
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</fieldset>
