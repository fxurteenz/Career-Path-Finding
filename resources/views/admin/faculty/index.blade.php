@php
    $facultyPayload = $facultyList->getCollection()->map(function ($faculty) use ($revisionsCountMap) {
        return [
            'id' => $faculty->id,
            'name' => $faculty->name,
            'email' => $faculty->email,
            'role' => $faculty->role,
            'status' => $faculty->status,
            'advisees_count' => (int) ($faculty->advisees_count ?? 0),
            'taught_courses_count' => (int) ($faculty->taught_courses_count ?? 0),
            'revision_count' => (int) ($revisionsCountMap[$faculty->id] ?? 0),
        ];
    })->values();
@endphp

<x-layouts.admin title="จัดการรายชื่ออาจารย์">

    {{-- คอมโพเนนต์แจ้งเตือน Toast --}}
    <x-admin.toast-notification />

    <div x-data="facultyDirectoryManager({
            rows: @js($facultyPayload),
            summary: @js($summary),
            csrfToken: @js(csrf_token()),
            showUrlTemplate: @js(route('admin.faculty.show', ['faculty' => '__ID__'])),
            updateUrlTemplate: @js(route('admin.faculty.update', ['faculty' => '__ID__'])),
            deleteUrlTemplate: @js(route('admin.faculty.destroy', ['faculty' => '__ID__'])),
            historyUrlTemplate: @js(route('admin.faculty.history', ['faculty' => '__ID__'])),
            rollbackUrlTemplate: @js(route('admin.faculty.rollback', ['faculty' => '__ID__']))
        })">

        {{-- ส่วนหัวของหน้า --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                    จัดการรายชื่ออาจารย์และหัวหน้าสาขา
                </h1>
                <p class="text-muted text-sm mt-1">
                    ตรวจสอบ แก้ไขข้อมูลแบบ Inline ดูประวัติย้อนหลัง และเข้าดูรายละเอียดวิชาที่สอนกับนักศึกษาในที่ปรึกษา
                </p>
            </div>

            <a href="{{ route('admin.faculty.import') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-hover text-white text-xs font-semibold shadow-sm transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>นำเข้ารายชื่ออาจารย์ CSV</span>
            </a>
        </div>

        {{-- Bento Grid: 3 Metric Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
            <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs">
                <span class="text-xs font-semibold text-muted">คณาจารย์ทั้งหมดในระบบ</span>
                <div class="text-3xl font-extrabold text-foreground tracking-tight mt-2 tabular-nums"
                    x-text="formatNumber(summary.total_all)"></div>
                <p class="text-xs text-muted mt-1">รวมอาจารย์และหัวหน้าสาขาวิชา</p>
            </div>

            <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs">
                <span class="text-xs font-semibold text-muted">อาจารย์ผู้สอน / ที่ปรึกษา</span>
                <div class="text-3xl font-extrabold text-primary tracking-tight mt-2 tabular-nums"
                    x-text="formatNumber(summary.total_faculty)"></div>
                <p class="text-xs text-muted mt-1">บทบาท faculty</p>
            </div>

            <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs">
                <span class="text-xs font-semibold text-muted">หัวหน้าสาขาวิชา</span>
                <div class="text-3xl font-extrabold text-secondary tracking-tight mt-2 tabular-nums"
                    x-text="formatNumber(summary.total_dept_head)"></div>
                <p class="text-xs text-muted mt-1">บทบาท dept_head</p>
            </div>
        </div>

        {{-- แถบค้นหาและตัวกรองบทบาท --}}
        <form action="{{ route('admin.faculty.index') }}" method="GET"
            class="bg-surface rounded-2xl border border-border p-5 shadow-xs mb-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-6">
                    <label for="search" class="block text-xs font-semibold text-muted mb-1.5">
                        ค้นหาชื่อ-นามสกุล หรืออีเมลอาจารย์
                    </label>
                    <input id="search" type="text" name="search" value="{{ $filters['search'] }}"
                        placeholder="เช่น อ. สมพงษ์ หรือ faculty.sompong@..."
                        class="w-full rounded-xl border border-border bg-canvas/50 px-3.5 py-2.5 text-xs text-foreground focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15">
                </div>

                <div class="md:col-span-4">
                    <label for="role" class="block text-xs font-semibold text-muted mb-1.5">บทบาท</label>
                    <select id="role" name="role"
                        class="w-full rounded-xl border border-border bg-canvas/50 px-3.5 py-2.5 text-xs text-foreground focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15">
                        <option value="">ทุกบทบาท</option>
                        <option value="faculty" @selected($filters['role'] === 'faculty')>อาจารย์ผู้สอน / ที่ปรึกษา (faculty)</option>
                        <option value="dept_head" @selected($filters['role'] === 'dept_head')>หัวหน้าสาขาวิชา (dept_head)</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-full bg-primary hover:bg-primary-hover text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                        กรองข้อมูล
                    </button>
                    @if ($filters['search'] !== '' || $filters['role'] !== '')
                        <a href="{{ route('admin.faculty.index') }}"
                            class="px-3.5 py-2.5 rounded-full border border-border text-xs font-semibold text-muted hover:text-foreground hover:bg-canvas transition-colors">
                            ล้าง
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- ตารางรายชื่ออาจารย์ --}}
        <div class="bg-surface rounded-2xl border border-border p-4 md:p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-border/70">
                <h2 class="text-base font-bold text-foreground">รายชื่อคณาจารย์</h2>
                <span class="text-xs text-muted">
                    พบ {{ number_format($facultyList->total()) }} รายการ
                </span>
            </div>

            @if ($facultyList->isEmpty())
                <div class="py-12 text-center border border-dashed border-border rounded-2xl bg-canvas/30">
                    <p class="text-sm font-semibold text-foreground mb-1">ไม่พบรายชื่ออาจารย์ที่ตรงกับเงื่อนไข</p>
                    <p class="text-xs text-muted mb-4">ลองปรับเปลี่ยนตัวกรอง หรือนำเข้ารายชื่ออาจารย์ใหม่ผ่านไฟล์ CSV</p>
                    <a href="{{ route('admin.faculty.import') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary-light text-primary hover:bg-primary hover:text-white text-xs font-semibold transition-colors">
                        + นำเข้ารายชื่ออาจารย์
                    </a>
                </div>
            @else
                <div class="overflow-x-auto" :class="openMenuId !== null ? 'pb-60' : ''">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-border text-muted font-semibold bg-canvas/40">
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle">ชื่อ-นามสกุล</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle">อีเมล</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle">บทบาท</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle text-center">นศ. ในที่ปรึกษา</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle text-center">รายวิชาที่สอน</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle text-center">สถานะ</th>
                                <th class="py-2.5 px-2 whitespace-nowrap align-middle text-right w-14">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/60">
                            <template x-for="row in rows" :key="row.id">
                                <tr :class="editingId === row.id ? 'bg-primary-light/25' : 'hover:bg-canvas/50'"
                                    class="transition-colors align-middle">

                                    {{-- ชื่อ-นามสกุล (คลิกดูรายละเอียดได้) --}}
                                    <td class="py-2.5 px-2 align-middle">
                                        <template x-if="editingId !== row.id">
                                            <a :href="showUrl(row.id)" :title="row.name"
                                                class="font-semibold text-foreground hover:text-primary transition-colors block max-w-44 truncate"
                                                x-text="row.name"></a>
                                        </template>
                                        <template x-if="editingId === row.id">
                                            <div class="w-40 space-y-1">
                                                <input type="text" x-model="editForm.name" placeholder="ชื่อ-นามสกุล (รวมคำนำหน้า)"
                                                    class="w-full rounded-lg border border-border bg-surface px-2 py-1 text-[11px] text-foreground focus:outline-none focus:border-primary">
                                                <p x-show="editErrors.name" x-text="editErrors.name?.[0]"
                                                    class="text-[10px] text-rose-600 font-medium whitespace-normal"></p>
                                            </div>
                                        </template>
                                    </td>

                                    {{-- อีเมล (ย่อพร้อม Tooltip) --}}
                                    <td class="py-2.5 px-2 align-middle">
                                        <template x-if="editingId !== row.id">
                                            <span class="font-mono text-muted block max-w-44 truncate"
                                                :title="row.email" x-text="row.email"></span>
                                        </template>
                                        <template x-if="editingId === row.id">
                                            <div class="w-40 space-y-1">
                                                <input type="email" x-model="editForm.email" placeholder="อีเมล"
                                                    class="w-full rounded-lg border border-border bg-surface px-2 py-1 text-[11px] font-mono text-foreground focus:outline-none focus:border-primary">
                                                <p x-show="editErrors.email" x-text="editErrors.email?.[0]"
                                                    class="text-[10px] text-rose-600 font-medium whitespace-normal"></p>
                                            </div>
                                        </template>
                                    </td>

                                    {{-- บทบาท --}}
                                    <td class="py-2.5 px-2 align-middle whitespace-nowrap">
                                        <template x-if="editingId !== row.id">
                                            <div>
                                                <span x-show="row.role === 'dept_head'"
                                                    class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-neon-lavender text-neon-lavender-text">
                                                    หัวหน้าสาขาวิชา
                                                </span>
                                                <span x-show="row.role !== 'dept_head'"
                                                    class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-neon-cyan text-neon-cyan-text">
                                                    อาจารย์ผู้สอน / ที่ปรึกษา
                                                </span>
                                            </div>
                                        </template>
                                        <template x-if="editingId === row.id">
                                            <div class="w-32 space-y-1">
                                                <select x-model="editForm.role"
                                                    class="w-full rounded-lg border border-border bg-surface px-1.5 py-1 text-[11px] text-foreground focus:outline-none focus:border-primary">
                                                    <option value="faculty">อาจารย์ (faculty)</option>
                                                    <option value="dept_head">หัวหน้าสาขา (dept_head)</option>
                                                </select>
                                                <p x-show="editErrors.role" x-text="editErrors.role?.[0]"
                                                    class="text-[10px] text-rose-600 font-medium whitespace-normal"></p>
                                            </div>
                                        </template>
                                    </td>

                                    {{-- นศ. ในที่ปรึกษา --}}
                                    <td class="py-2.5 px-2 align-middle text-center font-mono font-semibold text-foreground tabular-nums whitespace-nowrap">
                                        <a :href="showUrl(row.id) + '#advisees-section'"
                                            class="hover:text-primary transition-colors"
                                            x-text="formatNumber(row.advisees_count) + ' คน'"></a>
                                    </td>

                                    {{-- รายวิชาที่สอน --}}
                                    <td class="py-2.5 px-2 align-middle text-center font-mono font-semibold text-foreground tabular-nums whitespace-nowrap">
                                        <a :href="showUrl(row.id) + '#courses-section'"
                                            class="hover:text-primary transition-colors"
                                            x-text="formatNumber(row.taught_courses_count) + ' วิชา'"></a>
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

                                    {{-- ปุ่มจัดการ (Meatballs Menu: ดูรายละเอียด / แก้ไข / ย้อนกลับ / ลบ) --}}
                                    <td class="py-2.5 px-2 align-middle text-right whitespace-nowrap">
                                        <template x-if="editingId !== row.id">
                                            <div class="relative inline-block text-left"
                                                @click.outside="if (openMenuId === row.id) openMenuId = null"
                                                @keydown.escape.window="openMenuId = null">
                                                <button type="button" @click="toggleRowMenu(row.id)"
                                                    title="เมนูจัดการอาจารย์"
                                                    class="relative inline-flex items-center justify-center w-8 h-8 rounded-full border border-border bg-surface hover:border-primary/50 hover:bg-canvas text-muted hover:text-foreground transition-colors cursor-pointer">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                        <circle cx="5" cy="12" r="2" />
                                                        <circle cx="12" cy="12" r="2" />
                                                        <circle cx="19" cy="12" r="2" />
                                                    </svg>
                                                    <span x-show="row.revision_count > 0" x-cloak
                                                        title="มีประวัติการแก้ไข"
                                                        class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-primary ring-2 ring-surface"></span>
                                                </button>

                                                <div x-show="openMenuId === row.id" x-cloak
                                                    x-transition:enter="transition ease-out duration-150"
                                                    x-transition:enter-start="opacity-0 scale-95"
                                                    x-transition:enter-end="opacity-100 scale-100"
                                                    x-transition:leave="transition ease-in duration-100"
                                                    x-transition:leave-start="opacity-100 scale-100"
                                                    x-transition:leave-end="opacity-0 scale-95"
                                                    class="absolute right-0 z-40 mt-1.5 w-56 rounded-2xl border border-border bg-surface shadow-soft-lg py-1.5 text-left text-xs">
                                                    {{-- เมนู 1: ดูรายละเอียดอาจารย์ --}}
                                                    <a :href="showUrl(row.id)"
                                                        class="w-full px-3.5 py-2 flex items-center gap-2.5 text-foreground hover:bg-canvas hover:text-primary transition-colors">
                                                        <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                        <span class="font-medium">รายละเอียดอาจารย์</span>
                                                    </a>

                                                    {{-- เมนู 2: แก้ไขข้อมูล (Inline Edit) --}}
                                                    <button type="button" @click="openMenuId = null; startEdit(row)"
                                                        class="w-full px-3.5 py-2 flex items-center gap-2.5 text-foreground hover:bg-canvas hover:text-primary transition-colors cursor-pointer">
                                                        <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                        <span class="font-medium">แก้ไขข้อมูล</span>
                                                    </button>

                                                    {{-- เมนู 3: ย้อนกลับการแก้ไข (History & Rollback) --}}
                                                    <button type="button"
                                                        :disabled="row.revision_count === 0"
                                                        @click="if (row.revision_count > 0) { openMenuId = null; openHistoryModal(row); }"
                                                        :class="row.revision_count > 0 ? 'text-foreground hover:bg-canvas hover:text-primary cursor-pointer' : 'text-muted/50 cursor-not-allowed'"
                                                        class="w-full px-3.5 py-2 flex items-center justify-between gap-2 transition-colors">
                                                        <span class="flex items-center gap-2.5">
                                                            <svg class="w-4 h-4 shrink-0" :class="row.revision_count > 0 ? 'text-amber-600' : 'text-muted/50'"
                                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                                            </svg>
                                                            <span class="font-medium">ย้อนกลับการแก้ไข</span>
                                                        </span>
                                                        <span x-show="row.revision_count > 0"
                                                            class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-primary-light text-primary"
                                                            x-text="row.revision_count"></span>
                                                    </button>

                                                    <div class="my-1 border-t border-border/70"></div>

                                                    {{-- เมนู 4: ลบอาจารย์ --}}
                                                    <button type="button" @click="openMenuId = null; promptConfirmDelete(row)"
                                                        class="w-full px-3.5 py-2 flex items-center gap-2.5 text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                        <span class="font-medium">ลบอาจารย์</span>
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

                @if ($facultyList->hasPages())
                    <div class="mt-5 pt-4 border-t border-border">
                        {{ $facultyList->links() }}
                    </div>
                @endif
            @endif
        </div>

        {{-- Modal 1: ประวัติการแก้ไข 5 เวอร์ชันล่าสุด & Rollback --}}
        <div x-show="historyModal.open" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div @click.outside="historyModal.open = false"
                class="bg-surface rounded-2xl border border-border w-full max-w-2xl max-h-[85vh] flex flex-col shadow-soft-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-foreground">
                            ประวัติการแก้ไขข้อมูล (<span x-text="historyModal.facultyName"></span>)
                        </h3>
                        <p class="text-xs text-muted mt-0.5 font-mono">
                            <span x-text="historyModal.facultyEmail"></span> &bull; เก็บสูงสุด 5 เวอร์ชันล่าสุด
                        </p>
                    </div>
                    <button type="button" @click="historyModal.open = false"
                        class="p-1.5 rounded-full text-muted hover:text-foreground hover:bg-canvas transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-6 overflow-y-auto space-y-4">
                    <div x-show="historyModal.loading" class="py-10 text-center text-xs text-muted">
                        กำลังโหลดประวัติการแก้ไข...
                    </div>

                    <div x-show="!historyModal.loading && historyModal.versions.length === 0"
                        class="py-10 text-center text-xs text-muted">
                        ยังไม่มีประวัติการแก้ไขข้อมูลสำหรับอาจารย์ท่านนี้
                    </div>

                    <template x-for="rev in historyModal.versions" :key="rev.version">
                        <div class="rounded-2xl border border-border bg-canvas/40 p-4 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-primary text-white font-mono"
                                        x-text="'v' + rev.version"></span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold"
                                        :class="{
                                            'bg-neon-cyan text-neon-cyan-text': rev.event === 'inline_edit',
                                            'bg-neon-lavender text-neon-lavender-text': rev.event === 'rollback'
                                        }"
                                        x-text="eventLabel(rev.event)"></span>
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
                                                <td class="py-2 px-3 font-semibold text-foreground" x-text="diff.label"></td>
                                                <td class="py-2 px-3 text-rose-700 bg-rose-50/40 font-mono" x-text="diff.beforeText"></td>
                                                <td class="py-2 px-3 text-emerald-700 bg-emerald-50/40 font-mono" x-text="diff.afterText"></td>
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

        {{-- Modal 2: Confirmation Modal กลางสำหรับทุก Action --}}
        <div x-show="confirmModal.open" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div @click.outside="!confirmModal.submitting && (confirmModal.open = false)"
                class="bg-surface rounded-2xl border border-border w-full max-w-md p-6 shadow-soft-lg space-y-4">
                <div class="flex items-start gap-3">
                    <div :class="confirmModal.isDanger ? 'bg-neon-rose text-neon-rose-text' : 'bg-primary-light text-primary'"
                        class="w-10 h-10 rounded-2xl flex items-center justify-center shrink-0">
                        <template x-if="confirmModal.isDanger">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </template>
                        <template x-if="!confirmModal.isDanger">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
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
                        <svg x-show="confirmModal.submitting" x-cloak class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span x-text="confirmModal.submitting ? 'กำลังบันทึก...' : confirmModal.confirmText"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function facultyDirectoryManager(config) {
            return {
                rows: config.rows || [],
                summary: config.summary || { total_all: 0, total_faculty: 0, total_dept_head: 0 },
                csrfToken: config.csrfToken,
                showUrlTemplate: config.showUrlTemplate,
                updateUrlTemplate: config.updateUrlTemplate,
                deleteUrlTemplate: config.deleteUrlTemplate,
                historyUrlTemplate: config.historyUrlTemplate,
                rollbackUrlTemplate: config.rollbackUrlTemplate,

                openMenuId: null,
                editingId: null,
                editForm: {},
                editErrors: {},

                historyModal: {
                    open: false,
                    loading: false,
                    facultyId: null,
                    facultyName: '',
                    facultyEmail: '',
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

                showUrl(id) {
                    return this.showUrlTemplate.replace('__ID__', String(id));
                },

                formatNumber(val) {
                    return new Intl.NumberFormat('th-TH').format(Number(val || 0));
                },

                notify(type, message, title = null) {
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { type, message, title }
                    }));
                },

                toggleRowMenu(id) {
                    this.openMenuId = this.openMenuId === id ? null : id;
                },

                startEdit(row) {
                    this.editingId = row.id;
                    this.editErrors = {};
                    this.editForm = {
                        id: row.id,
                        name: row.name || '',
                        email: row.email || '',
                        role: row.role || 'faculty',
                        status: row.status || 'active',
                    };
                },

                cancelEdit() {
                    this.editingId = null;
                    this.editForm = {};
                    this.editErrors = {};
                },

                promptConfirmInlineSave() {
                    const roleText = this.editForm.role === 'dept_head' ? 'หัวหน้าสาขาวิชา' : 'อาจารย์ผู้สอน / ที่ปรึกษา';
                    this.confirmModal = {
                        open: true,
                        submitting: false,
                        isDanger: false,
                        action: 'inline_edit',
                        title: 'ยืนยันการแก้ไขข้อมูลอาจารย์',
                        message: `ต้องการบันทึกข้อมูลของ ${this.editForm.name} (บทบาท: ${roleText}) ใช่หรือไม่?`,
                        confirmText: 'ยืนยันการบันทึก',
                        payload: null,
                    };
                },

                async openHistoryModal(row) {
                    this.historyModal.open = true;
                    this.historyModal.loading = true;
                    this.historyModal.facultyId = row.id;
                    this.historyModal.facultyName = row.name;
                    this.historyModal.facultyEmail = row.email;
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
                        message: `ต้องการย้อนกลับข้อมูลของ ${this.historyModal.facultyName} ไปเป็นค่าเดิมก่อนการแก้ไขเวอร์ชัน #${revision.version} ใช่หรือไม่?`,
                        confirmText: 'ยืนยันการย้อนกลับ',
                        payload: {
                            facultyId: this.historyModal.facultyId,
                            version: revision.version,
                        },
                    };
                },

                promptConfirmDelete(row) {
                    const impactParts = [];
                    if (row.advisees_count > 0) {
                        impactParts.push(`มีนักศึกษาในที่ปรึกษา ${row.advisees_count} คนที่จะถูกเปลี่ยนสถานะเป็น "ยังไม่ระบุที่ปรึกษา"`);
                    }
                    if (row.taught_courses_count > 0) {
                        impactParts.push(`มีรายวิชาที่สอน ${row.taught_courses_count} วิชาที่จะถูกถอดผู้สอนออก`);
                    }
                    const warningText = impactParts.length > 0
                        ? ` คำเตือน: อาจารย์ท่านนี้${impactParts.join(' และ')}`
                        : '';

                    this.confirmModal = {
                        open: true,
                        submitting: false,
                        isDanger: true,
                        action: 'delete',
                        title: 'ยืนยันการลบอาจารย์ถาวร',
                        message: `ต้องการลบบัญชีของ ${row.name} (${row.email}) ออกจากระบบถาวรใช่หรือไม่?${warningText} (ระบบจะบันทึก Snapshot ไว้ใน Audit Log)`,
                        confirmText: 'ยืนยันการลบ',
                        payload: {
                            facultyId: row.id,
                        },
                    };
                },

                async executeConfirmedAction() {
                    if (this.confirmModal.submitting) return;
                    this.confirmModal.submitting = true;

                    try {
                        if (this.confirmModal.action === 'inline_edit') {
                            await this.submitInlineEdit();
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
                        this.notify('error', data.message || 'ไม่สามารถบันทึกข้อมูลอาจารย์ได้');
                        return;
                    }

                    this.applyUpdatedFaculty(data.faculty, data.revision_count);
                    if (data.summary) this.summary = data.summary;
                    this.cancelEdit();
                    this.confirmModal.open = false;
                    this.notify('success', data.message);
                },

                async submitRollback() {
                    const { facultyId, version } = this.confirmModal.payload || {};
                    const url = this.rollbackUrlTemplate.replace('__ID__', String(facultyId));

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

                    this.applyUpdatedFaculty(data.faculty, data.revision_count);
                    if (data.summary) this.summary = data.summary;
                    this.confirmModal.open = false;
                    this.historyModal.open = false;
                    this.notify('success', data.message);
                },

                async submitDelete() {
                    const { facultyId } = this.confirmModal.payload || {};
                    const url = this.deleteUrlTemplate.replace('__ID__', String(facultyId));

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
                        this.notify('error', data.message || 'ไม่สามารถลบอาจารย์ได้');
                        return;
                    }

                    this.rows = this.rows.filter((row) => Number(row.id) !== Number(facultyId));
                    if (data.summary) this.summary = data.summary;
                    this.confirmModal.open = false;
                    this.notify('success', data.message);
                },

                applyUpdatedFaculty(updatedFaculty, revisionCount) {
                    if (!updatedFaculty) return;
                    this.rows = this.rows.map((row) => {
                        if (Number(row.id) !== Number(updatedFaculty.id)) return row;
                        return {
                            ...row,
                            ...updatedFaculty,
                            revision_count: revisionCount ?? row.revision_count,
                        };
                    });
                },

                eventLabel(event) {
                    if (event === 'inline_edit') return 'แก้ไข Inline';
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
                        name: 'ชื่อ-นามสกุล',
                        email: 'อีเมล',
                        role: 'บทบาท',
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
                                beforeText: oldVal !== null && oldVal !== '' ? String(oldVal) : '(ว่าง)',
                                afterText: newVal !== null && newVal !== '' ? String(newVal) : '(ว่าง)',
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
