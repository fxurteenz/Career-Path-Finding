<x-layouts.admin title="นำเข้าบัญชีผู้ใช้งาน (F01)">

    {{-- ส่วนหัวของหน้า --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary">F01</span>
                <span class="text-xs text-muted">User Provisioning & Local Auth</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                นำเข้าบัญชีผู้ใช้งานผ่านไฟล์ CSV
            </h1>
            <p class="text-muted text-sm mt-1">
                นำเข้ารายชื่อนักศึกษาและอาจารย์เข้าสู่ระบบแบบกลุ่ม พร้อมสร้างรหัสผ่านเริ่มต้นอัตโนมัติ
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
            class="text-xs font-semibold text-muted hover:text-foreground inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border bg-surface hover:bg-canvas transition-colors">
            &larr; กลับหน้าแดชบอร์ด
        </a>
    </div>

    {{-- แท็บสลับประเภทบัญชี (Alpine.js) --}}
    <div x-data="{ activeTab: 'student' }" class="space-y-6">

        {{-- ตัวเลือกแท็บ --}}
        <div class="flex items-center gap-2 p-1.5 bg-surface rounded-2xl border border-border max-w-md shadow-xs">
            <button type="button" @click="activeTab = 'student'"
                :class="activeTab === 'student' ? 'bg-primary text-white shadow-xs font-semibold' : 'text-muted hover:text-foreground'"
                class="flex-1 py-2.5 text-xs rounded-xl transition-all text-center flex items-center justify-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span>บัญชีนักศึกษา (Students)</span>
            </button>

            <button type="button" @click="activeTab = 'faculty'"
                :class="activeTab === 'faculty' ? 'bg-primary text-white shadow-xs font-semibold' : 'text-muted hover:text-foreground'"
                class="flex-1 py-2.5 text-xs rounded-xl transition-all text-center flex items-center justify-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <span>บัญชีอาจารย์ (Faculty)</span>
            </button>
        </div>

        {{-- แท็บ 1: นำเข้านักศึกษา --}}
        <div x-show="activeTab === 'student'" x-cloak class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- ฟอร์มอัปโหลดไฟล์ --}}
            <div class="lg:col-span-2 bg-surface rounded-2xl border border-border p-6 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-foreground">อัปโหลดไฟล์ CSV รายชื่อนักศึกษา</h2>
                        <p class="text-xs text-muted mt-0.5">ระบบจะสร้างบัญชีผู้ใช้และโปรไฟล์นักศึกษาให้อัตโนมัติ</p>
                    </div>

                    <a href="{{ route('admin.users.import.template', 'student') }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-medium bg-primary-light text-primary hover:bg-primary-hover hover:text-white transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>ดาวน์โหลดไฟล์ตัวอย่าง CSV</span>
                    </a>
                </div>

                <form action="{{ route('admin.users.import.preview') }}" method="POST" enctype="multipart/form-data"
                    x-data="csvUploadHandler()" @submit="startUpload($event)" @pageshow.window="resetUploadState()" class="space-y-4">
                    @csrf
                    <input type="hidden" name="type" value="student">

                    {{-- Dropzone Area --}}
                    <div @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="onDrop($event, $refs.studentFile)"
                        :class="isDragging
                            ? 'border-primary bg-primary-light/30'
                            : (fileName !== ''
                                ? (fileError !== '' ? 'border-rose-300 bg-rose-50/30' : 'border-emerald-400 bg-emerald-50/30')
                                : 'border-border hover:border-primary/50 bg-canvas/30 hover:bg-canvas/60')"
                        class="border-2 border-dashed rounded-2xl p-8 text-center transition-all">
                        <div x-show="fileName === ''">
                            <svg class="w-12 h-12 mx-auto text-primary/60 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="text-sm font-semibold text-foreground mb-1">เลือกหรือลากไฟล์ CSV รายชื่อนักศึกษามาวางที่นี่</p>
                            <p class="text-xs text-muted mb-4">รองรับไฟล์นามสกุล .csv ขนาดไม่เกิน 5 MB (เข้ารหัส UTF-8)</p>
                        </div>

                        {{-- แสดงไฟล์ที่เลือกภายในกล่อง Dropzone --}}
                        <div x-show="fileName !== ''" x-cloak class="flex flex-col items-center gap-3">
                            <span :class="fileError !== '' ? 'bg-rose-100 text-rose-600' : 'bg-emerald-100 text-emerald-600'"
                                class="w-12 h-12 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </span>
                            <div class="max-w-full">
                                <p class="text-sm font-bold text-foreground truncate" x-text="fileName"></p>
                                <p class="text-xs text-muted mt-0.5">
                                    ขนาดไฟล์: <span class="font-mono" x-text="fileSize"></span>
                                    <span x-show="!fileError" class="ml-2 text-emerald-600 font-semibold">&bull; พร้อมโหลดเข้าสู่ระบบ</span>
                                </p>
                            </div>
                            <div x-show="!isUploading" class="flex items-center gap-2 mt-1">
                                <button type="button" @click="$refs.studentFile.click()"
                                    class="text-xs font-semibold text-primary hover:text-primary-hover px-3 py-1.5 rounded-full bg-surface border border-border hover:border-primary/40 transition-colors cursor-pointer">
                                    เปลี่ยนไฟล์
                                </button>
                                <button type="button" @click="clearFile($refs.studentFile)"
                                    class="text-xs font-medium text-muted hover:text-rose-500 px-3 py-1.5 rounded-full hover:bg-rose-50 transition-colors cursor-pointer">
                                    ล้างไฟล์
                                </button>
                            </div>
                        </div>

                        <input x-ref="studentFile" type="file" name="file" accept=".csv,text/csv" required
                            @change="onFileChange($event)"
                            :class="[isUploading ? 'pointer-events-none opacity-50' : '', fileName !== '' ? 'sr-only' : '']"
                            class="text-xs text-muted file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-hover cursor-pointer">
                    </div>

                    <p x-show="fileError !== ''" x-cloak x-text="fileError" class="text-xs text-rose-500 font-medium"></p>

                    {{-- แถบแสดงสถานะการโหลดไฟล์เข้าตัวโปรแกรม --}}
                    <div x-show="isUploading" x-cloak class="p-4 rounded-xl bg-primary-light/40 border border-primary/20 space-y-2.5">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2 font-semibold text-primary">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span x-text="uploadStatusText"></span>
                            </div>
                            <span class="font-mono font-bold text-primary" x-text="uploadProgress + '%'"></span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-surface overflow-hidden border border-primary/15">
                            <div class="h-full bg-primary rounded-full transition-all duration-300"
                                :class="{
                                    'w-1/6': uploadProgress < 30,
                                    'w-2/5': uploadProgress >= 30 && uploadProgress < 60,
                                    'w-3/4': uploadProgress >= 60 && uploadProgress < 85,
                                    'w-11/12': uploadProgress >= 85
                                }"></div>
                        </div>
                    </div>

                    @error('file')
                        <p class="text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            :disabled="isUploading || fileName === '' || fileError !== ''"
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary hover:bg-primary-hover disabled:bg-muted/40 disabled:cursor-not-allowed text-white text-xs font-semibold transition-colors shadow-sm cursor-pointer">
                            <svg x-show="isUploading" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span x-text="isUploading ? 'กำลังโหลดไฟล์และตรวจสอบ...' : 'ตรวจสอบข้อมูล (Preview)'"></span>
                            <svg x-show="!isUploading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            {{-- กล่องคำอธิบายสเปกคอลัมน์ --}}
            <div class="space-y-4">
                <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs text-xs">
                    <h3 class="font-bold text-foreground mb-3 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                        โครงสร้างคอลัมน์ของนักศึกษา
                    </h3>
                    <ul class="space-y-2 text-muted">
                        <li class="flex items-start gap-2">
                            <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-primary">student_code</code>
                            <span>รหัสนักศึกษา 12 หลัก (ไม่ซ้ำ) <strong>ใช้เป็นรหัสผ่านเริ่มต้น</strong></span>
                        </li>
                        <li class="flex items-start gap-2">
                            <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-foreground">first_name</code>
                            <span>ชื่อจริงภาษาไทย (ชื่อ+นามสกุลต้องไม่ซ้ำ)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-foreground">last_name</code>
                            <span>นามสกุลภาษาไทย (ชื่อ+นามสกุลต้องไม่ซ้ำ)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-foreground">email</code>
                            <span>อีเมลมหาวิทยาลัย (ไม่ซ้ำ)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-muted">program_name</code>
                            <span>สาขาวิชา (เช่น เทคโนโลยีสารสนเทศ)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-muted">year_level</code>
                            <span>ชั้นปี (1, 2, 3, 4)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-muted">section</code>
                            <span>หมู่เรียน (ไม่บังคับ, เช่น 1, 2, 66/1)</span>
                        </li>
                    </ul>
                </div>

                <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200 text-amber-800 text-xs">
                    <p class="font-semibold mb-1">นโยบายรหัสผ่านเริ่มต้น:</p>
                    <p class="leading-relaxed">ระบบจะตั้งรหัสผ่านเริ่มต้นเป็น <strong>รหัสนักศึกษา</strong> ของแต่ละคนโดยอัตโนมัติ ไม่จำเป็นต้องระบุคอลัมน์รหัสผ่านในไฟล์ CSV</p>
                </div>
            </div>
        </div>

        {{-- แท็บ 2: นำเข้าอาจารย์ --}}
        <div x-show="activeTab === 'faculty'" x-cloak class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- ฟอร์มอัปโหลดไฟล์อาจารย์ --}}
            <div class="lg:col-span-2 bg-surface rounded-2xl border border-border p-6 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-foreground">อัปโหลดไฟล์ CSV รายชื่ออาจารย์</h2>
                        <p class="text-xs text-muted mt-0.5">นำเข้าบัญชีอาจารย์ผู้สอน, อาจารย์ที่ปรึกษา, หรือหัวหน้าสาขา</p>
                    </div>

                    <a href="{{ route('admin.users.import.template', 'faculty') }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-medium bg-primary-light text-primary hover:bg-primary-hover hover:text-white transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>ดาวน์โหลดไฟล์ตัวอย่าง CSV</span>
                    </a>
                </div>

                <form action="{{ route('admin.users.import.preview') }}" method="POST" enctype="multipart/form-data"
                    x-data="csvUploadHandler()" @submit="startUpload($event)" @pageshow.window="resetUploadState()" class="space-y-4">
                    @csrf
                    <input type="hidden" name="type" value="faculty">

                    <div @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="onDrop($event, $refs.facultyFile)"
                        :class="isDragging
                            ? 'border-primary bg-primary-light/30'
                            : (fileName !== ''
                                ? (fileError !== '' ? 'border-rose-300 bg-rose-50/30' : 'border-emerald-400 bg-emerald-50/30')
                                : 'border-border hover:border-primary/50 bg-canvas/30 hover:bg-canvas/60')"
                        class="border-2 border-dashed rounded-2xl p-8 text-center transition-all">
                        <div x-show="fileName === ''">
                            <svg class="w-12 h-12 mx-auto text-primary/60 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="text-sm font-semibold text-foreground mb-1">เลือกหรือลากไฟล์ CSV รายชื่ออาจารย์มาวางที่นี่</p>
                            <p class="text-xs text-muted mb-4">รองรับไฟล์นามสกุล .csv ขนาดไม่เกิน 5 MB (เข้ารหัส UTF-8)</p>
                        </div>

                        {{-- แสดงไฟล์ที่เลือกภายในกล่อง Dropzone --}}
                        <div x-show="fileName !== ''" x-cloak class="flex flex-col items-center gap-3">
                            <span :class="fileError !== '' ? 'bg-rose-100 text-rose-600' : 'bg-emerald-100 text-emerald-600'"
                                class="w-12 h-12 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </span>
                            <div class="max-w-full">
                                <p class="text-sm font-bold text-foreground truncate" x-text="fileName"></p>
                                <p class="text-xs text-muted mt-0.5">
                                    ขนาดไฟล์: <span class="font-mono" x-text="fileSize"></span>
                                    <span x-show="!fileError" class="ml-2 text-emerald-600 font-semibold">&bull; พร้อมโหลดเข้าสู่ระบบ</span>
                                </p>
                            </div>
                            <div x-show="!isUploading" class="flex items-center gap-2 mt-1">
                                <button type="button" @click="$refs.facultyFile.click()"
                                    class="text-xs font-semibold text-primary hover:text-primary-hover px-3 py-1.5 rounded-full bg-surface border border-border hover:border-primary/40 transition-colors cursor-pointer">
                                    เปลี่ยนไฟล์
                                </button>
                                <button type="button" @click="clearFile($refs.facultyFile)"
                                    class="text-xs font-medium text-muted hover:text-rose-500 px-3 py-1.5 rounded-full hover:bg-rose-50 transition-colors cursor-pointer">
                                    ล้างไฟล์
                                </button>
                            </div>
                        </div>

                        <input x-ref="facultyFile" type="file" name="file" accept=".csv,text/csv" required
                            @change="onFileChange($event)"
                            :class="[isUploading ? 'pointer-events-none opacity-50' : '', fileName !== '' ? 'sr-only' : '']"
                            class="text-xs text-muted file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-hover cursor-pointer">
                    </div>

                    <p x-show="fileError !== ''" x-cloak x-text="fileError" class="text-xs text-rose-500 font-medium"></p>

                    {{-- แถบแสดงสถานะการโหลดไฟล์เข้าตัวโปรแกรม --}}
                    <div x-show="isUploading" x-cloak class="p-4 rounded-xl bg-primary-light/40 border border-primary/20 space-y-2.5">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2 font-semibold text-primary">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span x-text="uploadStatusText"></span>
                            </div>
                            <span class="font-mono font-bold text-primary" x-text="uploadProgress + '%'"></span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-surface overflow-hidden border border-primary/15">
                            <div class="h-full bg-primary rounded-full transition-all duration-300"
                                :class="{
                                    'w-1/6': uploadProgress < 30,
                                    'w-2/5': uploadProgress >= 30 && uploadProgress < 60,
                                    'w-3/4': uploadProgress >= 60 && uploadProgress < 85,
                                    'w-11/12': uploadProgress >= 85
                                }"></div>
                        </div>
                    </div>

                    @error('file')
                        <p class="text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            :disabled="isUploading || fileName === '' || fileError !== ''"
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary hover:bg-primary-hover disabled:bg-muted/40 disabled:cursor-not-allowed text-white text-xs font-semibold transition-colors shadow-sm cursor-pointer">
                            <svg x-show="isUploading" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span x-text="isUploading ? 'กำลังโหลดไฟล์และตรวจสอบ...' : 'ตรวจสอบข้อมูล (Preview)'"></span>
                            <svg x-show="!isUploading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            {{-- กล่องคำอธิบายสเปกคอลัมน์อาจารย์ --}}
            <div class="space-y-4">
                <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs text-xs">
                    <h3 class="font-bold text-foreground mb-3 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                        โครงสร้างคอลัมน์ของอาจารย์
                    </h3>
                    <ul class="space-y-2 text-muted">
                        <li class="flex items-start gap-2">
                            <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-foreground">first_name</code>
                            <span>ชื่ออาจารย์</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-foreground">last_name</code>
                            <span>นามสกุลอาจารย์</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-foreground">email</code>
                            <span>อีเมลอาจารย์ (ไม่ซ้ำ)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <code class="px-1.5 py-0.5 rounded bg-canvas font-mono text-[11px] text-primary">role</code>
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

    </div>

    {{-- สคริปต์ Alpine.js สำหรับจัดการสถานะการเลือกไฟล์และโหลดไฟล์เข้าโปรแกรม --}}
    <script>
        function csvUploadHandler() {
            return {
                fileName: '',
                fileSize: '',
                fileError: '',
                isDragging: false,
                isUploading: false,
                uploadProgress: 0,
                uploadStatusText: '',
                uploadTimer: null,

                formatBytes(bytes) {
                    if (bytes < 1024) return bytes + ' B';
                    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
                    return (bytes / 1048576).toFixed(2) + ' MB';
                },

                handleFile(file) {
                    this.fileError = '';
                    if (!file) {
                        this.fileName = '';
                        this.fileSize = '';
                        return;
                    }

                    this.fileName = file.name;
                    this.fileSize = this.formatBytes(file.size);

                    if (!file.name.toLowerCase().endsWith('.csv')) {
                        this.fileError = 'ไฟล์ที่เลือกต้องเป็นนามสกุล .csv เท่านั้น';
                        return;
                    }

                    if (file.size > 5 * 1024 * 1024) {
                        this.fileError = 'ขนาดไฟล์ต้องไม่เกิน 5 MB';
                    }
                },

                onFileChange(event) {
                    this.handleFile(event.target.files[0]);
                },

                onDrop(event, inputRef) {
                    this.isDragging = false;
                    const file = event.dataTransfer.files[0];
                    if (!file) return;

                    const dt = new DataTransfer();
                    dt.items.add(file);
                    inputRef.files = dt.files;
                    this.handleFile(file);
                },

                clearFile(inputRef) {
                    inputRef.value = '';
                    this.fileName = '';
                    this.fileSize = '';
                    this.fileError = '';
                },

                resetUploadState() {
                    if (this.uploadTimer) {
                        clearInterval(this.uploadTimer);
                        this.uploadTimer = null;
                    }
                    this.isUploading = false;
                    this.uploadProgress = 0;
                    this.uploadStatusText = '';
                },

                startUpload(event) {
                    if (this.fileName === '' || this.fileError !== '' || this.isUploading) {
                        event.preventDefault();
                        return;
                    }

                    this.isUploading = true;
                    this.uploadProgress = 18;
                    this.uploadStatusText = 'กำลังอัปโหลดไฟล์เข้าสู่โปรแกรม...';

                    this.uploadTimer = setInterval(() => {
                        if (this.uploadProgress < 92) {
                            this.uploadProgress = Math.min(92, this.uploadProgress + 12);
                        }

                        if (this.uploadProgress < 45) {
                            this.uploadStatusText = 'กำลังอัปโหลดไฟล์เข้าสู่โปรแกรม...';
                        } else if (this.uploadProgress < 75) {
                            this.uploadStatusText = 'กำลังอ่านข้อมูลจากไฟล์ CSV...';
                        } else {
                            this.uploadStatusText = 'กำลังตรวจสอบความซ้ำซ้อนของชื่อ-นามสกุลและอีเมล...';
                        }
                    }, 250);
                }
            };
        }
    </script>

</x-layouts.admin>
