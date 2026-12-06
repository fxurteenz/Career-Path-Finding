<x-layouts.admin title="จัดการรายชื่อนักศึกษา (F01)">

    {{-- ส่วนหัวของหน้า --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary">F01</span>
                <span class="text-xs text-muted">Student Directory</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                จัดการรายชื่อนักศึกษา
            </h1>
            <p class="text-muted text-sm mt-1">
                ตรวจสอบรายชื่อนักศึกษาในระบบ กรองตามชั้นปีและหมู่เรียน เพื่อเตรียมพร้อมสำหรับการจับคู่อาจารย์ที่ปรึกษา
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
            <div class="text-3xl font-extrabold text-foreground tracking-tight mt-2 tabular-nums">
                {{ number_format($summary['total_students']) }}
            </div>
            <p class="text-xs text-muted mt-1">บัญชีนักศึกษาในสถาบัน (Student)</p>
        </div>

        <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs">
            <span class="text-xs font-semibold text-muted">ยังไม่ระบุหมู่เรียน</span>
            <div class="text-3xl font-extrabold text-amber-600 tracking-tight mt-2 tabular-nums">
                {{ number_format($summary['unassigned_section_count']) }}
            </div>
            <p class="text-xs text-muted mt-1">รอนักศึกษาหรือแอดมินอัปเดตหมู่เรียน</p>
        </div>

        <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs">
            <span class="text-xs font-semibold text-muted">ยังไม่ระบุอาจารย์ที่ปรึกษา</span>
            <div class="text-3xl font-extrabold text-primary tracking-tight mt-2 tabular-nums">
                {{ number_format($summary['unassigned_advisor_count']) }}
            </div>
            <p class="text-xs text-muted mt-1">รอจับคู่อาจารย์ที่ปรึกษาภายหลัง</p>
        </div>
    </div>

    {{-- แถบค้นหาและตัวกรองตามชั้นปี / หมู่เรียน --}}
    <form action="{{ route('admin.students.index') }}" method="GET"
        class="bg-surface rounded-2xl border border-border p-5 shadow-xs mb-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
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
                        <option value="{{ $year }}" @selected($filters['year_level'] === $year)>ชั้นปีที่ {{ $year }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <label for="section" class="block text-xs font-semibold text-muted mb-1.5">หมู่เรียน</label>
                <select id="section" name="section"
                    class="w-full rounded-xl border border-border bg-canvas/50 px-3.5 py-2.5 text-xs text-foreground focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15">
                    <option value="">ทุกหมู่เรียน</option>
                    <option value="__none__" @selected($filters['section'] === '__none__')>ยังไม่ระบุหมู่เรียน</option>
                    @foreach ($sections as $sectionOption)
                        <option value="{{ $sectionOption }}" @selected($filters['section'] === $sectionOption)>
                            หมู่เรียน {{ $sectionOption }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit"
                    class="flex-1 px-4 py-2.5 rounded-full bg-primary hover:bg-primary-hover text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                    กรองข้อมูล
                </button>
                @if ($filters['search'] !== '' || $filters['year_level'] !== '' || $filters['section'] !== '')
                    <a href="{{ route('admin.students.index') }}"
                        class="px-3.5 py-2.5 rounded-full border border-border text-xs font-semibold text-muted hover:text-foreground hover:bg-canvas transition-colors">
                        ล้าง
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- ตารางรายชื่อนักศึกษา --}}
    <div class="bg-surface rounded-2xl border border-border p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-foreground">รายชื่อนักศึกษา</h2>
            <span class="text-xs text-muted">
                พบ {{ number_format($students->total()) }} รายการ
            </span>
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
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-border text-muted font-semibold bg-canvas/40">
                            <th class="py-3 px-3">รหัสนักศึกษา</th>
                            <th class="py-3 px-3">ชื่อ-นามสกุล / สาขาวิชา</th>
                            <th class="py-3 px-3">อีเมล</th>
                            <th class="py-3 px-3">ชั้นปี</th>
                            <th class="py-3 px-3">หมู่เรียน</th>
                            <th class="py-3 px-3">อาจารย์ที่ปรึกษา</th>
                            <th class="py-3 px-3">สถานะ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        @foreach ($students as $student)
                            @php
                                $profile = $student->studentProfile;
                            @endphp
                            <tr class="hover:bg-canvas/50 transition-colors">
                                <td class="py-3.5 px-3 font-mono font-semibold text-foreground">
                                    {{ $profile?->student_code ?? '-' }}
                                </td>
                                <td class="py-3.5 px-3">
                                    <p class="font-semibold text-foreground">{{ $student->name }}</p>
                                    <p class="text-[11px] text-muted">{{ $profile?->program_name ?? 'เทคโนโลยีสารสนเทศ' }}</p>
                                </td>
                                <td class="py-3.5 px-3 font-mono text-muted">{{ $student->email }}</td>
                                <td class="py-3.5 px-3">
                                    @if ($profile?->year_level)
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-neon-cyan text-neon-cyan-text">
                                            ปี {{ $profile->year_level }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3">
                                    @if (! empty($profile?->section))
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-primary-light text-primary font-mono">
                                            หมู่เรียน {{ $profile->section }}
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-canvas text-muted border border-border">
                                            ยังไม่ระบุ
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3">
                                    @if ($profile?->advisor)
                                        <span class="font-medium text-foreground">{{ $profile->advisor->name }}</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            ยังไม่ระบุที่ปรึกษา
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3">
                                    @if ($student->status === 'active')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            ใช้งานอยู่
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            {{ $student->status }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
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

</x-layouts.admin>
