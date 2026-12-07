@php
    $otherAdvisorsPayload = $otherAdvisors->map(fn ($item) => [
        'id' => $item->id,
        'name' => $item->name,
        'email' => $item->email,
        'role' => $item->role,
    ])->values();
@endphp

<x-layouts.admin title="รายละเอียดอาจารย์ - {{ $faculty->name }}">

    {{-- คอมโพเนนต์แจ้งเตือน Toast --}}
    <x-admin.toast-notification />

    <div x-data="facultyDetailManager({
            faculty: @js([
                'id' => $faculty->id,
                'name' => $faculty->name,
                'email' => $faculty->email,
                'role' => $faculty->role,
                'status' => $faculty->status,
            ]),
            courses: @js($courses),
            advisees: @js($advisees),
            otherAdvisors: @js($otherAdvisorsPayload),
            csrfToken: @js(csrf_token()),
            candidateCoursesUrl: @js(route('admin.faculty.courses.candidates', $faculty->id)),
            addCoursesUrl: @js(route('admin.faculty.courses.add', $faculty->id)),
            removeCoursesUrl: @js(route('admin.faculty.courses.remove', $faculty->id)),
            candidateAdviseesUrl: @js(route('admin.faculty.advisees.candidates', $faculty->id)),
            addAdviseesUrl: @js(route('admin.faculty.advisees.add', $faculty->id)),
            manageAdviseesUrl: @js(route('admin.faculty.advisees.manage', $faculty->id))
        })">

        {{-- แถบนำทางและหัวข้อหน้า --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                    รายละเอียดอาจารย์
                </h1>
            </div>

            <a href="{{ route('admin.faculty.index') }}"
                class="text-xs font-semibold text-muted hover:text-foreground inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border bg-surface hover:bg-canvas transition-colors shrink-0">
                &larr; กลับหน้ารายชื่ออาจารย์
            </a>
        </div>

        {{-- การ์ดข้อมูลอาจารย์ + KPI สรุป --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-8">
            <div class="lg:col-span-6 bg-surface rounded-2xl border border-border p-6 shadow-xs flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-primary-light text-primary font-bold text-xl flex items-center justify-center shrink-0">
                    {{ mb_substr($faculty->name, 0, 1) }}
                </div>
                <div class="min-w-0 space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-lg font-bold text-foreground truncate">{{ $faculty->name }}</h2>
                        @if ($faculty->role === 'dept_head')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-neon-lavender text-neon-lavender-text">
                                หัวหน้าสาขาวิชา
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-neon-cyan text-neon-cyan-text">
                                อาจารย์ผู้สอน / ที่ปรึกษา
                            </span>
                        @endif
                    </div>
                    <p class="text-xs font-mono text-muted truncate">{{ $faculty->email }}</p>
                    <div>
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
                    </div>
                </div>
            </div>

            <div class="lg:col-span-3 bg-surface rounded-2xl border border-border p-5 shadow-xs flex flex-col justify-center">
                <span class="text-xs font-semibold text-muted">รายวิชาที่สอน</span>
                <div class="text-3xl font-extrabold text-primary tracking-tight mt-2 tabular-nums"
                    x-text="courses.length + ' วิชา'"></div>
                <p class="text-xs text-muted mt-1">เชื่อมโยงในตาราง CourseInstructors</p>
            </div>

            <div class="lg:col-span-3 bg-surface rounded-2xl border border-border p-5 shadow-xs flex flex-col justify-center">
                <span class="text-xs font-semibold text-muted">นักศึกษาในที่ปรึกษา</span>
                <div class="text-3xl font-extrabold text-secondary tracking-tight mt-2 tabular-nums"
                    x-text="advisees.length + ' คน'"></div>
                <p class="text-xs text-muted mt-1">เชื่อมโยงผ่าน StudentProfiles.advisor_id</p>
            </div>
        </div>

        {{-- ส่วนที่ 1: รายวิชาที่สอน (เพิ่ม / ถอดรายวิชา) --}}
        <section id="courses-section" class="bg-surface rounded-2xl border border-border p-5 md:p-6 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-4 border-b border-border/70">
                <div class="flex flex-wrap items-center gap-3">
                    <h3 class="text-base font-bold text-foreground">รายวิชาที่สอน</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-canvas text-muted border border-border"
                        x-text="courses.length + ' วิชา'"></span>
                    <span x-show="selectedCourseIds.length > 0" x-cloak
                        class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                        เลือกแล้ว <span x-text="selectedCourseIds.length"></span> วิชา
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" x-show="selectedCourseIds.length > 0" x-cloak
                        @click="promptRemoveCourses(selectedCourseIds)"
                        class="px-4 py-2 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                        ถอดรายวิชาที่เลือก (<span x-text="selectedCourseIds.length"></span>)
                    </button>

                    <button type="button" @click="openAddCourseModal()"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary hover:bg-primary-hover text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>เพิ่มวิชาที่สอน</span>
                    </button>
                </div>
            </div>

            <div x-show="courses.length === 0"
                class="py-10 text-center border border-dashed border-border rounded-2xl bg-canvas/30">
                <p class="text-sm font-semibold text-foreground mb-1">อาจารย์ท่านนี้ยังไม่มีรายวิชาที่สอนในระบบ</p>
                <p class="text-xs text-muted mb-4">กดปุ่ม "เพิ่มวิชาที่สอน" เพื่อกำหนดรายวิชาที่รับผิดชอบ</p>
                <button type="button" @click="openAddCourseModal()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary-light text-primary hover:bg-primary hover:text-white text-xs font-semibold transition-colors cursor-pointer">
                    + เพิ่มวิชาที่สอน
                </button>
            </div>

            <div x-show="courses.length > 0" class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-border text-muted font-semibold bg-canvas/40">
                            <th class="py-2.5 px-2 w-8 align-middle">
                                <input type="checkbox" @change="toggleAllCourses($event)"
                                    :checked="courses.length > 0 && courses.every((c) => selectedCourseIds.includes(c.id))"
                                    class="rounded border-border-strong text-primary focus:ring-primary/30 cursor-pointer">
                            </th>
                            <th class="py-2.5 px-2 whitespace-nowrap align-middle">รหัสวิชา</th>
                            <th class="py-2.5 px-2 align-middle">ชื่อรายวิชา</th>
                            <th class="py-2.5 px-2 whitespace-nowrap align-middle text-center">หลักสูตร / หน่วยกิต</th>
                            <th class="py-2.5 px-2 align-middle">ทักษะ Bloom ที่เชื่อมโยง</th>
                            <th class="py-2.5 px-2 whitespace-nowrap align-middle text-right">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        <template x-for="course in courses" :key="course.id">
                            <tr class="hover:bg-canvas/50 transition-colors align-middle">
                                <td class="py-2.5 px-2 align-middle">
                                    <input type="checkbox" :value="course.id"
                                        :checked="selectedCourseIds.includes(course.id)"
                                        @change="toggleCourseSelection(course.id)"
                                        class="rounded border-border-strong text-primary focus:ring-primary/30 cursor-pointer">
                                </td>
                                <td class="py-2.5 px-2 align-middle font-mono font-bold text-primary whitespace-nowrap"
                                    x-text="course.course_code"></td>
                                <td class="py-2.5 px-2 align-middle">
                                    <p class="font-semibold text-foreground" x-text="course.name_th"></p>
                                    <p class="text-[11px] text-muted" x-text="course.name_en"></p>
                                </td>
                                <td class="py-2.5 px-2 align-middle text-center whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-canvas border border-border text-foreground font-mono"
                                        x-text="course.curriculum_year + ' • ' + course.credit + ' นก.'"></span>
                                </td>
                                <td class="py-2.5 px-2 align-middle">
                                    <div class="flex flex-wrap gap-1.5">
                                        <template x-for="skill in course.skills" :key="skill.code">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-neon-lavender text-neon-lavender-text font-mono"
                                                :title="skill.name_th"
                                                x-text="skill.code + ' L' + skill.level_cap"></span>
                                        </template>
                                        <span x-show="!course.skills || course.skills.length === 0"
                                            class="text-[11px] text-muted">ยังไม่จับคู่ทักษะ</span>
                                    </div>
                                </td>
                                <td class="py-2.5 px-2 align-middle text-right whitespace-nowrap">
                                    <button type="button" @click="promptRemoveCourses([course.id])"
                                        class="px-3 py-1 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white text-[11px] font-semibold transition-colors cursor-pointer">
                                        ถอดวิชา
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- ส่วนที่ 2: รายชื่อนักศึกษาในที่ปรึกษา (เพิ่ม / ถอด / โอนย้าย) --}}
        <section id="advisees-section" class="bg-surface rounded-2xl border border-border p-5 md:p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-4 border-b border-border/70">
                <div class="flex flex-wrap items-center gap-3">
                    <h3 class="text-base font-bold text-foreground">รายชื่อนักศึกษาในที่ปรึกษา</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-canvas text-muted border border-border"
                        x-text="advisees.length + ' คน'"></span>
                    <span x-show="selectedAdviseeIds.length > 0" x-cloak
                        class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-primary-light text-primary">
                        เลือกแล้ว <span x-text="selectedAdviseeIds.length"></span> คน
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" x-show="selectedAdviseeIds.length > 0" x-cloak
                        @click="openTransferModal(selectedAdviseeIds)"
                        class="px-4 py-2 rounded-full bg-secondary hover:bg-secondary-hover text-secondary-foreground text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                        ย้ายไปอาจารย์อื่น (<span x-text="selectedAdviseeIds.length"></span>)
                    </button>

                    <button type="button" x-show="selectedAdviseeIds.length > 0" x-cloak
                        @click="promptDetachAdvisees(selectedAdviseeIds)"
                        class="px-4 py-2 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                        ถอดจากที่ปรึกษา (<span x-text="selectedAdviseeIds.length"></span>)
                    </button>

                    <button type="button" @click="openAddAdviseeModal()"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary hover:bg-primary-hover text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>เพิ่มนักศึกษาในที่ปรึกษา</span>
                    </button>
                </div>
            </div>

            {{-- แถบกรองนักศึกษาในที่ปรึกษา (Client-side Instant Filter) --}}
            <div x-show="advisees.length > 0" class="grid grid-cols-1 sm:grid-cols-12 gap-3 mb-4">
                <div class="sm:col-span-6">
                    <input type="text" x-model="adviseeFilter.search"
                        placeholder="ค้นหารหัสนักศึกษา / ชื่อ-นามสกุล / อีเมล..."
                        class="w-full rounded-xl border border-border bg-canvas/50 px-3.5 py-2 text-xs text-foreground focus:outline-none focus:border-primary">
                </div>
                <div class="sm:col-span-3">
                    <select x-model="adviseeFilter.yearLevel"
                        class="w-full rounded-xl border border-border bg-canvas/50 px-3 py-2 text-xs text-foreground focus:outline-none focus:border-primary">
                        <option value="">ทุกชั้นปี</option>
                        <option value="1">ชั้นปีที่ 1</option>
                        <option value="2">ชั้นปีที่ 2</option>
                        <option value="3">ชั้นปีที่ 3</option>
                        <option value="4">ชั้นปีที่ 4</option>
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <select x-model="adviseeFilter.section"
                        class="w-full rounded-xl border border-border bg-canvas/50 px-3 py-2 text-xs text-foreground focus:outline-none focus:border-primary">
                        <option value="">ทุกหมู่เรียน</option>
                        <option value="__none__">ยังไม่ระบุหมู่เรียน</option>
                        @foreach ($sections as $sectionOption)
                            <option value="{{ $sectionOption }}">หมู่เรียน {{ $sectionOption }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div x-show="advisees.length === 0"
                class="py-10 text-center border border-dashed border-border rounded-2xl bg-canvas/30">
                <p class="text-sm font-semibold text-foreground mb-1">ยังไม่มีนักศึกษาในที่ปรึกษาของอาจารย์ท่านนี้</p>
                <p class="text-xs text-muted mb-4">กดปุ่ม "เพิ่มนักศึกษาในที่ปรึกษา" เพื่อเลือกนักศึกษาจากรายชื่อในระบบ</p>
                <button type="button" @click="openAddAdviseeModal()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary-light text-primary hover:bg-primary hover:text-white text-xs font-semibold transition-colors cursor-pointer">
                    + เพิ่มนักศึกษาในที่ปรึกษา
                </button>
            </div>

            <div x-show="advisees.length > 0 && filteredAdvisees().length === 0" x-cloak
                class="py-8 text-center text-xs text-muted">
                ไม่พบนักศึกษาในที่ปรึกษาที่ตรงกับคำค้นหาหรือตัวกรอง
            </div>

            <div x-show="filteredAdvisees().length > 0" class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-border text-muted font-semibold bg-canvas/40">
                            <th class="py-2.5 px-2 w-8 align-middle">
                                <input type="checkbox" @change="toggleAllAdvisees($event)"
                                    :checked="filteredAdvisees().length > 0 && filteredAdvisees().every((s) => selectedAdviseeIds.includes(s.id))"
                                    class="rounded border-border-strong text-primary focus:ring-primary/30 cursor-pointer">
                            </th>
                            <th class="py-2.5 px-2 whitespace-nowrap align-middle">รหัสนักศึกษา</th>
                            <th class="py-2.5 px-2 whitespace-nowrap align-middle">ชื่อ-นามสกุล</th>
                            <th class="py-2.5 px-2 whitespace-nowrap align-middle">อีเมล</th>
                            <th class="py-2.5 px-2 whitespace-nowrap align-middle text-center">ชั้นปี</th>
                            <th class="py-2.5 px-2 whitespace-nowrap align-middle text-center">หมู่เรียน</th>
                            <th class="py-2.5 px-2 whitespace-nowrap align-middle text-right">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        <template x-for="student in filteredAdvisees()" :key="student.id">
                            <tr class="hover:bg-canvas/50 transition-colors align-middle">
                                <td class="py-2.5 px-2 align-middle">
                                    <input type="checkbox" :value="student.id"
                                        :checked="selectedAdviseeIds.includes(student.id)"
                                        @change="toggleAdviseeSelection(student.id)"
                                        class="rounded border-border-strong text-primary focus:ring-primary/30 cursor-pointer">
                                </td>
                                <td class="py-2.5 px-2 align-middle font-mono font-semibold text-foreground whitespace-nowrap"
                                    x-text="student.student_code || '-'"></td>
                                <td class="py-2.5 px-2 align-middle font-semibold text-foreground"
                                    x-text="student.name"></td>
                                <td class="py-2.5 px-2 align-middle">
                                    <span class="font-mono text-muted block max-w-44 truncate"
                                        :title="student.email" x-text="student.email"></span>
                                </td>
                                <td class="py-2.5 px-2 align-middle text-center whitespace-nowrap">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold bg-neon-cyan text-neon-cyan-text"
                                        x-text="'ปี ' + (student.year_level || '-')"></span>
                                </td>
                                <td class="py-2.5 px-2 align-middle text-center whitespace-nowrap">
                                    <span x-show="student.section"
                                        class="inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold bg-primary-light text-primary font-mono"
                                        x-text="'หมู่ ' + student.section"></span>
                                    <span x-show="!student.section"
                                        class="inline-block px-2 py-0.5 rounded-full text-[10px] font-medium bg-canvas text-muted border border-border">
                                        ยังไม่ระบุ
                                    </span>
                                </td>
                                <td class="py-2.5 px-2 align-middle text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button type="button" @click="openTransferModal([student.id])"
                                            class="px-3 py-1 rounded-full border border-border bg-surface hover:border-primary hover:text-primary text-[11px] font-semibold text-foreground transition-colors cursor-pointer">
                                            ย้ายอาจารย์
                                        </button>
                                        <button type="button" @click="promptDetachAdvisees([student.id])"
                                            class="px-3 py-1 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white text-[11px] font-semibold transition-colors cursor-pointer">
                                            ถอดออก
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Modal 1: เพิ่มรายวิชาที่สอน (Multi-select Course Modal) --}}
        <div x-show="courseModal.open" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div @click.outside="courseModal.open = false"
                class="bg-surface rounded-2xl border border-border w-full max-w-3xl max-h-[85vh] flex flex-col shadow-soft-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-foreground">เพิ่มรายวิชาที่สอนให้ {{ $faculty->name }}</h3>
                        <p class="text-xs text-muted mt-0.5">เลือกรายวิชาจากหลักสูตร (สามารถเลือกได้หลายวิชาพร้อมกัน)</p>
                    </div>
                    <button type="button" @click="courseModal.open = false"
                        class="p-1.5 rounded-full text-muted hover:text-foreground hover:bg-canvas transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-4 border-b border-border bg-canvas/40 flex flex-col sm:flex-row gap-3 items-center">
                    <input type="text" x-model="courseModal.search" @input.debounce.300ms="fetchCandidateCourses()"
                        placeholder="ค้นหารหัสวิชา ชื่อวิชา หรือปีหลักสูตร..."
                        class="flex-1 w-full rounded-xl border border-border bg-surface px-3.5 py-2 text-xs text-foreground focus:outline-none focus:border-primary">
                    <span class="text-xs font-semibold text-primary shrink-0">
                        เลือกแล้ว <span x-text="courseModal.selectedIds.length"></span> วิชา
                    </span>
                </div>

                <div class="p-5 overflow-y-auto flex-1">
                    <div x-show="courseModal.loading" class="py-10 text-center text-xs text-muted">
                        กำลังโหลดรายชื่อวิชา...
                    </div>
                    <div x-show="!courseModal.loading && courseModal.candidates.length === 0"
                        class="py-10 text-center text-xs text-muted">
                        ไม่พบรายวิชาเพิ่มเติมที่สามารถกำหนดให้อาจารย์ท่านนี้ได้
                    </div>

                    <table x-show="!courseModal.loading && courseModal.candidates.length > 0" class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-border text-muted font-semibold bg-canvas/50">
                                <th class="py-2 px-2 w-8">
                                    <input type="checkbox" @change="toggleAllCandidateCourses($event)"
                                        :checked="courseModal.candidates.length > 0 && courseModal.candidates.every((c) => courseModal.selectedIds.includes(c.id))"
                                        class="rounded border-border-strong text-primary cursor-pointer">
                                </th>
                                <th class="py-2 px-2">รหัสวิชา</th>
                                <th class="py-2 px-2">ชื่อรายวิชา</th>
                                <th class="py-2 px-2 text-center">หลักสูตร</th>
                                <th class="py-2 px-2">ทักษะ / ผู้สอนปัจจุบัน</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/50">
                            <template x-for="c in courseModal.candidates" :key="c.id">
                                <tr class="hover:bg-canvas/50 cursor-pointer align-middle"
                                    @click="toggleCandidateCourse(c.id)">
                                    <td class="py-2.5 px-2" @click.stop>
                                        <input type="checkbox" :value="c.id"
                                            :checked="courseModal.selectedIds.includes(c.id)"
                                            @change="toggleCandidateCourse(c.id)"
                                            class="rounded border-border-strong text-primary cursor-pointer">
                                    </td>
                                    <td class="py-2.5 px-2 font-mono font-bold text-primary whitespace-nowrap" x-text="c.course_code"></td>
                                    <td class="py-2.5 px-2">
                                        <p class="font-semibold text-foreground" x-text="c.name_th"></p>
                                        <p class="text-[11px] text-muted" x-text="c.name_en"></p>
                                    </td>
                                    <td class="py-2.5 px-2 text-center font-mono whitespace-nowrap" x-text="c.curriculum_year"></td>
                                    <td class="py-2.5 px-2">
                                        <div class="flex flex-wrap gap-1 mb-1">
                                            <template x-for="sk in c.skills" :key="sk.code">
                                                <span class="px-1.5 py-0.5 rounded bg-neon-lavender text-neon-lavender-text text-[10px] font-mono font-bold"
                                                    x-text="sk.code + ' L' + sk.level_cap"></span>
                                            </template>
                                        </div>
                                        <span class="text-[10px] text-muted"
                                            x-text="c.instructors_count > 0 ? 'มีผู้สอนอยู่แล้ว ' + c.instructors_count + ' ท่าน' : 'ยังไม่มีผู้สอน'"></span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-border flex items-center justify-end gap-2.5 bg-canvas/30">
                    <button type="button" @click="courseModal.open = false"
                        class="px-5 py-2 rounded-full border border-border text-xs font-semibold text-muted hover:text-foreground hover:bg-canvas cursor-pointer">
                        ยกเลิก
                    </button>
                    <button type="button" :disabled="courseModal.selectedIds.length === 0"
                        @click="promptAddCourses()"
                        class="px-5 py-2 rounded-full bg-primary hover:bg-primary-hover disabled:bg-muted/40 disabled:cursor-not-allowed text-white text-xs font-semibold shadow-xs cursor-pointer">
                        เพิ่มรายวิชาที่เลือก (<span x-text="courseModal.selectedIds.length"></span>)
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal 2: เพิ่มนักศึกษาในที่ปรึกษา (Multi-select Advisee Modal) --}}
        <div x-show="adviseeModal.open" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div @click.outside="adviseeModal.open = false"
                class="bg-surface rounded-2xl border border-border w-full max-w-4xl max-h-[85vh] flex flex-col shadow-soft-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-foreground">เพิ่มนักศึกษาเข้าในที่ปรึกษาของ {{ $faculty->name }}</h3>
                        <p class="text-xs text-muted mt-0.5">ค้นหาและเลือกนักศึกษาได้หลายคนพร้อมกัน (หากเลือกนักศึกษาที่มีอาจารย์เดิมอยู่แล้ว ระบบจะโอนย้ายมาให้อาจารย์ท่านนี้)</p>
                    </div>
                    <button type="button" @click="adviseeModal.open = false"
                        class="p-1.5 rounded-full text-muted hover:text-foreground hover:bg-canvas transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-4 border-b border-border bg-canvas/40 grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                    <div class="md:col-span-4">
                        <input type="text" x-model="adviseeModal.search" @input.debounce.300ms="fetchCandidateAdvisees()"
                            placeholder="ค้นหารหัส นศ. / ชื่อ / อีเมล..."
                            class="w-full rounded-xl border border-border bg-surface px-3 py-2 text-xs text-foreground focus:outline-none focus:border-primary">
                    </div>
                    <div class="md:col-span-2">
                        <select x-model="adviseeModal.yearLevel" @change="fetchCandidateAdvisees()"
                            class="w-full rounded-xl border border-border bg-surface px-2.5 py-2 text-xs text-foreground focus:outline-none focus:border-primary">
                            <option value="">ทุกชั้นปี</option>
                            <option value="1">ปี 1</option>
                            <option value="2">ปี 2</option>
                            <option value="3">ปี 3</option>
                            <option value="4">ปี 4</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <select x-model="adviseeModal.section" @change="fetchCandidateAdvisees()"
                            class="w-full rounded-xl border border-border bg-surface px-2.5 py-2 text-xs text-foreground focus:outline-none focus:border-primary">
                            <option value="">ทุกหมู่เรียน</option>
                            <option value="__none__">ยังไม่ระบุ</option>
                            @foreach ($sections as $sectionOption)
                                <option value="{{ $sectionOption }}">หมู่ {{ $sectionOption }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-4 flex items-center justify-between gap-2">
                        <label class="inline-flex items-center gap-2 text-xs text-foreground cursor-pointer">
                            <input type="checkbox" x-model="adviseeModal.onlyUnassigned" @change="fetchCandidateAdvisees()"
                                class="rounded border-border-strong text-primary cursor-pointer">
                            <span>เฉพาะที่ยังไม่มีที่ปรึกษา</span>
                        </label>
                        <span class="text-xs font-semibold text-primary shrink-0">
                            เลือก <span x-text="adviseeModal.selectedIds.length"></span>
                        </span>
                    </div>
                </div>

                <div class="p-5 overflow-y-auto flex-1">
                    <div x-show="adviseeModal.loading" class="py-10 text-center text-xs text-muted">
                        กำลังโหลดรายชื่อนักศึกษา...
                    </div>
                    <div x-show="!adviseeModal.loading && adviseeModal.candidates.length === 0"
                        class="py-10 text-center text-xs text-muted">
                        ไม่พบนักศึกษาที่ตรงกับเงื่อนไข
                    </div>

                    <table x-show="!adviseeModal.loading && adviseeModal.candidates.length > 0" class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-border text-muted font-semibold bg-canvas/50">
                                <th class="py-2 px-2 w-8">
                                    <input type="checkbox" @change="toggleAllCandidateAdvisees($event)"
                                        :checked="adviseeModal.candidates.length > 0 && adviseeModal.candidates.every((s) => adviseeModal.selectedIds.includes(s.id))"
                                        class="rounded border-border-strong text-primary cursor-pointer">
                                </th>
                                <th class="py-2 px-2">รหัสนักศึกษา</th>
                                <th class="py-2 px-2">ชื่อ-นามสกุล</th>
                                <th class="py-2 px-2 text-center">ชั้นปี / หมู่เรียน</th>
                                <th class="py-2 px-2">ที่ปรึกษาปัจจุบัน</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/50">
                            <template x-for="st in adviseeModal.candidates" :key="st.id">
                                <tr class="hover:bg-canvas/50 cursor-pointer align-middle"
                                    @click="toggleCandidateAdvisee(st.id)">
                                    <td class="py-2.5 px-2" @click.stop>
                                        <input type="checkbox" :value="st.id"
                                            :checked="adviseeModal.selectedIds.includes(st.id)"
                                            @change="toggleCandidateAdvisee(st.id)"
                                            class="rounded border-border-strong text-primary cursor-pointer">
                                    </td>
                                    <td class="py-2.5 px-2 font-mono font-semibold text-foreground whitespace-nowrap" x-text="st.student_code || '-'"></td>
                                    <td class="py-2.5 px-2">
                                        <p class="font-semibold text-foreground" x-text="st.name"></p>
                                        <p class="text-[11px] font-mono text-muted" x-text="st.email"></p>
                                    </td>
                                    <td class="py-2.5 px-2 text-center whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full bg-neon-cyan text-neon-cyan-text text-[10px] font-semibold"
                                            x-text="'ปี ' + (st.year_level || '-')"></span>
                                        <span x-show="st.section"
                                            class="ml-1 px-2 py-0.5 rounded-full bg-primary-light text-primary text-[10px] font-mono font-semibold"
                                            x-text="'หมู่ ' + st.section"></span>
                                    </td>
                                    <td class="py-2.5 px-2">
                                        <span x-show="st.advisor_name"
                                            class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-semibold"
                                            x-text="'เดิม: ' + st.advisor_name"></span>
                                        <span x-show="!st.advisor_name"
                                            class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                            ยังไม่มีที่ปรึกษา
                                        </span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-border flex items-center justify-end gap-2.5 bg-canvas/30">
                    <button type="button" @click="adviseeModal.open = false"
                        class="px-5 py-2 rounded-full border border-border text-xs font-semibold text-muted hover:text-foreground hover:bg-canvas cursor-pointer">
                        ยกเลิก
                    </button>
                    <button type="button" :disabled="adviseeModal.selectedIds.length === 0"
                        @click="promptAddAdvisees()"
                        class="px-5 py-2 rounded-full bg-primary hover:bg-primary-hover disabled:bg-muted/40 disabled:cursor-not-allowed text-white text-xs font-semibold shadow-xs cursor-pointer">
                        เพิ่มนักศึกษาที่เลือก (<span x-text="adviseeModal.selectedIds.length"></span>)
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal 3: โอนย้ายนักศึกษาไปยังอาจารย์ท่านอื่น --}}
        <div x-show="transferModal.open" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div @click.outside="transferModal.open = false"
                class="bg-surface rounded-2xl border border-border w-full max-w-lg p-6 shadow-soft-lg space-y-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-secondary-light text-amber-900">
                            Transfer Advisees
                        </span>
                        <h3 class="text-lg font-bold text-foreground mt-1.5">
                            โอนย้ายนักศึกษาไปอาจารย์ท่านอื่น
                        </h3>
                        <p class="text-xs text-muted mt-0.5">
                            กำลังเลือกนักศึกษาจำนวน <strong class="text-primary" x-text="transferModal.studentIds.length"></strong> คน
                        </p>
                    </div>
                    <button type="button" @click="transferModal.open = false"
                        class="p-1.5 rounded-full text-muted hover:text-foreground hover:bg-canvas transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-foreground">
                        เลือกอาจารย์ที่ปรึกษาปลายทาง (พิมพ์ค้นหาชื่อหรืออีเมล)
                    </label>
                    <x-admin.advisor-searchable-select
                        model="transferModal.targetAdvisorId"
                        advisorsVar="otherAdvisors"
                        clearLabel="กรุณาเลือกอาจารย์ปลายทาง..." />
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" @click="transferModal.open = false"
                        class="px-5 py-2.5 rounded-full border border-border text-xs font-semibold text-muted hover:text-foreground hover:bg-canvas cursor-pointer">
                        ยกเลิก
                    </button>
                    <button type="button" @click="promptConfirmTransfer()"
                        class="px-5 py-2.5 rounded-full bg-primary hover:bg-primary-hover text-white text-xs font-semibold shadow-xs cursor-pointer">
                        ดำเนินการต่อ
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal 4: Confirmation Modal กลาง --}}
        <div x-show="confirmModal.open" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div @click.outside="!confirmModal.submitting && (confirmModal.open = false)"
                class="bg-surface rounded-2xl border border-border w-full max-w-md p-6 shadow-soft-lg space-y-4">
                <div class="flex items-start gap-3">
                    <div :class="confirmModal.isDanger ? 'bg-neon-rose text-neon-rose-text' : 'bg-primary-light text-primary'"
                        class="w-10 h-10 rounded-2xl flex items-center justify-center shrink-0">
                        <template x-if="confirmModal.isDanger">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </template>
                        <template x-if="!confirmModal.isDanger">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </template>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-foreground" x-text="confirmModal.title"></h3>
                        <p class="text-xs text-muted mt-1 leading-relaxed" x-text="confirmModal.message"></p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" :disabled="confirmModal.submitting" @click="confirmModal.open = false"
                        class="px-5 py-2.5 rounded-full border border-border text-xs font-semibold text-muted hover:text-foreground hover:bg-canvas transition-colors disabled:opacity-50 cursor-pointer">
                        ยกเลิก
                    </button>
                    <button type="button" :disabled="confirmModal.submitting" @click="executeConfirmedAction()"
                        :class="confirmModal.isDanger ? 'bg-rose-600 hover:bg-rose-700' : 'bg-primary hover:bg-primary-hover'"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-white text-xs font-semibold transition-colors shadow-xs disabled:opacity-60 cursor-pointer">
                        <svg x-show="confirmModal.submitting" x-cloak class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span x-text="confirmModal.submitting ? 'กำลังบันทึก...' : confirmModal.confirmText"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function facultyDetailManager(config) {
            return {
                faculty: config.faculty,
                courses: config.courses || [],
                advisees: config.advisees || [],
                otherAdvisors: config.otherAdvisors || [],
                csrfToken: config.csrfToken,
                candidateCoursesUrl: config.candidateCoursesUrl,
                addCoursesUrl: config.addCoursesUrl,
                removeCoursesUrl: config.removeCoursesUrl,
                candidateAdviseesUrl: config.candidateAdviseesUrl,
                addAdviseesUrl: config.addAdviseesUrl,
                manageAdviseesUrl: config.manageAdviseesUrl,

                selectedCourseIds: [],
                selectedAdviseeIds: [],

                adviseeFilter: {
                    search: '',
                    yearLevel: '',
                    section: '',
                },

                courseModal: {
                    open: false,
                    loading: false,
                    search: '',
                    candidates: [],
                    selectedIds: [],
                },

                adviseeModal: {
                    open: false,
                    loading: false,
                    search: '',
                    yearLevel: '',
                    section: '',
                    onlyUnassigned: true,
                    candidates: [],
                    selectedIds: [],
                },

                transferModal: {
                    open: false,
                    studentIds: [],
                    targetAdvisorId: null,
                },

                confirmModal: {
                    open: false,
                    submitting: false,
                    isDanger: false,
                    action: null,
                    title: '',
                    message: '',
                    confirmText: 'ยืนยัน',
                    payload: null,
                },

                notify(type, message, title = null) {
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { type, message, title }
                    }));
                },

                filteredAdvisees() {
                    const kw = this.adviseeFilter.search.trim().toLowerCase();
                    const yr = this.adviseeFilter.yearLevel;
                    const sec = this.adviseeFilter.section;

                    return this.advisees.filter((st) => {
                        if (kw !== '') {
                            const matched = (st.student_code || '').toLowerCase().includes(kw)
                                || (st.name || '').toLowerCase().includes(kw)
                                || (st.email || '').toLowerCase().includes(kw);
                            if (!matched) return false;
                        }
                        if (yr !== '' && String(st.year_level || '') !== yr) return false;
                        if (sec === '__none__' && (st.section || '') !== '') return false;
                        if (sec !== '' && sec !== '__none__' && String(st.section || '') !== sec) return false;
                        return true;
                    });
                },

                toggleCourseSelection(id) {
                    this.selectedCourseIds = this.selectedCourseIds.includes(id)
                        ? this.selectedCourseIds.filter((item) => item !== id)
                        : [...this.selectedCourseIds, id];
                },

                toggleAllCourses(event) {
                    this.selectedCourseIds = event.target.checked
                        ? this.courses.map((c) => c.id)
                        : [];
                },

                toggleAdviseeSelection(id) {
                    this.selectedAdviseeIds = this.selectedAdviseeIds.includes(id)
                        ? this.selectedAdviseeIds.filter((item) => item !== id)
                        : [...this.selectedAdviseeIds, id];
                },

                toggleAllAdvisees(event) {
                    const visible = this.filteredAdvisees();
                    this.selectedAdviseeIds = event.target.checked
                        ? visible.map((s) => s.id)
                        : [];
                },

                async openAddCourseModal() {
                    this.courseModal.open = true;
                    this.courseModal.search = '';
                    this.courseModal.selectedIds = [];
                    await this.fetchCandidateCourses();
                },

                async fetchCandidateCourses() {
                    this.courseModal.loading = true;
                    try {
                        const params = new URLSearchParams();
                        if (this.courseModal.search.trim() !== '') {
                            params.set('search', this.courseModal.search.trim());
                        }
                        const response = await fetch(`${this.candidateCoursesUrl}?${params.toString()}`, {
                            headers: { 'Accept': 'application/json' },
                        });
                        const data = await response.json();
                        this.courseModal.candidates = data.candidates || [];
                    } catch (error) {
                        this.notify('error', 'ไม่สามารถโหลดรายวิชาได้');
                    } finally {
                        this.courseModal.loading = false;
                    }
                },

                toggleCandidateCourse(id) {
                    this.courseModal.selectedIds = this.courseModal.selectedIds.includes(id)
                        ? this.courseModal.selectedIds.filter((item) => item !== id)
                        : [...this.courseModal.selectedIds, id];
                },

                toggleAllCandidateCourses(event) {
                    this.courseModal.selectedIds = event.target.checked
                        ? this.courseModal.candidates.map((c) => c.id)
                        : [];
                },

                promptAddCourses() {
                    this.confirmModal = {
                        open: true,
                        submitting: false,
                        isDanger: false,
                        action: 'add_courses',
                        title: 'ยืนยันการเพิ่มรายวิชาที่สอน',
                        message: `ต้องการเพิ่มรายวิชาจำนวน ${this.courseModal.selectedIds.length} วิชา ให้อาจารย์ ${this.faculty.name} ใช่หรือไม่?`,
                        confirmText: 'ยืนยันเพิ่มวิชา',
                        payload: { courseIds: [...this.courseModal.selectedIds] },
                    };
                },

                promptRemoveCourses(courseIds) {
                    this.confirmModal = {
                        open: true,
                        submitting: false,
                        isDanger: true,
                        action: 'remove_courses',
                        title: 'ยืนยันการถอดรายวิชาที่สอน',
                        message: `ต้องการถอดรายวิชาจำนวน ${courseIds.length} วิชา ออกจากการสอนของอาจารย์ ${this.faculty.name} ใช่หรือไม่?`,
                        confirmText: 'ยืนยันถอดวิชา',
                        payload: { courseIds: [...courseIds] },
                    };
                },

                async openAddAdviseeModal() {
                    this.adviseeModal.open = true;
                    this.adviseeModal.search = '';
                    this.adviseeModal.yearLevel = '';
                    this.adviseeModal.section = '';
                    this.adviseeModal.onlyUnassigned = true;
                    this.adviseeModal.selectedIds = [];
                    await this.fetchCandidateAdvisees();
                },

                async fetchCandidateAdvisees() {
                    this.adviseeModal.loading = true;
                    try {
                        const params = new URLSearchParams();
                        if (this.adviseeModal.search.trim() !== '') params.set('search', this.adviseeModal.search.trim());
                        if (this.adviseeModal.yearLevel !== '') params.set('year_level', this.adviseeModal.yearLevel);
                        if (this.adviseeModal.section !== '') params.set('section', this.adviseeModal.section);
                        params.set('only_unassigned', this.adviseeModal.onlyUnassigned ? '1' : '0');

                        const response = await fetch(`${this.candidateAdviseesUrl}?${params.toString()}`, {
                            headers: { 'Accept': 'application/json' },
                        });
                        const data = await response.json();
                        this.adviseeModal.candidates = data.candidates || [];
                    } catch (error) {
                        this.notify('error', 'ไม่สามารถโหลดรายชื่อนักศึกษาได้');
                    } finally {
                        this.adviseeModal.loading = false;
                    }
                },

                toggleCandidateAdvisee(id) {
                    this.adviseeModal.selectedIds = this.adviseeModal.selectedIds.includes(id)
                        ? this.adviseeModal.selectedIds.filter((item) => item !== id)
                        : [...this.adviseeModal.selectedIds, id];
                },

                toggleAllCandidateAdvisees(event) {
                    this.adviseeModal.selectedIds = event.target.checked
                        ? this.adviseeModal.candidates.map((s) => s.id)
                        : [];
                },

                promptAddAdvisees() {
                    const selected = this.adviseeModal.candidates.filter((s) => this.adviseeModal.selectedIds.includes(s.id));
                    const transferCount = selected.filter((s) => s.advisor_id !== null).length;
                    const unassignedCount = selected.length - transferCount;

                    const detail = transferCount > 0
                        ? ` (ยังไม่มีที่ปรึกษา ${unassignedCount} คน และย้ายมาจากอาจารย์เดิม ${transferCount} คน)`
                        : '';

                    this.confirmModal = {
                        open: true,
                        submitting: false,
                        isDanger: false,
                        action: 'add_advisees',
                        title: 'ยืนยันการเพิ่มนักศึกษาในที่ปรึกษา',
                        message: `ต้องการเพิ่มนักศึกษาจำนวน ${selected.length} คน${detail} เข้าสู่ความดูแลของ ${this.faculty.name} ใช่หรือไม่?`,
                        confirmText: 'ยืนยันเพิ่มนักศึกษา',
                        payload: { studentIds: [...this.adviseeModal.selectedIds] },
                    };
                },

                openTransferModal(studentIds) {
                    if (this.otherAdvisors.length === 0) {
                        this.notify('error', 'ยังไม่มีอาจารย์ท่านอื่นที่ใช้งานอยู่ในระบบสำหรับโอนย้าย');
                        return;
                    }
                    this.transferModal = {
                        open: true,
                        studentIds: [...studentIds],
                        targetAdvisorId: null,
                    };
                },

                promptConfirmTransfer() {
                    if (!this.transferModal.targetAdvisorId) {
                        this.notify('error', 'กรุณาเลือกอาจารย์ที่ปรึกษาปลายทางก่อนดำเนินการ');
                        return;
                    }
                    const target = this.otherAdvisors.find((a) => Number(a.id) === Number(this.transferModal.targetAdvisorId));
                    const targetName = target ? target.name : 'อาจารย์ที่เลือก';

                    this.confirmModal = {
                        open: true,
                        submitting: false,
                        isDanger: false,
                        action: 'transfer_advisees',
                        title: 'ยืนยันการโอนย้ายนักศึกษาในที่ปรึกษา',
                        message: `ต้องการโอนย้ายนักศึกษาจำนวน ${this.transferModal.studentIds.length} คน ไปยังอาจารย์ "${targetName}" ใช่หรือไม่?`,
                        confirmText: 'ยืนยันโอนย้าย',
                        payload: {
                            studentIds: [...this.transferModal.studentIds],
                            targetAdvisorId: Number(this.transferModal.targetAdvisorId),
                        },
                    };
                },

                promptDetachAdvisees(studentIds) {
                    this.confirmModal = {
                        open: true,
                        submitting: false,
                        isDanger: true,
                        action: 'detach_advisees',
                        title: 'ยืนยันการถอดนักศึกษาจากที่ปรึกษา',
                        message: `ต้องการถอดนักศึกษาจำนวน ${studentIds.length} คน ออกจากที่ปรึกษาของ ${this.faculty.name} (สถานะจะเป็นยังไม่ระบุที่ปรึกษา) ใช่หรือไม่?`,
                        confirmText: 'ยืนยันถอดออก',
                        payload: {
                            studentIds: [...studentIds],
                            targetAdvisorId: null,
                        },
                    };
                },

                async executeConfirmedAction() {
                    if (this.confirmModal.submitting) return;
                    this.confirmModal.submitting = true;

                    try {
                        const action = this.confirmModal.action;
                        const payload = this.confirmModal.payload || {};

                        if (action === 'add_courses') {
                            await this.postJson(this.addCoursesUrl, { course_ids: payload.courseIds }, (data) => {
                                this.courses = data.courses || [];
                                this.courseModal.open = false;
                            });
                        } else if (action === 'remove_courses') {
                            await this.postJson(this.removeCoursesUrl, { course_ids: payload.courseIds }, (data) => {
                                this.courses = data.courses || [];
                                this.selectedCourseIds = [];
                            });
                        } else if (action === 'add_advisees') {
                            await this.postJson(this.addAdviseesUrl, { student_ids: payload.studentIds }, (data) => {
                                this.advisees = data.advisees || [];
                                this.adviseeModal.open = false;
                            });
                        } else if (action === 'transfer_advisees' || action === 'detach_advisees') {
                            await this.postJson(this.manageAdviseesUrl, {
                                student_ids: payload.studentIds,
                                target_advisor_id: payload.targetAdvisorId,
                            }, (data) => {
                                this.advisees = data.advisees || [];
                                this.selectedAdviseeIds = [];
                                this.transferModal.open = false;
                            });
                        }
                    } catch (error) {
                        this.confirmModal.open = false;
                        this.notify('error', error?.message || 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์');
                    } finally {
                        this.confirmModal.submitting = false;
                    }
                },

                async postJson(url, body, onSuccess) {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                        },
                        body: JSON.stringify(body),
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        this.confirmModal.open = false;
                        this.notify('error', data.message || 'ไม่สามารถดำเนินการได้');
                        return;
                    }

                    onSuccess(data);
                    this.confirmModal.open = false;
                    this.notify('success', data.message);
                },
            };
        }
    </script>

</x-layouts.admin>
