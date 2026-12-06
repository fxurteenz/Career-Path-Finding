@props(['title' => 'แดชบอร์ดผู้เรียน'])

@php
// นิยามกลุ่มเมนูผู้เรียนชุดเดียว ใช้ร่วมกันระหว่าง Desktop Sidebar และ Mobile Drawer
$studentNavGroups = [
[
'heading' => 'เส้นทางพัฒนาทักษะ',
'items' => [
['label' => 'สำรวจอาชีพ', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
['label' => 'แผนที่การเรียนรู้', 'icon' => 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7'],
['label' => 'ยื่นหลักฐานผลงาน', 'icon' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12'],
],
],
[
'heading' => 'เรซูเม่ & ความเป็นส่วนตัว',
'items' => [
['label' => 'เรซูเม่ PDF & แชร์', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
['label' => 'ตั้งค่า PDPA', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
],
],
];
@endphp

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Career-Path-Finding</title>

    {{-- ฟอนต์ภาษาไทย Prompt และตัวเลข Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Prompt:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

{{-- data-arcade = เปิด Custom Cursor, Click Burst และกฎ Reduced Motion ของฝั่งผู้เรียน (ดู app.css / resources/js/arcade.js)
     gridPressed = กดเมาส์ค้างแล้วพื้นหลังตารางซูมเข้าเล็กน้อย (ทำงานเฉพาะอุปกรณ์ที่มีเมาส์ ตาม media query ใน app.css) --}}
<body data-arcade class="bg-paper text-foreground font-sans min-h-screen flex flex-col md:flex-row antialiased selection:bg-primary-soft selection:text-ink"
    x-data="{ mobileNavOpen: false, gridPressed: false }"
    @keydown.escape.window="mobileNavOpen = false"
    @mousedown.window="gridPressed = true"
    @mouseup.window="gridPressed = false"
    @blur.window="gridPressed = false">

    {{-- 0. พื้นหลังกระดาษกราฟเคลื่อนที่ (ตกแต่งเท่านั้น อยู่หลังเนื้อหาและคลิกทะลุได้) --}}
    <div aria-hidden="true" class="arcade-grid" :class="gridPressed ? 'is-pressed' : ''"></div>

    {{-- 1. แถบเมนูด้านข้างสำหรับ Desktop (ม่วงเข้มประจำมหาวิทยาลัย + เมนูที่เลือกเป็นสีเหลือง) --}}
    <aside class="w-72 bg-primary-deep text-white min-h-screen p-4 hidden md:flex md:flex-col justify-between shrink-0 border-r-2 border-ink sticky top-0 h-screen">
        <div class="space-y-6">
            {{-- โลโก้ --}}
            <a href="{{ route('student.dashboard') }}"
                class="flex items-center gap-3 px-2 group rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                <div class="w-10 h-10 rounded-xl bg-secondary border-2 border-ink flex items-center justify-center text-ink font-extrabold text-lg shadow-hard-sm -rotate-3 group-hover:rotate-0 transition-transform duration-300 ease-spring motion-reduce:transition-none shrink-0">
                    CP
                </div>
                <div class="min-w-0">
                    <span class="font-heading font-bold text-base text-white tracking-wide block leading-tight">CareerPath</span>
                    <span class="text-xs text-primary-deep-muted font-medium block">Competency Hub</span>
                </div>
            </a>

            {{-- เมนูนำทางหลัก --}}
            <nav aria-label="เมนูหลักผู้เรียน" class="space-y-1.5 text-sm font-medium">
                <a href="{{ route('student.dashboard') }}"
                    aria-current="{{ request()->routeIs('student.dashboard') ? 'page' : 'false' }}"
                    class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary {{ request()->routeIs('student.dashboard') ? 'bg-primary-light text-primary-deep border-2 border-ink shadow-hard-sm font-bold' : 'text-primary-deep-muted hover:bg-primary-deep-surface hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0 transition-transform duration-300 ease-spring group-hover:-rotate-12 group-hover:scale-110" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    <span class="truncate">โปรไฟล์ &amp; Stat RPG</span>
                    @if (request()->routeIs('student.dashboard'))
                    <span aria-hidden="true" class="ml-auto w-2.5 h-2.5 rounded-full bg-bubblegum border border-ink shrink-0"></span>
                    @endif
                </a>

                @foreach ($studentNavGroups as $group)
                <div class="pt-4 pb-1 px-3 text-xs font-semibold tracking-wider text-primary-deep-muted">
                    {{ $group['heading'] }}
                </div>

                @foreach ($group['items'] as $navItem)
                <span role="link" aria-disabled="true" title="กำลังพัฒนา — พร้อมใช้งานเร็วๆ นี้"
                    class="group flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-primary-deep-muted/85 cursor-not-allowed select-none">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-5 h-5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $navItem['icon'] }}" />
                        </svg>
                        <span class="whitespace-nowrap truncate">{{ $navItem['label'] }}</span>
                    </span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-primary-deep-surface border border-primary-deep-border text-primary-deep-muted shrink-0 whitespace-nowrap group-hover:animate-wiggle">เร็วๆ นี้</span>
                </span>
                @endforeach
                @endforeach
            </nav>
        </div>

        {{-- โปรไฟล์ผู้ใช้งานและปุ่มออกจากระบบ --}}
        <div class="pt-4 border-t border-primary-deep-border space-y-3">
            <div class="flex items-center gap-3 px-2">
                <div class="w-9 h-9 rounded-full bg-primary-light border-2 border-ink flex items-center justify-center text-xs font-extrabold text-primary-deep shrink-0">
                    {{ mb_substr(Auth::user()->name ?? 'S', 0, 1) }}
                </div>

                <div class="min-w-0 flex-1 text-xs">
                    <p class="truncate font-semibold text-white">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="truncate text-primary-deep-muted">
                        {{ Auth::user()->isExternal() ? 'บุคคลภายนอก' : 'นักศึกษา IT' }}
                    </p>
                </div>

                {{-- F01: ปุ่มตั้งค่ารหัสผ่าน --}}
                <button
                    type="button"
                    @click="$dispatch('open-change-password')"
                    aria-label="ตั้งค่ารหัสผ่าน"
                    aria-haspopup="dialog"
                    aria-controls="change-password-dialog"
                    title="เปลี่ยนรหัสผ่าน"
                    class="inline-flex size-11 shrink-0 items-center justify-center rounded-full text-primary-deep-muted transition-colors hover:bg-primary-deep-surface hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                    <svg
                        class="size-5"
                        aria-hidden="true"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M9.75 3h4.5l.6 2.4 1.65.95 2.38-.68 2.25 3.9-1.78 1.72v1.9l1.78 1.72-2.25 3.9-2.38-.68-1.65.95-.6 2.4h-4.5l-.6-2.4-1.65-.95-2.38.68-2.25-3.9 1.78-1.72v-1.9L2.92 9.57l2.25-3.9 2.38.68 1.65-.95.55-2.4z" />
                        <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-full text-xs font-semibold bg-primary-deep-surface hover:bg-rose-500/20 text-primary-deep-muted hover:text-rose-200 border border-primary-deep-border transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                    <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>ออกจากระบบ</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- 2. Mobile Top Header (< md: พื้นขาว ขอบล่างหนาสี ink) --}}
    <header class="md:hidden bg-surface text-foreground px-4 py-2.5 flex items-center justify-between sticky top-0 z-30 border-b-2 border-ink">
        <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2.5 min-h-[44px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-xl">
            <div class="w-8 h-8 rounded-lg bg-secondary border-2 border-ink text-ink flex items-center justify-center font-extrabold text-sm -rotate-3 shrink-0">CP</div>
            <span class="font-heading font-bold text-sm tracking-wide text-foreground">CareerPath</span>
        </a>
        <div class="flex items-center gap-2"><button
                type="button"
                @click="$dispatch('open-change-password')"
                aria-label="ตั้งค่ารหัสผ่าน"
                aria-haspopup="dialog"
                aria-controls="change-password-dialog"
                title="เปลี่ยนรหัสผ่าน"
                class="inline-flex size-11 shrink-0 items-center justify-center rounded-full border-2 border-ink bg-surface text-ink transition-colors hover:bg-primary-light hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <svg
                    class="size-5"
                    aria-hidden="true"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M9.75 3h4.5l.6 2.4 1.65.95 2.38-.68 2.25 3.9-1.78 1.72v1.9l1.78 1.72-2.25 3.9-2.38-.68-1.65.95-.6 2.4h-4.5l-.6-2.4-1.65-.95-2.38.68-2.25-3.9 1.78-1.72v-1.9L2.92 9.57l2.25-3.9 2.38.68 1.65-.95.55-2.4z" />
                    <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                </svg>
            </button>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-surface hover:bg-primary-light text-ink border-2 border-ink transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    ออกจากระบบ
                </button>
            </form>
        </div>
    </header>

    {{-- 3. พื้นที่เนื้อหาหลัก --}}
    <main class="flex-1 p-4 sm:p-6 md:p-8 pb-24 md:pb-8 max-w-7xl w-full mx-auto">
        @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition
            role="status"
            class="mb-6 p-4 rounded-2xl bg-neon-mint border-2 border-ink text-neon-mint-text text-xs font-medium flex items-center justify-between gap-3 shadow-hard-sm">
            <span>{{ session('success') }}</span>
            <button type="button" @click="show = false" aria-label="ปิดการแจ้งเตือน"
                class="min-h-[36px] min-w-[36px] inline-flex items-center justify-center rounded-full hover:bg-surface/60 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink shrink-0">
                <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        @endif

        {{ $slot }}
    </main>

    {{-- 4. Mobile Bottom Navigation Bar (< md) --}}
    <nav aria-label="เมนูนำทางบนมือถือ"
        class="md:hidden fixed bottom-0 inset-x-0 bg-surface border-t-2 border-ink text-ink-muted px-2 py-1.5 flex items-center justify-around z-30">
        <a href="{{ route('student.dashboard') }}"
            aria-current="{{ request()->routeIs('student.dashboard') ? 'page' : 'false' }}"
            class="min-h-[44px] min-w-[64px] flex flex-col items-center justify-center gap-0.5 px-2.5 py-1 rounded-xl bg-primary text-white font-bold border-2 border-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
            </svg>
            <span class="text-xs leading-tight">โปรไฟล์</span>
        </a>

        <span role="link" aria-disabled="true"
            class="min-h-[44px] min-w-[64px] flex flex-col items-center justify-center gap-0.5 px-2.5 py-1 rounded-xl opacity-60 cursor-not-allowed select-none">
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7" />
            </svg>
            <span class="text-xs leading-tight">แผนที่</span>
        </span>

        <span role="link" aria-disabled="true"
            class="min-h-[44px] min-w-[64px] flex flex-col items-center justify-center gap-0.5 px-2.5 py-1 rounded-xl opacity-60 cursor-not-allowed select-none">
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
            </svg>
            <span class="text-xs leading-tight">ส่งผลงาน</span>
        </span>

        <button type="button"
            @click="mobileNavOpen = true"
            :aria-expanded="mobileNavOpen.toString()"
            aria-controls="mobile-nav-drawer"
            class="min-h-[44px] min-w-[64px] flex flex-col items-center justify-center gap-0.5 px-2.5 py-1 rounded-xl text-foreground hover:bg-primary-light transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <span class="text-xs leading-tight font-medium">เพิ่มเติม</span>
        </button>
    </nav>

    {{-- 5. Mobile Slide-Over Drawer (เข้าถึงครบทุกเมนูรวมถึงสำรวจอาชีพ & PDPA) --}}
    <div id="mobile-nav-drawer"
        x-show="mobileNavOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-label="เมนูทั้งหมดสำหรับผู้เรียน"
        class="md:hidden fixed inset-0 z-50 flex justify-end">
        {{-- ฉากหลังมืด --}}
        <div x-show="mobileNavOpen"
            x-transition.opacity
            @click="mobileNavOpen = false"
            class="fixed inset-0 bg-ink/60 backdrop-blur-xs"></div>

        {{-- แผงเมนูด้านขวา --}}
        <div x-show="mobileNavOpen"
            x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="relative w-72 max-w-[85vw] bg-primary-deep text-white h-full p-5 flex flex-col justify-between border-l-2 border-ink overflow-y-auto">
            <div class="space-y-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-secondary border-2 border-ink flex items-center justify-center text-ink font-extrabold text-sm -rotate-3">CP</div>
                        <div>
                            <p class="font-heading font-bold text-sm text-white leading-tight">CareerPath</p>
                            <p class="text-xs text-primary-deep-muted">เมนูทั้งหมด</p>
                        </div>
                    </div>
                    <button type="button" @click="mobileNavOpen = false" aria-label="ปิดเมนู"
                        class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-xl text-primary-deep-muted hover:text-white hover:bg-primary-deep-surface cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav class="space-y-1.5 text-sm font-medium">
                    <a href="{{ route('student.dashboard') }}" @click="mobileNavOpen = false"
                        class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-primary-light text-primary-deep border-2 border-ink shadow-hard-sm font-bold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                        <svg class="w-5 h-5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        </svg>
                        <span>โปรไฟล์ &amp; Stat RPG</span>
                        <span aria-hidden="true" class="ml-auto w-2.5 h-2.5 rounded-full bg-bubblegum border border-ink shrink-0"></span>
                    </a>

                    @foreach ($studentNavGroups as $group)
                    <div class="pt-3 pb-1 px-3 text-xs font-semibold text-primary-deep-muted">{{ $group['heading'] }}</div>

                    @foreach ($group['items'] as $navItem)
                    <span role="link" aria-disabled="true" class="group min-h-[44px] flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-primary-deep-muted/85 cursor-not-allowed">
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-5 h-5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $navItem['icon'] }}" />
                            </svg>
                            <span class="whitespace-nowrap truncate">{{ $navItem['label'] }}</span>
                        </span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-primary-deep-surface border border-primary-deep-border text-primary-deep-muted shrink-0 whitespace-nowrap group-hover:animate-wiggle">เร็วๆ นี้</span>
                    </span>
                    @endforeach
                    @endforeach
                </nav>
            </div>

            <div class="pt-4 border-t border-primary-deep-border space-y-3">
                <div class="px-2 text-xs">
                    <p class="font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-primary-deep-muted truncate">{{ Auth::user()->isExternal() ? 'บุคคลภายนอก' : 'นักศึกษา IT' }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full min-h-[44px] flex items-center justify-center gap-2 px-3 py-2.5 rounded-full text-xs font-semibold bg-primary-deep-surface hover:bg-rose-500/20 text-primary-deep-muted hover:text-rose-200 border border-primary-deep-border transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                        <span>ออกจากระบบ</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <x-change-password-modal />
    {{-- F01: แจ้งเตือนเมื่อเปลี่ยนรหัสผ่านสำเร็จ --}}
    @if (session('password_success'))
    <div
        x-data="{ show: false }"
        x-init="$nextTick(() => {
            show = true;
            setTimeout(() => { show = false }, 4000);
        })"
        x-show="show"
        x-cloak
        x-transition:enter="transition ease-spring duration-300 motion-reduce:transition-none"
        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed inset-x-4 top-4 z-60 sm:left-auto sm:right-6 sm:top-6 sm:w-full sm:max-w-sm">
        <div class="flex items-start gap-3 rounded-card border-2 border-ink bg-surface p-4 shadow-hard">
            <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-neon-mint border-2 border-ink text-neon-mint-text">
                <svg
                    class="size-5"
                    aria-hidden="true"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <div
                role="status"
                aria-live="polite"
                aria-atomic="true"
                class="min-w-0 flex-1">
                <p class="font-heading text-sm font-semibold text-foreground">
                    บันทึกสำเร็จ
                </p>

                <p class="mt-1 break-words text-sm leading-relaxed text-ink-muted">
                    {{ session('password_success') }}
                </p>
            </div>

            <button
                type="button"
                @click="show = false"
                aria-label="ปิดการแจ้งเตือน"
                class="inline-flex size-11 shrink-0 items-center justify-center rounded-full text-ink-muted transition-colors hover:bg-canvas hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <svg
                    class="size-4"
                    aria-hidden="true"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
    @endif

    @livewireScripts
</body>

</html>
