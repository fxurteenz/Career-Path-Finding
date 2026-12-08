<x-layouts.admin title="จัดการทักษะตำแหน่งงาน (F03)">
    @php
        $selectedIds = collect(old('skills', $jobRole->skills->modelKeys()))
            ->filter(fn ($id) => is_int($id) || is_string($id));
        $selectedIds = $catalog->pluck('id')->intersect($selectedIds)->values()->map(fn ($id) => (int) $id);

        $oldSkillTypes = is_array(old('skill_types')) ? old('skill_types') : [];
        $initialSkillTypes = [];
        foreach ($catalog as $skill) {
            $current = $jobRole->skills->find($skill->id);
            $resolvedType = $oldSkillTypes[$skill->id] ?? $current?->pivot->type ?? 'nice_to_have';
            $initialSkillTypes[(int) $skill->id] = in_array($resolvedType, ['must_have', 'nice_to_have'], true)
                ? $resolvedType
                : 'nice_to_have';
        }

        $catalogItems = $catalog->map(function ($skill) {
            $cleanNameTh = $skill->name_en
                ? trim((string) preg_replace('/\s*\([A-Za-z0-9\s&\/,\-]+\)\s*$/', '', $skill->name_th))
                : $skill->name_th;

            return [
                'id' => (int) $skill->id,
                'code' => $skill->code,
                'name_th' => $cleanNameTh,
                'name_en' => $skill->name_en ?? '',
                'label' => $skill->code.' · '.$cleanNameTh,
            ];
        })->values();

        $bloomStyles = [
            1 => ['short' => 'L1 · Remember', 'badge' => 'bg-neon-mint text-neon-mint-text'],
            2 => ['short' => 'L2 · Understand', 'badge' => 'bg-neon-cyan text-neon-cyan-text'],
            3 => ['short' => 'L3 · Apply', 'badge' => 'bg-neon-lavender text-neon-lavender-text'],
            4 => ['short' => 'L4 · Analyze', 'badge' => 'bg-neon-amber text-neon-amber-text'],
        ];
    @endphp

    <form method="POST" action="{{ route('admin.job-roles.skills.update', $jobRole) }}"
        x-data="{
            selected: @js($selectedIds),
            skillTypes: @js($initialSkillTypes),
            catalog: @js($catalogItems),
            searchQuery: '',
            dropdownOpen: false,
            skillToAdd: null,
            skillTypeToAdd: 'must_have',
            get filteredCatalog() {
                const q = this.searchQuery.trim().toLowerCase();
                if (!q) return this.catalog;
                return this.catalog.filter(item =>
                    item.code.toLowerCase().includes(q)
                    || item.name_th.toLowerCase().includes(q)
                    || item.name_en.toLowerCase().includes(q)
                );
            },
            selectOption(item) {
                if (this.selected.includes(item.id)) return;
                this.skillToAdd = item.id;
                this.searchQuery = item.label;
                this.dropdownOpen = false;
            },
            clearSearch() {
                this.searchQuery = '';
                this.skillToAdd = null;
                this.dropdownOpen = true;
                this.$nextTick(() => this.$refs.skillSearch.focus());
            },
            addSelectedSkill() {
                if (!this.skillToAdd || this.selected.includes(this.skillToAdd)) return;
                this.selected.push(this.skillToAdd);
                this.skillTypes[this.skillToAdd] = this.skillTypeToAdd;
                this.skillToAdd = null;
                this.searchQuery = '';
                this.dropdownOpen = false;
                this.$dispatch('admin-toast', { message: 'เพิ่มทักษะในรายการแล้ว กรุณากดบันทึก' });
            },
            removeSkill(id) {
                this.selected = this.selected.filter(itemId => itemId !== id);
                this.$dispatch('admin-toast', { message: 'นำทักษะออกจากรายการแล้ว กรุณากดบันทึก' });
                this.$nextTick(() => this.$refs.skillSearch.focus());
            },
        }"
        class="space-y-6">
        @csrf
        @method('PUT')

        {{-- ลิงก์ย้อนกลับและส่วนหัวตำแหน่งงาน --}}
        <div>
            <div class="mb-2 flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.job-roles.index') }}"
                    class="inline-flex items-center gap-1 text-xs font-semibold text-muted transition-colors hover:text-primary">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>กลับไปรายการตำแหน่งงาน</span>
                </a>
                <span class="text-border-strong" aria-hidden="true">/</span>
                <span class="rounded-full bg-primary-light px-2.5 py-0.5 text-xs font-bold tabular-nums text-primary">F03</span>
            </div>

            <h2 class="font-heading text-2xl font-bold text-foreground">{{ $jobRole->title_th }}</h2>
            @if ($jobRole->title_en)
                <p class="mt-1">
                    <span class="inline-flex rounded-full bg-primary-light px-3 py-0.5 font-sans text-xs font-semibold text-primary">
                        {{ $jobRole->title_en }}
                    </span>
                </p>
            @endif
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-muted">
                {{ $jobRole->description_th ?: 'เลือกเพิ่มหรือนำออกทักษะ IT จากคลัง Bloom สำหรับตำแหน่งงานนี้' }}
            </p>
        </div>

        @if ($errors->any())
            <div role="alert" class="rounded-bento border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 shadow-soft-sm">
                <p class="font-semibold">ไม่สามารถบันทึกข้อมูลได้ กรุณาตรวจสอบรายละเอียดต่อไปนี้:</p>
                <ul class="mt-1.5 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- กล่องเลือกเพิ่มทักษะจากคลัง Bloom แบบ Searchable Dropdown + เลือกประเภททักษะ --}}
        <div class="relative z-20 rounded-bento border border-border bg-surface p-5 shadow-soft-sm sm:p-6">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <label for="skill-search" class="block font-heading text-base font-semibold text-foreground">
                        เพิ่มทักษะจากคลัง Bloom
                    </label>
                    <p class="mt-0.5 text-xs text-muted">
                        พิมพ์ค้นหาจากรหัสทักษะ ชื่อภาษาไทย หรือภาษาอังกฤษ จากนั้นระบุประเภท (ทักษะหลัก/ทักษะเสริม) แล้วกดเพิ่มทักษะ
                    </p>

                    <div class="mt-4 space-y-3">
                        {{-- Searchable Dropdown --}}
                        <div class="relative w-full"
                            @click.outside="dropdownOpen = false"
                            @keydown.escape.prevent="dropdownOpen = false">
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted" aria-hidden="true">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </span>

                                <input id="skill-search" x-ref="skillSearch" type="text"
                                    x-model="searchQuery"
                                    @focus="dropdownOpen = true"
                                    @input="skillToAdd = null; dropdownOpen = true"
                                    autocomplete="off"
                                    role="combobox"
                                    :aria-expanded="dropdownOpen ? 'true' : 'false'"
                                    aria-controls="skill-search-listbox"
                                    placeholder="ค้นหาและเลือกทักษะ เช่น IT-PROG, การเขียนโปรแกรม..."
                                    class="min-h-11 w-full rounded-xl border border-border bg-canvas py-2.5 pl-10 pr-16 text-sm text-foreground transition-all placeholder:text-muted/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">

                                <div class="absolute inset-y-0 right-2 flex items-center gap-1">
                                    <button type="button" x-cloak x-show="searchQuery.length > 0"
                                        @click="clearSearch()"
                                        aria-label="ล้างคำค้นหา"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full text-muted transition-colors hover:bg-surface-hover hover:text-foreground">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                    <button type="button"
                                        @click="dropdownOpen = !dropdownOpen; if (dropdownOpen) $nextTick(() => $refs.skillSearch.focus())"
                                        aria-label="เปิดรายการทักษะ"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full text-muted transition-colors hover:bg-surface-hover hover:text-foreground">
                                        <svg class="h-4 w-4 transition-transform duration-150" :class="dropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- รายการผลลัพธ์ Dropdown --}}
                            <div id="skill-search-listbox" role="listbox" x-cloak x-show="dropdownOpen" x-transition.origin.top
                                class="absolute left-0 right-0 z-30 mt-1.5 max-h-72 overflow-y-auto rounded-2xl border border-border bg-surface p-1.5 shadow-soft-lg">
                                <template x-if="filteredCatalog.length === 0">
                                    <div class="px-3.5 py-6 text-center text-xs text-muted">
                                        ไม่พบทักษะที่ตรงกับคำค้นหา "<span class="font-semibold text-foreground" x-text="searchQuery"></span>"
                                    </div>
                                </template>

                                <template x-for="item in filteredCatalog" :key="item.id">
                                    <button type="button" role="option"
                                        :disabled="selected.includes(item.id)"
                                        :aria-selected="skillToAdd === item.id ? 'true' : 'false'"
                                        @click="selectOption(item)"
                                        :class="[
                                            selected.includes(item.id)
                                                ? 'cursor-not-allowed opacity-50'
                                                : skillToAdd === item.id
                                                    ? 'bg-primary-light/70 text-primary'
                                                    : 'cursor-pointer hover:bg-canvas',
                                        ]"
                                        class="flex w-full items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-left transition-colors">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2">
                                                <span class="shrink-0 rounded-full bg-primary-light px-2.5 py-0.5 font-sans text-[11px] font-bold tabular-nums text-primary"
                                                    x-text="item.code"></span>
                                                <span class="truncate font-heading text-sm font-semibold text-foreground"
                                                    x-text="item.name_th"></span>
                                            </div>
                                            <p x-show="item.name_en" class="mt-0.5 truncate font-sans text-xs text-muted" x-text="item.name_en"></p>
                                        </div>

                                        <span x-show="selected.includes(item.id)"
                                            class="shrink-0 rounded-full border border-border bg-canvas px-2.5 py-0.5 text-[11px] font-semibold text-muted">
                                            เลือกแล้ว
                                        </span>
                                        <span x-show="!selected.includes(item.id) && skillToAdd === item.id"
                                            class="shrink-0 text-primary">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        {{-- ตัวเลือกประเภททักษะ: ทักษะหลัก / ทักษะเสริม --}}
                        <div class="flex flex-wrap items-center gap-2.5">
                            <div role="group" aria-label="กำหนดประเภททักษะที่จะเพิ่ม"
                                class="inline-flex min-h-11 items-center rounded-full border border-border bg-canvas p-1">
                                <button type="button" @click="skillTypeToAdd = 'must_have'"
                                    :aria-pressed="skillTypeToAdd === 'must_have' ? 'true' : 'false'"
                                    :class="skillTypeToAdd === 'must_have'
                                        ? 'bg-neon-rose text-neon-rose-text shadow-soft-sm font-semibold'
                                        : 'text-muted hover:text-foreground font-medium'"
                                    class="inline-flex min-h-9 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-full px-3.5 text-xs transition-all">
                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span>
                                    <span>ทักษะหลัก</span>
                                </button>
                                <button type="button" @click="skillTypeToAdd = 'nice_to_have'"
                                    :aria-pressed="skillTypeToAdd === 'nice_to_have' ? 'true' : 'false'"
                                    :class="skillTypeToAdd === 'nice_to_have'
                                        ? 'bg-surface text-foreground shadow-soft-sm border border-border font-semibold'
                                        : 'text-muted hover:text-foreground font-medium'"
                                    class="inline-flex min-h-9 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-full px-3.5 text-xs transition-all">
                                    <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                    <span>ทักษะเสริม</span>
                                </button>
                            </div>

                            <button type="button" :disabled="!skillToAdd || selected.includes(skillToAdd)"
                                @click="addSelectedSkill()"
                                class="ml-auto inline-flex min-h-11 shrink-0 cursor-pointer items-center justify-center gap-1.5 whitespace-nowrap rounded-full bg-primary px-5 text-sm font-semibold text-white shadow-soft-sm transition-all hover:bg-primary-hover hover:shadow-soft-md disabled:cursor-not-allowed disabled:bg-primary-light disabled:text-primary disabled:opacity-60 disabled:shadow-none">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>เพิ่มทักษะ</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- รายการทักษะที่เลือก --}}
        <div class="rounded-bento border border-border bg-surface p-5 shadow-soft-sm sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border pb-4">
                <div>
                    <h3 class="font-heading text-lg font-semibold text-foreground">ทักษะที่เลือกสำหรับตำแหน่งงานนี้</h3>
                    <p class="mt-0.5 text-xs text-muted">กำหนดประเภททักษะตอนเพิ่ม แล้วกด "บันทึกทักษะ" เพื่อยืนยัน</p>
                </div>
                <span class="rounded-full border border-border bg-canvas px-3 py-1 font-sans text-xs font-semibold tabular-nums text-muted"
                    x-text="selected.length + ' รายการ'">
                    {{ $selectedIds->count() }} รายการ
                </span>
            </div>

            <div x-cloak x-show="selected.length === 0"
                class="mt-5 rounded-xl border border-dashed border-border-strong bg-canvas/60 p-8 text-center">
                <p class="text-sm font-semibold text-foreground">ยังไม่มีทักษะที่เลือก</p>
                <p class="mt-1 text-xs text-muted">ค้นหาและเลือกทักษะจากช่องด้านบนแล้วกดปุ่ม "เพิ่มทักษะ"</p>
            </div>

            <ul class="mt-5 grid gap-4 md:grid-cols-2">
                @foreach ($catalog as $skill)
                    @php
                        $current = $jobRole->skills->find($skill->id);
                        $requiredLevel = (int) ($current?->pivot->required_level ?? 1);
                        $importance = (int) ($current?->pivot->importance ?? 1);
                        $levelStyle = $bloomStyles[$requiredLevel] ?? $bloomStyles[1];
                        $displayNameTh = $skill->name_en
                            ? trim((string) preg_replace('/\s*\([A-Za-z0-9\s&\/,\-]+\)\s*$/', '', $skill->name_th))
                            : $skill->name_th;
                    @endphp
                    <li x-cloak x-show="selected.includes({{ $skill->id }})"
                        class="flex h-full min-w-0 flex-col rounded-bento border border-border bg-canvas/40 p-5 shadow-soft-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/30 hover:bg-surface hover:shadow-soft-md">
                        <input type="hidden" name="skills[]" value="{{ $skill->id }}"
                            :disabled="!selected.includes({{ $skill->id }})" disabled>
                        <input type="hidden" name="skill_types[{{ $skill->id }}]"
                            :value="skillTypes[{{ $skill->id }}] ?? 'nice_to_have'"
                            :disabled="!selected.includes({{ $skill->id }})" disabled>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded-full bg-primary-light px-3 py-0.5 font-sans text-xs font-bold tracking-wide tabular-nums text-primary">
                                    {{ $skill->code }}
                                </span>

                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold"
                                    :class="skillTypes[{{ $skill->id }}] === 'must_have'
                                        ? 'bg-neon-rose text-neon-rose-text'
                                        : 'border border-border bg-canvas text-foreground'"
                                    x-text="skillTypes[{{ $skill->id }}] === 'must_have' ? 'ทักษะหลัก' : 'ทักษะเสริม'"></span>
                            </div>

                            <h4 title="{{ $displayNameTh }}" class="mt-3 truncate font-heading text-sm font-semibold leading-snug text-foreground">
                                {{ $displayNameTh }}
                            </h4>
                            <p title="{{ $skill->name_en ?? '' }}" class="mt-0.5 min-h-4 truncate font-sans text-xs leading-4 text-muted">
                                {{ $skill->name_en ?? '' }}
                            </p>
                        </div>

                        <div class="mt-auto pt-4">
                            <div class="flex items-end justify-between gap-2.5 border-t border-border/80 pt-3.5">
                                <div class="min-w-0 space-y-1.5">
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 font-sans text-[11px] font-bold tabular-nums {{ $levelStyle['badge'] }}">
                                        {{ $levelStyle['short'] }}
                                    </span>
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

                                <button type="button"
                                    @click="removeSkill({{ $skill->id }})"
                                    aria-label="นำ {{ $skill->code }} ออกจากรายการ"
                                    class="inline-flex min-h-10 shrink-0 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-full border border-rose-200 bg-surface px-3.5 text-xs font-semibold text-rose-700 transition-colors hover:border-rose-300 hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-200">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                    </svg>
                                    <span>นำออก</span>
                                </button>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            {{-- แถบปุ่มบันทึกท้ายฟอร์ม --}}
            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-border pt-5">
                <a href="{{ route('admin.job-roles.index') }}"
                    class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border bg-surface px-5 text-sm font-semibold text-foreground transition-colors hover:border-border-strong hover:bg-surface-hover">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>กลับไปเลือกตำแหน่งงาน</span>
                </a>

                <button type="submit" x-cloak
                    class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full bg-primary px-6 text-sm font-semibold text-white shadow-soft-sm transition-all duration-200 hover:bg-primary-hover hover:shadow-soft-md focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>บันทึกทักษะ</span>
                </button>
            </div>
        </div>
    </form>
</x-layouts.admin>
