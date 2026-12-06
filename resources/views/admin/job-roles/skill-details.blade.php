@if ($skills->isEmpty())
    <p class="rounded-bento border border-border bg-surface p-5 text-sm text-muted">
        ยังไม่ได้กำหนดทักษะสำหรับตำแหน่งงานนี้
    </p>
@else
    <div class="rounded-bento border border-border bg-surface p-4 shadow-soft-sm sm:p-6">
        <h3 class="font-heading font-semibold text-foreground">ระดับ Bloom ขั้นต่ำที่ตำแหน่งงานต้องการ</h3>
        <ul class="mt-2 divide-y divide-border">
            @foreach ($skills as $skill)
                <li x-data class="flex items-center gap-3 py-4 sm:gap-6">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold tabular-nums text-primary">{{ $skill->code }}</p>
                        <p class="mt-1 break-words text-sm font-semibold text-foreground">{{ $skill->name_th }}</p>
                        <p class="mt-1 text-sm text-muted">
                            {{ $skill->levels->firstWhere('level', $skill->pivot->required_level)?->descriptor_th ?? $skill->description_th }}
                        </p>
                        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span class="text-xs font-medium text-muted">{{ $skill->pivot->type === 'must_have' ? 'ทักษะจำเป็น' : 'ทักษะเสริม' }}</span>
                            <span class="text-xs font-medium tabular-nums text-muted">ความสำคัญ {{ $skill->pivot->importance }}/5</span>
                            <span class="text-xs font-semibold tabular-nums text-foreground">ระดับ {{ $skill->pivot->required_level }}/4</span>
                            <div aria-hidden="true" class="grid w-28 grid-cols-4 gap-1">
                                @for ($level = 1; $level <= 4; $level++)
                                    <span @class(['h-2 rounded-full', 'bg-primary' => $level <= $skill->pivot->required_level, 'bg-border' => $level > $skill->pivot->required_level])></span>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <button type="button" @click="$refs.skillDialog.showModal()" aria-haspopup="dialog"
                        aria-label="ดูรายละเอียด {{ $skill->code }}"
                        class="min-h-11 shrink-0 rounded-full border border-border px-3 text-xs font-semibold text-primary hover:bg-primary-light sm:px-4 sm:text-sm">
                        ดูรายละเอียด
                    </button>

                    <dialog x-ref="skillDialog" aria-labelledby="skill-title-{{ $jobRole->id }}-{{ $skill->id }}"
                        class="m-auto max-h-[90dvh] w-11/12 max-w-xl overflow-y-auto rounded-bento border border-border bg-surface p-5 text-foreground shadow-soft-lg backdrop:bg-foreground/50 sm:p-6">
                        <form method="dialog" class="float-right ml-3">
                            <button type="submit" autofocus
                                class="min-h-11 rounded-full border border-border px-4 text-sm font-semibold text-foreground hover:bg-surface-hover">
                                ปิด
                            </button>
                        </form>
                        <p class="text-xs font-semibold tabular-nums text-primary">{{ $skill->code }}</p>
                        <h4 id="skill-title-{{ $jobRole->id }}-{{ $skill->id }}" class="mt-1 break-words font-semibold text-foreground">{{ $skill->name_th }}</h4>
                        <p class="mt-2 text-sm text-muted">{{ $skill->description_th }}</p>
                        <p class="mt-3 text-sm font-medium text-foreground">
                            {{ $skill->pivot->type === 'must_have' ? 'ทักษะจำเป็น' : 'ทักษะเสริม' }}
                            <span aria-hidden="true">·</span> ความสำคัญ {{ $skill->pivot->importance }}/5
                        </p>

                        <dl class="mt-4 space-y-2">
                            @foreach ($skill->levels->sortBy('level') as $skillLevel)
                                <div @class(['rounded-xl border p-3', 'border-primary/30 bg-primary-light' => (int) $skillLevel->level === (int) $skill->pivot->required_level, 'border-border bg-canvas' => (int) $skillLevel->level !== (int) $skill->pivot->required_level])>
                                    <dt class="text-sm font-semibold text-foreground">
                                        ระดับ {{ $skillLevel->level }}
                                        @if ((int) $skillLevel->level === (int) $skill->pivot->required_level)
                                            <span class="ml-1 text-xs text-primary">ขั้นต่ำที่ต้องการ</span>
                                        @endif
                                    </dt>
                                    <dd class="mt-1 text-sm text-foreground">{{ $skillLevel->descriptor_th }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </dialog>
                </li>
            @endforeach
        </ul>
    </div>
@endif
