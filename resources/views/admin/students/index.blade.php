@php
    $studentsPayload = $students->getCollection()->map(function ($student) use ($revisionsCountMap) {
        $profile = $student->studentProfile;
        $profileId = $profile?->id;

        return [
            'id' => $student->id,
            'profile_id' => $profileId,
            'student_code' => $profile?->student_code ?? '',
            'first_name' => $profile?->first_name ?? $student->name,
            'last_name' => $profile?->last_name ?? '',
            'name' => $student->name,
            'email' => $student->email,
            'program_name' => $profile?->program_name ?? 'เทคโนโลยีสารสนเทศ',
            'year_level' => $profile?->year_level !== null ? (int) $profile->year_level : 1,
            'section' => $profile?->section ?? '',
            'advisor_id' => $profile?->advisor_id !== null ? (int) $profile->advisor_id : null,
            'advisor_name' => $profile?->advisor?->name,
            'status' => $student->status,
            'revision_count' => $profileId ? (int) ($revisionsCountMap[$profileId] ?? 0) : 0,
        ];
    })->values();

    $advisorsPayload = $advisors->map(fn($advisor) => [
        'id' => $advisor->id,
        'name' => $advisor->name,
        'email' => $advisor->email,
        'role' => $advisor->role,
    ])->values();
@endphp

<x-layouts.admin title="จัดการรายชื่อนักศึกษา">

    {{-- คอมโพเนนต์แจ้งเตือน Toast --}}
    <x-admin.toast-notification />

    <div x-data="studentDirectoryManager({
            rows: @js($studentsPayload),
            advisors: @js($advisorsPayload),
            summary: @js($summary),
            csrfToken: @js(csrf_token()),
            updateUrlTemplate: @js(route('admin.students.update', ['student' => '__ID__'])),
            deleteUrlTemplate: @js(route('admin.students.destroy', ['student' => '__ID__'])),
            bulkAssignUrl: @js(route('admin.students.bulk-assign-advisor')),
            historyUrlTemplate: @js(route('admin.students.history', ['student' => '__ID__'])),
            rollbackUrlTemplate: @js(route('admin.students.rollback', ['student' => '__ID__']))
        })">

        {{-- ส่วนหัวของหน้า --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                    จัดการรายชื่อนักศึกษา
                </h1>
                <p class="text-muted text-sm mt-1">
                    ค้นหา แก้ไขข้อมูลนักศึกษา กำหนดอาจารย์ที่ปรึกษา และตรวจสอบประวัติการแก้ไข
                </p>
            </div>

            <a href="{{ route('admin.students.import') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-hover text-white text-xs font-semibold shadow-sm transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>นำเข้ารายชื่อนักศึกษา CSV</span>
            </a>
        </div>

        {{-- Bento Grid: 3 Metric Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
            <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs">
                <span class="text-xs font-semibold text-muted">นักศึกษาในระบบทั้งหมด</span>
                <div class="text-3xl font-extrabold text-foreground tracking-tight mt-2 tabular-nums"
                    x-text="formatNumber(summary.total_students)"></div>
                <p class="text-xs text-muted mt-1">บัญชีนักศึกษาในสถาบัน (Student)</p>
            </div>

            <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs">
                <span class="text-xs font-semibold text-muted">ยังไม่ระบุหมู่เรียน</span>
                <div class="text-3xl font-extrabold text-amber-600 tracking-tight mt-2 tabular-nums"
                    x-text="formatNumber(summary.unassigned_section_count)"></div>
                <p class="text-xs text-muted mt-1">รอนักศึกษาหรือแอดมินอัปเดตหมู่เรียน</p>
            </div>

            <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs">
                <span class="text-xs font-semibold text-muted">ยังไม่ระบุอาจารย์ที่ปรึกษา</span>
                <div class="text-3xl font-extrabold text-primary tracking-tight mt-2 tabular-nums"
                    x-text="formatNumber(summary.unassigned_advisor_count)"></div>
                <p class="text-xs text-muted mt-1">รอจับคู่อาจารย์ที่ปรึกษา</p>
            </div>
        </div>

        {{-- แถบค้นหาและตัวกรองตามชั้นปี / หมู่เรียน / อาจารย์ที่ปรึกษา --}}
        <form action="{{ route('admin.students.index') }}" method="GET"
            class="bg-surface rounded-2xl border border-border p-5 shadow-xs mb-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-4">
                    <label for="search" class="block text-xs font-semibold text-muted mb-1.5">
                        ค้นหารหัสนักศึกษา / ชื่อ-นามสกุล / อีเมล
                    </label>
                    <input id="search" type="text" name="search" value="{{ $filters['search'] }}"
                        placeholder="เช่น 660700010001 หรือ สมชาย..."
                        class="w-full rounded-xl border border-border bg-canvas/50 px-3.5 py-2.5 text-xs text-foreground focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15">
                </div>

                <div class="md:col-span-2">
                    <label for="year_level" class="block text-xs font-semibold text-muted mb-1.5">ชั้นปี</label>
                    <select id="year_level" name="year_level"
                        class="w-full rounded-xl border border-border bg-canvas/50 px-3.5 py-2.5 text-xs text-foreground focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15">
                        <option value="">ทุกชั้นปี</option>
                        @foreach (['1', '2', '3', '4'] as $year)
                            <option value="{{ $year }}" @selected($filters['year_level'] === $year)>ชั้นปีที่ {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="section" class="block text-xs font-semibold text-muted mb-1.5">หมู่เรียน</label>
                    <select id="section" name="section"
                        class="w-full rounded-xl border border-border bg-canvas/50 px-3.5 py-2.5 text-xs text-foreground focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15">
                        <option value="">ทุกหมู่เรียน</option>
                        <option value="__none__" @selected($filters['section'] === '__none__')>ยังไม่ระบุหมู่เรียน
                        </option>
                        @foreach ($sections as $sectionOption)
                            <option value="{{ $sectionOption }}" @selected($filters['section'] === $sectionOption)>
                                หมู่เรียน {{ $sectionOption }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="advisor" class="block text-xs font-semibold text-muted mb-1.5">อาจารย์ที่ปรึกษา</label>
                    <select id="advisor" name="advisor"
                        class="w-full rounded-xl border border-border bg-canvas/50 px-3.5 py-2.5 text-xs text-foreground focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15">
                        <option value="">ทั้งหมด</option>
                        <option value="__none__" @selected($filters['advisor'] === '__none__')>ยังไม่ระบุที่ปรึกษา
                        </option>
                        @foreach ($advisors as $advisorOption)
                            <option value="{{ $advisorOption->id }}" @selected((string) $filters['advisor'] === (string) $advisorOption->id)>
                                {{ $advisorOption->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-full bg-primary hover:bg-primary-hover text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                        กรองข้อมูล
                    </button>
                    @if ($filters['search'] !== '' || $filters['year_level'] !== '' || $filters['section'] !== '' || $filters['advisor'] !== '')
                        <a href="{{ route('admin.students.index') }}"
                            class="px-3.5 py-2.5 rounded-full border border-border text-xs font-semibold text-muted hover:text-foreground hover:bg-canvas transition-colors">
                            ล้าง
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- ตารางรายชื่อนักศึกษา --}}
        <div class="bg-surface rounded-2xl border border-border p-4 md:p-5 shadow-xs">
            {{-- แถบหัวตาราง + เมนู Bulk Assign อาจารย์ที่ปรึกษา --}}
            <div
                class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-4 border-b border-border/70">
                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="text-base font-bold text-foreground">รายชื่อนักศึกษา</h2>
                    <span class="text-xs text-muted">
                        พบ {{ number_format($students->total()) }} รายการ
                    </span>
                    <span x-show="selectedIds.length > 0" x-cloak
                        class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-primary-light text-primary">
                        เลือกแล้ว <span x-text="selectedIds.length"></span> คน
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" x-show="selectedIds.length > 0" x-cloak @click="selectedIds = []"
                        class="px-3.5 py-2 rounded-full border border-border text-xs font-semibold text-muted hover:text-foreground hover:bg-canvas transition-colors cursor-pointer">
                        ล้างที่เลือก
                    </button>

                    <button type="button" @click="openBulkModal()" :disabled="selectedIds.length === 0"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold transition-colors shadow-xs cursor-pointer disabled:bg-canvas disabled:text-muted disabled:border disabled:border-border disabled:cursor-not-allowed bg-secondary hover:bg-secondary-hover text-secondary-foreground">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>กำหนดอาจารย์ที่ปรึกษา (Bulk Assign)</span>
                    </button>
                </div>
            </div>

            @if ($students->isEmpty())
                <div class="py-12 text-center border border-dashed border-border rounded-2xl bg-canvas/30">
                    <p class="text-sm font-semibold text-foreground mb-1">ไม่พบรายชื่อนักศึกษาที่ตรงกับเงื่อนไข</p>
                    <p class="text-xs text-muted mb-4">ลองปรับเปลี่ยนตัวกรอง หรือนำเข้ารายชื่อนักศึกษาใหม่ผ่านไฟล์ CSV</p>
                    <a href="{{ route('admin.students.import') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary-light text-primary hover:bg-primary hover:text-white text-xs font-semibold transition-colors">
                        + นำเข้ารายชื่อนักศึกษา
                    </a>
                </div>
            @else
                <div class="overflow-x-auto" :class="(editingId !== null || openMenuId !== null) ? 'pb-60' : ''">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-border text-muted font-semibold bg-canvas/40">
                                <th class="py-2.5 px-2 w-8 align-middle">
                                    <input type="checkbox" @change="toggleSelectAll($event)" :checked="isAllSelected()"
                                        title="เลือกทั้งหมดในหน้านี้"
                                        class="rounded border-border-strong text-primary focus:ring-primary/30 cursor-pointer">
                                </th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle">รหัสนักศึกษา</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle">ชื่อ-นามสกุล</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle">อีเมล</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle text-center">ชั้นปี</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle text-center">หมู่เรียน</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle">อาจารย์ที่ปรึกษา</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle text-center">สถานะ</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle text-right w-14">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/60">
                            <template x-for="row in rows" :key="row.id">
                                <tr :class="editingId === row.id ? 'bg-primary-light/25' : 'hover:bg-canvas/50'"
                                    class="transition-colors align-middle">

                                    {{-- Checkbox --}}
                                    <td class="py-2.5 px-2 align-middle">
                                        <input type="checkbox" :value="row.id" :checked="selectedIds.includes(row.id)"
                                            @change="toggleSelect(row.id)"
                                            class="rounded border-border-strong text-primary focus:ring-primary/30 cursor-pointer">
                                    </td>

                                    {{-- รหัสนักศึกษา --}}
                                    <td class="py-2.5 px-2 align-middle whitespace-nowrap">
                                        <template x-if="editingId !== row.id">
                                            <span class="font-mono font-semibold text-foreground"
                                                x-text="row.student_code || '-'"></span>
                                        </template>
                                        <template x-if="editingId === row.id">
                                            <div class="w-28 space-y-1">
                                                <input type="text" x-model="editForm.student_code" maxlength="12"
                                                    placeholder="12 หลัก"
                                                    class="w-full rounded-lg border border-border bg-surface px-2 py-1 text-[11px] font-mono text-foreground focus:outline-none focus:border-primary">
                                                <p x-show="editErrors.student_code" x-text="editErrors.student_code?.[0]"
                                                    class="text-[10px] text-rose-600 font-medium whitespace-normal"></p>
                                            </div>
                                        </template>
                                    </td>

                                    {{-- ชื่อ-นามสกุล --}}
                                    <td class="py-2.5 px-2 align-middle">
                                        <template x-if="editingId !== row.id">
                                            <span class="font-semibold text-foreground block max-w-40 truncate"
                                                :title="row.name" x-text="row.name"></span>
                                        </template>
                                        <template x-if="editingId === row.id">
                                            <div class="w-32 space-y-1">
                                                <div>
                                                    <input type="text" x-model="editForm.first_name" placeholder="ชื่อจริง"
                                                        class="w-full rounded-lg border border-border bg-surface px-2 py-1 text-[11px] text-foreground focus:outline-none focus:border-primary">
                                                    <p x-show="editErrors.first_name" x-text="editErrors.first_name?.[0]"
                                                        class="text-[10px] text-rose-600 font-medium mt-0.5"></p>
                                                </div>
                                                <div>
                                                    <input type="text" x-model="editForm.last_name" placeholder="นามสกุล"
                                                        class="w-full rounded-lg border border-border bg-surface px-2 py-1 text-[11px] text-foreground focus:outline-none focus:border-primary">
                                                    <p x-show="editErrors.last_name" x-text="editErrors.last_name?.[0]"
                                                        class="text-[10px] text-rose-600 font-medium mt-0.5"></p>
                                                </div>
                                            </div>
                                        </template>
                                    </td>

                                    {{-- อีเมล (ย่อด้วย truncate + title ดูเต็ม) --}}
                                    <td class="py-2.5 px-2 align-middle">
                                        <template x-if="editingId !== row.id">
                                            <span class="font-mono text-muted block max-w-32 truncate" :title="row.email"
                                                x-text="row.email"></span>
                                        </template>
                                        <template x-if="editingId === row.id">
                                            <div class="w-32 space-y-1">
                                                <input type="email" x-model="editForm.email" placeholder="อีเมล"
                                                    class="w-full rounded-lg border border-border bg-surface px-2 py-1 text-[11px] font-mono text-foreground focus:outline-none focus:border-primary">
                                                <p x-show="editErrors.email" x-text="editErrors.email?.[0]"
                                                    class="text-[10px] text-rose-600 font-medium"></p>
                                            </div>
                                        </template>
                                    </td>

                                    {{-- ชั้นปี --}}
                                    <td class="py-2.5 px-2 align-middle text-center whitespace-nowrap">
                                        <template x-if="editingId !== row.id">
                                            <span
                                                class="inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold bg-neon-cyan text-neon-cyan-text"
                                                x-text="'ปี ' + (row.year_level || '-')"></span>
                                        </template>
                                        <template x-if="editingId === row.id">
                                            <div class="w-16 mx-auto space-y-1">
                                                <select x-model="editForm.year_level"
                                                    class="w-full rounded-lg border border-border bg-surface px-1.5 py-1 text-[11px] text-foreground focus:outline-none focus:border-primary">
                                                    <option value="1">ปี 1</option>
                                                    <option value="2">ปี 2</option>
                                                    <option value="3">ปี 3</option>
                                                    <option value="4">ปี 4</option>
                                                </select>
                                                <p x-show="editErrors.year_level" x-text="editErrors.year_level?.[0]"
                                                    class="text-[10px] text-rose-600 font-medium whitespace-normal"></p>
                                            </div>
                                        </template>
                                    </td>

                                    {{-- หมู่เรียน --}}
                                    <td class="py-2.5 px-2 align-middle text-center whitespace-nowrap">
                                        <template x-if="editingId !== row.id">
                                            <div>
                                                <span x-show="row.section"
                                                    class="inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold bg-primary-light text-primary font-mono"
                                                    x-text="'หมู่ ' + row.section"></span>
                                                <span x-show="!row.section"
                                                    class="inline-block px-2 py-0.5 rounded-full text-[10px] font-medium bg-canvas text-muted border border-border">
                                                    ยังไม่ระบุ
                                                </span>
                                            </div>
                                        </template>
                                        <template x-if="editingId === row.id">
                                            <div class="w-18 mx-auto space-y-1">
                                                <input type="text" x-model="editForm.section" maxlength="50"
                                                    placeholder="หมู่เรียน"
                                                    class="w-full rounded-lg border border-border bg-surface px-2 py-1 text-[11px] font-mono text-foreground focus:outline-none focus:border-primary">
                                                <p x-show="editErrors.section" x-text="editErrors.section?.[0]"
                                                    class="text-[10px] text-rose-600 font-medium whitespace-normal"></p>
                                            </div>
                                        </template>
                                    </td>

                                    {{-- อาจารย์ที่ปรึกษา (ย่อด้วย truncate + title ดูเต็ม) --}}
                                    <td class="py-2.5 px-2 align-middle">
                                        <template x-if="editingId !== row.id">
                                            <div>
                                                <span x-show="row.advisor_name"
                                                    class="font-medium text-foreground block max-w-32 truncate"
                                                    :title="row.advisor_name" x-text="row.advisor_name"></span>
                                                <span x-show="!row.advisor_name"
                                                    class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap">
                                                    ยังไม่ระบุ
                                                </span>
                                            </div>
                                        </template>
                                        <template x-if="editingId === row.id">
                                            <div class="w-32 space-y-1">
                                                <x-admin.advisor-searchable-select model="editForm.advisor_id" compact />
                                                <p x-show="editErrors.advisor_id" x-text="editErrors.advisor_id?.[0]"
                                                    class="text-[10px] text-rose-600 font-medium"></p>
                                            </div>
                                        </template>
                                    </td>

                                    {{-- สถานะบัญชี --}}
                                    <td class="py-2.5 px-2 align-middle text-center whitespace-nowrap">
                                        <template x-if="editingId !== row.id">
                                            <div>
                                                <span x-show="row.status === 'active'"
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    ใช้งานอยู่
                                                </span>
                                                <span x-show="row.status === 'pending'"
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                    รอดำเนินการ
                                                </span>
                                                <span x-show="row.status === 'suspended'"
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                                    ระงับใช้งาน
                                                </span>
                                            </div>
                                        </template>
                                        <template x-if="editingId === row.id">
                                            <div class="w-24 mx-auto space-y-1">
                                                <select x-model="editForm.status"
                                                    class="w-full rounded-lg border border-border bg-surface px-1.5 py-1 text-[11px] text-foreground focus:outline-none focus:border-primary">
                                                    <option value="active">ใช้งานอยู่</option>
                                                    <option value="pending">รอดำเนินการ</option>
                                                    <option value="suspended">ระงับใช้งาน</option>
                                                </select>
                                                <p x-show="editErrors.status" x-text="editErrors.status?.[0]"
                                                    class="text-[10px] text-rose-600 font-medium whitespace-normal"></p>
                                            </div>
                                        </template>
                                    </td>

                                    {{-- ปุ่มจัดการ (Meatballs Menu: แก้ไข / ลบ / ย้อนกลับการแก้ไข) --}}
                                    <td class="py-2.5 px-2 align-middle text-right whitespace-nowrap">
                                        <template x-if="editingId !== row.id">
                                            <div class="relative inline-block text-left"
                                                @click.outside="if (openMenuId === row.id) openMenuId = null"
                                                @keydown.escape.window="openMenuId = null">
                                                <button type="button" @click="toggleRowMenu(row.id)"
                                                    title="เมนูจัดการแถวนี้"
                                                    class="relative inline-flex items-center justify-center w-8 h-8 rounded-full border border-border bg-surface hover:border-primary/50 hover:bg-canvas text-muted hover:text-foreground transition-colors cursor-pointer">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                        <circle cx="5" cy="12" r="2" />
                                                        <circle cx="12" cy="12" r="2" />
                                                        <circle cx="19" cy="12" r="2" />
                                                    </svg>
                                                    <span x-show="row.revision_count > 0" x-cloak title="มีประวัติการแก้ไข"
                                                        class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-primary ring-2 ring-surface"></span>
                                                </button>

                                                <div x-show="openMenuId === row.id" x-cloak
                                                    x-transition:enter="transition ease-out duration-150"
                                                    x-transition:enter-start="opacity-0 scale-95"
                                                    x-transition:enter-end="opacity-100 scale-100"
                                                    x-transition:leave="transition ease-in duration-100"
                                                    x-transition:leave-start="opacity-100 scale-100"
                                                    x-transition:leave-end="opacity-0 scale-95"
                                                    class="absolute right-0 z-40 mt-1.5 w-52 rounded-2xl border border-border bg-surface shadow-soft-lg py-1.5 text-left text-xs">
                                                    {{-- เมนู 1: แก้ไขข้อมูล (Inline Edit) --}}
                                                    <button type="button" @click="openMenuId = null; startEdit(row)"
                                                        class="w-full px-3.5 py-2 flex items-center gap-2.5 text-foreground hover:bg-canvas hover:text-primary transition-colors cursor-pointer">
                                                        <svg class="w-4 h-4 text-primary shrink-0" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                        <span class="font-medium">แก้ไขข้อมูล</span>
                                                    </button>

                                                    {{-- เมนู 2: ย้อนกลับการแก้ไข (History & Rollback) --}}
                                                    <button type="button" :disabled="row.revision_count === 0"
                                                        @click="if (row.revision_count > 0) { openMenuId = null; openHistoryModal(row); }"
                                                        :class="row.revision_count > 0 ? 'text-foreground hover:bg-canvas hover:text-primary cursor-pointer' : 'text-muted/50 cursor-not-allowed'"
                                                        class="w-full px-3.5 py-2 flex items-center justify-between gap-2 transition-colors">
                                                        <span class="flex items-center gap-2.5">
                                                            <svg class="w-4 h-4 shrink-0"
                                                                :class="row.revision_count > 0 ? 'text-amber-600' : 'text-muted/50'"
                                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                                            </svg>
                                                            <span class="font-medium">ย้อนกลับการแก้ไข</span>
                                                        </span>
                                                        <span x-show="row.revision_count > 0"
                                                            class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-primary-light text-primary"
                                                            x-text="row.revision_count"></span>
                                                    </button>

                                                    <div class="my-1 border-t border-border/70"></div>

                                                    {{-- เมนู 3: ลบนักศึกษา --}}
                                                    <button type="button"
                                                        @click="openMenuId = null; promptConfirmDelete(row)"
                                                        class="w-full px-3.5 py-2 flex items-center gap-2.5 text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                        <span class="font-medium">ลบนักศึกษา</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </template>

                                        <template x-if="editingId === row.id">
                                            <div class="flex flex-col items-end gap-1">
                                                <button type="button" @click="promptConfirmInlineSave()"
                                                    class="w-16 py-1 rounded-full bg-primary hover:bg-primary-hover text-white text-[10px] font-semibold transition-colors shadow-xs cursor-pointer">
                                                    บันทึก
                                                </button>
                                                <button type="button" @click="cancelEdit()"
                                                    class="w-16 py-1 rounded-full border border-border bg-surface hover:bg-canvas text-[10px] font-semibold text-muted hover:text-foreground transition-colors cursor-pointer">
                                                    ยกเลิก
                                                </button>
                                            </div>
                                        </template>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                @if ($students->hasPages())
                    <div class="mt-5 pt-4 border-t border-border">
                        {{ $students->links() }}
                    </div>
                @endif
            @endif
        </div>

        {{-- Modal 1: กำหนดอาจารย์ที่ปรึกษาแบบกลุ่ม (Bulk Assign Modal) --}}
        <div x-show="bulkModal.open" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div @click.outside="bulkModal.open = false"
                class="bg-surface rounded-2xl border border-border w-full max-w-lg p-6 shadow-soft-lg space-y-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span
                            class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-secondary-light text-amber-900">
                            Bulk Assign Advisor
                        </span>
                        <h3 class="text-lg font-bold text-foreground mt-1.5">
                            กำหนดอาจารย์ที่ปรึกษาแบบกลุ่ม
                        </h3>
                        <p class="text-xs text-muted mt-0.5">
                            กำลังเลือกนักศึกษาจำนวน <strong class="text-primary" x-text="selectedIds.length"></strong>
                            คน
                        </p>
                    </div>
                    <button type="button" @click="bulkModal.open = false"
                        class="p-1.5 rounded-full text-muted hover:text-foreground hover:bg-canvas transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-foreground">
                        เลือกอาจารย์ที่ปรึกษา (พิมพ์เพื่อค้นหาชื่อหรืออีเมล)
                    </label>
                    <x-admin.advisor-searchable-select model="bulkModal.advisorId" />
                    <p class="text-[11px] text-muted">
                        หากเลือก "ยังไม่ระบุที่ปรึกษา" ระบบจะถอดอาจารย์ที่ปรึกษาออกจากนักศึกษาที่เลือกทั้งหมด
                    </p>
                </div>

                <div class="p-3.5 rounded-2xl bg-canvas border border-border text-xs space-y-1">
                    <div class="flex justify-between">
                        <span class="text-muted">นักศึกษาที่ยังไม่มีที่ปรึกษา:</span>
                        <span class="font-bold text-foreground" x-text="bulkBreakdown().unassigned + ' คน'"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted">นักศึกษาที่มีอาจารย์เดิมอยู่แล้ว (จะเปลี่ยนทับ):</span>
                        <span class="font-bold text-amber-700" x-text="bulkBreakdown().overwrite + ' คน'"></span>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" @click="bulkModal.open = false"
                        class="px-5 py-2.5 rounded-full border border-border text-xs font-semibold text-muted hover:text-foreground hover:bg-canvas transition-colors cursor-pointer">
                        ยกเลิก
                    </button>
                    <button type="button" @click="promptConfirmBulkAssign()"
                        class="px-5 py-2.5 rounded-full bg-primary hover:bg-primary-hover text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                        ดำเนินการต่อ
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal 2: ประวัติการแก้ไข 5 เวอร์ชันล่าสุด & Rollback --}}
        <div x-show="historyModal.open" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div @click.outside="historyModal.open = false"
                class="bg-surface rounded-2xl border border-border w-full max-w-3xl max-h-[85vh] flex flex-col shadow-soft-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-foreground">
                            ประวัติการแก้ไขข้อมูล (<span x-text="historyModal.studentName"></span>)
                        </h3>
                        <p class="text-xs text-muted mt-0.5 font-mono">
                            รหัสนักศึกษา: <span x-text="historyModal.studentCode || '-'"></span> &bull; เก็บสูงสุด 5
                            เวอร์ชันล่าสุด
                        </p>
                    </div>
                    <button type="button" @click="historyModal.open = false"
                        class="p-1.5 rounded-full text-muted hover:text-foreground hover:bg-canvas transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-6 overflow-y-auto space-y-4">
                    <div x-show="historyModal.loading" class="py-10 text-center text-xs text-muted">
                        กำลังโหลดประวัติการแก้ไข...
                    </div>

                    <div x-show="!historyModal.loading && historyModal.versions.length === 0"
                        class="py-10 text-center text-xs text-muted">
                        ยังไม่มีประวัติการแก้ไขข้อมูลสำหรับนักศึกษารายนี้
                    </div>

                    <template x-for="rev in historyModal.versions" :key="rev.version">
                        <div class="rounded-2xl border border-border bg-canvas/40 p-4 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-primary text-white font-mono"
                                        x-text="'v' + rev.version"></span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold" :class="{
                                            'bg-neon-cyan text-neon-cyan-text': rev.event === 'inline_edit',
                                            'bg-neon-amber text-neon-amber-text': rev.event === 'bulk_assign_advisor',
                                            'bg-neon-lavender text-neon-lavender-text': rev.event === 'rollback'
                                        }" x-text="eventLabel(rev.event)"></span>
                                    <span class="text-xs font-semibold text-foreground" x-text="rev.summary"></span>
                                </div>

                                <button type="button" @click="promptConfirmRollback(rev)"
                                    class="px-3.5 py-1.5 rounded-full border border-primary/40 bg-surface hover:bg-primary hover:text-white text-primary text-[11px] font-semibold transition-colors cursor-pointer shrink-0">
                                    ย้อนกลับเป็นข้อมูลก่อนเวอร์ชันนี้
                                </button>
                            </div>

                            <p class="text-[11px] text-muted">
                                โดย <strong class="text-foreground" x-text="rev.edited_by_name"></strong>
                                (<span class="font-mono" x-text="rev.edited_by_email"></span>)
                                &bull; <span x-text="formatDateTime(rev.edited_at)"></span>
                            </p>

                            <div class="overflow-x-auto bg-surface rounded-xl border border-border">
                                <table class="w-full text-left text-[11px]">
                                    <thead>
                                        <tr class="border-b border-border text-muted bg-canvas/50">
                                            <th class="py-2 px-3 w-36">ฟิลด์</th>
                                            <th class="py-2 px-3">ค่าเดิม (Before)</th>
                                            <th class="py-2 px-3">ค่าใหม่ (After)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-border/50">
                                        <template x-for="diff in computeDiffs(rev.before, rev.after)" :key="diff.key">
                                            <tr>
                                                <td class="py-2 px-3 font-semibold text-foreground" x-text="diff.label">
                                                </td>
                                                <td class="py-2 px-3 text-rose-700 bg-rose-50/40 font-mono"
                                                    x-text="diff.beforeText"></td>
                                                <td class="py-2 px-3 text-emerald-700 bg-emerald-50/40 font-mono"
                                                    x-text="diff.afterText"></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Modal 3: Confirmation Modal กลางสำหรับทุก Action --}}
        <div x-show="confirmModal.open" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div @click.outside="!confirmModal.submitting && (confirmModal.open = false)"
                class="bg-surface rounded-2xl border border-border w-full max-w-md p-6 shadow-soft-lg space-y-4">
                <div class="flex items-start gap-3">
                    <div :class="confirmModal.isDanger ? 'bg-neon-rose text-neon-rose-text' : 'bg-primary-light text-primary'"
                        class="w-10 h-10 rounded-2xl flex items-center justify-center shrink-0">
                        <template x-if="confirmModal.isDanger">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </template>
                        <template x-if="!confirmModal.isDanger">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </template>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-foreground" x-text="confirmModal.title"></h3>
                        <p class="text-xs text-muted mt-1 leading-relaxed" x-text="confirmModal.message"></p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" :disabled="confirmModal.submitting" @click="confirmModal.open = false"
                        class="px-5 py-2.5 rounded-full border border-border text-xs font-semibold text-muted hover:text-foreground hover:bg-canvas transition-colors disabled:opacity-50 cursor-pointer">
                        ยกเลิก
                    </button>
                    <button type="button" :disabled="confirmModal.submitting" @click="executeConfirmedAction()"
                        :class="confirmModal.isDanger ? 'bg-rose-600 hover:bg-rose-700' : 'bg-primary hover:bg-primary-hover'"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-white text-xs font-semibold transition-colors shadow-xs disabled:opacity-60 cursor-pointer">
                        <svg x-show="confirmModal.submitting" x-cloak class="w-3.5 h-3.5 animate-spin" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span x-text="confirmModal.submitting ? 'กำลังบันทึก...' : confirmModal.confirmText"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function studentDirectoryManager(config) {
            return {
                rows: config.rows || [],
                advisors: config.advisors || [],
                summary: config.summary || { total_students: 0, unassigned_section_count: 0, unassigned_advisor_count: 0 },
                csrfToken: config.csrfToken,
                updateUrlTemplate: config.updateUrlTemplate,
                deleteUrlTemplate: config.deleteUrlTemplate,
                bulkAssignUrl: config.bulkAssignUrl,
                historyUrlTemplate: config.historyUrlTemplate,
                rollbackUrlTemplate: config.rollbackUrlTemplate,

                selectedIds: [],
                openMenuId: null,
                editingId: null,
                editForm: {},
                editErrors: {},

                bulkModal: {
                    open: false,
                    advisorId: null,
                },

                historyModal: {
                    open: false,
                    loading: false,
                    studentId: null,
                    studentName: '',
                    studentCode: '',
                    versions: [],
                },

                confirmModal: {
                    open: false,
                    submitting: false,
                    isDanger: false,
                    action: null,
                    title: '',
                    message: '',
                    confirmText: 'ยืนยัน',
                    payload: null,
                },

                toggleRowMenu(id) {
                    this.openMenuId = this.openMenuId === id ? null : id;
                },

                formatNumber(val) {
                    return new Intl.NumberFormat('th-TH').format(Number(val || 0));
                },

                notify(type, message, title = null) {
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { type, message, title }
                    }));
                },

                isAllSelected() {
                    return this.rows.length > 0 && this.rows.every((r) => this.selectedIds.includes(r.id));
                },

                toggleSelectAll(event) {
                    if (event.target.checked) {
                        this.selectedIds = this.rows.map((r) => r.id);
                    } else {
                        this.selectedIds = [];
                    }
                },

                toggleSelect(id) {
                    if (this.selectedIds.includes(id)) {
                        this.selectedIds = this.selectedIds.filter((item) => item !== id);
                    } else {
                        this.selectedIds.push(id);
                    }
                },

                startEdit(row) {
                    this.editingId = row.id;
                    this.editErrors = {};
                    this.editForm = {
                        id: row.id,
                        student_code: row.student_code || '',
                        first_name: row.first_name || '',
                        last_name: row.last_name || '',
                        email: row.email || '',
                        program_name: row.program_name || 'เทคโนโลยีสารสนเทศ',
                        year_level: String(row.year_level || 1),
                        section: row.section || '',
                        advisor_id: row.advisor_id || null,
                        status: row.status || 'active',
                    };
                },

                cancelEdit() {
                    this.editingId = null;
                    this.editForm = {};
                    this.editErrors = {};
                },

                promptConfirmInlineSave() {
                    const advisor = this.advisors.find((a) => Number(a.id) === Number(this.editForm.advisor_id));
                    const advisorText = advisor ? advisor.name : 'ยังไม่ระบุที่ปรึกษา';

                    this.confirmModal = {
                        open: true,
                        submitting: false,
                        isDanger: false,
                        action: 'inline_edit',
                        title: 'ยืนยันการแก้ไขข้อมูลนักศึกษา',
                        message: `ต้องการบันทึกการเปลี่ยนแปลงข้อมูลของ ${this.editForm.first_name} ${this.editForm.last_name} (อาจารย์ที่ปรึกษา: ${advisorText}) ใช่หรือไม่?`,
                        confirmText: 'ยืนยันการบันทึก',
                        payload: null,
                    };
                },

                openBulkModal() {
                    if (this.selectedIds.length === 0) return;
                    this.bulkModal.advisorId = null;
                    this.bulkModal.open = true;
                },

                bulkBreakdown() {
                    const selectedRows = this.rows.filter((r) => this.selectedIds.includes(r.id));
                    const overwrite = selectedRows.filter((r) => r.advisor_id !== null).length;
                    return {
                        total: selectedRows.length,
                        overwrite,
                        unassigned: selectedRows.length - overwrite,
                    };
                },

                promptConfirmBulkAssign() {
                    const breakdown = this.bulkBreakdown();
                    const advisor = this.advisors.find((a) => Number(a.id) === Number(this.bulkModal.advisorId));
                    const actionDesc = advisor
                        ? `กำหนดอาจารย์ที่ปรึกษา "${advisor.name}"`
                        : 'ถอดอาจารย์ที่ปรึกษา (ตั้งเป็นยังไม่ระบุ)';

                    const overwriteHint = breakdown.overwrite > 0
                        ? ` โดยแบ่งเป็นยังไม่ระบุ ${breakdown.unassigned} คน และเปลี่ยนทับอาจารย์เดิม ${breakdown.overwrite} คน`
                        : '';

                    this.confirmModal = {
                        open: true,
                        submitting: false,
                        isDanger: false,
                        action: 'bulk_assign',
                        title: 'ยืนยันการกำหนดอาจารย์ที่ปรึกษาแบบกลุ่ม',
                        message: `ต้องการ${actionDesc} ให้นักศึกษาที่เลือกทั้งหมด ${breakdown.total} คน${overwriteHint} ใช่หรือไม่?`,
                        confirmText: 'ยืนยันดำเนินการ',
                        payload: null,
                    };
                },

                async openHistoryModal(row) {
                    this.historyModal.open = true;
                    this.historyModal.loading = true;
                    this.historyModal.studentId = row.id;
                    this.historyModal.studentName = row.name;
                    this.historyModal.studentCode = row.student_code;
                    this.historyModal.versions = [];

                    try {
                        const url = this.historyUrlTemplate.replace('__ID__', String(row.id));
                        const response = await fetch(url, {
                            headers: { 'Accept': 'application/json' },
                        });
                        const data = await response.json();
                        if (!response.ok) {
                            throw new Error(data.message || 'ไม่สามารถโหลดประวัติการแก้ไขได้');
                        }
                        this.historyModal.versions = data.versions || [];
                    } catch (error) {
                        this.notify('error', error.message || 'ไม่สามารถโหลดประวัติการแก้ไขได้');
                    } finally {
                        this.historyModal.loading = false;
                    }
                },

                promptConfirmRollback(revision) {
                    this.confirmModal = {
                        open: true,
                        submitting: false,
                        isDanger: false,
                        action: 'rollback',
                        title: `ยืนยันการย้อนกลับข้อมูล (ก่อน v${revision.version})`,
                        message: `ต้องการย้อนกลับข้อมูลของ ${this.historyModal.studentName} ไปเป็นค่าเดิมก่อนการแก้ไขเวอร์ชัน #${revision.version} ใช่หรือไม่?`,
                        confirmText: 'ยืนยันการย้อนกลับ',
                        payload: {
                            studentId: this.historyModal.studentId,
                            version: revision.version,
                        },
                    };
                },

                promptConfirmDelete(row) {
                    this.confirmModal = {
                        open: true,
                        submitting: false,
                        isDanger: true,
                        action: 'delete',
                        title: 'ยืนยันการลบนักศึกษาถาวร',
                        message: `ต้องการลบบัญชีและข้อมูลของ ${row.name} (รหัส ${row.student_code || '-'}) ออกจากระบบถาวรใช่หรือไม่? การกระทำนี้ไม่สามารถกู้คืนได้ (ระบบจะเก็บ Snapshot ไว้ใน Audit Log)`,
                        confirmText: 'ยืนยันการลบ',
                        payload: {
                            studentId: row.id,
                        },
                    };
                },

                async executeConfirmedAction() {
                    if (this.confirmModal.submitting) return;
                    this.confirmModal.submitting = true;

                    try {
                        if (this.confirmModal.action === 'inline_edit') {
                            await this.submitInlineEdit();
                        } else if (this.confirmModal.action === 'bulk_assign') {
                            await this.submitBulkAssign();
                        } else if (this.confirmModal.action === 'rollback') {
                            await this.submitRollback();
                        } else if (this.confirmModal.action === 'delete') {
                            await this.submitDelete();
                        }
                    } catch (error) {
                        this.confirmModal.open = false;
                        this.notify('error', error?.message || 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์');
                    } finally {
                        this.confirmModal.submitting = false;
                    }
                },

                async submitInlineEdit() {
                    this.editErrors = {};
                    const url = this.updateUrlTemplate.replace('__ID__', String(this.editForm.id));

                    const response = await fetch(url, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                        },
                        body: JSON.stringify(this.editForm),
                    });

                    const data = await response.json();

                    if (response.status === 422) {
                        this.editErrors = data.errors || {};
                        this.confirmModal.open = false;
                        this.notify('error', data.message || 'ข้อมูลที่กรอกไม่ถูกต้อง กรุณาตรวจสอบช่องที่มีสีแดง');
                        return;
                    }

                    if (!response.ok) {
                        this.confirmModal.open = false;
                        this.notify('error', data.message || 'ไม่สามารถบันทึกข้อมูลนักศึกษาได้');
                        return;
                    }

                    this.applyUpdatedStudent(data.student, data.revision_count);
                    if (data.summary) this.summary = data.summary;
                    this.cancelEdit();
                    this.confirmModal.open = false;
                    this.notify('success', data.message);
                },

                async submitBulkAssign() {
                    const response = await fetch(this.bulkAssignUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                        },
                        body: JSON.stringify({
                            student_ids: this.selectedIds,
                            advisor_id: this.bulkModal.advisorId,
                        }),
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        this.confirmModal.open = false;
                        this.notify('error', data.message || 'ไม่สามารถกำหนดอาจารย์ที่ปรึกษาแบบกลุ่มได้');
                        return;
                    }

                    const selectedAdvisor = this.advisors.find((a) => Number(a.id) === Number(this.bulkModal.advisorId));
                    const newAdvisorId = this.bulkModal.advisorId ? Number(this.bulkModal.advisorId) : null;
                    const newAdvisorName = selectedAdvisor ? selectedAdvisor.name : null;

                    this.rows = this.rows.map((row) => {
                        if (!this.selectedIds.includes(row.id)) return row;
                        const changed = (row.advisor_id || null) !== newAdvisorId;
                        const nextCount = changed ? Math.min(5, (row.revision_count || 0) + 1) : row.revision_count;
                        return {
                            ...row,
                            advisor_id: newAdvisorId,
                            advisor_name: newAdvisorName,
                            revision_count: nextCount,
                        };
                    });

                    if (data.metrics) this.summary = data.metrics;
                    this.selectedIds = [];
                    this.bulkModal.open = false;
                    this.confirmModal.open = false;
                    this.notify('success', data.message);
                },

                async submitRollback() {
                    const { studentId, version } = this.confirmModal.payload || {};
                    const url = this.rollbackUrlTemplate.replace('__ID__', String(studentId));

                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                        },
                        body: JSON.stringify({ version }),
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        this.confirmModal.open = false;
                        this.notify('error', data.message || 'ไม่สามารถย้อนกลับข้อมูลได้');
                        return;
                    }

                    this.applyUpdatedStudent(data.student, data.revision_count);
                    if (data.summary) this.summary = data.summary;
                    this.confirmModal.open = false;
                    this.historyModal.open = false;
                    this.notify('success', data.message);
                },

                async submitDelete() {
                    const { studentId } = this.confirmModal.payload || {};
                    const url = this.deleteUrlTemplate.replace('__ID__', String(studentId));

                    const response = await fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                        },
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        this.confirmModal.open = false;
                        this.notify('error', data.message || 'ไม่สามารถลบนักศึกษาได้');
                        return;
                    }

                    this.rows = this.rows.filter((row) => Number(row.id) !== Number(studentId));
                    this.selectedIds = this.selectedIds.filter((id) => Number(id) !== Number(studentId));
                    if (data.summary) this.summary = data.summary;
                    this.confirmModal.open = false;
                    this.notify('success', data.message);
                },

                applyUpdatedStudent(updatedStudent, revisionCount) {
                    if (!updatedStudent) return;
                    this.rows = this.rows.map((row) => {
                        if (Number(row.id) !== Number(updatedStudent.id)) return row;
                        return {
                            ...row,
                            ...updatedStudent,
                            revision_count: revisionCount ?? row.revision_count,
                        };
                    });
                },

                eventLabel(event) {
                    if (event === 'inline_edit') return 'แก้ไข Inline';
                    if (event === 'bulk_assign_advisor') return 'Bulk Assign';
                    if (event === 'rollback') return 'ย้อนกลับ (Rollback)';
                    return event;
                },

                formatDateTime(isoString) {
                    if (!isoString) return '-';
                    const date = new Date(isoString);
                    return date.toLocaleString('th-TH', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                    });
                },

                computeDiffs(before, after) {
                    const fieldLabels = {
                        student_code: 'รหัสนักศึกษา',
                        first_name: 'ชื่อจริง',
                        last_name: 'นามสกุล',
                        email: 'อีเมล',
                        program_name: 'สาขาวิชา',
                        year_level: 'ชั้นปี',
                        section: 'หมู่เรียน',
                        advisor_name: 'อาจารย์ที่ปรึกษา',
                        status: 'สถานะบัญชี',
                    };

                    const diffs = [];
                    for (const [key, label] of Object.entries(fieldLabels)) {
                        const oldVal = before?.[key] ?? null;
                        const newVal = after?.[key] ?? null;
                        if (String(oldVal ?? '') !== String(newVal ?? '')) {
                            diffs.push({
                                key,
                                label,
                                beforeText: oldVal !== null && oldVal !== '' ? String(oldVal) : '(ว่าง / ไม่ระบุ)',
                                afterText: newVal !== null && newVal !== '' ? String(newVal) : '(ว่าง / ไม่ระบุ)',
                            });
                        }
                    }

                    return diffs.length > 0
                        ? diffs
                        : [{ key: 'none', label: 'ข้อมูล', beforeText: '-', afterText: '-' }];
                },
            };
        }
    </script>

</x-layouts.admin>