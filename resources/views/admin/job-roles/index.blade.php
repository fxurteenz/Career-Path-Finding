<x-layouts.admin title="ตำแหน่งงานและทักษะ Bloom (F03)">
    @php
        $bloomLevelMeta = [
            1 => ['label' => 'L1 · Remember', 'badge' => 'bg-neon-mint text-neon-mint-text'],
            2 => ['label' => 'L2 · Understand', 'badge' => 'bg-neon-cyan text-neon-cyan-text'],
            3 => ['label' => 'L3 · Apply', 'badge' => 'bg-neon-lavender text-neon-lavender-text'],
            4 => ['label' => 'L4 · Analyze', 'badge' => 'bg-neon-amber text-neon-amber-text'],
        ];

        $editingJobRole = $errors->updateJobRole->any()
            ? $jobRoles->find((int) old('editing_job_role_id'))
            : null;

        $editingRoleInitial = [
            'id' => $editingJobRole?->id,
            'title_th' => $editingJobRole ? old('title_th', $editingJobRole->title_th) : '',
            'title_en' => $editingJobRole ? old('title_en', $editingJobRole->title_en) : '',
            'description_th' => $editingJobRole ? old('description_th', $editingJobRole->description_th ?? '') : '',
            'priorities' => $editingJobRole
                ? $editingJobRole->skills->pluck('pivot.importance', 'id')->replace(
                    collect(old('skill_priorities'))->filter(fn ($row) => is_array($row))->pluck('importance', 'skill_id')->filter()
                )->replace(
                    $editingJobRole->skills
                        ->whereIn('id', collect(old('removed_priority_skills'))->filter(fn ($id) => is_scalar($id)))
                        ->mapWithKeys(fn ($skill) => [$skill->id => null])
                )->all()
                : [],
            'types' => $editingJobRole
                ? $editingJobRole->skills->pluck('pivot.type', 'id')->replace(
                    collect(old('skill_priorities'))->filter(fn ($row) => is_array($row))
                        ->pluck('type', 'skill_id')->filter(fn ($type) => in_array($type, ['must_have', 'nice_to_have'], true))
                )->all()
                : [],
            'update_url' => $editingJobRole ? route('admin.job-roles.update', $editingJobRole) : '',
        ];
    @endphp

    <div x-data="{
            selectedRole: @js($selectedRoleId),
            openMenuId: null,
            editingRole: @js($editingRoleInitial),
            deletingRole: { id: null, title_th: '', destroy_url: '' },
            openEditModal(role) {
                this.openMenuId = null;
                this.editingRole = { ...role };
                this.$nextTick(() => this.$refs.editRole.showModal());
            },
            openDeleteModal(role) {
                this.openMenuId = null;
                this.deletingRole = { ...role };
                this.$nextTick(() => this.$refs.deleteRole.showModal());
            },
        }"
        @keydown.escape.window="openMenuId = null"
        x-init="
            if (@js($errors->createJobRole->any())) $nextTick(() => $refs.createRole.showModal());
            if (@js($errors->updateJobRole->any()) && editingRole.update_url) $nextTick(() => $refs.editRole.showModal());
        "
        class="space-y-6">

        {{-- ส่วนหัวของหน้า (Page Header พร้อมปุ่มเพิ่มตำแหน่งงานด้านบน) --}}
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <div class="mb-1.5 flex items-center gap-2">
                    <span class="rounded-full bg-primary-light px-2.5 py-0.5 text-xs font-bold tabular-nums text-primary">F03</span>
                    <span class="text-xs font-medium text-muted">Role &amp; Bloom Competency Catalog</span>
                </div>
                <h2 class="font-heading text-2xl font-bold tracking-tight text-foreground md:text-3xl">
                    จัดการตำแหน่งงานและทักษะ Bloom
                </h2>
                <p class="mt-1 text-sm text-muted">
                    กำหนดตำแหน่งงานเป้าหมาย ระดับสมรรถนะขั้นต่ำตามกรอบ Bloom's Taxonomy (ระดับ 1–4) และค่าน้ำหนักความสำคัญ
                </p>
            </div>

            <div class="flex shrink-0 items-center">
                <button type="button" @click="$refs.createRole.showModal()" aria-haspopup="dialog"
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-white shadow-soft-sm transition-all duration-200 hover:bg-primary-hover hover:shadow-soft-md focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>เพิ่มตำแหน่งงาน</span>
                </button>
            </div>
        </div>

        @if ($jobRoles->isEmpty())
            {{-- กรณีไม่มีตำแหน่งงานในระบบ (Empty State) --}}
            <div class="rounded-bento border border-border bg-surface p-10 text-center shadow-soft-sm">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-light text-primary">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="mt-4 font-heading text-lg font-semibold text-foreground">ยังไม่มีตำแหน่งงานในระบบ</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-muted">
                    เริ่มต้นสร้างตำแหน่งงานเป้าหมายแรกด้วยปุ่ม "เพิ่มตำแหน่งงาน" ด้านบน เพื่อกำหนดชุดทักษะ IT และระดับ Bloom ที่ต้องการ
                </p>
            </div>
        @else
            {{-- ส่วนเลือกตำแหน่งงานแบบ Bento Card Grid พร้อมไอคอนดูรายละเอียด และเมนูแก้ไข/ลบ --}}
            <div class="space-y-3.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <h3 class="font-heading text-base font-semibold text-foreground">เลือกตำแหน่งงาน</h3>
                        <span class="whitespace-nowrap rounded-full border border-border bg-surface px-2.5 py-0.5 text-xs font-semibold tabular-nums text-muted">
                            {{ $jobRoles->count() }} ตำแหน่ง
                        </span>
                    </div>
                    <p class="text-xs text-muted">คลิกการ์ดเพื่อเลือกตำแหน่งงานแล้วกด "จัดการทักษะ" หรือกดไอคอนเพื่อดูรายละเอียดและแก้ไข/ลบ</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" role="radiogroup" aria-label="เลือกตำแหน่งงาน">
                    @foreach ($jobRoles as $jobRole)
                        @php
                            $cardTotalSkills = $jobRole->skills->count();
                            $cardMustHaveSkills = $jobRole->skills
                                ->where('pivot.type', 'must_have')
                                ->sortByDesc('pivot.importance');
                            $cardNiceToHaveSkills = $jobRole->skills
                                ->where('pivot.type', 'nice_to_have')
                                ->sortByDesc('pivot.importance');
                            $cardMaxBloom = (int) ($jobRole->skills->max('pivot.required_level') ?? 0);
                            $titleLower = strtolower((string) $jobRole->title_en);
                            $roleEditPayload = [
                                'id' => $jobRole->id,
                                'title_th' => $jobRole->title_th,
                                'title_en' => $jobRole->title_en,
                                'description_th' => $jobRole->description_th ?? '',
                                'update_url' => route('admin.job-roles.update', $jobRole),
                                'priorities' => $jobRole->skills->pluck('pivot.importance', 'id')->all(),
                                'types' => $jobRole->skills->pluck('pivot.type', 'id')->all(),
                            ];
                            $roleDeletePayload = [
                                'id' => $jobRole->id,
                                'title_th' => $jobRole->title_th,
                                'destroy_url' => route('admin.job-roles.destroy', $jobRole),
                            ];
                        @endphp

                        <div @click="selectedRole = {{ $jobRole->id }}; openMenuId = null"
                            @keydown.enter.prevent="selectedRole = {{ $jobRole->id }}"
                            @keydown.space.prevent="selectedRole = {{ $jobRole->id }}"
                            tabindex="0"
                            role="radio"
                            :aria-checked="selectedRole === {{ $jobRole->id }} ? 'true' : 'false'"
                            :class="[
                                selectedRole === {{ $jobRole->id }}
                                    ? 'border-primary bg-primary-light/25 ring-2 ring-primary/20 shadow-soft-md'
                                    : 'border-border bg-surface shadow-soft-sm hover:-translate-y-0.5 hover:border-primary/35 hover:shadow-soft-md',
                                openMenuId === {{ $jobRole->id }} ? 'z-20' : '',
                            ]"
                            class="group relative flex h-full min-w-0 cursor-pointer flex-col rounded-bento border p-5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary/30">

                            {{-- แถวบนของการ์ด: ไอคอนประจำตำแหน่งงาน + ปุ่มไอคอนดูรายละเอียดและเมนูแก้ไข/ลบ --}}
                            <div class="flex items-start justify-between gap-3">
                                <div :class="selectedRole === {{ $jobRole->id }}
                                        ? 'bg-primary text-white shadow-soft-sm'
                                        : 'bg-primary-light text-primary'"
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl transition-colors">
                                    @if (str_contains($titleLower, 'data'))
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                    @elseif (str_contains($titleLower, 'qa') || str_contains($titleLower, 'test'))
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    @elseif (str_contains($titleLower, 'devops') || str_contains($titleLower, 'cloud'))
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                        </svg>
                                    @elseif (str_contains($titleLower, 'frontend') || str_contains($titleLower, 'backend') || str_contains($titleLower, 'developer'))
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                        </svg>
                                    @else
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    @endif
                                </div>

                                {{-- กลุ่มปุ่มไอคอนมุมขวาบน: ดูรายละเอียด + เมนูจัดการ (แก้ไข / ลบ) --}}
                                <div class="flex shrink-0 items-center gap-1.5" @click.stop>
                                    <button type="button"
                                        @click="$refs.roleDialog{{ $jobRole->id }}.showModal()"
                                        aria-haspopup="dialog"
                                        title="ดูรายละเอียดงานและทักษะที่จำเป็น"
                                        aria-label="ดูรายละเอียดงานและทักษะที่จำเป็นของ {{ $jobRole->title_th }}"
                                        class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-border bg-surface text-muted transition-colors hover:border-primary/40 hover:bg-primary-light hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>

                                    {{-- ไอคอนเมนูจัดการตำแหน่งงาน (แก้ไข / ลบ) --}}
                                    <div class="relative" @click.outside="if (openMenuId === {{ $jobRole->id }}) openMenuId = null">
                                        <button type="button"
                                            @click="openMenuId = openMenuId === {{ $jobRole->id }} ? null : {{ $jobRole->id }}"
                                            :aria-expanded="openMenuId === {{ $jobRole->id }} ? 'true' : 'false'"
                                            aria-haspopup="menu"
                                            title="แก้ไขหรือลบตำแหน่งงาน"
                                            aria-label="ตัวเลือกจัดการ {{ $jobRole->title_th }}"
                                            class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-border bg-surface text-muted transition-colors hover:border-primary/40 hover:bg-primary-light hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                            </svg>
                                        </button>

                                        <div x-cloak x-show="openMenuId === {{ $jobRole->id }}"
                                            x-transition.origin.top.right
                                            role="menu"
                                            class="absolute right-0 mt-1.5 w-44 rounded-2xl border border-border bg-surface p-1.5 shadow-soft-lg">
                                            <button type="button" role="menuitem"
                                                @click="openEditModal(@js($roleEditPayload))"
                                                class="flex w-full cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2 text-left text-xs font-semibold text-foreground transition-colors hover:bg-primary-light hover:text-primary">
                                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                <span>แก้ไขตำแหน่งงาน</span>
                                            </button>

                                            <button type="button" role="menuitem"
                                                @click="openDeleteModal(@js($roleDeletePayload))"
                                                class="mt-0.5 flex w-full cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2 text-left text-xs font-semibold text-rose-700 transition-colors hover:bg-rose-50">
                                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                <span>ลบตำแหน่งงาน</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ชื่อตำแหน่งงานไทยด้านบน ชื่อภาษาอังกฤษด้านล่าง คนละบรรทัด ขนาดเท่ากันทุกการ์ด --}}
                            <div class="mt-3.5 min-w-0">
                                <p title="{{ $jobRole->title_th }}"
                                    :class="selectedRole === {{ $jobRole->id }} ? 'text-primary' : 'text-foreground group-hover:text-primary'"
                                    class="truncate font-heading text-base font-bold leading-snug transition-colors">
                                    {{ $jobRole->title_th }}
                                </p>
                                <p title="{{ $jobRole->title_en }}"
                                    class="mt-0.5 min-h-4 truncate font-sans text-xs font-medium leading-4 text-muted">
                                    {{ $jobRole->title_en }}
                                </p>
                            </div>

                            {{-- สรุปจำนวนทักษะและสถานะการเลือกด้านล่างการ์ด --}}
                            <div class="mt-auto pt-4">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-border/70 pt-3 text-xs">
                                    <div class="flex items-center gap-2 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 font-medium text-foreground tabular-nums">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                            ทักษะหลัก {{ $cardMustHaveSkills->count() }}
                                        </span>
                                        <span class="text-border-strong" aria-hidden="true">·</span>
                                        <span class="inline-flex items-center gap-1 text-muted tabular-nums">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                            ทักษะรอง {{ $cardNiceToHaveSkills->count() }}
                                        </span>
                                    </div>

                                    <a x-show="selectedRole === {{ $jobRole->id }}"
                                        @click.stop
                                        href="{{ route('admin.job-roles.skills.edit', $jobRole) }}"
                                        class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-primary px-3 py-1 text-xs font-semibold text-white shadow-soft-sm transition-all duration-150 hover:bg-primary-hover hover:shadow-soft-md focus:outline-none focus:ring-2 focus:ring-primary/20">
                                        <span>จัดการทักษะ</span>
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                    <span x-show="selectedRole !== {{ $jobRole->id }}"
                                        class="whitespace-nowrap text-[11px] font-medium text-muted transition-colors group-hover:text-primary">
                                        คลิกเพื่อเลือก
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Modal ดูรายละเอียดตำแหน่งงานและทักษะที่จำเป็นต้องมี --}}
                        <dialog x-ref="roleDialog{{ $jobRole->id }}"
                            @click="if ($event.target === $el) $el.close()"
                            aria-labelledby="role-dialog-title-{{ $jobRole->id }}"
                            class="m-auto max-h-[90dvh] w-11/12 max-w-2xl overflow-y-auto rounded-bento border border-border bg-surface p-0 text-foreground shadow-soft-lg backdrop:bg-foreground/50 backdrop:backdrop-blur-xs">
                            <div class="p-6">
                                {{-- หัวข้อ Modal --}}
                                <div class="flex items-start justify-between gap-4 border-b border-border pb-4">
                                    <div class="min-w-0">
                                        <h4 id="role-dialog-title-{{ $jobRole->id }}" class="font-heading text-xl font-bold text-foreground">
                                            {{ $jobRole->title_th }}
                                        </h4>
                                        @if ($jobRole->title_en)
                                            <p class="mt-1.5">
                                                <span class="inline-flex rounded-full bg-primary-light px-3 py-0.5 font-sans text-xs font-semibold text-primary">
                                                    {{ $jobRole->title_en }}
                                                </span>
                                            </p>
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

                                {{-- รายละเอียดตำแหน่งงาน --}}
                                <div class="mt-4 rounded-xl border border-border bg-canvas/70 p-4">
                                    <p class="text-xs font-semibold text-muted">รายละเอียดตำแหน่งงาน</p>
                                    <p class="mt-1.5 text-sm leading-relaxed text-foreground">
                                        {{ $jobRole->description_th ?: 'ยังไม่ได้ระบุคำอธิบายตำแหน่งงาน' }}
                                    </p>

                                    <div class="mt-3 flex flex-wrap items-center gap-3 border-t border-border/70 pt-3 text-xs text-muted">
                                        <span>ทักษะทั้งหมด <strong class="font-sans font-bold tabular-nums text-foreground">{{ $cardTotalSkills }}</strong></span>
                                        <span aria-hidden="true">·</span>
                                        <span>ทักษะจำเป็น <strong class="font-sans font-bold tabular-nums text-rose-700">{{ $cardMustHaveSkills->count() }}</strong></span>
                                        <span aria-hidden="true">·</span>
                                        <span>ทักษะเสริม <strong class="font-sans font-bold tabular-nums text-foreground">{{ $cardNiceToHaveSkills->count() }}</strong></span>
                                        @if ($cardMaxBloom >= 1 && isset($bloomLevelMeta[$cardMaxBloom]))
                                            <span aria-hidden="true">·</span>
                                            <span class="inline-flex items-center gap-1.5">
                                                <span>Bloom สูงสุด</span>
                                                <span class="rounded-full px-2 py-0.5 font-sans text-[11px] font-bold tabular-nums {{ $bloomLevelMeta[$cardMaxBloom]['badge'] }}">
                                                    {{ $bloomLevelMeta[$cardMaxBloom]['label'] }}
                                                </span>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                {{-- ทักษะที่จำเป็นต้องมี (Must-have) --}}
                                <div class="mt-5">
                                    <div class="flex items-center justify-between gap-2">
                                        <h5 class="flex items-center gap-2 font-heading text-sm font-semibold text-foreground">
                                            <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                                            <span>ทักษะที่จำเป็นต้องมี (Must-have)</span>
                                        </h5>
                                        <span class="rounded-full border border-rose-200 bg-neon-rose/40 px-2.5 py-0.5 font-sans text-xs font-semibold tabular-nums text-neon-rose-text">
                                            {{ $cardMustHaveSkills->count() }} ทักษะ
                                        </span>
                                    </div>

                                    @if ($cardMustHaveSkills->isEmpty())
                                        <p class="mt-2.5 rounded-xl border border-dashed border-border bg-canvas/50 p-4 text-center text-xs text-muted">
                                            ยังไม่ได้กำหนดทักษะจำเป็นสำหรับตำแหน่งงานนี้
                                        </p>
                                    @else
                                        <ul class="mt-2.5 space-y-2">
                                            @foreach ($cardMustHaveSkills as $reqSkill)
                                                @php
                                                    $reqLvl = (int) $reqSkill->pivot->required_level;
                                                    $reqMeta = $bloomLevelMeta[$reqLvl] ?? $bloomLevelMeta[1];
                                                    $reqNameTh = $reqSkill->name_en
                                                        ? trim((string) preg_replace('/\s*\([A-Za-z0-9\s&\/,\-]+\)\s*$/', '', $reqSkill->name_th))
                                                        : $reqSkill->name_th;
                                                @endphp
                                                <li class="rounded-xl border border-border bg-surface p-3.5">
                                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                                        <div class="min-w-0 flex-1">
                                                            <div class="flex items-center gap-2">
                                                                <span class="shrink-0 rounded-full bg-primary-light px-2.5 py-0.5 font-sans text-[11px] font-bold tabular-nums text-primary">
                                                                    {{ $reqSkill->code }}
                                                                </span>
                                                                <span class="truncate font-heading text-sm font-semibold text-foreground">
                                                                    {{ $reqNameTh }}
                                                                </span>
                                                            </div>
                                                            @if ($reqSkill->name_en)
                                                                <p class="mt-0.5 truncate font-sans text-xs text-muted">{{ $reqSkill->name_en }}</p>
                                                            @endif
                                                        </div>

                                                        <div class="flex shrink-0 items-center gap-2">
                                                            <span class="whitespace-nowrap rounded-full px-2.5 py-0.5 font-sans text-[11px] font-bold tabular-nums {{ $reqMeta['badge'] }}">
                                                                {{ $reqMeta['label'] }}
                                                            </span>
                                                            <span class="whitespace-nowrap font-sans text-xs font-semibold tabular-nums text-muted">
                                                                สำคัญ {{ $reqSkill->pivot->importance }}/5
                                                            </span>
                                                        </div>
                                                    </div>
                                                    @if ($reqDescriptor = $reqSkill->levels->firstWhere('level', $reqLvl)?->descriptor_th ?? $reqSkill->description_th)
                                                        <p class="mt-2 text-xs leading-relaxed text-muted">{{ $reqDescriptor }}</p>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                {{-- ทักษะเสริม (Nice-to-have) ถ้ามี --}}
                                @if ($cardNiceToHaveSkills->isNotEmpty())
                                    <div class="mt-5">
                                        <div class="flex items-center justify-between gap-2">
                                            <h5 class="flex items-center gap-2 font-heading text-sm font-semibold text-foreground">
                                                <span class="h-2 w-2 rounded-full bg-sky-500"></span>
                                                <span>ทักษะเสริม (Nice-to-have)</span>
                                            </h5>
                                            <span class="rounded-full border border-border bg-canvas px-2.5 py-0.5 font-sans text-xs font-semibold tabular-nums text-muted">
                                                {{ $cardNiceToHaveSkills->count() }} ทักษะ
                                            </span>
                                        </div>

                                        <ul class="mt-2.5 space-y-2">
                                            @foreach ($cardNiceToHaveSkills as $optSkill)
                                                @php
                                                    $optLvl = (int) $optSkill->pivot->required_level;
                                                    $optMeta = $bloomLevelMeta[$optLvl] ?? $bloomLevelMeta[1];
                                                    $optNameTh = $optSkill->name_en
                                                        ? trim((string) preg_replace('/\s*\([A-Za-z0-9\s&\/,\-]+\)\s*$/', '', $optSkill->name_th))
                                                        : $optSkill->name_th;
                                                @endphp
                                                <li class="rounded-xl border border-border bg-canvas/50 p-3.5">
                                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                                        <div class="min-w-0 flex-1">
                                                            <div class="flex items-center gap-2">
                                                                <span class="shrink-0 rounded-full border border-border bg-surface px-2.5 py-0.5 font-sans text-[11px] font-bold tabular-nums text-primary">
                                                                    {{ $optSkill->code }}
                                                                </span>
                                                                <span class="truncate font-heading text-sm font-medium text-foreground">
                                                                    {{ $optNameTh }}
                                                                </span>
                                                            </div>
                                                            @if ($optSkill->name_en)
                                                                <p class="mt-0.5 truncate font-sans text-xs text-muted">{{ $optSkill->name_en }}</p>
                                                            @endif
                                                        </div>

                                                        <div class="flex shrink-0 items-center gap-2">
                                                            <span class="whitespace-nowrap rounded-full px-2.5 py-0.5 font-sans text-[11px] font-bold tabular-nums {{ $optMeta['badge'] }}">
                                                                {{ $optMeta['label'] }}
                                                            </span>
                                                            <span class="whitespace-nowrap font-sans text-xs font-semibold tabular-nums text-muted">
                                                                สำคัญ {{ $optSkill->pivot->importance }}/5
                                                            </span>
                                                        </div>
                                                    </div>
                                                    @if ($optDescriptor = $optSkill->levels->firstWhere('level', $optLvl)?->descriptor_th ?? $optSkill->description_th)
                                                        <p class="mt-2 text-xs leading-relaxed text-muted">{{ $optDescriptor }}</p>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                {{-- ปุ่มท้าย Modal --}}
                                <div class="mt-6 flex flex-wrap items-center justify-end gap-2.5 border-t border-border pt-4">
                                    <form method="dialog">
                                        <button type="submit"
                                            class="min-h-10 cursor-pointer rounded-full border border-border bg-surface px-5 text-sm font-semibold text-foreground transition-colors hover:bg-surface-hover">
                                            ปิดหน้าต่าง
                                        </button>
                                    </form>
                                    <button type="button"
                                        x-show="selectedRole !== {{ $jobRole->id }}"
                                        @click="selectedRole = {{ $jobRole->id }}; $refs.roleDialog{{ $jobRole->id }}.close()"
                                        class="min-h-10 cursor-pointer rounded-full bg-primary px-5 text-sm font-semibold text-white shadow-soft-sm transition-all hover:bg-primary-hover hover:shadow-soft-md">
                                        เลือกตำแหน่งงานนี้
                                    </button>
                                </div>
                            </div>
                        </dialog>
                    @endforeach
                </div>
            </div>
        @endif

        @include('admin.job-roles.create-role-dialog')
        @include('admin.job-roles.edit-role-dialog')
        @include('admin.job-roles.delete-role-dialog')
    </div>
</x-layouts.admin>
