<x-layouts.admin title="รายละเอียดรายวิชา {{ $course->course_code }} (F04)">

    @php
        $initialMappings = $course->courseSkillMaps->map(fn ($m) => [
            'skill_id' => (string) $m->skill_id,
            'level_cap' => (string) $m->level_cap,
        ])->values()->all();
        $initialInstructors = $course->instructors->pluck('id')->map(fn ($id) => (string) $id)->values()->all();
        $hasEditErrors = $errors->hasAny([
            'course_code', 'name_th', 'name_en', 'credit', 'curriculum_year',
            'prerequisites', 'instructor_ids', 'skill_mappings',
        ]);
    @endphp

    <div x-data="{
            showEditModal: {{ $hasEditErrors ? 'true' : 'false' }},
            showConfirmEditModal: false,
            showDeleteModal: false,
            showConfirmGradeEditModal: false,
            showConfirmGradeDeleteModal: false,
            gradeEditTarget: { url: '', studentName: '', studentCode: '', oldGrade: '', newGrade: '' },
            gradeDeleteTarget: { url: '', studentName: '', studentCode: '' },
            toastVisible: {{ session('toast_success') || session('toast_error') ? 'true' : 'false' }},
            toastType: '{{ session('toast_error') ? 'error' : 'success' }}',
            toastMessage: @js(session('toast_success') ?? session('toast_error') ?? ''),
            mappings: @js(old('skill_mappings', $initialMappings)),
            init() {
                if (this.toastVisible) {
                    setTimeout(() => { this.toastVisible = false; }, 5000);
                }
            },
            addMapping() {
                this.mappings.push({ skill_id: '', level_cap: '2' });
            },
            removeMapping(index) {
                this.mappings.splice(index, 1);
            },
            submitEditForm() {
                this.showConfirmEditModal = false;
                this.$refs.editCourseForm.submit();
            },
            openGradeEditConfirm(url, studentName, studentCode, oldGrade, newGrade) {
                this.gradeEditTarget = { url, studentName, studentCode, oldGrade, newGrade };
                this.showConfirmGradeEditModal = true;
            },
            submitGradeEdit() {
                this.showConfirmGradeEditModal = false;
                this.$refs.gradeEditForm.action = this.gradeEditTarget.url;
                this.$refs.gradeEditForm.submit();
            },
            openGradeDeleteConfirm(url, studentName, studentCode) {
                this.gradeDeleteTarget = { url, studentName, studentCode };
                this.showConfirmGradeDeleteModal = true;
            },
            submitGradeDelete() {
                this.showConfirmGradeDeleteModal = false;
                this.$refs.gradeDeleteForm.action = this.gradeDeleteTarget.url;
                this.$refs.gradeDeleteForm.submit();
            }
        }">

        {{-- Toast Notification สำหรับผลการแก้ไขหรือลบรายวิชา --}}
        <div x-show="toastVisible" x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="fixed top-5 right-5 z-50 max-w-sm w-full rounded-2xl border p-4 shadow-lg"
            :class="toastType === 'error' ? 'bg-rose-50 border-rose-200 text-rose-900' : 'bg-emerald-50 border-emerald-200 text-emerald-900'">
            <div class="flex items-start gap-3">
                <div class="shrink-0 mt-0.5">
                    <template x-if="toastType === 'success'">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </template>
                    <template x-if="toastType === 'error'">
                        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </template>
                </div>
                <div class="flex-1 text-xs font-medium leading-relaxed" x-text="toastMessage"></div>
                <button type="button" @click="toastVisible = false" class="text-muted hover:text-foreground cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- ส่วนหัวและเมนูจัดการ (แก้ไข / ลบ) --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-primary/10 text-primary">{{ $course->course_code }}</span>
                    <span class="text-xs text-muted">หลักสูตรปี {{ $course->curriculum_year }} • {{ $course->credit }} หน่วยกิต</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-foreground">{{ $course->name_th }}</h1>
                <p class="text-sm text-muted mt-0.5">{{ $course->name_en }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                <button type="button" @click="showEditModal = true"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-primary text-white font-semibold hover:bg-primary-hover shadow-xs transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>แก้ไขรายวิชา</span>
                </button>

                <button type="button" @click="showDeleteModal = true"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full border border-rose-300 bg-rose-50 text-rose-700 font-semibold hover:bg-rose-100 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>ลบรายวิชา</span>
                </button>

                <a href="{{ route('admin.courses.index') }}"
                    class="font-semibold text-muted hover:text-foreground inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full border border-border bg-surface hover:bg-canvas transition-colors">
                    &larr; กลับหน้ารายวิชา
                </a>
            </div>
        </div>

        {{-- ข้อมูลรายละเอียดเต็มของรายวิชา --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="space-y-6">
                <div class="bg-surface rounded-2xl border border-border p-6 shadow-xs">
                    <h2 class="text-sm font-bold text-foreground mb-4">ข้อมูลพื้นฐานรายวิชา</h2>
                    <dl class="space-y-3 text-xs">
                        <div class="flex justify-between gap-2 py-2 border-b border-border">
                            <dt class="text-muted">รหัสวิชา</dt>
                            <dd class="font-bold text-foreground">{{ $course->course_code }}</dd>
                        </div>
                        <div class="flex justify-between gap-2 py-2 border-b border-border">
                            <dt class="text-muted">หน่วยกิต</dt>
                            <dd class="font-semibold text-foreground">{{ $course->credit }} หน่วยกิต</dd>
                        </div>
                        <div class="flex justify-between gap-2 py-2 border-b border-border">
                            <dt class="text-muted">ปีหลักสูตร</dt>
                            <dd class="font-semibold text-foreground">{{ $course->curriculum_year }}</dd>
                        </div>
                        <div class="pt-2">
                            <dt class="text-muted mb-2">วิชาบังคับก่อน (Prerequisites)</dt>
                            <dd class="flex flex-wrap gap-1.5">
                                @forelse ($course->prerequisites ?? [] as $prereq)
                                    <span class="px-2.5 py-1 rounded-full bg-canvas border border-border font-semibold text-foreground">{{ $prereq }}</span>
                                @empty
                                    <span class="text-muted/70">ไม่มีวิชาบังคับก่อน</span>
                                @endforelse
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-surface rounded-2xl border border-border p-6 shadow-xs">
                    <h2 class="text-sm font-bold text-foreground mb-3">อาจารย์ผู้สอนประจำวิชา</h2>
                    @if ($course->instructors->isEmpty())
                        <p class="text-xs text-muted">ยังไม่ได้ระบุอาจารย์ผู้สอน (กด "แก้ไขรายวิชา" เพื่อผูกอาจารย์)</p>
                    @else
                        <ul class="space-y-2 text-xs">
                            @foreach ($course->instructors as $instructor)
                                <li class="flex items-center justify-between p-2.5 rounded-xl bg-canvas border border-border">
                                    <span class="font-medium text-foreground">{{ $instructor->email }}</span>
                                    <span class="text-[11px] px-2 py-0.5 rounded-full bg-primary/10 text-primary font-semibold">{{ $instructor->role }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            {{-- ทักษะ IT ที่ผูกกับรายวิชา --}}
            <div class="lg:col-span-2 bg-surface rounded-2xl border border-border p-6 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-foreground">ทักษะ IT ที่ผูกกับรายวิชา (Course-Skill Mapping)</h2>
                        <p class="text-xs text-muted mt-0.5">ระดับ Bloom's Taxonomy สูงสุดที่รายวิชานี้สามารถประเมินให้ได้</p>
                    </div>
                </div>

                @if ($course->courseSkillMaps->isEmpty())
                    <div class="py-12 text-center border border-dashed border-border rounded-2xl bg-canvas/30">
                        <p class="text-xs text-muted mb-3">ยังไม่มีการผูกทักษะ IT กับรายวิชานี้</p>
                        <button type="button" @click="showEditModal = true"
                            class="px-4 py-2 rounded-full bg-primary/10 text-primary text-xs font-semibold hover:bg-primary hover:text-white transition-colors cursor-pointer">
                            + ผูกทักษะในหน้าแก้ไขรายวิชา
                        </button>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($course->courseSkillMaps as $map)
                            <div class="p-4 rounded-2xl border border-border bg-canvas/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold px-2 py-0.5 rounded-md bg-primary/10 text-primary">{{ $map->skill->code }}</span>
                                        <span class="text-sm font-bold text-foreground">{{ $map->skill->name_th }}</span>
                                    </div>
                                    <p class="text-xs text-muted mt-1">{{ $map->skill->name_en }}</p>
                                </div>
                                <div class="shrink-0">
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        Level Cap: ระดับ {{ $map->level_cap }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- ส่วนที่ 2: นำเข้าผลการเรียนประจำภาคเรียนของวิชานี้ (CSV Grade Import) --}}
        <div class="mt-8 bg-surface rounded-2xl border border-border p-6 shadow-xs">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-border">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary">F04 Grade Import</span>
                        <span class="text-xs text-muted">เฉพาะรายวิชา {{ $course->course_code }}</span>
                    </div>
                    <h2 class="text-base font-bold text-foreground">นำเข้าผลการเรียนนักศึกษาประจำภาคเรียน (CSV)</h2>
                    <p class="text-xs text-muted mt-0.5">
                        ดาวน์โหลดรายชื่อนักศึกษาที่ยังไม่มีเกรดในวิชานี้ไปกรอกเกรด แล้วอัปโหลดกลับมาเพื่อตรวจสอบก่อนบันทึก (สถานะเริ่มต้น: รอยืนยันโดยอาจารย์)
                    </p>
                </div>

                {{-- ฟอร์มกรองและดาวน์โหลดไฟล์ CSV รายชื่อนักศึกษาที่ยังไม่มีเกรด --}}
                <form action="{{ route('admin.courses.grades.template', $course) }}" method="GET"
                    class="flex flex-wrap items-center gap-2 text-xs shrink-0">
                    <select name="year_level"
                        class="px-3 py-2 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                        <option value="">ทุกชั้นปี</option>
                        @foreach ($availableYears as $year)
                            <option value="{{ $year }}">ชั้นปีที่ {{ $year }}</option>
                        @endforeach
                    </select>

                    <select name="section"
                        class="px-3 py-2 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                        <option value="">ทุกหมู่เรียน</option>
                        @foreach ($availableSections as $sec)
                            <option value="{{ $sec }}">หมู่ {{ $sec }}</option>
                        @endforeach
                    </select>

                    <button type="submit"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary-light text-primary font-semibold hover:bg-primary-hover hover:text-white transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>ดาวน์โหลด CSV นักศึกษาที่ยังไม่มีเกรด</span>
                    </button>
                </form>
            </div>

            {{-- ฟอร์มอัปโหลดไฟล์ CSV ผลการเรียน --}}
            <form action="{{ route('admin.courses.grades.preview', $course) }}" method="POST" enctype="multipart/form-data"
                x-data="{ gradeFileName: '' }" class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-4 items-end text-xs">
                @csrf

                <div class="lg:col-span-2">
                    <label class="block font-semibold text-foreground mb-1.5">ภาคเรียน <span class="text-rose-500">*</span></label>
                    <select name="semester" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                        <option value="1" @selected(old('semester', '1') == '1')>ภาคเรียนที่ 1</option>
                        <option value="2" @selected(old('semester') == '2')>ภาคเรียนที่ 2</option>
                        <option value="3" @selected(old('semester') == '3')>ภาคเรียนที่ 3 (ฤดูร้อน)</option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="block font-semibold text-foreground mb-1.5">ปีการศึกษา (พ.ศ.) <span class="text-rose-500">*</span></label>
                    <input type="text" name="academic_year" value="{{ old('academic_year', '2567') }}" required maxlength="10" placeholder="เช่น 2567"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                </div>

                <div class="lg:col-span-5">
                    <label class="block font-semibold text-foreground mb-1.5">เลือกไฟล์ CSV ผลการเรียน <span class="text-rose-500">*</span></label>
                    <label class="flex items-center justify-between gap-3 px-4 py-2 rounded-xl border border-dashed border-border hover:border-primary/60 bg-canvas cursor-pointer transition-colors">
                        <input type="file" name="file" accept=".csv,.txt" required
                            @change="gradeFileName = $event.target.files[0]?.name ?? ''" class="hidden">
                        <span class="truncate text-muted" x-text="gradeFileName !== '' ? gradeFileName : 'คลิกเพื่อเลือกไฟล์ .csv (คอลัมน์ student_code, first_name, last_name, grade)'"></span>
                        <span class="shrink-0 px-3 py-1 rounded-full bg-primary/10 text-primary font-semibold">เลือกไฟล์</span>
                    </label>
                </div>

                <div class="lg:col-span-3 flex justify-end">
                    <button type="submit"
                        class="w-full lg:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-primary text-white font-semibold hover:bg-primary-hover shadow-xs transition-colors cursor-pointer">
                        <span>ตรวจสอบข้อมูลเกรด (Preview)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </div>

                @if ($errors->hasAny(['semester', 'academic_year', 'file']))
                    <div class="lg:col-span-12 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 space-y-1">
                        @foreach (['semester', 'academic_year', 'file'] as $field)
                            @error($field)
                                <div>• {{ $message }}</div>
                            @enderror
                        @endforeach
                    </div>
                @endif
            </form>
        </div>

        {{-- ส่วนที่ 3: รายชื่อนักศึกษาที่เรียนวิชานี้และแก้ไขเกรดรายบุคคล --}}
        <div class="mt-8 bg-surface rounded-2xl border border-border shadow-xs overflow-hidden">
            <div class="p-6 border-b border-border flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-foreground">รายชื่อนักศึกษาที่มีผลการเรียนในรายวิชานี้</h2>
                    <p class="text-xs text-muted mt-0.5">
                        ทั้งหมด {{ $gradeRecords->total() }} คน — สามารถปรับแก้เกรดรายบุคคลได้โดยตรง (เมื่อเปลี่ยนเกรด ระบบจะปรับสถานะเป็นรอยืนยันใหม่)
                    </p>
                </div>

                <form action="{{ route('admin.courses.show', $course) }}" method="GET" class="flex items-center gap-2 text-xs">
                    <input type="text" name="grade_search" value="{{ $gradeSearch }}" placeholder="ค้นหารหัส 12 หลัก หรือชื่อ..."
                        class="px-3.5 py-2 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30 w-56">
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-foreground text-white font-semibold hover:opacity-90 cursor-pointer">
                        ค้นหา
                    </button>
                    @if ($gradeSearch !== '')
                        <a href="{{ route('admin.courses.show', $course) }}"
                            class="px-3 py-2 rounded-xl border border-border text-muted hover:text-foreground">
                            ล้างค่า
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-canvas/70 border-b border-border text-muted uppercase tracking-wider text-[11px]">
                            <th class="py-3.5 px-5 font-semibold">รหัสนักศึกษา</th>
                            <th class="py-3.5 px-4 font-semibold">ชื่อ - นามสกุล</th>
                            <th class="py-3.5 px-4 font-semibold text-center">ชั้นปี / หมู่</th>
                            <th class="py-3.5 px-4 font-semibold text-center">ภาคเรียน / ปี</th>
                            <th class="py-3.5 px-4 font-semibold text-center">สถานะ</th>
                            <th class="py-3.5 px-4 font-semibold">เกรด</th>
                            <th class="py-3.5 px-5 font-semibold text-right">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($gradeRecords as $record)
                            @php
                                $student = $record->student;
                                $studentFullName = trim(($student?->first_name ?? '').' '.($student?->last_name ?? ''));
                                $statusBadge = match ($record->status) {
                                    'verified' => ['label' => 'ยืนยันแล้ว', 'class' => 'bg-emerald-100 text-emerald-800'],
                                    'rejected' => ['label' => 'ปฏิเสธ', 'class' => 'bg-rose-100 text-rose-800'],
                                    default => ['label' => 'รอยืนยัน', 'class' => 'bg-amber-100 text-amber-800'],
                                };
                            @endphp
                            <tr x-data="{ selectedGrade: @js($record->grade) }" class="hover:bg-canvas/40 transition-colors">
                                <td class="py-3.5 px-5 font-mono font-bold text-primary whitespace-nowrap">
                                    {{ $student?->student_code ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-foreground">
                                    {{ $studentFullName !== '' ? $studentFullName : '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-center text-muted whitespace-nowrap">
                                    ปี {{ $student?->year_level ?? '-' }}
                                    @if (! empty($student?->section))
                                        / หมู่ {{ $student->section }}
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    {{ $record->semester }}/{{ $record->academic_year }}
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $statusBadge['class'] }}">
                                        {{ $statusBadge['label'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2">
                                        <select x-model="selectedGrade"
                                            class="px-2.5 py-1.5 rounded-lg border border-border bg-canvas text-foreground font-bold focus:outline-none focus:ring-2 focus:ring-primary/30">
                                            @foreach ($allowedGrades as $gradeOption)
                                                <option value="{{ $gradeOption }}">{{ $gradeOption }}</option>
                                            @endforeach
                                        </select>
                                        <button type="button"
                                            @click="openGradeEditConfirm(@js(route('admin.courses.grades.update', [$course, $record])), @js($studentFullName), @js($student?->student_code ?? ''), @js($record->grade), selectedGrade)"
                                            :disabled="selectedGrade === @js($record->grade)"
                                            class="px-3 py-1.5 rounded-full text-[11px] font-semibold bg-primary text-white hover:bg-primary-hover disabled:bg-muted/30 disabled:cursor-not-allowed transition-colors cursor-pointer">
                                            บันทึก
                                        </button>
                                    </div>
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <button type="button"
                                        @click="openGradeDeleteConfirm(@js(route('admin.courses.grades.destroy', [$course, $record])), @js($studentFullName), @js($student?->student_code ?? ''))"
                                        class="px-3 py-1.5 rounded-full text-[11px] font-semibold border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors cursor-pointer">
                                        ลบออกจากวิชา
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-muted">
                                    ยังไม่มีรายชื่อนักศึกษาที่มีผลการเรียนในรายวิชานี้
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($gradeRecords->hasPages())
                <div class="p-4 border-t border-border">
                    {{ $gradeRecords->links() }}
                </div>
            @endif
        </div>

        {{-- ฟอร์มซ่อนสำหรับส่งคำสั่งแก้ไข/ลบเกรดรายบุคคล --}}
        <form x-ref="gradeEditForm" method="POST" class="hidden">
            @csrf
            @method('PUT')
            <input type="hidden" name="grade" :value="gradeEditTarget.newGrade">
        </form>

        <form x-ref="gradeDeleteForm" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>

        {{-- Modal แก้ไขรายวิชา (รวม Prerequisites, ผู้สอน, และทักษะ) --}}
        <div x-show="showEditModal" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs overflow-y-auto">
            <div @click.away="showEditModal = false"
                class="bg-surface rounded-2xl border border-border max-w-2xl w-full p-6 shadow-xl my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-foreground">แก้ไขข้อมูลรายวิชา {{ $course->course_code }}</h3>
                    <button type="button" @click="showEditModal = false" class="text-muted hover:text-foreground cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                @if ($errors->any())
                    <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form x-ref="editCourseForm" action="{{ route('admin.courses.update', $course) }}" method="POST"
                    @submit.prevent="showConfirmEditModal = true" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-foreground mb-1">รหัสวิชา <span class="text-rose-500">*</span></label>
                            <input type="text" name="course_code" value="{{ old('course_code', $course->course_code) }}" required maxlength="20"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </div>
                        <div>
                            <label class="block font-semibold text-foreground mb-1">ปีหลักสูตร <span class="text-rose-500">*</span></label>
                            <input type="text" name="curriculum_year" value="{{ old('curriculum_year', $course->curriculum_year) }}" required maxlength="10"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-foreground mb-1">ชื่อวิชา (ภาษาไทย) <span class="text-rose-500">*</span></label>
                        <input type="text" name="name_th" value="{{ old('name_th', $course->name_th) }}" required maxlength="150"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </div>

                    <div>
                        <label class="block font-semibold text-foreground mb-1">ชื่อวิชา (ภาษาอังกฤษ) <span class="text-rose-500">*</span></label>
                        <input type="text" name="name_en" value="{{ old('name_en', $course->name_en) }}" required maxlength="150"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-foreground mb-1">หน่วยกิต <span class="text-rose-500">*</span></label>
                            <input type="number" name="credit" value="{{ old('credit', $course->credit) }}" required min="1" max="12"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </div>
                        <div>
                            <label class="block font-semibold text-foreground mb-1">วิชาบังคับก่อน (คั่นด้วย ,)</label>
                            <input type="text" name="prerequisites" value="{{ old('prerequisites', implode(', ', $course->prerequisites ?? [])) }}"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </div>
                    </div>

                    {{-- อาจารย์ผู้สอน --}}
                    <div class="pt-2 border-t border-border">
                        <label class="block font-semibold text-foreground mb-2">อาจารย์ผู้สอนประจำวิชา</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-36 overflow-y-auto p-3 rounded-xl border border-border bg-canvas">
                            @forelse ($facultyUsers as $faculty)
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="instructor_ids[]" value="{{ $faculty->id }}"
                                        @checked(in_array((string) $faculty->id, array_map('strval', old('instructor_ids', $initialInstructors)), true))
                                        class="rounded border-border text-primary focus:ring-primary/30">
                                    <span class="truncate">{{ $faculty->email }}</span>
                                </label>
                            @empty
                                <span class="text-muted">ไม่พบบัญชีอาจารย์ในระบบ</span>
                            @endforelse
                        </div>
                    </div>

                    {{-- การผูกทักษะ IT --}}
                    <div class="pt-2 border-t border-border">
                        <div class="flex items-center justify-between mb-2">
                            <label class="font-semibold text-foreground">การผูกทักษะ IT (Bloom Level Cap)</label>
                            <button type="button" @click="addMapping()"
                                class="px-3 py-1 rounded-full bg-primary/10 text-primary font-semibold hover:bg-primary hover:text-white transition-colors cursor-pointer">
                                + เพิ่มทักษะ
                            </button>
                        </div>

                        <div class="space-y-2">
                            <template x-for="(item, index) in mappings" :key="index">
                                <div class="flex items-center gap-2">
                                    <select :name="'skill_mappings[' + index + '][skill_id]'" x-model="item.skill_id" required
                                        class="flex-1 px-3 py-2 rounded-xl border border-border bg-canvas text-foreground">
                                        <option value="">-- เลือกทักษะ --</option>
                                        @foreach ($allSkills as $skill)
                                            <option value="{{ $skill->id }}">{{ $skill->code }} - {{ $skill->name_th }}</option>
                                        @endforeach
                                    </select>

                                    <select :name="'skill_mappings[' + index + '][level_cap]'" x-model="item.level_cap" required
                                        class="w-36 px-3 py-2 rounded-xl border border-border bg-canvas text-foreground">
                                        <option value="1">ระดับ 1 (Remember)</option>
                                        <option value="2">ระดับ 2 (Understand)</option>
                                        <option value="3">ระดับ 3 (Apply)</option>
                                        <option value="4">ระดับ 4 (Analyze)</option>
                                    </select>

                                    <button type="button" @click="removeMapping(index)"
                                        class="p-2 rounded-xl text-rose-600 hover:bg-rose-50 cursor-pointer" title="ลบรายการ">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-border">
                        <button type="button" @click="showEditModal = false"
                            class="px-4 py-2 rounded-full border border-border text-muted hover:text-foreground cursor-pointer">
                            ยกเลิก
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-full bg-primary text-white font-semibold hover:bg-primary-hover cursor-pointer">
                            บันทึกการแก้ไข
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal ยืนยันการแก้ไขรายวิชา --}}
        <div x-show="showConfirmEditModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div class="bg-surface rounded-2xl border border-border max-w-md w-full p-6 shadow-xl">
                <h3 class="text-base font-bold text-foreground mb-2">ยืนยันการแก้ไขรายวิชา</h3>
                <p class="text-xs text-muted leading-relaxed mb-5">
                    คุณต้องการบันทึกการเปลี่ยนแปลงข้อมูลรายวิชา <span class="font-bold text-foreground">{{ $course->course_code }}</span> ใช่หรือไม่?
                </p>
                <div class="flex justify-end gap-2 text-xs">
                    <button type="button" @click="showConfirmEditModal = false"
                        class="px-4 py-2 rounded-full border border-border text-muted hover:text-foreground cursor-pointer">
                        กลับไปตรวจสอบ
                    </button>
                    <button type="button" @click="submitEditForm()"
                        class="px-5 py-2 rounded-full bg-primary text-white font-semibold hover:bg-primary-hover cursor-pointer">
                        ยืนยันการแก้ไข
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal ยืนยันการลบรายวิชา --}}
        <div x-show="showDeleteModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div @click.away="showDeleteModal = false"
                class="bg-surface rounded-2xl border border-border max-w-md w-full p-6 shadow-xl">
                <h3 class="text-base font-bold text-rose-700 mb-2">ยืนยันการลบรายวิชา</h3>
                <p class="text-xs text-muted leading-relaxed mb-5">
                    คุณต้องการลบรายวิชา <span class="font-bold text-foreground">{{ $course->course_code }} ({{ $course->name_th }})</span>
                    ออกจากระบบใช่หรือไม่? การดำเนินการนี้ไม่สามารถย้อนกลับได้
                </p>
                <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="flex justify-end gap-2 text-xs">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="showDeleteModal = false"
                        class="px-4 py-2 rounded-full border border-border text-muted hover:text-foreground cursor-pointer">
                        ยกเลิก
                    </button>
                    <button type="submit"
                        class="px-5 py-2 rounded-full bg-rose-600 text-white font-semibold hover:bg-rose-700 cursor-pointer">
                        ยืนยันลบรายวิชา
                    </button>
                </form>
            </div>
        </div>

        {{-- Modal ยืนยันการแก้ไขเกรดรายบุคคล --}}
        <div x-show="showConfirmGradeEditModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div @click.away="showConfirmGradeEditModal = false"
                class="bg-surface rounded-2xl border border-border max-w-md w-full p-6 shadow-xl">
                <h3 class="text-base font-bold text-foreground mb-2">ยืนยันการแก้ไขเกรด</h3>
                <p class="text-xs text-muted leading-relaxed mb-5">
                    ต้องการเปลี่ยนเกรดของ <span class="font-bold text-foreground" x-text="gradeEditTarget.studentName"></span>
                    (<span class="font-mono" x-text="gradeEditTarget.studentCode"></span>)
                    จาก <span class="font-bold text-foreground" x-text="gradeEditTarget.oldGrade"></span>
                    เป็น <span class="font-bold text-primary" x-text="gradeEditTarget.newGrade"></span> ใช่หรือไม่?
                    <span class="block mt-2 text-amber-700">หมายเหตุ: สถานะผลการเรียนจะปรับเป็น "รอยืนยัน" เพื่อให้อาจารย์ประจำวิชากดยืนยันใน F02</span>
                </p>
                <div class="flex justify-end gap-2 text-xs">
                    <button type="button" @click="showConfirmGradeEditModal = false"
                        class="px-4 py-2 rounded-full border border-border text-muted hover:text-foreground cursor-pointer">
                        ยกเลิก
                    </button>
                    <button type="button" @click="submitGradeEdit()"
                        class="px-5 py-2 rounded-full bg-primary text-white font-semibold hover:bg-primary-hover cursor-pointer">
                        ยืนยันแก้ไขเกรด
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal ยืนยันการลบผลการเรียนรายบุคคล --}}
        <div x-show="showConfirmGradeDeleteModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div @click.away="showConfirmGradeDeleteModal = false"
                class="bg-surface rounded-2xl border border-border max-w-md w-full p-6 shadow-xl">
                <h3 class="text-base font-bold text-rose-700 mb-2">ยืนยันการลบผลการเรียนออกจากวิชา</h3>
                <p class="text-xs text-muted leading-relaxed mb-5">
                    ต้องการลบข้อมูลผลการเรียนของ <span class="font-bold text-foreground" x-text="gradeDeleteTarget.studentName"></span>
                    (<span class="font-mono" x-text="gradeDeleteTarget.studentCode"></span>)
                    ออกจากรายวิชา {{ $course->course_code }} ใช่หรือไม่?
                </p>
                <div class="flex justify-end gap-2 text-xs">
                    <button type="button" @click="showConfirmGradeDeleteModal = false"
                        class="px-4 py-2 rounded-full border border-border text-muted hover:text-foreground cursor-pointer">
                        ยกเลิก
                    </button>
                    <button type="button" @click="submitGradeDelete()"
                        class="px-5 py-2 rounded-full bg-rose-600 text-white font-semibold hover:bg-rose-700 cursor-pointer">
                        ยืนยันลบข้อมูล
                    </button>
                </div>
            </div>
        </div>

    </div>
</x-layouts.admin>
