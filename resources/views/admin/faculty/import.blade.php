<x-layouts.admin title="นำเข้ารายชื่ออาจารย์ (F01)">

    {{-- ส่วนหัวของหน้า --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary">F01</span>
                <span class="text-xs text-muted">Faculty CSV Provisioning</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                นำเข้ารายชื่ออาจารย์ผ่านไฟล์ CSV
            </h1>
            <p class="text-muted text-sm mt-1">
                นำเข้าบัญชีอาจารย์ผู้สอน อาจารย์ที่ปรึกษา และหัวหน้าสาขาวิชาเข้าสู่ระบบแบบกลุ่ม
            </p>
        </div>

        <a href="{{ route('admin.faculty.index') }}"
            class="text-xs font-semibold text-muted hover:text-foreground inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border bg-surface hover:bg-canvas transition-colors shrink-0">
            &larr; กลับหน้ารายชื่ออาจารย์
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-admin.csv-upload-panel
            title="อัปโหลดไฟล์ CSV รายชื่ออาจารย์"
            subtitle="นำเข้าบัญชีอาจารย์ผู้สอน อาจารย์ที่ปรึกษา หรือหัวหน้าสาขาวิชา"
            dropzoneTitle="เลือกหรือลากไฟล์ CSV รายชื่ออาจารย์มาวางที่นี่"
            :templateRoute="route('admin.faculty.import.template')"
            :previewRoute="route('admin.faculty.import.preview')"
            fileRef="facultyCsvFile"
        />

        {{-- กล่องคำอธิบายสเปกคอลัมน์อาจารย์ --}}
        <div class="space-y-4">
            <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs text-xs">
                <h3 class="font-bold text-foreground mb-3 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-primary"></span>
                    โครงสร้างคอลัมน์ของอาจารย์
                </h3>
                <ul class="space-y-2.5 text-muted">
                    <li class="flex items-start gap-2">
                        <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-foreground shrink-0">first_name</code>
                        <span>ชื่ออาจารย์ (บังคับ)</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-foreground shrink-0">last_name</code>
                        <span>นามสกุลอาจารย์ (บังคับ)</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-foreground shrink-0">email</code>
                        <span>อีเมลอาจารย์ (บังคับ, ไม่ซ้ำ)</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-primary shrink-0">role</code>
                        <span>ระบุ <code>faculty</code> (ผู้สอน/ที่ปรึกษา) หรือ <code>dept_head</code> (หน.สาขา)</span>
                    </li>
                </ul>
            </div>

            <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200 text-amber-800 text-xs">
                <p class="font-semibold mb-1">นโยบายรหัสผ่านเริ่มต้น:</p>
                <p class="leading-relaxed">ระบบจะตั้งรหัสผ่านเริ่มต้นเป็น <strong>password123</strong> สำหรับบัญชีอาจารย์ทุกท่านโดยอัตโนมัติ</p>
            </div>
        </div>
    </div>

</x-layouts.admin>
