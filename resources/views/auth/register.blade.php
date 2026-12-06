<!DOCTYPE html>
<html lang="th" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สร้างบัญชีผู้ใช้ใหม่ - Career Path Finding</title>

    {{-- โหลดฟอนต์ Prompt (สำหรับภาษาไทย) และ Plus Jakarta Sans (สำหรับละติน/ตัวเลข) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Prompt:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-canvas text-foreground font-sans min-h-screen antialiased flex items-center justify-center p-4 sm:p-6 lg:p-10">

    {{-- -------------------------------------------------------------
     * กล่อง Bento กลางหน้าจอ แบ่งเป็น 2 คอลัมน์ภายในกล่องเดียว
     * คอลัมน์ซ้าย: ข้อมูลแบรนด์และ Arcade Showcase (Dark Zinc)
     * คอลัมน์ขวา: ฟอร์มสมัครสมาชิกพร้อม Persona Selector (Light Surface)
     * ----------------------------------------------------------- --}}
    <div class="w-full max-w-5xl bg-surface rounded-2xl border border-border shadow-soft-md overflow-hidden grid grid-cols-1 lg:grid-cols-12"
        x-data="{
            role: '{{ old('role', 'external') }}',
            isSubmitting: false
        }">

        {{-- -------------------------------------------------------------
         * คอลัมน์ซ้าย (Col 5 / 12): Showcase ค่านิยมและเหรียญตรา Bloom's Taxonomy
         * ----------------------------------------------------------- --}}
        <div class="lg:col-span-5 bg-sidebar text-sidebar-text p-6 sm:p-8 lg:p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-sidebar-border">
            <div>
                {{-- ส่วนหัวแบรนด์และป้ายกำกับมาตรฐาน --}}
                <div class="flex items-center justify-between gap-3 mb-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-2xl bg-primary text-white flex items-center justify-center font-bold text-lg shadow-soft-sm group-hover:bg-primary-hover transition-colors">
                            CP
                        </div>
                        <span class="font-bold text-lg text-white tracking-wide">CareerPath</span>
                    </a>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-primary/20 text-neon-lavender border border-primary/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                        Bloom's Taxonomy
                    </span>
                </div>

                {{-- หัวข้อหลักและข้อความอธิบายคุณค่า --}}
                <div class="space-y-2">
                    <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight leading-snug">
                        ยกระดับทักษะไอทีสู่อาชีพในฝัน ด้วยกรอบวัดระดับ Bloom's Taxonomy
                    </h1>
                    <p class="text-sidebar-muted text-xs sm:text-sm leading-relaxed">
                        วัดระดับสมรรถนะทักษะ (Skill Measurement) ผ่านผลการเรียนและหลักฐานจริง พร้อมจับคู่ 5 ตำแหน่งงานไอทีเป้าหมาย
                    </p>
                </div>

                {{-- Bento Mini Showcase: เหรียญตราทักษะและบทบาทเป้าหมาย --}}
                <div class="mt-6 p-4 rounded-xl bg-sidebar-surface border border-sidebar-border space-y-3">
                    <div class="flex items-center justify-between text-xs text-sidebar-muted font-medium">
                        <span>ระดับสมรรถนะ Bloom (Levels 1–4)</span>
                        <span class="text-neon-cyan">ระบบสะสมหลักฐาน</span>
                    </div>

                    {{-- 4 Bloom Level Badges Grid --}}
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div class="p-2 rounded-lg bg-neon-mint/10 border border-neon-mint/20 text-neon-mint flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span class="font-semibold text-xs">Level 1 • Remember</span>
                        </div>
                        <div class="p-2 rounded-lg bg-neon-cyan/10 border border-neon-cyan/20 text-neon-cyan flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                            <span class="font-semibold text-xs">Level 2 • Understand</span>
                        </div>
                        <div class="p-2 rounded-lg bg-neon-lavender/10 border border-neon-lavender/20 text-neon-lavender flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-purple-400"></span>
                            <span class="font-semibold text-xs">Level 3 • Apply</span>
                        </div>
                        <div class="p-2 rounded-lg bg-neon-amber/10 border border-neon-amber/20 text-neon-amber flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <span class="font-semibold text-xs">Level 4 • Analyze</span>
                        </div>
                    </div>

                    {{-- ป้ายกำกับ 5 ตำแหน่งงานตั้งต้น --}}
                    <div class="pt-2 border-t border-sidebar-border/60 text-xs text-sidebar-muted flex flex-wrap gap-1.5 items-center">
                        <span class="text-white/80">เป้าหมาย:</span>
                        <span class="px-2 py-0.5 rounded-md bg-white/5 border border-white/10 text-white/90">Frontend</span>
                        <span class="px-2 py-0.5 rounded-md bg-white/5 border border-white/10 text-white/90">Full-stack</span>
                        <span class="px-2 py-0.5 rounded-md bg-white/5 border border-white/10 text-white/90">Data Analyst</span>
                        <span class="px-2 py-0.5 rounded-md bg-white/5 border border-white/10 text-white/90">QA</span>
                        <span class="px-2 py-0.5 rounded-md bg-white/5 border border-white/10 text-white/90">DevOps</span>
                    </div>
                </div>
            </div>

            {{-- ข้อความแจ้งเตือนสำหรับนักศึกษาและอาจารย์ --}}
            <div class="mt-6 pt-5 border-t border-sidebar-border/60 text-xs text-sidebar-muted space-y-2">
                <p class="leading-relaxed">
                    <span class="text-white font-medium">นักศึกษาและอาจารย์:</span> บัญชีในสถาบันนำร่องจะได้รับการนำเข้าผ่านระบบกลาง หากยังไม่มีบัญชี กรุณาติดต่ออาจารย์ที่ปรึกษา
                </p>
                <p class="text-xs text-sidebar-muted/70">
                    © {{ date('Y') }} Career-Path-Finding
                </p>
            </div>
        </div>

        {{-- -------------------------------------------------------------
         * คอลัมน์ขวา (Col 7 / 12): ฟอร์มสมัครสมาชิก (Light Surface)
         * ----------------------------------------------------------- --}}
        <div class="lg:col-span-7 p-6 sm:p-8 lg:p-10 bg-surface flex flex-col justify-center">

            {{-- หัวข้อฟอร์ม --}}
            <div class="mb-5">
                <h2 class="text-xl sm:text-2xl font-bold text-foreground">
                    สร้างบัญชีผู้ใช้ใหม่
                </h2>
                <p class="text-muted text-xs sm:text-sm mt-1">
                    เลือกประเภทบัญชีเพื่อเริ่มต้นเข้าใช้งานระบบวัดระดับทักษะและเรซูเม่อิงสมรรถนะ
                </p>
            </div>

            {{-- ฟอร์มการลงทะเบียน --}}
            <form action="{{ route('register.store') }}" method="POST" novalidate class="space-y-4"
                @submit="isSubmitting = true">
                @csrf

                {{-- -------------------------------------------------------------
                 * ตัวเลือกบทบาทผู้ใช้ (Visual Persona Selector Cards)
                 * ----------------------------------------------------------- --}}
                <div>
                    <label class="block text-xs font-semibold text-muted mb-2">
                        เลือกประเภทบัญชีผู้ใช้งาน <span class="text-rose-500">*</span>
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        {{-- การ์ด 1: บุคคลภายนอก (External Learner) --}}
                        <button type="button" @click="role = 'external'"
                            :class="role === 'external' ? 'border-primary ring-2 ring-primary/20 bg-primary-light/20' : 'border-border bg-canvas hover:border-border-strong'"
                            class="p-3.5 rounded-xl border text-left transition-all relative flex flex-col justify-between group cursor-pointer">
                            <div class="flex items-start justify-between mb-2">
                                <div class="w-9 h-9 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                                    {{-- Authored SVG: User/Learner Icon --}}
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors"
                                    :class="role === 'external' ? 'border-primary bg-primary text-white' : 'border-border bg-surface'">
                                    <svg x-show="role === 'external'" class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-foreground">บุคคลภายนอก</h3>
                                <p class="text-xs text-muted mt-0.5 leading-relaxed">
                                    วัดระดับทักษะ IT (Bloom) และสร้างเรซูเม่ยืนยันสมรรถนะ
                                </p>
                            </div>
                        </button>

                        {{-- การ์ด 2: ผู้ประกอบการ (Employer) --}}
                        <button type="button" @click="role = 'employer'"
                            :class="role === 'employer' ? 'border-primary ring-2 ring-primary/20 bg-primary-light/20' : 'border-border bg-canvas hover:border-border-strong'"
                            class="p-3.5 rounded-xl border text-left transition-all relative flex flex-col justify-between group cursor-pointer">
                            <div class="flex items-start justify-between mb-2">
                                <div class="w-9 h-9 rounded-xl bg-secondary/15 text-secondary-text flex items-center justify-center">
                                    {{-- Authored SVG: Business / Building Icon --}}
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors"
                                    :class="role === 'employer' ? 'border-primary bg-primary text-white' : 'border-border bg-surface'">
                                    <svg x-show="role === 'employer'" class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-foreground">ผู้ประกอบการ / บริษัท</h3>
                                <p class="text-xs text-muted mt-0.5 leading-relaxed">
                                    ค้นหาผู้สมัครตามทักษะ และส่ง Express Interest
                                </p>
                            </div>
                        </button>
                    </div>

                    <input type="hidden" name="role" :value="role" value="{{ old('role', 'external') }}">
                    @error('role')
                        <p class="text-xs text-rose-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- -------------------------------------------------------------
                 * ชื่อและนามสกุล (2 คอลัมน์)
                 * ----------------------------------------------------------- --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="first_name" class="block text-xs font-semibold text-muted mb-1">
                            ชื่อ <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required
                            placeholder="เช่น สมชาย"
                            class="w-full px-3.5 py-2.5 rounded-xl border @error('first_name') border-rose-400 bg-rose-50/20 @else border-border bg-canvas @enderror text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                        @error('first_name')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="last_name" class="block text-xs font-semibold text-muted mb-1">
                            นามสกุล <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required
                            placeholder="เช่น สายชล"
                            class="w-full px-3.5 py-2.5 rounded-xl border @error('last_name') border-rose-400 bg-rose-50/20 @else border-border bg-canvas @enderror text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                        @error('last_name')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- -------------------------------------------------------------
                 * ข้อมูลเฉพาะผู้ประกอบการ (แสดงเฉพาะตอนเลือกผู้ประกอบการ)
                 * ----------------------------------------------------------- --}}
                <div x-show="role === 'employer'" x-cloak x-transition.opacity.duration.200ms class="space-y-3 pt-0.5">
                    <div>
                        <label for="company_name" class="block text-xs font-semibold text-muted mb-1">
                            ชื่อบริษัท / องค์กร <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}"
                            placeholder="เช่น Tech Innovator Co., Ltd."
                            class="w-full px-3.5 py-2.5 rounded-xl border @error('company_name') border-rose-400 bg-rose-50/20 @else border-border bg-canvas @enderror text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                        @error('company_name')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact_phone" class="block text-xs font-semibold text-muted mb-1">
                            เบอร์โทรศัพท์ติดต่อ <span class="text-rose-500">*</span>
                        </label>
                        <input type="tel" id="contact_phone" name="contact_phone" value="{{ old('contact_phone') }}"
                            placeholder="เช่น 02-987-6543 หรือ 081-234-5678"
                            class="w-full px-3.5 py-2.5 rounded-xl border @error('contact_phone') border-rose-400 bg-rose-50/20 @else border-border bg-canvas @enderror text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                        @error('contact_phone')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- -------------------------------------------------------------
                 * อีเมลผู้ใช้งาน
                 * ----------------------------------------------------------- --}}
                <div>
                    <label for="email" class="block text-xs font-semibold text-muted mb-1">
                        อีเมลผู้ใช้งาน <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        placeholder="เช่น user@example.com หรือ hr@company.com"
                        class="w-full px-3.5 py-2.5 rounded-xl border @error('email') border-rose-400 bg-rose-50/20 @else border-border bg-canvas @enderror text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    @error('email')
                        <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- -------------------------------------------------------------
                 * รหัสผ่าน และ ยืนยันรหัสผ่าน (2 คอลัมน์)
                 * ----------------------------------------------------------- --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-muted mb-1">
                            รหัสผ่าน (อย่างน้อย 8 ตัวอักษร) <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" id="password" name="password" required
                            placeholder="กำหนดรหัสผ่าน"
                            class="w-full px-3.5 py-2.5 rounded-xl border @error('password') border-rose-400 bg-rose-50/20 @else border-border bg-canvas @enderror text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                        @error('password')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-muted mb-1">
                            ยืนยันรหัสผ่านอีกครั้ง <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            placeholder="พิมพ์รหัสผ่านซ้ำ"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    </div>
                </div>

                {{-- -------------------------------------------------------------
                 * เช็กบ็อกซ์ความยินยอม PDPA และข้อกำหนดการให้บริการ
                 * ----------------------------------------------------------- --}}
                <div class="pt-1">
                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox" name="pdpa_consent" value="1" required
                            class="w-4 h-4 rounded border-border text-primary focus:ring-2 focus:ring-primary/20 mt-0.5 cursor-pointer">
                        <span class="text-xs text-muted leading-relaxed">
                            ฉันยอมรับ <a href="#" class="text-primary hover:underline font-semibold">ข้อกำหนดการใช้งาน</a> และยินยอมให้ประมวลผลข้อมูลตาม <a href="#" class="text-primary hover:underline font-semibold">นโยบายคุ้มครองข้อมูลส่วนบุคคล (PDPA)</a>
                        </span>
                    </label>
                    @error('pdpa_consent')
                        <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- -------------------------------------------------------------
                 * ปุ่มกดยืนยันการลงทะเบียน (Pill-shaped Button)
                 * ----------------------------------------------------------- --}}
                <button type="submit" :disabled="isSubmitting"
                    class="w-full mt-2 py-3 rounded-full bg-primary hover:bg-primary-hover text-white text-sm font-semibold transition-all shadow-soft-sm hover:shadow-soft-md disabled:opacity-60 disabled:cursor-not-allowed flex items-center justify-center gap-2 cursor-pointer">
                    <span x-show="!isSubmitting">สมัครสมาชิกและเริ่มต้นใช้งาน</span>
                    <span x-show="isSubmitting" x-cloak class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        กำลังสร้างบัญชีผู้ใช้...
                    </span>
                </button>
            </form>

            {{-- ลิงก์สลับไปหน้าเข้าสู่ระบบ --}}
            <p class="text-center text-xs text-muted mt-5 pt-4 border-t border-border">
                มีบัญชีผู้ใช้งานในระบบอยู่แล้ว?
                <a href="{{ route('login') }}" class="text-primary hover:underline font-semibold ml-1">
                    เข้าสู่ระบบที่นี่
                </a>
            </p>
        </div>
    </div>

    @livewireScripts
</body>

</html>
