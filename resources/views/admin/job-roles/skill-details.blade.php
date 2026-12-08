@php
    $bloomStyles = [
        1 => [
            'short' => 'L1 · Remember',
            'name_th' => 'ระดับ 1: จดจำ (Remember)',
            'badge' => 'bg-neon-mint text-neon-mint-text',
            'bar' => 'bg-emerald-500',
        ],
        2 => [
            'short' => 'L2 · Understand',
            'name_th' => 'ระดับ 2: เข้าใจ (Understand)',
            'badge' => 'bg-neon-cyan text-neon-cyan-text',
            'bar' => 'bg-sky-500',
        ],
        3 => [
            'short' => 'L3 · Apply',
            'name_th' => 'ระดับ 3: ประยุกต์ใช้ (Apply)',
            'badge' => 'bg-neon-lavender text-neon-lavender-text',
            'bar' => 'bg-primary',
        ],
        4 => [
            'short' => 'L4 · Analyze',
            'name_th' => 'ระดับ 4: วิเคราะห์ (Analyze)',
            'badge' => 'bg-neon-amber text-neon-amber-text',
            'bar' => 'bg-secondary',
        ],
    ];

    $sortedSkills = $skills->sortBy([
        fn ($a, $b) => ($a->pivot->type === 'must_have' ? 0 : 1) <=> ($b->pivot->type === 'must_have' ? 0 : 1),
        fn ($a, $b) => (int) $b->pivot->importance <=> (int) $a->pivot->importance,
    ]);
@endphp

@if ($skills->isEmpty())
    <div class="rounded-bento border border-dashed border-border-strong bg-surface p-8 text-center shadow-soft-sm">
        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl bg-canvas text-muted">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
            </svg>
        </div>
        <h4 class="mt-3 font-heading text-base font-semibold text-foreground">ยังไม่ได้กำหนดทักษะสำหรับตำแหน่งงานนี้</h4>
        <p class="mt-1 text-sm text-muted">กดปุ่ม "ยืนยันตำแหน่งงาน" ด้านล่างเพื่อเลือกทักษะจากคลัง Bloom's Taxonomy</p>
    </div>
@else
    <div class="space-y-4">
        {{-- ส่วนหัวรายการทักษะและคำอธิบายสีระดับ Bloom --}}
        <div class="space-y-2.5">
            <h4 class="font-heading text-lg font-semibold text-foreground">ระดับ Bloom ขั้นต่ำที่ตำแหน่งงานต้องการ</h4>

            <div class="flex flex-wrap items-center gap-2">
                <span class="whitespace-nowrap rounded-full border border-border bg-surface px-3 py-1 text-xs font-semibold tabular-nums text-muted">
                    {{ $skills->count() }} ทักษะ
                </span>

                <div class="flex flex-wrap items-center gap-1.5" aria-label="คำอธิบายสีระดับ Bloom">
                    @foreach ($bloomStyles as $levelNum => $style)
                        <span class="whitespace-nowrap rounded-full px-2.5 py-1 font-sans text-[11px] font-semibold tabular-nums {{ $style['badge'] }}">
                            {{ $style['short'] }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Bento Grid การ์ดทักษะ --}}
        <ul class="grid gap-5 lg:grid-cols-2">
            @foreach ($sortedSkills as $skill)
                @php
                    $requiredLevel = (int) $skill->pivot->required_level;
                    $importance = (int) $skill->pivot->importance;
                    $isMustHave = $skill->pivot->type === 'must_have';
                    $levelStyle = $bloomStyles[$requiredLevel] ?? $bloomStyles[1];
                    $displayNameTh = $skill->name_en
                        ? trim((string) preg_replace('/\s*\([A-Za-z0-9\s&\/,\-]+\)\s*$/', '', $skill->name_th))
                        : $skill->name_th;
                @endphp

                <li x-data
                    class="group flex h-full min-w-0 flex-col rounded-bento border border-border bg-surface p-5 shadow-soft-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-soft-md sm:p-6">
                    {{-- แถวบน: รหัสทักษะ IT + ประเภท Must-have / Nice-to-have --}}
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-flex items-center rounded-full bg-primary-light px-3 py-1 font-sans text-xs font-bold tracking-wide tabular-nums text-primary">
                            {{ $skill->code }}
                        </span>

                        @if ($isMustHave)
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-neon-rose/50 px-3 py-1 text-xs font-semibold text-neon-rose-text">
                                <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span>
                                ทักษะจำเป็น (Must-have)
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-canvas px-3 py-1 text-xs font-medium text-muted">
                                <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                ทักษะเสริม (Nice-to-have)
                            </span>
                        @endif
                    </div>

                    {{-- ชื่อทักษะภาษาไทยด้านบน ชื่อภาษาอังกฤษด้านล่าง คนละบรรทัด ขนาดเท่ากันทุกการ์ด --}}
                    <div class="mt-3.5 min-w-0">
                        <h5 title="{{ $displayNameTh }}"
                            class="truncate font-heading text-base font-semibold leading-snug text-foreground transition-colors group-hover:text-primary">
                            {{ $displayNameTh }}
                        </h5>
                        <p title="{{ $skill->name_en ?? '' }}"
                            class="mt-0.5 min-h-4 truncate font-sans text-xs font-medium leading-4 text-muted">
                            {{ $skill->name_en ?? '' }}
                        </p>
                        <p class="mt-2.5 line-clamp-3 min-h-[4.25rem] text-sm leading-relaxed text-muted">
                            {{ $skill->levels->firstWhere('level', $requiredLevel)?->descriptor_th ?? $skill->description_th }}
                        </p>
                    </div>

                    {{-- แถวล่าง: ระดับ Bloom, ค่าน้ำหนักความสำคัญ และปุ่มดูรายละเอียด --}}
                    <div class="mt-auto pt-5">
                        <div class="flex items-end justify-between gap-2.5 border-t border-border/80 pt-4">
                            <div class="min-w-0 space-y-2">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-sans text-[11px] font-bold tabular-nums {{ $levelStyle['badge'] }}">
                                        {{ $levelStyle['short'] }}
                                    </span>
                                    <span class="whitespace-nowrap font-sans text-xs font-semibold tabular-nums text-muted">
                                        {{ $requiredLevel }}/4
                                    </span>
                                </div>

                                {{-- แถบระดับ Bloom 4 ขั้น --}}
                                <div aria-hidden="true" class="grid w-28 grid-cols-4 gap-1.5">
                                    @for ($level = 1; $level <= 4; $level++)
                                        <span @class([
                                            'h-2 rounded-full transition-colors',
                                            $levelStyle['bar'] => $level <= $requiredLevel,
                                            'bg-border/70' => $level > $requiredLevel,
                                        ])></span>
                                    @endfor
                                </div>

                                {{-- ตัวบ่งชี้ความสำคัญ 1–5 --}}
                                <div class="flex items-center gap-1.5 whitespace-nowrap text-xs text-muted">
                                    <span>ความสำคัญ</span>
                                    <span class="inline-flex items-center gap-1" aria-hidden="true">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span @class([
                                                'h-1.5 w-1.5 rounded-full',
                                                'bg-secondary' => $i <= $importance,
                                                'bg-border' => $i > $importance,
                                            ])></span>
                                        @endfor
                                    </span>
                                    <span class="font-sans font-semibold tabular-nums text-foreground">{{ $importance }}/5</span>
                                </div>
                            </div>

                            <button type="button" @click="$refs.skillDialog.showModal()" aria-haspopup="dialog"
                                aria-label="ดูรายละเอียด {{ $skill->code }}"
                                class="inline-flex min-h-10 shrink-0 cursor-pointer items-center gap-1 whitespace-nowrap rounded-full border border-border bg-surface px-3.5 py-2 text-xs font-semibold text-foreground transition-colors hover:border-primary/40 hover:bg-primary-light hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                <span>ดูรายละเอียด</span>
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Modal แสดงคำอธิบายระดับ Bloom 1–4 ทั้งหมดของทักษะ --}}
                    <dialog x-ref="skillDialog"
                        @click="if ($event.target === $el) $el.close()"
                        aria-labelledby="skill-title-{{ $jobRole->id }}-{{ $skill->id }}"
                        class="m-auto max-h-[90dvh] w-11/12 max-w-2xl overflow-y-auto rounded-bento border border-border bg-surface p-0 text-foreground shadow-soft-lg backdrop:bg-foreground/50 backdrop:backdrop-blur-xs">
                        <div class="p-6">
                            {{-- ส่วนหัว Dialog --}}
                            <div class="flex items-start justify-between gap-4 border-b border-border pb-4">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-full bg-primary-light px-3 py-1 font-sans text-xs font-bold tracking-wide tabular-nums text-primary">
                                            {{ $skill->code }}
                                        </span>
                                        @if ($isMustHave)
                                            <span class="rounded-full border border-rose-200 bg-neon-rose/50 px-2.5 py-0.5 text-xs font-semibold text-neon-rose-text">
                                                ทักษะจำเป็น (Must-have)
                                            </span>
                                        @else
                                            <span class="rounded-full border border-border bg-canvas px-2.5 py-0.5 text-xs font-medium text-muted">
                                                ทักษะเสริม (Nice-to-have)
                                            </span>
                                        @endif
                                        <span class="rounded-full px-2.5 py-0.5 font-sans text-xs font-bold tabular-nums {{ $levelStyle['badge'] }}">
                                            ขั้นต่ำ {{ $levelStyle['short'] }}
                                        </span>
                                    </div>
                                    <h4 id="skill-title-{{ $jobRole->id }}-{{ $skill->id }}" class="mt-2.5 break-words font-heading text-lg font-bold text-foreground">
                                        {{ $displayNameTh }}
                                    </h4>
                                    @if ($skill->name_en)
                                        <p class="font-sans text-xs font-medium text-muted">{{ $skill->name_en }}</p>
                                    @endif
                                </div>

                                <form method="dialog" class="shrink-0">
                                    <button type="submit" autofocus aria-label="ปิดหน้าต่าง"
                                        class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-border bg-canvas text-muted transition-colors hover:bg-surface-hover hover:text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </form>
                            </div>

                            {{-- คำอธิบายภาพรวมและค่าน้ำหนัก --}}
                            <div class="mt-4 rounded-xl border border-border bg-canvas/70 p-4">
                                <p class="text-sm leading-relaxed text-foreground">{{ $skill->description_th }}</p>
                                <div class="mt-3 flex flex-wrap items-center gap-4 border-t border-border/70 pt-3 text-xs text-muted">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span>ค่าน้ำหนักความสำคัญ:</span>
                                        <strong class="font-sans font-bold tabular-nums text-foreground">{{ $importance }}/5</strong>
                                    </span>
                                    @if ($skill->category)
                                        <span class="inline-flex items-center gap-1.5">
                                            <span>หมวดหมู่:</span>
                                            <strong class="font-medium text-foreground">{{ $skill->category }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- รายละเอียดระดับความสามารถ Bloom 1–4 --}}
                            <div class="mt-5">
                                <h5 class="font-heading text-sm font-semibold text-foreground">เกณฑ์ระดับสมรรถนะ Bloom's Taxonomy (ระดับ 1–4)</h5>
                                <dl class="mt-3 space-y-2.5">
                                    @foreach ($skill->levels->sortBy('level') as $skillLevel)
                                        @php
                                            $lvl = (int) $skillLevel->level;
                                            $isRequired = $lvl === $requiredLevel;
                                            $lvlMeta = $bloomStyles[$lvl] ?? $bloomStyles[1];
                                        @endphp
                                        <div @class([
                                            'rounded-xl border p-3.5 transition-colors',
                                            'border-primary/40 bg-primary-light/40 ring-1 ring-primary/15' => $isRequired,
                                            'border-border bg-canvas/60' => ! $isRequired,
                                        ])>
                                            <dt class="flex flex-wrap items-center justify-between gap-2">
                                                <span class="inline-flex items-center gap-2">
                                                    <span class="rounded-full px-2.5 py-0.5 font-sans text-xs font-bold tabular-nums {{ $lvlMeta['badge'] }}">
                                                        {{ $lvlMeta['short'] }}
                                                    </span>
                                                    <span class="text-xs font-semibold text-foreground">{{ $lvlMeta['name_th'] }}</span>
                                                </span>
                                                @if ($isRequired)
                                                    <span class="rounded-full bg-primary px-2.5 py-0.5 text-[11px] font-semibold text-white">
                                                        ขั้นต่ำที่ตำแหน่งงานต้องการ
                                                    </span>
                                                @endif
                                            </dt>
                                            <dd class="mt-2 text-sm leading-relaxed text-foreground">
                                                {{ $skillLevel->descriptor_th }}
                                            </dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>

                            {{-- ปุ่มปิดด้านล่าง --}}
                            <div class="mt-6 flex justify-end border-t border-border pt-4">
                                <form method="dialog">
                                    <button type="submit"
                                        class="min-h-10 cursor-pointer rounded-full border border-border bg-surface px-5 text-sm font-semibold text-foreground transition-colors hover:bg-surface-hover">
                                        ปิดหน้าต่าง
                                    </button>
                                </form>
                            </div>
                        </div>
                    </dialog>
                </li>
            @endforeach
        </ul>
    </div>
@endif
