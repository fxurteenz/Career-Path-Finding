@props(['title' => 'แดชบอร์ดผู้เรียน'])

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

<body class="bg-canvas text-foreground font-sans min-h-screen flex flex-col md:flex-row antialiased" x-data="{ mobileNavOpen: false }">

    {{-- 1. แถบเมนูด้านข้างสำหรับ Desktop (Dark Zinc Sidebar) --}}
    <aside class="w-64 bg-sidebar text-sidebar-text min-h-screen p-5 hidden md:flex md:flex-col justify-between shrink-0 border-r border-sidebar-border sticky top-0 h-screen">
        <div class="space-y-6">
            {{-- โลโก้ --}}
            <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-2 group">
                <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white font-bold text-lg shadow-soft-sm group-hover:bg-primary-hover transition-colors">
                    CP
                </div>
                <div>
                    <span class="font-bold text-base text-white tracking-wide block leading-tight">CareerPath</span>
                    <span class="text-[11px] text-neon-lavender font-medium">RPG Competency Hub</span>
                </div>
            </a>

            {{-- เมนูนำทางหลัก --}}
            <nav class="space-y-1.5 text-sm font-medium">
                <a href="{{ route('student.dashboard') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('student.dashboard') ? 'bg-primary text-white shadow-xs font-semibold' : 'text-sidebar-muted hover:bg-sidebar-surface hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    <span>โปรไฟล์ & Stat RPG</span>
                </a>

                <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-sidebar-muted/70">
                    เส้นทางพัฒนา (Quests)
                </div>

                <a href="#" title="พร้อมใช้งานในเฟสถัดไป (F07)"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sidebar-muted hover:bg-sidebar-surface hover:text-white transition-colors">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>สำรวจอาชีพ</span>
                    </span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-sidebar-surface text-sidebar-muted">F07</span>
                </a>

                <a href="#" title="พร้อมใช้งานในเฟสถัดไป (F08)"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sidebar-muted hover:bg-sidebar-surface hover:text-white transition-colors">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                        <span>แผนที่การเรียนรู้</span>
                    </span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-sidebar-surface text-sidebar-muted">F08</span>
                </a>

                <a href="#" title="พร้อมใช้งานในเฟสถัดไป (F10)"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sidebar-muted hover:bg-sidebar-surface hover:text-white transition-colors">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span>ยื่นหลักฐานผลงาน</span>
                    </span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-sidebar-surface text-sidebar-muted">F10</span>
                </a>

                <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-sidebar-muted/70">
                    เรซูเม่ & ความเป็นส่วนตัว
                </div>

                <a href="#" title="พร้อมใช้งานในเฟสถัดไป (F13-F14)"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sidebar-muted hover:bg-sidebar-surface hover:text-white transition-colors">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>เรซูเม่ PDF & แชร์</span>
                    </span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-sidebar-surface text-sidebar-muted">F13</span>
                </a>

                <a href="#" title="พร้อมใช้งานในเฟสถัดไป (F12)"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sidebar-muted hover:bg-sidebar-surface hover:text-white transition-colors">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>ความเป็นส่วนตัว PDPA</span>
                    </span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-sidebar-surface text-sidebar-muted">F12</span>
                </a>
            </nav>
        </div>

        {{-- โปรไฟล์ผู้ใช้งานและปุ่มออกจากระบบ --}}
        <div class="pt-4 border-t border-sidebar-border/80 space-y-3">
            <div class="flex items-center gap-3 px-2">
                <div class="w-9 h-9 rounded-full bg-primary/20 border border-primary/40 flex items-center justify-center text-xs font-bold text-neon-lavender shrink-0">
                    {{ mb_substr(Auth::user()->name ?? 'S', 0, 1) }}
                </div>
                <div class="text-xs min-w-0">
                    <p class="font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-sidebar-muted truncate">
                        {{ Auth::user()->isExternal() ? 'บุคคลภายนอก' : 'นักศึกษา IT' }}
                    </p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-full text-xs font-semibold bg-sidebar-surface hover:bg-rose-500/20 text-sidebar-muted hover:text-rose-300 border border-sidebar-border transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>ออกจากระบบ</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- 2. Mobile Top Header (< md) --}}
    <header class="md:hidden bg-sidebar text-white px-4 py-3 flex items-center justify-between sticky top-0 z-30 border-b border-sidebar-border">
        <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center font-bold text-sm">CP</div>
            <span class="font-bold text-sm tracking-wide">CareerPath RPG</span>
        </a>
        <div class="flex items-center gap-2">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-full text-[11px] font-semibold bg-sidebar-surface text-sidebar-muted hover:text-white cursor-pointer">
                    ออกจากระบบ
                </button>
            </form>
        </div>
    </header>

    {{-- 3. พื้นที่เนื้อหาหลัก --}}
    <main class="flex-1 p-4 sm:p-6 md:p-8 pb-24 md:pb-8 max-w-7xl w-full mx-auto">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-medium flex items-center justify-between shadow-soft-sm">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{ $slot }}
    </main>

    {{-- 4. Mobile Bottom Navigation Bar (100% Mobile Responsive ตาม NFR-USA-01) --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 bg-sidebar/95 backdrop-blur border-t border-sidebar-border text-sidebar-muted px-3 py-2 flex items-center justify-around z-30">
        <a href="{{ route('student.dashboard') }}" class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl text-neon-lavender font-semibold">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
            </svg>
            <span class="text-[10px]">RPG Stat</span>
        </a>
        <a href="#" class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7" />
            </svg>
            <span class="text-[10px]">Roadmap</span>
        </a>
        <a href="#" class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
            </svg>
            <span class="text-[10px]">ส่งผลงาน</span>
        </a>
        <a href="#" class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span class="text-[10px]">Resume</span>
        </a>
    </nav>

    @livewireScripts
</body>

</html>
