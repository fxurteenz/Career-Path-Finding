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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-canvas text-foreground font-sans min-h-screen flex flex-col md:flex-row antialiased selection:bg-primary/15 selection:text-primary"
    x-data="{ mobileNavOpen: false }"
    @keydown.escape.window="mobileNavOpen = false">

    {{-- 1. แถบเมนูด้านข้างสำหรับ Desktop (Dark Zinc Sidebar — จุดสมอมืดตาม DESIGN.md) --}}
    <aside class="w-72 bg-sidebar text-sidebar-text min-h-screen p-4 hidden md:flex md:flex-col justify-between shrink-0 border-r border-sidebar-border sticky top-0 h-screen">
        <div class="space-y-6">
            {{-- โลโก้ --}}
            <a href="{{ route('student.dashboard') }}"
                class="flex items-center gap-3 px-2 group rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white font-bold text-lg shadow-soft-sm group-hover:bg-primary-hover transition-colors shrink-0">
                    CP
                </div>
                <div class="min-w-0">
                    <span class="font-heading font-bold text-base text-white tracking-wide block leading-tight">CareerPath</span>
                    <span class="text-xs text-neon-lavender font-medium block">Competency Hub</span>
                </div>
            </a>

            {{-- เมนูนำทางหลัก --}}
            <nav aria-label="เมนูหลักผู้เรียน" class="space-y-1.5 text-sm font-medium">
                <a href="{{ route('student.dashboard') }}"
                    aria-current="{{ request()->routeIs('student.dashboard') ? 'page' : 'false' }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ request()->routeIs('student.dashboard') ? 'bg-primary text-white shadow-soft-sm font-semibold' : 'text-sidebar-muted hover:bg-sidebar-surface hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    <span class="truncate">โปรไฟล์ &amp; Stat RPG</span>
                </a>

                @foreach ($studentNavGroups as $group)
                <div class="pt-4 pb-1 px-3 text-xs font-semibold tracking-wider text-sidebar-muted">
                    {{ $group['heading'] }}
                </div>

                @foreach ($group['items'] as $navItem)
                <span role="link" aria-disabled="true" title="กำลังพัฒนา — พร้อมใช้งานเร็วๆ นี้"
                    class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-sidebar-muted/85 cursor-not-allowed select-none">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-5 h-5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $navItem['icon'] }}" />
                        </svg>
                        <span class="whitespace-nowrap truncate">{{ $navItem['label'] }}</span>
                    </span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-sidebar-surface text-sidebar-muted shrink-0 whitespace-nowrap">เร็วๆ นี้</span>
                </span>
                @endforeach
                @endforeach
            </nav>
        </div>

        {{-- โปรไฟล์ผู้ใช้งานและปุ่มออกจากระบบ --}}
        <div class="pt-4 border-t border-sidebar-border/80 space-y-3">
            <div class="flex items-center gap-3 px-2">
                <div class="w-9 h-9 rounded-full bg-primary/20 border border-primary/40 flex items-center justify-center text-xs font-bold text-neon-lavender shrink-0">
                    {{ mb_substr(Auth::user()->name ?? 'S', 0, 1) }}
                </div>

                <div class="min-w-0 flex-1 text-xs">
                    <p class="truncate font-semibold text-white">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="truncate text-sidebar-muted">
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
                    class="inline-flex size-11 shrink-0 items-center justify-center rounded-full text-sidebar-muted transition-colors hover:bg-sidebar-surface hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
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
                    class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-full text-xs font-semibold bg-sidebar-surface hover:bg-rose-500/20 text-sidebar-muted hover:text-rose-300 border border-sidebar-border transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>ออกจากระบบ</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- 2. Mobile Top Header (< md: พื้นขาวสะอาดตาตาม DESIGN.md) --}}
    <header class="md:hidden bg-surface text-foreground px-4 py-2.5 flex items-center justify-between sticky top-0 z-30 border-b border-border shadow-soft-sm">
        <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2.5 min-h-[44px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-xl">
            <div class="w-8 h-8 rounded-lg bg-primary text-white flex items-center justify-center font-bold text-sm shrink-0">CP</div>
            <span class="font-heading font-bold text-sm tracking-wide text-foreground">CareerPath</span>
        </a>
        <div class="flex items-center gap-2"><button
                type="button"
                @click="$dispatch('open-change-password')"
                aria-label="ตั้งค่ารหัสผ่าน"
                aria-haspopup="dialog"
                aria-controls="change-password-dialog"
                title="เปลี่ยนรหัสผ่าน"
                class="inline-flex size-11 shrink-0 items-center justify-center rounded-full border border-border bg-canvas text-muted transition-colors hover:bg-surface-hover hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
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
                    class="min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-canvas hover:bg-surface-hover text-foreground border border-border transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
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
            class="mb-6 p-4 rounded-2xl bg-neon-mint/40 border border-emerald-300 text-neon-mint-text text-xs font-medium flex items-center justify-between gap-3 shadow-soft-sm">
            <span>{{ session('success') }}</span>
            <button type="button" @click="show = false" aria-label="ปิดการแจ้งเตือน"
                class="min-h-[36px] min-w-[36px] inline-flex items-center justify-center rounded-full hover:bg-emerald-200/60 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 shrink-0">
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
        class="md:hidden fixed bottom-0 inset-x-0 bg-surface/95 backdrop-blur border-t border-border text-muted px-2 py-1.5 flex items-center justify-around z-30 shadow-soft-md">
        <a href="{{ route('student.dashboard') }}"
            aria-current="{{ request()->routeIs('student.dashboard') ? 'page' : 'false' }}"
            class="min-h-[44px] min-w-[64px] flex flex-col items-center justify-center gap-0.5 px-2.5 py-1 rounded-xl text-primary font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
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
            class="min-h-[44px] min-w-[64px] flex flex-col items-center justify-center gap-0.5 px-2.5 py-1 rounded-xl text-foreground hover:bg-canvas transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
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
            class="fixed inset-0 bg-foreground/50 backdrop-blur-xs"></div>

        {{-- แผงเมนูด้านขวา --}}
        <div x-show="mobileNavOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="relative w-72 max-w-[85vw] bg-sidebar text-sidebar-text h-full p-5 flex flex-col justify-between shadow-soft-lg border-l border-sidebar-border overflow-y-auto">
            <div class="space-y-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white font-bold text-sm">CP</div>
                        <div>
                            <p class="font-heading font-bold text-sm text-white leading-tight">CareerPath</p>
                            <p class="text-xs text-neon-lavender">เมนูทั้งหมด</p>
                        </div>
                    </div>
                    <button type="button" @click="mobileNavOpen = false" aria-label="ปิดเมนู"
                        class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-xl text-sidebar-muted hover:text-white hover:bg-sidebar-surface cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav class="space-y-1.5 text-sm font-medium">
                    <a href="{{ route('student.dashboard') }}" @click="mobileNavOpen = false"
                        class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-primary text-white font-semibold">
                        <svg class="w-5 h-5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        </svg>
                        <span>โปรไฟล์ &amp; Stat RPG</span>
                    </a>

                    @foreach ($studentNavGroups as $group)
                    <div class="pt-3 pb-1 px-3 text-xs font-semibold text-sidebar-muted">{{ $group['heading'] }}</div>

                    @foreach ($group['items'] as $navItem)
                    <span role="link" aria-disabled="true" class="min-h-[44px] flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-sidebar-muted/85 cursor-not-allowed">
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-5 h-5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $navItem['icon'] }}" />
                            </svg>
                            <span class="whitespace-nowrap truncate">{{ $navItem['label'] }}</span>
                        </span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-sidebar-surface text-sidebar-muted shrink-0 whitespace-nowrap">เร็วๆ นี้</span>
                    </span>
                    @endforeach
                    @endforeach
                </nav>
            </div>

            <div class="pt-4 border-t border-sidebar-border/80 space-y-3">
                <div class="px-2 text-xs">
                    <p class="font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-sidebar-muted truncate">{{ Auth::user()->isExternal() ? 'บุคคลภายนอก' : 'นักศึกษา IT' }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full min-h-[44px] flex items-center justify-center gap-2 px-3 py-2.5 rounded-full text-xs font-semibold bg-sidebar-surface hover:bg-rose-500/20 text-sidebar-muted hover:text-rose-300 border border-sidebar-border transition-colors cursor-pointer">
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
        x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed inset-x-4 top-4 z-60 sm:left-auto sm:right-6 sm:top-6 sm:w-full sm:max-w-sm">
        <div class="flex items-start gap-3 rounded-card border border-border bg-surface p-4 shadow-soft-lg">
            <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-neon-mint text-neon-mint-text">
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

                <p class="mt-1 break-words text-sm leading-relaxed text-muted">
                    {{ session('password_success') }}
                </p>
            </div>

            <button
                type="button"
                @click="show = false"
                aria-label="ปิดการแจ้งเตือน"
                class="inline-flex size-11 shrink-0 items-center justify-center rounded-full text-muted transition-colors hover:bg-canvas hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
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