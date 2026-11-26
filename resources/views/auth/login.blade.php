<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - Career Path Finding</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-canvas text-foreground font-sans min-h-screen flex items-center justify-center p-4">

    {{-- Bento Container กลางหน้าจอ --}}
    <div class="w-full max-w-md bg-surface rounded-2xl border border-border shadow-sm p-6 sm:p-8">

        {{-- โลโก้และหัวข้อ --}}
        <div class="text-center mb-6">
            <div
                class="w-12 h-12 rounded-2xl bg-primary text-white font-bold text-xl flex items-center justify-center mx-auto mb-3 shadow-sm">
                CP
            </div>
            <h1 class="text-2xl font-bold text-foreground">เข้าสู่ระบบ</h1>
            <p class="text-muted text-sm mt-1">แพลตฟอร์มวัดระดับทักษะและเรซูเม่อิงสมรรถนะ IT</p>
        </div>

        {{-- กล่องข้อความแจ้งเตือน Flash Success --}}
        @if (session('success'))
            <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- ฟอร์มเข้าสู่ระบบ --}}
        <form action="{{ route('login.store') }}" method="POST" novalidate class="space-y-4">
            @csrf

            {{-- อีเมล --}}
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">อีเมลผู้ใช้งาน</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="เช่น user@mail.kmutt.ac.th หรือ admin@careerpath.local"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                @error('email')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- รหัสผ่าน --}}
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">รหัสผ่าน</label>
                <input type="password" name="password" required placeholder="กรอกรหัสผ่านของคุณ"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                @error('password')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- จดจำฉันในระบบ --}}
            <div class="flex items-center justify-between text-xs pt-1">
                <label class="inline-flex items-center gap-2 cursor-pointer text-muted hover:text-foreground">
                    <input type="checkbox" name="remember" value="1"
                        class="rounded border-border text-primary focus:ring-primary/30 w-4 h-4">
                    <span>จดจำการเข้าสู่ระบบ</span>
                </label>
            </div>

            {{-- ปุ่มกด Submit (Pill-shaped Button) --}}
            <button type="submit"
                class="w-full mt-2 py-3 rounded-full bg-primary hover:bg-primary-hover text-white text-sm font-medium transition-colors shadow-sm">
                เข้าสู่ระบบ
            </button>
        </form>

        {{-- การ์ดย่อแนะนำบัญชี Default Admin สำหรับทดสอบ --}}
        <div class="mt-6 p-3 rounded-xl bg-primary-light/50 border border-primary/20 text-xs text-muted">
            <p class="font-semibold text-primary mb-1 flex items-center gap-1.5">
                <span class="inline-block w-2 h-2 rounded-full bg-primary"></span>
                บัญชีทดสอบระบบ (Default Admin):
            </p>
            <p class="font-mono text-[11px] text-foreground">admin@careerpath.local</p>
            <p class="font-mono text-[11px] text-foreground">รหัสผ่าน: password123</p>
        </div>

        {{-- ลิงก์ไปหน้าสมัครสมาชิก --}}
        <p class="text-center text-xs text-muted mt-6">
            ยังไม่มีบัญชีผู้ใช้?
            <a href="{{ route('register') }}" class="text-primary hover:underline font-medium">สมัครสมาชิกใหม่</a>
        </p>
    </div>

    @livewireScripts
</body>

</html>
