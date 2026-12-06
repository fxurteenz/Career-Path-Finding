<x-layouts.admin title="จัดการรายชื่ออาจารย์ (F01)">

    {{-- ส่วนหัวของหน้า --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary">F01</span>
                <span class="text-xs text-muted">Faculty Directory</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                จัดการรายชื่ออาจารย์และหัวหน้าสาขา
            </h1>
            <p class="text-muted text-sm mt-1">
                ตรวจสอบรายชื่ออาจารย์ผู้สอน อาจารย์ที่ปรึกษา และหัวหน้าสาขาวิชาที่มีบัญชีในระบบ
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
            <div class="text-3xl font-extrabold text-foreground tracking-tight mt-2 tabular-nums">
                {{ number_format($summary['total_all']) }}
            </div>
            <p class="text-xs text-muted mt-1">รวมอาจารย์และหัวหน้าสาขาวิชา</p>
        </div>

        <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs">
            <span class="text-xs font-semibold text-muted">อาจารย์ผู้สอน / ที่ปรึกษา</span>
            <div class="text-3xl font-extrabold text-primary tracking-tight mt-2 tabular-nums">
                {{ number_format($summary['total_faculty']) }}
            </div>
            <p class="text-xs text-muted mt-1">บทบาท faculty</p>
        </div>

        <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs">
            <span class="text-xs font-semibold text-muted">หัวหน้าสาขาวิชา</span>
            <div class="text-3xl font-extrabold text-secondary tracking-tight mt-2 tabular-nums">
                {{ number_format($summary['total_dept_head']) }}
            </div>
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
    <div class="bg-surface rounded-2xl border border-border p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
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
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-border text-muted font-semibold bg-canvas/40">
                            <th class="py-3 px-3">ชื่อ-นามสกุล</th>
                            <th class="py-3 px-3">อีเมล</th>
                            <th class="py-3 px-3">บทบาท</th>
                            <th class="py-3 px-3 text-center">นศ. ในที่ปรึกษา</th>
                            <th class="py-3 px-3 text-center">รายวิชาที่สอน</th>
                            <th class="py-3 px-3">สถานะ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        @foreach ($facultyList as $faculty)
                            <tr class="hover:bg-canvas/50 transition-colors">
                                <td class="py-3.5 px-3 font-semibold text-foreground">
                                    {{ $faculty->name }}
                                </td>
                                <td class="py-3.5 px-3 font-mono text-muted">{{ $faculty->email }}</td>
                                <td class="py-3.5 px-3">
                                    @if ($faculty->role === 'dept_head')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-neon-lavender text-neon-lavender-text">
                                            หัวหน้าสาขาวิชา
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-neon-cyan text-neon-cyan-text">
                                            อาจารย์ผู้สอน / ที่ปรึกษา
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3 text-center font-mono font-semibold text-foreground tabular-nums">
                                    {{ number_format($faculty->advisees_count) }} คน
                                </td>
                                <td class="py-3.5 px-3 text-center font-mono font-semibold text-foreground tabular-nums">
                                    {{ number_format($faculty->taught_courses_count) }} วิชา
                                </td>
                                <td class="py-3.5 px-3">
                                    @if ($faculty->status === 'active')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            ใช้งานอยู่
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            {{ $faculty->status }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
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

</x-layouts.admin>
