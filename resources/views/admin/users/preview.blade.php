<x-layouts.admin title="ตรวจสอบข้อมูลก่อนนำเข้า (Pre-validation)">

    {{-- ส่วนหัวของหน้า --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary">Pre-validation</span>
                <span class="text-xs text-muted">ขั้นตอนที่ 2 จาก 2</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                ตรวจสอบความถูกต้องของข้อมูลในไฟล์
            </h1>
            <p class="text-muted text-sm mt-1">
                ไฟล์: <span class="font-semibold text-foreground font-mono text-xs">{{ $fileName }}</span>
                (ประเภท: <span class="font-semibold text-primary">{{ $type === 'student' ? 'บัญชีนักศึกษา' : 'บัญชีอาจารย์' }}</span>)
            </p>
        </div>

        <a href="{{ route('admin.users.import') }}"
            class="text-xs font-semibold text-muted hover:text-foreground inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border bg-surface hover:bg-canvas transition-colors">
            &larr; ยกเลิก / อัปโหลดใหม่
        </a>
    </div>

    {{-- Bento Grid: 3 Metric Cards สรุปผลการตรวจสอบ --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
        {{-- Card 1: ทั้งหมด --}}
        <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs">
            <span class="text-xs font-semibold text-muted">แถวทั้งหมดในไฟล์</span>
            <div class="text-3xl font-extrabold text-foreground tracking-tight mt-2">
                {{ number_format($previewData['total']) }}
            </div>
            <p class="text-xs text-muted mt-1">ข้อมูลที่พบในไฟล์ CSV</p>
        </div>

        {{-- Card 2: แถวที่ผ่านเกณฑ์ --}}
        <div class="bg-surface rounded-2xl border border-emerald-200 bg-emerald-50/20 p-5 shadow-xs">
            <span class="text-xs font-semibold text-emerald-700">พร้อมนำเข้า (ผ่านเกณฑ์)</span>
            <div class="text-3xl font-extrabold text-emerald-600 tracking-tight mt-2">
                {{ number_format($previewData['valid_count']) }}
            </div>
            <p class="text-xs text-emerald-600/80 mt-1">จะถูกสร้างบัญชีใหม่เข้าสู่ระบบ</p>
        </div>

        {{-- Card 3: แถวที่ซ้ำหรือผิดพลาด --}}
        <div class="bg-surface rounded-2xl border border-amber-200 bg-amber-50/20 p-5 shadow-xs">
            <span class="text-xs font-semibold text-amber-700">ข้อมูลซ้ำ / ข้อผิดพลาด</span>
            <div class="text-3xl font-extrabold text-amber-600 tracking-tight mt-2">
                {{ number_format($previewData['invalid_count']) }}
            </div>
            <p class="text-xs text-amber-600/80 mt-1">จะถูกข้าม (ไม่ถูกบันทึก)</p>
        </div>
    </div>

    {{-- แถบแจ้งเตือนนโยบายการข้ามข้อมูลซ้ำ --}}
    <div class="mb-6 p-4 rounded-2xl bg-primary-light/40 border border-primary/20 text-xs text-muted flex items-start gap-3">
        <svg class="w-5 h-5 text-primary shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="space-y-0.5">
            <p class="font-bold text-foreground">นโยบายความปลอดภัยและการข้ามข้อมูลซ้ำ (Duplicate Policy):</p>
            <p class="leading-relaxed">
                ระบบจะทำการบันทึกเฉพาะแถวที่มีสถานะ <span class="font-semibold text-emerald-700">"พร้อมนำเข้า" (สีเขียว)</span> เท่านั้น แถวที่ตรวจพบว่าชื่อ-นามสกุล, อีเมล หรือรหัสนักศึกษาซ้ำกันในไฟล์หรือซ้ำกับในระบบจะถูกข้ามเพื่อป้องกันข้อมูลซ้ำซ้อน
            </p>
        </div>
    </div>

    {{-- ตาราง Preview รายละเอียดแต่ละแถว --}}
    <div class="bg-surface rounded-2xl border border-border p-6 shadow-xs mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-foreground">รายการตรวจสอบข้อมูลแบบแถวต่อแถว</h2>
            <span class="text-xs text-muted">แสดงทั้งหมด {{ count($previewData['items']) }} แถว</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-border text-muted font-semibold bg-canvas/40">
                        <th class="py-3 px-3">แถวที่</th>
                        @if ($type === 'student')
                            <th class="py-3 px-3">รหัสนักศึกษา</th>
                        @endif
                        <th class="py-3 px-3">ชื่อ-นามสกุล</th>
                        <th class="py-3 px-3">อีเมล</th>
                        @if ($type === 'student')
                            <th class="py-3 px-3">สาขาวิชา</th>
                            <th class="py-3 px-3">ชั้นปี</th>
                            <th class="py-3 px-3">อาจารย์ที่ปรึกษา</th>
                        @else
                            <th class="py-3 px-3">บทบาท</th>
                        @endif
                        <th class="py-3 px-3">สถานะการตรวจสอบ / ข้อผิดพลาด</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border/60">
                    @foreach ($previewData['items'] as $item)
                        <tr class="{{ $item['is_valid'] ? 'hover:bg-canvas/50' : 'bg-amber-50/10 hover:bg-amber-50/20' }} transition-colors">
                            <td class="py-3 px-3 font-mono text-muted text-center w-12">{{ $item['row_number'] }}</td>
                            
                            @if ($type === 'student')
                                <td class="py-3 px-3 font-mono font-medium text-foreground">{{ $item['student_code'] }}</td>
                            @endif

                            <td class="py-3 px-3 font-medium text-foreground">
                                {{ $item['first_name'] }} {{ $item['last_name'] }}
                            </td>

                            <td class="py-3 px-3 font-mono text-muted">{{ $item['email'] }}</td>

                            @if ($type === 'student')
                                <td class="py-3 px-3 text-muted">{{ $item['program_name'] }}</td>
                                <td class="py-3 px-3 text-muted">ปี {{ $item['year_level'] }}</td>
                                <td class="py-3 px-3 font-mono text-muted">{{ $item['advisor_email'] !== '' ? $item['advisor_email'] : '-' }}</td>
                            @else
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $item['role'] === 'dept_head' ? 'bg-neon-lavender text-neon-lavender-text' : 'bg-neon-cyan text-neon-cyan-text' }}">
                                        {{ $item['role'] === 'dept_head' ? 'หัวหน้าสาขาวิชา' : 'อาจารย์' }}
                                    </span>
                                </td>
                            @endif

                            <td class="py-3 px-3">
                                @if ($item['is_valid'])
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        พร้อมนำเข้า
                                    </span>
                                @elseif ($item['status'] === 'duplicate')
                                    <div class="space-y-1">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            ข้อมูลซ้ำ (ข้ามแถวนี้)
                                        </span>
                                        <p class="text-[11px] text-amber-600 font-medium">{{ implode(', ', $item['errors']) }}</p>
                                    </div>
                                @else
                                    <div class="space-y-1">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            ข้อมูลไม่ถูกต้อง
                                        </span>
                                        <p class="text-[11px] text-rose-600 font-medium">{{ implode(', ', $item['errors']) }}</p>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- แถบฟอร์มยืนยันการนำเข้า --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 bg-surface rounded-2xl border border-border shadow-xs">
        <div>
            <p class="text-sm font-bold text-foreground">
                พร้อมบันทึกข้อมูลจำนวน <span class="text-primary text-base">{{ number_format($previewData['valid_count']) }}</span> บัญชี
            </p>
            <p class="text-xs text-muted mt-0.5">
                เมื่อกดยืนยัน ระบบจะสร้างบัญชีผู้ใช้จริงและส่งกลับไปยังหน้าแดชบอร์ด
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.import') }}"
                class="px-5 py-2.5 rounded-full border border-border text-xs font-semibold text-muted hover:text-foreground hover:bg-canvas transition-colors">
                ยกเลิก
            </a>

            <form action="{{ route('admin.users.import.confirm') }}" method="POST"
                x-data="{ isSubmitting: false }" @submit="isSubmitting = true">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                {{-- ส่งเฉพาะแถวที่ is_valid = true เป็น JSON --}}
                <input type="hidden" name="rows_json" value="{{ json_encode(array_values(array_filter($previewData['items'], fn($i) => $i['is_valid']))) }}">

                <button type="submit"
                    :disabled="isSubmitting || {{ $previewData['valid_count'] === 0 ? 'true' : 'false' }}"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary hover:bg-primary-hover disabled:bg-muted/40 disabled:cursor-not-allowed text-white text-xs font-semibold transition-colors shadow-sm cursor-pointer">
                    <svg x-show="!isSubmitting" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <svg x-show="isSubmitting" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span x-text="isSubmitting ? 'กำลังบันทึกข้อมูลเข้าสู่ระบบ...' : 'ยืนยันการนำเข้า ({{ number_format($previewData['valid_count']) }} รายการ)'"></span>
                </button>
            </form>
        </div>
    </div>

</x-layouts.admin>
