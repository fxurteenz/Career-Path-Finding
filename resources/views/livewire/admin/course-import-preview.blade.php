<div class="space-y-6">
    @if (empty($rows))
        <div class="bg-surface rounded-2xl border border-border p-10 text-center">
            <p class="text-sm font-semibold text-foreground mb-2">ไม่พบข้อมูลสำหรับตรวจสอบ</p>
            <p class="text-xs text-muted mb-5">กรุณาอัปโหลดไฟล์ CSV ใหม่อีกครั้ง</p>
            <a href="{{ route('admin.courses.index') }}"
                class="inline-flex items-center px-5 py-2.5 rounded-full bg-primary text-white text-xs font-semibold hover:bg-primary-hover">
                กลับไปอัปโหลดไฟล์
            </a>
        </div>
    @else
        {{-- การ์ดสรุปจำนวนข้อมูล --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs">
                <p class="text-xs text-muted">รายการทั้งหมดในไฟล์</p>
                <p class="text-2xl font-bold text-foreground mt-1">{{ $summary['total'] }}</p>
            </div>
            <div class="bg-emerald-50/70 rounded-2xl border border-emerald-200 p-5 shadow-xs">
                <p class="text-xs text-emerald-700 font-medium">พร้อมนำเข้า (ผ่านการตรวจสอบ)</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $summary['valid_count'] }}</p>
            </div>
            <div class="bg-rose-50/70 rounded-2xl border border-rose-200 p-5 shadow-xs">
                <p class="text-xs text-rose-700 font-medium">รายการที่จะถูกข้าม (ไม่ผ่าน)</p>
                <p class="text-2xl font-bold text-rose-700 mt-1">{{ $summary['skipped_count'] }}</p>
            </div>
        </div>

        {{-- แถบควบคุมตัวกรองและปุ่มดำเนินการ --}}
        <div class="bg-surface rounded-2xl border border-border p-4 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <button type="button" wire:click="setFilter('all')"
                    class="px-4 py-2 rounded-full font-semibold transition-colors cursor-pointer {{ $filter === 'all' ? 'bg-primary text-white' : 'bg-canvas text-muted hover:text-foreground border border-border' }}">
                    รายการทั้งหมด ({{ $summary['total'] }})
                </button>
                <button type="button" wire:click="setFilter('valid')"
                    class="px-4 py-2 rounded-full font-semibold transition-colors cursor-pointer {{ $filter === 'valid' ? 'bg-emerald-600 text-white' : 'bg-canvas text-muted hover:text-foreground border border-border' }}">
                    รายการที่จะถูกนำเข้า ({{ $summary['valid_count'] }})
                </button>
                <button type="button" wire:click="setFilter('skipped')"
                    class="px-4 py-2 rounded-full font-semibold transition-colors cursor-pointer {{ $filter === 'skipped' ? 'bg-rose-600 text-white' : 'bg-canvas text-muted hover:text-foreground border border-border' }}">
                    รายการที่จะถูกข้าม ({{ $summary['skipped_count'] }})
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                @if ($summary['skipped_count'] > 0)
                    <button type="button" wire:click="exportSkippedPdf" wire:loading.attr="disabled"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full border border-rose-300 bg-rose-50 text-rose-700 font-semibold hover:bg-rose-100 transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>บันทึกรายการที่ถูกข้ามเป็น PDF</span>
                    </button>
                @endif

                @if ($summary['valid_count'] > 0)
                    <button type="button" wire:click="confirmImport" wire:loading.attr="disabled"
                        class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-primary text-white font-semibold hover:bg-primary-hover shadow-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>ยืนยันนำเข้า ({{ $summary['valid_count'] }} รายการ)</span>
                    </button>
                @endif
            </div>
        </div>

        {{-- ตารางแสดงรายการตรวจสอบ --}}
        <div class="bg-surface rounded-2xl border border-border shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-canvas/70 border-b border-border text-muted uppercase tracking-wider text-[11px]">
                            <th class="py-3.5 px-4 font-semibold text-center w-16">แถว</th>
                            <th class="py-3.5 px-4 font-semibold">รหัสวิชา</th>
                            <th class="py-3.5 px-4 font-semibold">ชื่อวิชา (ไทย / อังกฤษ)</th>
                            <th class="py-3.5 px-3 font-semibold text-center">หน่วยกิต</th>
                            <th class="py-3.5 px-3 font-semibold text-center">หลักสูตร</th>
                            <th class="py-3.5 px-4 font-semibold">วิชาบังคับก่อน</th>
                            <th class="py-3.5 px-4 font-semibold">หมายเหตุ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($filteredRows as $row)
                            @php
                                $isSkipped = ($row['status'] ?? '') === 'skipped';
                            @endphp
                            <tr class="{{ $isSkipped ? 'bg-rose-50/90 text-rose-950' : 'hover:bg-canvas/40' }} transition-colors">
                                <td class="py-3.5 px-4 text-center font-medium">{{ $row['row_number'] }}</td>
                                <td class="py-3.5 px-4 font-bold whitespace-nowrap">
                                    {{ $row['course_code'] !== '' ? $row['course_code'] : '-' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold">{{ $row['name_th'] !== '' ? $row['name_th'] : '-' }}</div>
                                    <div class="text-[11px] {{ $isSkipped ? 'text-rose-700' : 'text-muted' }} mt-0.5">
                                        {{ $row['name_en'] !== '' ? $row['name_en'] : '-' }}
                                    </div>
                                </td>
                                <td class="py-3.5 px-3 text-center">{{ $row['credit'] !== '' ? $row['credit'] : '-' }}</td>
                                <td class="py-3.5 px-3 text-center">{{ $row['curriculum_year'] !== '' ? $row['curriculum_year'] : '-' }}</td>
                                <td class="py-3.5 px-4">
                                    {{ $row['prerequisites_display'] !== '' ? $row['prerequisites_display'] : '-' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($isSkipped)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800 font-semibold text-[11px]">
                                            {{ $row['note'] }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-semibold text-[11px]">
                                            {{ $row['note'] }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-muted">
                                    ไม่มีรายการในหมวดหมู่ที่เลือก
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
