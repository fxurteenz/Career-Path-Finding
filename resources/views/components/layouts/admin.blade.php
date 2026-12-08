@props(['title' => null, 'fullWidth' => false])

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'แดชบอร์ดผู้ดูแลระบบ' }} - Career Path Finding</title>

    {{-- โหลดฟอนต์ภาษาไทย Prompt และตัวเลข/อังกฤษ Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-canvas text-foreground font-sans min-h-screen antialiased flex"
    x-data="{ sidebarOpen: false }">

    {{-- Backdrop สำหรับจอมือถือเมื่อเปิด Sidebar --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/50 backdrop-blur-xs md:hidden transition-opacity"></div>

    {{-- 1. แถบเมนูด้านข้าง (Dark Sidebar: Deep Violet / Dark Zinc) --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-sidebar text-sidebar-text flex flex-col justify-between shrink-0 border-r border-sidebar-border transition-transform duration-200 ease-in-out md:static md:translate-x-0">
        
        <div class="p-5 flex-1 overflow-y-auto">
            {{-- โลโก้และแถบชื่อระบบ --}}
            <div class="flex items-center justify-between mb-8 px-2">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white font-bold text-lg shadow-sm">
                        CP
                    </div>
                    <div>
                        <span class="font-bold text-base text-white tracking-wide block leading-none">CareerPath</span>
                        <span class="text-[10px] font-semibold tracking-wider text-secondary uppercase block mt-1">Admin Console</span>
                    </div>
                </div>

                {{-- ปุ่มปิด Sidebar บน Mobile --}}
                <button type="button" @click="sidebarOpen = false" class="md:hidden text-sidebar-muted hover:text-white p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- เมนูการทำงานของผู้ดูแลระบบ (Admin Navigation) --}}
            <nav class="space-y-1.5 text-sm font-medium">
                {{-- แดชบอร์ดภาพรวม --}}
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white shadow-xs font-semibold' : 'text-sidebar-muted hover:bg-sidebar-surface hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>แดชบอร์ดภาพรวม</span>
                </a>

                <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-sidebar-muted/70">
                    จัดการข้อมูลนักศึกษา
                </div>

                {{-- จัดการรายชื่อนักศึกษา (F01) --}}
                <a href="{{ route('admin.students.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.students.index') ? 'bg-primary text-white shadow-xs font-semibold' : 'text-sidebar-muted hover:bg-sidebar-surface hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>จัดการรายชื่อนักศึกษา</span>
                </a>

                {{-- นำเข้ารายชื่อนักศึกษา (F01) --}}
                <a href="{{ route('admin.students.import') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.students.import*') ? 'bg-primary text-white shadow-xs font-semibold' : 'text-sidebar-muted hover:bg-sidebar-surface hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    <span>นำเข้ารายชื่อนักศึกษา</span>
                </a>

                <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-sidebar-muted/70">
                    จัดการข้อมูลอาจารย์
                </div>

                {{-- จัดการรายชื่ออาจารย์ (F01) --}}
                <a href="{{ route('admin.faculty.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.faculty.index', 'admin.faculty.show') ? 'bg-primary text-white shadow-xs font-semibold' : 'text-sidebar-muted hover:bg-sidebar-surface hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span>จัดการรายชื่ออาจารย์</span>
                </a>

                {{-- นำเข้ารายชื่ออาจารย์ (F01) --}}
                <a href="{{ route('admin.faculty.import') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.faculty.import*') ? 'bg-primary text-white shadow-xs font-semibold' : 'text-sidebar-muted hover:bg-sidebar-surface hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    <span>นำเข้ารายชื่ออาจารย์</span>
                </a>

                <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-sidebar-muted/70">
                    การจัดการข้อมูลหลัก (Master Data)
                </div>

                {{-- ตำแหน่งงานและทักษะ IT (F03) --}}
                @php
                    $catalogMenuActive = request()->routeIs('admin.bloom-skills.*', 'admin.job-roles.catalog-skills.*');
                    $jobRolesMenuActive = request()->routeIs('admin.job-roles.*') && ! $catalogMenuActive;
                @endphp
                <details class="group" @if ($catalogMenuActive || $jobRolesMenuActive) open @endif>
                    <summary class="flex cursor-pointer list-none items-center gap-3 rounded-xl px-3.5 py-2.5 text-sidebar-muted transition-colors hover:bg-sidebar-surface hover:text-white [&::-webkit-details-marker]:hidden">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span class="flex-1">ตำแหน่งงาน &amp; ทักษะ Bloom</span>
                        <svg class="size-4 shrink-0 transition-transform group-open:rotate-180" aria-hidden="true"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>
                    <div class="ml-6 mt-1 space-y-1 border-l border-sidebar-border pl-3">
                        <a href="{{ route('admin.job-roles.index') }}" @if ($jobRolesMenuActive) aria-current="page" @endif
                            class="block rounded-xl px-3 py-2 transition-colors {{ $jobRolesMenuActive ? 'bg-primary font-semibold text-white' : 'text-sidebar-muted hover:bg-sidebar-surface hover:text-white' }}">
                            จัดการตำแหน่งงาน
                        </a>
                        <a href="{{ route('admin.bloom-skills.index') }}" @if ($catalogMenuActive) aria-current="page" @endif
                            class="block rounded-xl px-3 py-2 transition-colors {{ $catalogMenuActive ? 'bg-primary font-semibold text-white' : 'text-sidebar-muted hover:bg-sidebar-surface hover:text-white' }}">
                            คลังทักษะ Bloom
                        </a>
                    </div>
                </details>

                {{-- นำเข้ารายวิชาและเกรด (F04) --}}
                <a href="{{ route('admin.courses.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.courses.*') ? 'bg-primary text-white shadow-xs font-semibold' : 'text-sidebar-muted hover:bg-sidebar-surface hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>นำเข้ารายวิชา & เกรด</span>
                </a>

                {{-- นำเข้าบัญชีผู้ใช้เดิม (F01) --}}
                <a href="{{ route('admin.users.import') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-primary text-white shadow-xs font-semibold' : 'text-sidebar-muted hover:bg-sidebar-surface hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <span>นำเข้าบัญชีผู้ใช้ CSV (เดิม)</span>
                </a>

                <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-sidebar-muted/70">
                    รายงานและวิจัย (Analytics)
                </div>

                {{-- สถิติและรายงาน (F17) --}}
                <a href="#"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors text-sidebar-muted hover:bg-sidebar-surface hover:text-white">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>สถิติและรายงานวิจัย</span>
                </a>
            </nav>
        </div>

        {{-- ส่วนโปรไฟล์แอดมินและปุ่มออกจากระบบด้านล่าง --}}
        <div class="p-4 border-t border-sidebar-border bg-sidebar-surface/30">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-primary/20 text-primary border border-primary/30 flex items-center justify-center font-bold text-sm shrink-0">
                        {{ mb_substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->name ?? 'ผู้ดูแลระบบ' }}</p>
                        <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-medium bg-primary/20 text-neon-lavender">
                            Admin
                        </span>
                    </div>
                </div>

                {{-- ปุ่ม Logout --}}
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" title="ออกจากระบบ"
                        class="p-2 rounded-lg text-sidebar-muted hover:text-rose-400 hover:bg-sidebar-surface transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- 2. พื้นที่ทำงานหลัก (Light Content Canvas) --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top Navigation Bar --}}
        <header class="bg-surface border-b border-border sticky top-0 z-30 px-4 md:px-8 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                {{-- Hamburger Menu Button บนมือถือ --}}
                <button type="button" @click="sidebarOpen = true"
                    class="md:hidden p-2 rounded-xl border border-border text-foreground hover:bg-canvas">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                
                <h1 class="text-base md:text-lg font-bold text-foreground">
                    {{ $title ?? 'แดชบอร์ดผู้ดูแลระบบ' }}
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    ระบบพร้อมใช้งาน (Online)
                </span>

                <a href="{{ url('/') }}" target="_blank"
                    class="text-xs font-medium text-muted hover:text-primary transition-colors flex items-center gap-1 px-3 py-1.5 rounded-full border border-border hover:border-primary/40 bg-canvas">
                    <span>เปิดหน้าหลักเว็บ</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
            </div>
        </header>

        <x-admin-success-toast />

        {{-- Flash Messages --}}
        @if (session('error'))
            <div class="px-4 md:px-8 pt-4">
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center gap-3 shadow-xs">
                    <svg class="w-5 h-5 shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        {{-- เนื้อหาหลักของแต่ละหน้า ($slot) --}}
        <main @class(['flex-1 w-full', 'flex flex-col' => $fullWidth, 'mx-auto max-w-7xl p-4 md:p-8' => ! $fullWidth])>
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

    @livewireScripts
</body>

</html>
