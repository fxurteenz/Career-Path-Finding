<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - Career Path Finding</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-canvas text-foreground font-sans min-h-screen flex items-center justify-center p-4">

    {{-- Bento Container กลางหน้าจอ --}}
    <div class="w-full max-w-md bg-surface rounded-2xl border border-border shadow-sm p-6 sm:p-8"
        x-data="{ role: '{{ old('role', 'external') }}' }">

        {{-- โลโก้และหัวข้อ --}}
        <div class="text-center mb-6">
            <div
                class="w-12 h-12 rounded-2xl bg-primary text-white font-bold text-xl flex items-center justify-center mx-auto mb-3 shadow-sm">
                CP
            </div>
            <h1 class="text-2xl font-bold text-foreground">สร้างบัญชีผู้ใช้ใหม่</h1>
            <p class="text-muted text-sm mt-1">แพลตฟอร์มวัดระดับทักษะและเรซูเม่อิงสมรรถนะ</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" novalidate class="space-y-4">
            @csrf

            {{-- แท็บเลือกบทบาท (Alpine.js จัดการสลับค่า) --}}
            <div>
                <label class="block text-xs font-semibold text-muted mb-2">ประเภทบัญชี</label>
                <div class="grid grid-cols-2 gap-2 p-1 bg-canvas rounded-xl border border-border">
                    <button type="button" @click="role = 'external'"
                        :class="role === 'external' ? 'bg-surface text-primary shadow-xs font-semibold' : 'text-muted'"
                        class="py-2 text-xs rounded-lg transition-all text-center">
                        บุคคลภายนอก
                    </button>
                    <button type="button" @click="role = 'employer'"
                        :class="role === 'employer' ? 'bg-surface text-primary shadow-xs font-semibold' : 'text-muted'"
                        class="py-2 text-xs rounded-lg transition-all text-center">
                        ผู้ประกอบการ
                    </button>
                </div>
                <input type="hidden" name="role" :value="role" value="{{ old('role', 'external') }}">
                @error('role')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ชื่อและนามสกุล --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">ชื่อ</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    @error('first_name')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">นามสกุล</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    @error('last_name')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- ข้อมูลเฉพาะผู้ประกอบการ (แสดงเฉพาะตอนเลือกผู้ประกอบการ) --}}
            <div x-show="role === 'employer'" x-cloak class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">ชื่อบริษัท / องค์กร</label>
                    <input type="text" name="company_name" value="{{ old('company_name') }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    @error('company_name')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">เบอร์โทรศัพท์ติดต่อ</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone') }}" placeholder="เช่น 02-123-4567, 081-234-5678"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    @error('contact_phone')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- อีเมล --}}
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">อีเมล</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                @error('email')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- รหัสผ่าน --}}
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">รหัสผ่าน (อย่างน้อย 8 ตัวอักษร)</label>
                <input type="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                @error('password')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ยืนยันรหัสผ่าน --}}
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">ยืนยันรหัสผ่านอีกครั้ง</label>
                <input type="password" name="password_confirmation" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
            </div>

            {{-- ปุ่มกด Submit (Pill-shaped Button) --}}
            <button type="submit"
                class="w-full mt-2 py-3 rounded-full bg-primary hover:bg-primary-hover text-white text-sm font-medium transition-colors shadow-sm">
                สมัครสมาชิก
            </button>
        </form>

        <p class="text-center text-xs text-muted mt-6">
            มีบัญชีผู้ใช้แล้ว?
            <a href="{{ Route::has('login') ? route('login') : '#' }}"
                class="text-primary hover:underline font-medium">เข้าสู่ระบบ</a>
        </p>
    </div>

    @livewireScripts
</body>

</html>