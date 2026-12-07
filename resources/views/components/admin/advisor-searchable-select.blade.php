{{-- คอมโพเนนต์ Dropdown อาจารย์ที่ปรึกษาแบบพิมพ์ค้นหาได้ (Searchable Advisor Select - F01) --}}
@props([
    'model',
    'advisorsVar' => 'advisors',
    'placeholder' => 'พิมพ์ชื่อหรืออีเมลอาจารย์เพื่อค้นหา...',
    'clearLabel' => 'ยังไม่ระบุที่ปรึกษา (ถอดที่ปรึกษา)',
    'compact' => false,
])

<div x-data="{
        open: false,
        search: '',
        toggle() {
            this.open = !this.open;
            if (this.open) {
                this.search = '';
                this.$nextTick(() => this.$refs.searchInput?.focus());
            }
        },
        selectOption(id) {
            {{ $model }} = id;
            this.open = false;
            this.search = '';
        },
        selectedLabel() {
            const currentId = {{ $model }};
            if (!currentId) return 'ยังไม่ระบุที่ปรึกษา';
            const found = {{ $advisorsVar }}.find((item) => Number(item.id) === Number(currentId));
            return found ? found.name : 'ยังไม่ระบุที่ปรึกษา';
        },
        filteredItems() {
            const keyword = this.search.trim().toLowerCase();
            if (keyword === '') return {{ $advisorsVar }};
            return {{ $advisorsVar }}.filter((item) => {
                return (item.name || '').toLowerCase().includes(keyword)
                    || (item.email || '').toLowerCase().includes(keyword);
            });
        }
    }"
    @keydown.escape.window="open = false"
    @click.outside="open = false"
    class="relative w-full">

    {{-- ปุ่มเปิด Dropdown --}}
    <button type="button" @click="toggle()"
        class="w-full flex items-center justify-between gap-2 rounded-xl border border-border bg-surface text-left transition-colors hover:border-primary/50 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 cursor-pointer {{ $compact ? 'px-2.5 py-1.5 text-[11px]' : 'px-3.5 py-2.5 text-xs' }}">
        <span class="truncate font-medium"
            :class="{{ $model }} ? 'text-foreground' : 'text-muted'"
            x-text="selectedLabel()"></span>
        <svg class="w-4 h-4 text-muted shrink-0 transition-transform duration-150"
            :class="open ? 'rotate-180 text-primary' : ''"
            fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    {{-- กล่อง Dropdown พร้อมช่องพิมพ์ค้นหา --}}
    <div x-show="open" x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-1"
        class="absolute left-0 right-0 z-50 mt-1.5 min-w-60 rounded-2xl border border-border bg-surface shadow-soft-lg overflow-hidden">

        {{-- ช่องพิมพ์ค้นหาอาจารย์ --}}
        <div class="p-2 border-b border-border bg-canvas/60">
            <div class="relative">
                <svg class="w-3.5 h-3.5 text-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input x-ref="searchInput" type="text" x-model="search"
                    placeholder="{{ $placeholder }}"
                    class="w-full rounded-xl border border-border bg-surface pl-8 pr-3 py-1.5 text-xs text-foreground focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15">
            </div>
        </div>

        {{-- รายการตัวเลือก --}}
        <ul class="max-h-52 overflow-y-auto py-1 text-xs divide-y divide-border/30">
            <li>
                <button type="button" @click="selectOption(null)"
                    :class="!{{ $model }} ? 'bg-amber-50 text-amber-800 font-semibold' : 'text-muted hover:bg-canvas hover:text-foreground'"
                    class="w-full px-3 py-2 text-left flex items-center justify-between transition-colors cursor-pointer">
                    <span>&mdash; {{ $clearLabel }}</span>
                    <span x-show="!{{ $model }}" class="text-[10px] font-bold text-amber-700">เลือกอยู่</span>
                </button>
            </li>

            <template x-for="advisor in filteredItems()" :key="advisor.id">
                <li>
                    <button type="button" @click="selectOption(advisor.id)"
                        :class="Number({{ $model }}) === Number(advisor.id) ? 'bg-primary-light text-primary font-semibold' : 'text-foreground hover:bg-canvas'"
                        class="w-full px-3 py-2 text-left flex items-center justify-between gap-2 transition-colors cursor-pointer">
                        <div class="min-w-0">
                            <p class="truncate" x-text="advisor.name"></p>
                            <p class="text-[10px] text-muted font-mono truncate" x-text="advisor.email"></p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold shrink-0"
                            :class="advisor.role === 'dept_head' ? 'bg-neon-lavender text-neon-lavender-text' : 'bg-neon-cyan text-neon-cyan-text'"
                            x-text="advisor.role === 'dept_head' ? 'หน.สาขา' : 'อาจารย์'"></span>
                    </button>
                </li>
            </template>

            <li x-show="filteredItems().length === 0" class="px-3 py-4 text-center text-muted text-[11px]">
                ไม่พบรายชื่ออาจารย์ที่ตรงกับคำค้นหา
            </li>
        </ul>
    </div>
</div>
