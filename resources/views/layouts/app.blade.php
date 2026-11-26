{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- กำหนด Title dynamic ถ้าหน้าลูกไม่ได้ส่งมา จะใช้ค่า default --}}
    <title>{{ $title ?? 'ระบบประเมินสมรรถนะ IT' }} - Career Path Finding</title>

    {{-- โหลดฟอนต์ Prompt / Plus Jakarta Sans และ Tailwind v4 --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-canvas text-foreground font-sans min-h-screen flex antialiased">

    {{-- 1. แถบเมนูด้านข้าง (Dark Sidebar) --}}
    <aside
        class="w-64 bg-sidebar text-sidebar-text min-h-screen p-5 hidden md:flex md:flex-col justify-between shrink-0 border-r border-sidebar-border">
        <div>
            {{-- โลโก้โปรเจกต์ --}}
            <div class="flex items-center gap-3 mb-8 px-2">
                <div
                    class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white font-bold text-lg shadow-sm">
                    CP
                </div>
                <span class="font-bold text-lg text-white tracking-wide">CareerPath</span>
            </div>

            {{-- รายการเมนูหลัก --}}
            <nav class="space-y-1 text-sm font-medium">
                <a href="/"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-sidebar-surface text-sidebar-muted hover:text-white transition-colors">
                    <span>แดชบอร์ด</span>
                </a>
                <a href="{{ route('job-roles.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-primary text-white">
                    <span>เป้าหมายอาชีพ</span>
                </a>
            </nav>
        </div>

        {{-- ส่วนโปรไฟล์ผู้ใช้งานด้านล่าง --}}
        <div class="pt-4 border-t border-sidebar-border/60">
            <div class="flex items-center gap-3 px-2">
                <div
                    class="w-8 h-8 rounded-full bg-sidebar-surface flex items-center justify-center text-xs font-bold text-white">
                    U
                </div>
                <div class="text-xs">
                    <p class="font-medium text-white">ผู้ใช้งานระบบ</p>
                    <p class="text-sidebar-muted">นักศึกษา IT</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- 2. พื้นที่เนื้อหาหลัก (Light Canvas) --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Navbar บนสุดสำหรับจอมือถือ (Mobile Responsive) --}}
        <header class="md:hidden bg-surface border-b border-border p-4 flex items-center justify-between">
            <span class="font-bold text-primary">CareerPath</span>
            <span class="text-xs text-muted">เมนู</span>
        </header>

        {{-- ส่วนแทรกเนื้อหาของแต่ละหน้า ($slot) --}}
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto">
            {{ $slot }}
        </main>
    </div>

</body>

</html>