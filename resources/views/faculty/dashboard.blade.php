<x-layouts.faculty title="แดชบอร์ดอาจารย์และหัวหน้าสาขา">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold font-heading text-foreground">
                สวัสดี, {{ $user->name }}
            </h1>
            <p class="text-sm text-muted mt-1">
                ศูนย์รวมงานวิชาการ (Unified Faculty Hub) สำหรับจัดการผลการเรียนและตรวจรับรองสมรรถนะ Bloom
            </p>
        </div>

        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $isDeptHead ? 'bg-neon-lavender text-neon-lavender-text' : 'bg-neon-cyan text-neon-cyan-text' }} self-start">
            <span class="w-2 h-2 rounded-full {{ $isDeptHead ? 'bg-primary' : 'bg-sky-600' }}"></span>
            {{ $isDeptHead ? 'หัวหน้าสาขาวิชา (Department Head)' : 'อาจารย์ผู้สอน & อาจารย์ที่ปรึกษา' }}
        </span>
    </div>

    {{-- Starter KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 {{ $isDeptHead ? 'lg:grid-cols-4' : '' }} gap-5 mb-8">
        <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
            <span class="text-xs font-semibold text-muted">รายวิชาที่ฉันสอน</span>
            <p class="text-3xl font-extrabold text-foreground mt-2 tabular-nums">{{ $taughtCourses->count() }}</p>
            <p class="text-xs text-muted mt-1">เชื่อมโยงผ่านตาราง course_instructors</p>
        </div>

        <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
            <span class="text-xs font-semibold text-muted">นักศึกษาในที่ปรึกษา</span>
            <p class="text-3xl font-extrabold text-foreground mt-2 tabular-nums">{{ $advisees->count() }}</p>
            <p class="text-xs text-muted mt-1">เชื่อมโยงผ่าน advisor_id</p>
        </div>

        <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
            <span class="text-xs font-semibold text-muted">หลักฐานรอตรวจ (ในความดูแล)</span>
            <p class="text-3xl font-extrabold {{ $pendingAdviseeEvidence->isNotEmpty() ? 'text-amber-600' : 'text-foreground' }} mt-2 tabular-nums">
                {{ $pendingAdviseeEvidence->count() }}
            </p>
            <p class="text-xs text-muted mt-1">รอการอนุมัติในคิว F11</p>
        </div>

        @if ($isDeptHead && $deptSummary)
            <div class="bg-surface rounded-2xl border border-primary/25 bg-primary-light/15 p-5 shadow-soft-sm">
                <span class="text-xs font-semibold text-primary">งานตรวจค้างรวมทั้งสาขา</span>
                <p class="text-3xl font-extrabold text-primary mt-2 tabular-nums">{{ $deptSummary['total_pending_reviews'] }}</p>
                <p class="text-xs text-muted mt-1">จาก {{ $deptSummary['total_courses'] }} รายวิชาในหลักสูตร</p>
            </div>
        @endif
    </div>

    {{-- 2-Tab Starter Shell (F02) --}}
    <div x-data="{ tab: 'teaching' }" class="space-y-6">
        <div class="flex flex-wrap items-center gap-2 border-b border-border pb-3">
            <button type="button" @click="tab = 'teaching'"
                :class="tab === 'teaching' ? 'bg-primary text-white font-semibold' : 'bg-surface text-muted border border-border hover:text-foreground'"
                class="px-4 py-2 rounded-full text-xs transition-colors cursor-pointer">
                วิชาที่ฉันสอน ({{ $taughtCourses->count() }})
            </button>
            <button type="button" @click="tab = 'advisees'"
                :class="tab === 'advisees' ? 'bg-primary text-white font-semibold' : 'bg-surface text-muted border border-border hover:text-foreground'"
                class="px-4 py-2 rounded-full text-xs transition-colors flex items-center gap-2 cursor-pointer">
                <span>นักศึกษาในที่ปรึกษา ({{ $advisees->count() }})</span>
                @if ($pendingAdviseeEvidence->isNotEmpty())
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white">
                        {{ $pendingAdviseeEvidence->count() }}
                    </span>
                @endif
            </button>
        </div>

        {{-- Tab 1: วิชาที่ฉันสอน --}}
        <div x-show="tab === 'teaching'" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @forelse ($taughtCourses as $course)
                <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-xs font-mono font-bold text-primary">{{ $course->course_code }}</span>
                            <h2 class="text-base font-bold text-foreground mt-0.5">{{ $course->name_th }}</h2>
                            <p class="text-xs text-muted">{{ $course->name_en }} &bull; {{ $course->credit }} หน่วยกิต</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-canvas border border-border text-muted">
                            หลักสูตร {{ $course->curriculum_year }}
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($course->courseSkillMaps as $map)
                            @if ($map->skill)
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-neon-cyan/50 text-neon-cyan-text">
                                    {{ $map->skill->code }} (Cap Lv.{{ $map->level_cap }})
                                </span>
                            @endif
                        @endforeach
                    </div>

                    <div class="pt-3 border-t border-border flex items-center justify-between text-xs text-muted">
                        <span>ผลการเรียนในระบบ: {{ $course->grade_records_count }} รายการ</span>
                        <span class="text-[11px] text-primary font-semibold">พร้อมต่อยอด F04 / F05</span>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 bg-surface rounded-2xl border border-dashed border-border-strong p-8 text-center text-xs text-muted">
                    ยังไม่มีรายวิชาที่ผูกกับบัญชีอาจารย์นี้
                </div>
            @endforelse
        </div>

        {{-- Tab 2: นักศึกษาในที่ปรึกษา --}}
        <div x-show="tab === 'advisees'" x-cloak class="bg-surface rounded-2xl border border-border p-6 shadow-soft-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-foreground">คิวงานหลักฐานนักศึกษาในที่ปรึกษา</h2>
                <span class="text-xs text-muted">พร้อมต่อยอด F11</span>
            </div>

            @if ($pendingAdviseeEvidence->isEmpty())
                <div class="p-6 rounded-xl bg-canvas border border-border text-center text-xs text-muted">
                    ไม่มีหลักฐานที่รอการตรวจสอบในขณะนี้
                </div>
            @else
                <div class="divide-y divide-border">
                    @foreach ($pendingAdviseeEvidence as $record)
                        <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <p class="text-sm font-bold text-foreground">{{ $record->title }}</p>
                                <p class="text-xs text-muted">
                                    นักศึกษา: {{ $record->student?->full_name ?? '-' }}
                                    ({{ $record->student?->student_code ?? '-' }})
                                    &bull; {{ strtoupper($record->activity_type) }}
                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-neon-amber text-neon-amber-text self-start sm:self-center">
                                รอตรวจ (Pending)
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</x-layouts.faculty>
