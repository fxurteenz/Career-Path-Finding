<x-layouts.admin title="นำเข้าและจัดการรายวิชา (F04)">

    @php
        $createResult = session('course_create_result');
        $hasCreateErrors = $errors->hasAny(['course_code', 'name_th', 'name_en', 'credit', 'curriculum_year', 'prerequisites']);
        $initialResultModal = $createResult !== null || $hasCreateErrors;
        $initialResultStatus = $createResult['status'] ?? ($hasCreateErrors ? 'error' : 'success');
        $initialResultTitle = $createResult['title'] ?? ($hasCreateErrors ? 'เพิ่มรายวิชาไม่สำเร็จ' : '');
        $initialResultMessage = $createResult['message'] ?? ($hasCreateErrors ? implode(' • ', $errors->all()) : '');
    @endphp

    <div x-data="{
            showCreateModal: false,
            showConfirmCreateModal: false,
            showResultModal: {{ $initialResultModal ? 'true' : 'false' }},
            resultStatus: @js($initialResultStatus),
            resultTitle: @js($initialResultTitle),
            resultMessage: @js($initialResultMessage),
            toastVisible: {{ session('toast_success') || session('toast_error') ? 'true' : 'false' }},
            toastType: '{{ session('toast_error') ? 'error' : 'success' }}',
            toastMessage: @js(session('toast_success') ?? session('toast_error') ?? ''),
            form: {
                course_code: @js(old('course_code', '')),
                name_th: @js(old('name_th', '')),
                name_en: @js(old('name_en', '')),
                credit: @js(old('credit', '3')),
                curriculum_year: @js(old('curriculum_year', '2565')),
                prerequisites: @js(old('prerequisites', ''))
            },
            init() {
                if (this.toastVisible) {
                    setTimeout(() => { this.toastVisible = false; }, 5000);
                }
            },
            openConfirmCreate() {
                this.showConfirmCreateModal = true;
            },
            submitCreateForm() {
                this.showConfirmCreateModal = false;
                this.$refs.createCourseForm.submit();
            }
        }">

        {{-- Toast Notification สำหรับผลลัพธ์การทำงาน (เช่น ลบรายวิชา / นำเข้า CSV) --}}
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

        {{-- ส่วนหัวของหน้า --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary">F04</span>
                    <span class="text-xs text-muted">Course Management & CSV Import</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                    นำเข้าและจัดการข้อมูลรายวิชา
                </h1>
                <p class="text-muted text-sm mt-1">
                    นำเข้ารายวิชาและวิชาบังคับก่อนด้วยไฟล์ CSV พร้อมระบบ Pre-validation หรือเพิ่มรายวิชาทีละรายการ
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" @click="showCreateModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold bg-primary text-white hover:bg-primary-hover shadow-xs transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>เพิ่มรายวิชา</span>
                </button>

                <a href="{{ route('admin.dashboard') }}"
                    class="text-xs font-semibold text-muted hover:text-foreground inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full border border-border bg-surface hover:bg-canvas transition-colors">
                    &larr; กลับหน้าแดชบอร์ด
                </a>
            </div>
        </div>

        {{-- ส่วนที่ 1: การนำเข้ารายวิชาด้วยไฟล์ CSV --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="lg:col-span-2 bg-surface rounded-2xl border border-border p-6 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-base font-bold text-foreground">อัปโหลดไฟล์ CSV รายวิชา</h2>
                        <p class="text-xs text-muted mt-0.5">ระบบจะตรวจสอบความถูกต้องล่วงหน้าและแสดงหน้า Preview ก่อนบันทึกจริง</p>
                    </div>

                    <a href="{{ route('admin.courses.template') }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-medium bg-primary-light text-primary hover:bg-primary-hover hover:text-white transition-colors shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>ดาวน์โหลดไฟล์ตัวอย่าง CSV</span>
                    </a>
                </div>

                <form action="{{ route('admin.courses.import.preview') }}" method="POST" enctype="multipart/form-data"
                    x-data="{ fileName: '' }" class="space-y-4">
                    @csrf

                    <label class="block border-2 border-dashed border-border hover:border-primary/60 rounded-2xl p-6 text-center bg-canvas/40 hover:bg-canvas/70 transition-colors cursor-pointer">
                        <input type="file" name="file" accept=".csv,.txt" required
                            @change="fileName = $event.target.files[0]?.name ?? ''"
                            class="hidden">
                        <div class="mx-auto w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-foreground" x-text="fileName !== '' ? fileName : 'คลิกเพื่อเลือกไฟล์ CSV รายวิชา'"></p>
                        <p class="text-xs text-muted mt-1">รองรับไฟล์ .csv หรือ .txt ขนาดไม่เกิน 5 MB (UTF-8)</p>
                    </label>

                    @error('file')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror

                    <div class="flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-semibold bg-primary text-white hover:bg-primary-hover transition-colors shadow-xs cursor-pointer">
                            <span>ตรวจสอบข้อมูล (Preview)</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            {{-- คำแนะนำคอลัมน์ CSV --}}
            <div class="bg-surface rounded-2xl border border-border p-6 shadow-xs">
                <h3 class="text-sm font-bold text-foreground mb-3">โครงสร้างคอลัมน์ในไฟล์ CSV</h3>
                <ul class="space-y-2 text-xs text-muted">
                    <li><code class="font-semibold text-foreground">course_code</code> : รหัสวิชา (ไม่เกิน 20 ตัว, ห้ามซ้ำ)</li>
                    <li><code class="font-semibold text-foreground">name_th</code> : ชื่อวิชาภาษาไทย (ไม่เกิน 150 ตัว)</li>
                    <li><code class="font-semibold text-foreground">name_en</code> : ชื่อวิชาภาษาอังกฤษ (ไม่เกิน 150 ตัว)</li>
                    <li><code class="font-semibold text-foreground">credit</code> : หน่วยกิต (ตัวเลข 1–12)</li>
                    <li><code class="font-semibold text-foreground">prerequisites</code> : รหัสวิชาบังคับก่อน (คั่นด้วย <code>;</code> หรือเว้นว่าง)</li>
                    <li><code class="font-semibold text-foreground">curriculum_year</code> : ปีหลักสูตร เช่น <code>2565</code></li>
                </ul>
                <div class="mt-4 pt-4 border-t border-border text-[11px] text-muted leading-relaxed">
                    การผูกทักษะ IT และอาจารย์ผู้สอน สามารถกำหนดเพิ่มเติมได้ในหน้ารายละเอียดของแต่ละรายวิชาหลังนำเข้าสำเร็จ
                </div>
            </div>
        </div>

        {{-- ส่วนที่ 2: รายการรายวิชาทั้งหมดในระบบ --}}
        <div class="bg-surface rounded-2xl border border-border shadow-xs overflow-hidden">
            <div class="p-6 border-b border-border flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-foreground">รายการรายวิชาในระบบ</h2>
                    <p class="text-xs text-muted mt-0.5">ทั้งหมด {{ $courses->total() }} รายวิชา — กดที่รายวิชาเพื่อดูรายละเอียดและจัดการ</p>
                </div>

                <form action="{{ route('admin.courses.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                    <input type="text" name="search" value="{{ $search }}" placeholder="ค้นหารหัสหรือชื่อวิชา..."
                        class="px-3.5 py-2 rounded-xl border border-border bg-canvas text-xs text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30 w-56">

                    <select name="curriculum_year"
                        class="px-3.5 py-2 rounded-xl border border-border bg-canvas text-xs text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                        <option value="">ทุกปีหลักสูตร</option>
                        @foreach ($curriculumYears as $year)
                            <option value="{{ $year }}" @selected($curriculumYear === $year)>หลักสูตร {{ $year }}</option>
                        @endforeach
                    </select>

                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-foreground text-white text-xs font-semibold hover:opacity-90 transition-opacity cursor-pointer">
                        ค้นหา
                    </button>

                    @if ($search !== '' || $curriculumYear !== '')
                        <a href="{{ route('admin.courses.index') }}"
                            class="px-3 py-2 rounded-xl border border-border text-xs text-muted hover:text-foreground">
                            ล้างค่า
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-canvas/70 border-b border-border text-muted uppercase tracking-wider text-[11px]">
                            <th class="py-3.5 px-5 font-semibold">รหัสวิชา</th>
                            <th class="py-3.5 px-5 font-semibold">ชื่อรายวิชา</th>
                            <th class="py-3.5 px-4 font-semibold text-center">หน่วยกิต</th>
                            <th class="py-3.5 px-4 font-semibold text-center">หลักสูตร</th>
                            <th class="py-3.5 px-4 font-semibold">วิชาบังคับก่อน</th>
                            <th class="py-3.5 px-4 font-semibold text-center">ทักษะ / ผู้สอน</th>
                            <th class="py-3.5 px-5 font-semibold text-right">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($courses as $course)
                            <tr class="hover:bg-canvas/50 transition-colors">
                                <td class="py-3.5 px-5 font-bold text-primary whitespace-nowrap">
                                    <a href="{{ route('admin.courses.show', $course) }}" class="hover:underline">
                                        {{ $course->course_code }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-5">
                                    <a href="{{ route('admin.courses.show', $course) }}" class="font-semibold text-foreground hover:text-primary block">
                                        {{ $course->name_th }}
                                    </a>
                                    <span class="text-[11px] text-muted block mt-0.5">{{ $course->name_en }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-center font-medium">{{ $course->credit }}</td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded-full bg-canvas border border-border text-[11px]">{{ $course->curriculum_year }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-muted">
                                    @if (! empty($course->prerequisites))
                                        {{ implode(', ', $course->prerequisites) }}
                                    @else
                                        <span class="text-muted/60">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-primary/10 text-primary font-medium mr-1">
                                        {{ $course->skills_count }} ทักษะ
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-canvas border border-border text-muted">
                                        {{ $course->instructors_count }} อาจารย์
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.courses.show', $course) }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[11px] font-semibold border border-border bg-surface hover:bg-primary hover:text-white hover:border-primary transition-colors">
                                        <span>ดูรายละเอียด</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-muted">
                                    ไม่พบข้อมูลรายวิชาในระบบ ลองเพิ่มรายวิชาใหม่หรือนำเข้าผ่านไฟล์ CSV
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($courses->hasPages())
                <div class="p-4 border-t border-border">
                    {{ $courses->links() }}
                </div>
            @endif
        </div>

        {{-- Modal 1: ฟอร์มเพิ่มรายวิชาเดี่ยว --}}
        <div x-show="showCreateModal" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div @click.away="showCreateModal = false"
                class="bg-surface rounded-2xl border border-border max-w-lg w-full p-6 shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-foreground">เพิ่มรายวิชาใหม่</h3>
                    <button type="button" @click="showCreateModal = false" class="text-muted hover:text-foreground cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form x-ref="createCourseForm" action="{{ route('admin.courses.store') }}" method="POST"
                    @submit.prevent="openConfirmCreate()" class="space-y-4 text-xs">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-foreground mb-1">รหัสวิชา <span class="text-rose-500">*</span></label>
                            <input type="text" name="course_code" x-model="form.course_code" required maxlength="20" placeholder="เช่น IT301"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </div>
                        <div>
                            <label class="block font-semibold text-foreground mb-1">ปีหลักสูตร <span class="text-rose-500">*</span></label>
                            <input type="text" name="curriculum_year" x-model="form.curriculum_year" required maxlength="10" placeholder="เช่น 2565"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-foreground mb-1">ชื่อวิชา (ภาษาไทย) <span class="text-rose-500">*</span></label>
                        <input type="text" name="name_th" x-model="form.name_th" required maxlength="150"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </div>

                    <div>
                        <label class="block font-semibold text-foreground mb-1">ชื่อวิชา (ภาษาอังกฤษ) <span class="text-rose-500">*</span></label>
                        <input type="text" name="name_en" x-model="form.name_en" required maxlength="150"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-foreground mb-1">หน่วยกิต <span class="text-rose-500">*</span></label>
                            <input type="number" name="credit" x-model="form.credit" required min="1" max="12"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </div>
                        <div>
                            <label class="block font-semibold text-foreground mb-1">วิชาบังคับก่อน (คั่นด้วย ,)</label>
                            <input type="text" name="prerequisites" x-model="form.prerequisites" placeholder="เช่น IT101, IT102"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-border">
                        <button type="button" @click="showCreateModal = false"
                            class="px-4 py-2 rounded-full border border-border text-muted hover:text-foreground cursor-pointer">
                            ยกเลิก
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-full bg-primary text-white font-semibold hover:bg-primary-hover cursor-pointer">
                            บันทึกข้อมูล
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal 2: Modal ยืนยันก่อนเพิ่มรายวิชา --}}
        <div x-show="showConfirmCreateModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div class="bg-surface rounded-2xl border border-border max-w-md w-full p-6 shadow-xl">
                <h3 class="text-base font-bold text-foreground mb-2">ยืนยันการเพิ่มรายวิชา</h3>
                <p class="text-xs text-muted leading-relaxed mb-4">
                    คุณต้องการบันทึกรายวิชา <span class="font-bold text-foreground" x-text="form.course_code"></span>
                    (<span x-text="form.name_th"></span>) เข้าสู่ระบบใช่หรือไม่?
                </p>
                <div class="flex justify-end gap-2 text-xs">
                    <button type="button" @click="showConfirmCreateModal = false"
                        class="px-4 py-2 rounded-full border border-border text-muted hover:text-foreground cursor-pointer">
                        กลับไปแก้ไข
                    </button>
                    <button type="button" @click="submitCreateForm()"
                        class="px-5 py-2 rounded-full bg-primary text-white font-semibold hover:bg-primary-hover cursor-pointer">
                        ยืนยันบันทึก
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal 3: Modal แสดงผลลัพธ์การเพิ่มรายวิชา (สำเร็จ / ล้มเหลว) --}}
        <div x-show="showResultModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div @click.away="showResultModal = false"
                class="bg-surface rounded-2xl border border-border max-w-md w-full p-6 shadow-xl text-center">
                <div class="mx-auto w-12 h-12 rounded-full flex items-center justify-center mb-3"
                    :class="resultStatus === 'success' ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600'">
                    <template x-if="resultStatus === 'success'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </template>
                    <template x-if="resultStatus !== 'success'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </template>
                </div>

                <h3 class="text-base font-bold text-foreground mb-1" x-text="resultTitle"></h3>
                <p class="text-xs text-muted leading-relaxed mb-5" x-text="resultMessage"></p>

                <div class="flex justify-center gap-2 text-xs">
                    <template x-if="resultStatus !== 'success'">
                        <button type="button" @click="showResultModal = false; showCreateModal = true"
                            class="px-4 py-2 rounded-full border border-border text-foreground font-semibold hover:bg-canvas cursor-pointer">
                            แก้ไขข้อมูล
                        </button>
                    </template>
                    <button type="button" @click="showResultModal = false"
                        class="px-5 py-2 rounded-full bg-primary text-white font-semibold hover:bg-primary-hover cursor-pointer">
                        ตกลง
                    </button>
                </div>
            </div>
        </div>

    </div>
</x-layouts.admin>
