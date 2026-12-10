<x-layouts.admin title="ตรวจสอบผลการเรียนก่อนนำเข้า {{ $course->course_code }} (F04)">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary">F04 Grade Preview</span>
                <span class="text-xs text-muted">{{ $course->course_code }} • {{ $course->name_th }}</span>
            </div>
            <h1 class="text-2xl font-bold text-foreground">ตรวจสอบความถูกต้องของผลการเรียนประจำภาคเรียน</h1>
            <p class="text-xs text-muted mt-1">
                ภาคเรียนที่ <span class="font-semibold text-foreground">{{ $semester }}/{{ $academicYear }}</span>
                • ไฟล์: <span class="font-semibold text-foreground">{{ $fileName }}</span>
            </p>
        </div>

        <a href="{{ route('admin.courses.show', $course) }}"
            class="text-xs font-semibold text-muted hover:text-foreground inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border bg-surface hover:bg-canvas transition-colors">
            &larr; กลับหน้ารายละเอียดวิชา
        </a>
    </div>

    <livewire:admin.grade-import-preview :course="$course" />

</x-layouts.admin>
