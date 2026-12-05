{{-- ส่วนประกอบแบบใช้ซ้ำสำหรับฟอร์มอัปโหลดไฟล์ CSV และ Dropzone (F01) --}}
@props([
    'title',
    'subtitle',
    'dropzoneTitle',
    'templateRoute',
    'previewRoute',
    'fileRef' => 'csvFile',
    'type' => null,
])

<div class="lg:col-span-2 bg-surface rounded-2xl border border-border p-6 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div>
            <h2 class="text-base font-bold text-foreground">{{ $title }}</h2>
            <p class="text-xs text-muted mt-0.5">{{ $subtitle }}</p>
        </div>

        <a href="{{ $templateRoute }}"
            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-medium bg-primary-light text-primary hover:bg-primary-hover hover:text-white transition-colors shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            <span>ดาวน์โหลดไฟล์ตัวอย่าง CSV</span>
        </a>
    </div>

    <form action="{{ $previewRoute }}" method="POST" enctype="multipart/form-data"
        x-data="csvUploadHandler()" @submit="startUpload($event)" @pageshow.window="resetUploadState()" class="space-y-4">
        @csrf
        @if ($type)
            <input type="hidden" name="type" value="{{ $type }}">
        @endif

        {{-- Dropzone Area --}}
        <div @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @drop.prevent="onDrop($event, $refs.{{ $fileRef }})"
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
                <p class="text-sm font-semibold text-foreground mb-1">{{ $dropzoneTitle }}</p>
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
                    <button type="button" @click="$refs.{{ $fileRef }}.click()"
                        class="text-xs font-semibold text-primary hover:text-primary-hover px-3 py-1.5 rounded-full bg-surface border border-border hover:border-primary/40 transition-colors cursor-pointer">
                        เปลี่ยนไฟล์
                    </button>
                    <button type="button" @click="clearFile($refs.{{ $fileRef }})"
                        class="text-xs font-medium text-muted hover:text-rose-500 px-3 py-1.5 rounded-full hover:bg-rose-50 transition-colors cursor-pointer">
                        ล้างไฟล์
                    </button>
                </div>
            </div>

            <input x-ref="{{ $fileRef }}" type="file" name="file" accept=".csv,text/csv" required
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

@once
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
@endonce
