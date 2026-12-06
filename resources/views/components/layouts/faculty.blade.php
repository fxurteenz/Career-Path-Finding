@props(['title' => 'แดชบอร์ดอาจารย์'])

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Career-Path-Finding</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Prompt:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-canvas text-foreground font-sans min-h-screen flex antialiased">

    {{-- Sidebar โทนเข้ม (Dark Zinc) --}}
    <aside class="w-64 bg-sidebar text-sidebar-text min-h-screen p-5 hidden md:flex md:flex-col justify-between shrink-0 border-r border-sidebar-border sticky top-0 h-screen">
        <div class="space-y-6">
            <a href="{{ route('faculty.dashboard') }}" class="flex items-center gap-3 px-2">
                <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white font-bold text-lg shadow-soft-sm">
                    CP
                </div>
                <div>
                    <span class="font-bold text-base text-white tracking-wide block leading-tight">CareerPath</span>
                    <span class="text-[11px] text-secondary font-semibold uppercase">Faculty Portal</span>
                </div>
            </a>

            <nav class="space-y-1.5 text-sm font-medium">
                <a href="{{ route('faculty.dashboard') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-primary text-white font-semibold">
                    <span>แดชบอร์ดอาจารย์</span>
                </a>
                <a href="#" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sidebar-muted hover:bg-sidebar-surface hover:text-white transition-colors">
                    <span>นำเข้าเกรด CSV</span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-sidebar-surface">F04</span>
                </a>
                <a href="#" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sidebar-muted hover:bg-sidebar-surface hover:text-white transition-colors">
                    <span>คิวตรวจหลักฐาน</span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-sidebar-surface">F11</span>
                </a>
                @if (Auth::user()->isDeptHead())
                    <a href="#" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sidebar-muted hover:bg-sidebar-surface hover:text-white transition-colors">
                        <span>รายงานช่องว่างหลักสูตร</span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-sidebar-surface">F17</span>
                    </a>
                @endif
            </nav>
        </div>

        <div class="pt-4 border-t border-sidebar-border/80 space-y-3">
            <div class="flex items-center gap-3 px-2">
                <div class="w-9 h-9 rounded-full bg-secondary/20 border border-secondary/40 flex items-center justify-center text-xs font-bold text-neon-amber shrink-0">
                    {{ mb_substr(Auth::user()->name ?? 'F', 0, 1) }}
                </div>
                <div class="text-xs min-w-0">
                    <p class="font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-sidebar-muted truncate">
                        {{ Auth::user()->isDeptHead() ? 'หัวหน้าสาขาวิชา' : 'อาจารย์ผู้สอน / ที่ปรึกษา' }}
                    </p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-full text-xs font-semibold bg-sidebar-surface hover:bg-rose-500/20 text-sidebar-muted hover:text-rose-300 border border-sidebar-border transition-colors cursor-pointer">
                    <span>ออกจากระบบ</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- พื้นที่หลัก --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="md:hidden bg-sidebar text-white px-4 py-3 flex items-center justify-between">
            <span class="font-bold text-sm">CareerPath Faculty</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1 rounded-full text-[11px] bg-sidebar-surface text-sidebar-muted">ออกจากระบบ</button>
            </form>
        </header>

        <main class="flex-1 p-5 sm:p-8 max-w-7xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-medium shadow-soft-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>

</html>
