<x-layouts.admin title="นำเข้ารายชื่อนักศึกษา (F01)">

    {{-- ส่วนหัวของหน้า --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary">F01</span>
                <span class="text-xs text-muted">Student CSV Provisioning</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                นำเข้ารายชื่อนักศึกษาผ่านไฟล์ CSV
            </h1>
            <p class="text-muted text-sm mt-1">
                นำเข้าบัญชีนักศึกษาแบบกลุ่มพร้อมระบุชั้นปีและหมู่เรียน (ยังไม่ต้องระบุอาจารย์ที่ปรึกษาในขั้นตอนนี้)
            </p>
        </div>

        <a href="{{ route('admin.students.index') }}"
            class="text-xs font-semibold text-muted hover:text-foreground inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border bg-surface hover:bg-canvas transition-colors shrink-0">
            &larr; กลับหน้ารายชื่อนักศึกษา
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-admin.csv-upload-panel
            title="อัปโหลดไฟล์ CSV รายชื่อนักศึกษา"
            subtitle="ระบบจะตรวจสอบข้อมูลล่วงหน้าและสร้างบัญชีนักศึกษาให้อัตโนมัติ"
            dropzoneTitle="เลือกหรือลากไฟล์ CSV รายชื่อนักศึกษามาวางที่นี่"
            :templateRoute="route('admin.students.import.template')"
            :previewRoute="route('admin.students.import.preview')"
            fileRef="studentCsvFile"
        />

        {{-- กล่องคำอธิบายสเปกคอลัมน์นักศึกษา --}}
        <div class="space-y-4">
            <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs text-xs">
                <h3 class="font-bold text-foreground mb-3 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-primary"></span>
                    โครงสร้างคอลัมน์ของนักศึกษา
                </h3>
                <ul class="space-y-2.5 text-muted">
                    <li class="flex items-start gap-2">
                        <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-primary shrink-0">student_code</code>
                        <span>รหัสนักศึกษา <strong>ตัวเลข 12 หลักเท่านั้น</strong> (ไม่ซ้ำ, ใช้เป็นรหัสผ่านเริ่มต้น)</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-foreground shrink-0">first_name</code>
                        <span>ชื่อจริงภาษาไทย (บังคับ, ชื่อ+นามสกุลต้องไม่ซ้ำ)</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-foreground shrink-0">last_name</code>
                        <span>นามสกุลภาษาไทย (บังคับ, ชื่อ+นามสกุลต้องไม่ซ้ำ)</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-foreground shrink-0">email</code>
                        <span>อีเมลมหาวิทยาลัย (บังคับ, ไม่ซ้ำ)</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-muted shrink-0">program_name</code>
                        <span>สาขาวิชา (ไม่บังคับ, ค่าเริ่มต้น: เทคโนโลยีสารสนเทศ)</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-primary shrink-0">year_level</code>
                        <span>ชั้นปี (บังคับ, ตัวเลข 1–4)</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-muted shrink-0">section</code>
                        <span>หมู่เรียน (ไม่บังคับ, เช่น 1, 2, 66/1 สูงสุด 50 ตัวอักษร)</span>
                    </li>
                </ul>
            </div>

            <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200 text-amber-800 text-xs">
                <p class="font-semibold mb-1">นโยบายรหัสผ่านเริ่มต้น:</p>
                <p class="leading-relaxed">ระบบจะตั้งรหัสผ่านเริ่มต้นเป็น <strong>รหัสนักศึกษา 12 หลัก</strong> ของแต่ละคนโดยอัตโนมัติ และกำหนดอาจารย์ที่ปรึกษาภายหลังได้จากหน้ารายชื่อนักศึกษา</p>
            </div>
        </div>
    </div>

</x-layouts.admin>
