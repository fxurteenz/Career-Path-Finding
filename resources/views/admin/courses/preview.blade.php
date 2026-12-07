<x-layouts.admin title="ตรวจสอบข้อมูลรายวิชาก่อนนำเข้า (F04)">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary">F04</span>
                <span class="text-xs text-muted">Pre-validation Preview</span>
            </div>
            <h1 class="text-2xl font-bold text-foreground">ตรวจสอบความถูกต้องของข้อมูลรายวิชา</h1>
            <p class="text-xs text-muted mt-1">
                ไฟล์ที่อัปโหลด: <span class="font-semibold text-foreground">{{ $fileName }}</span>
            </p>
        </div>

        <a href="{{ route('admin.courses.index') }}"
            class="text-xs font-semibold text-muted hover:text-foreground inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border bg-surface hover:bg-canvas transition-colors">
            &larr; กลับหน้ารายวิชา
        </a>
    </div>

    <livewire:admin.course-import-preview />

</x-layouts.admin>
