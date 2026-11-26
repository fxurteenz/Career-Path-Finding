<x-layouts.admin title="แดชบอร์ดภาพรวมระบบ">

    {{-- แถบต้อนรับด้านบน --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                ยินดีต้อนรับ, {{ Auth::user()->name }} 👋
            </h1>
            <p class="text-muted text-sm mt-1">
                ภาพรวมข้อมูลสถิติและการทำงานของแพลตฟอร์มวัดระดับทักษะและเรซูเม่อิงสมรรถนะ (SFIA 9)
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-primary/10 text-primary border border-primary/20">
                <span class="w-2 h-2 rounded-full bg-primary"></span>
                สิทธิ์: ผู้ดูแลระบบสูงสุด (Super Admin)
            </span>
        </div>
    </div>

    {{-- Bento Grid: 4 Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        {{-- Card 1: นักศึกษาและบุคคลภายนอก --}}
        <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-muted">นักศึกษา & ผู้เรียน</span>
                <div class="w-8 h-8 rounded-xl bg-neon-cyan/30 text-neon-cyan-text flex items-center justify-center font-bold text-xs">
                    <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-foreground tracking-tight">
                {{ number_format($stats['total_students']) }}
            </div>
            <p class="text-xs text-muted mt-1.5 flex items-center gap-1">
                <span class="text-emerald-600 font-medium">รวมในสถาบัน & บุคคลภายนอก</span>
            </p>
        </div>

        {{-- Card 2: ผู้ประกอบการ --}}
        <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-muted">ผู้ประกอบการ / บริษัท</span>
                <div class="w-8 h-8 rounded-xl bg-neon-amber/30 text-neon-amber-text flex items-center justify-center font-bold text-xs">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-foreground tracking-tight">
                {{ number_format($stats['total_employers']) }}
            </div>
            <p class="text-xs text-muted mt-1.5 flex items-center gap-1">
                <span>บัญชีค้นหาและ Shortlist ผู้สมัคร</span>
            </p>
        </div>

        {{-- Card 3: ตำแหน่งงานเป้าหมาย --}}
        <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-muted">ตำแหน่งงานเป้าหมาย</span>
                <div class="w-8 h-8 rounded-xl bg-primary-light text-primary flex items-center justify-center font-bold text-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-foreground tracking-tight">
                {{ number_format($stats['total_roles']) }}
            </div>
            <p class="text-xs text-muted mt-1.5 flex items-center gap-1">
                <span>ตำแหน่งงานสายไอทีในระบบ</span>
            </p>
        </div>

        {{-- Card 4: ทักษะ SFIA --}}
        <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-muted">สมรรถนะ SFIA 9</span>
                <div class="w-8 h-8 rounded-xl bg-neon-mint/30 text-neon-mint-text flex items-center justify-center font-bold text-xs">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-foreground tracking-tight">
                {{ number_format($stats['total_skills']) }}
            </div>
            <p class="text-xs text-muted mt-1.5 flex items-center gap-1">
                <span>นิยามทักษะมาตรฐานสากล</span>
            </p>
        </div>
    </div>

    {{-- Main Bento Grid: 2 Columns Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ฝั่งซ้าย: ตารางผู้ใช้งานล่าสุด (2 คอลัมน์บนจอใหญ่) --}}
        <div class="lg:col-span-2 bg-surface rounded-2xl border border-border p-6 shadow-xs">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-base font-bold text-foreground">ผู้ใช้งานล่าสุดในระบบ</h2>
                    <p class="text-xs text-muted mt-0.5">รายชื่อบัญชีที่มีการสร้างหรือนำเข้าล่าสุด</p>
                </div>
                <span class="text-xs font-medium text-muted">แสดง 6 รายการล่าสุด</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-border text-muted font-semibold">
                            <th class="pb-3 px-2">ชื่อผู้ใช้</th>
                            <th class="pb-3 px-2">อีเมล</th>
                            <th class="pb-3 px-2">บทบาท</th>
                            <th class="pb-3 px-2">สถานะ</th>
                            <th class="pb-3 px-2 text-right">วันที่สร้าง</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        @forelse ($recentUsers as $user)
                            <tr class="hover:bg-canvas/50 transition-colors">
                                <td class="py-3 px-2 font-medium text-foreground">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-lg bg-primary/10 text-primary font-bold text-[10px] flex items-center justify-center">
                                            {{ mb_substr($user->name, 0, 1) }}
                                        </div>
                                        <span class="truncate max-w-[140px]">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="py-3 px-2 text-muted truncate max-w-[160px]">{{ $user->email }}</td>
                                <td class="py-3 px-2">
                                    @php
                                        $roleStyles = [
                                            'admin' => 'bg-primary-light text-primary',
                                            'dept_head' => 'bg-neon-lavender text-neon-lavender-text',
                                            'faculty' => 'bg-neon-cyan text-neon-cyan-text',
                                            'student' => 'bg-emerald-50 text-emerald-700',
                                            'external' => 'bg-neon-mint text-neon-mint-text',
                                            'employer' => 'bg-neon-amber text-neon-amber-text',
                                        ];
                                        $roleLabels = [
                                            'admin' => 'ผู้ดูแลระบบ',
                                            'dept_head' => 'หน.สาขาวิชา',
                                            'faculty' => 'อาจารย์',
                                            'student' => 'นักศึกษา',
                                            'external' => 'บุคคลภายนอก',
                                            'employer' => 'ผู้ประกอบการ',
                                        ];
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $roleStyles[$user->role] ?? 'bg-canvas text-muted' }}">
                                        {{ $roleLabels[$user->role] ?? $user->role }}
                                    </span>
                                </td>
                                <td class="py-3 px-2">
                                    @if ($user->status === 'active')
                                        <span class="inline-flex items-center gap-1 text-[11px] text-emerald-600 font-medium">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            ใช้งานปกติ
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] text-amber-600 font-medium">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            {{ $user->status }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-2 text-right text-muted font-mono text-[11px]">
                                    {{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-muted">ยังไม่มีข้อมูลผู้ใช้ในระบบ</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ฝั่งขวา: งานสำคัญของผู้ดูแลระบบ (Quick Actions) & ข้อมูลระบบ --}}
        <div class="space-y-6">
            {{-- Quick Actions --}}
            <div class="bg-surface rounded-2xl border border-border p-6 shadow-xs">
                <h2 class="text-base font-bold text-foreground mb-1">เมนูด่วนของผู้ดูแลระบบ</h2>
                <p class="text-xs text-muted mb-4">เข้าถึงฟังก์ชันจัดการหลักได้ทันที</p>

                <div class="space-y-2">
                    <a href="{{ route('admin.users.import') }}" class="flex items-center justify-between p-3 rounded-xl border border-border bg-canvas/40 hover:bg-canvas hover:border-primary/40 transition-colors group">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-primary-light text-primary flex items-center justify-center font-bold text-xs">
                                F01
                            </div>
                            <span class="text-xs font-semibold text-foreground group-hover:text-primary transition-colors">นำเข้าบัญชีผู้ใช้ CSV</span>
                        </div>
                        <span class="text-muted text-xs">&rarr;</span>
                    </a>

                    <a href="#" class="flex items-center justify-between p-3 rounded-xl border border-border bg-canvas/40 hover:bg-canvas hover:border-primary/40 transition-colors group">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-neon-amber text-neon-amber-text flex items-center justify-center font-bold text-xs">
                                F03
                            </div>
                            <span class="text-xs font-semibold text-foreground group-hover:text-primary transition-colors">จัดการตำแหน่งงาน & ทักษะ</span>
                        </div>
                        <span class="text-muted text-xs">&rarr;</span>
                    </a>

                    <a href="#" class="flex items-center justify-between p-3 rounded-xl border border-border bg-canvas/40 hover:bg-canvas hover:border-primary/40 transition-colors group">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-neon-cyan text-neon-cyan-text flex items-center justify-center font-bold text-xs">
                                F04
                            </div>
                            <span class="text-xs font-semibold text-foreground group-hover:text-primary transition-colors">นำเข้ารายวิชา & เกรด</span>
                        </div>
                        <span class="text-muted text-xs">&rarr;</span>
                    </a>

                    <a href="#" class="flex items-center justify-between p-3 rounded-xl border border-border bg-canvas/40 hover:bg-canvas hover:border-primary/40 transition-colors group">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-neon-mint text-neon-mint-text flex items-center justify-center font-bold text-xs">
                                F17
                            </div>
                            <span class="text-xs font-semibold text-foreground group-hover:text-primary transition-colors">แดชบอร์ดสถิติ & รายงานวิจัย</span>
                        </div>
                        <span class="text-muted text-xs">&rarr;</span>
                    </a>
                </div>
            </div>

            {{-- System Health Info --}}
            <div class="bg-surface rounded-2xl border border-border p-5 shadow-xs text-xs">
                <h3 class="font-bold text-foreground mb-3 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-primary"></span>
                    ข้อมูลสเปกระบบ (System Specification)
                </h3>
                <dl class="space-y-2 text-muted">
                    <div class="flex justify-between">
                        <dt>Framework สมรรถนะ:</dt>
                        <dd class="font-medium text-foreground">SFIA 9 (ระดับ 1–4)</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Tech Stack:</dt>
                        <dd class="font-medium text-foreground">Laravel 13 + Livewire + Tailwind v4</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Database Server:</dt>
                        <dd class="font-medium text-emerald-600 font-mono">MySQL 8.0 (Active)</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>การจัดการความยินยอม:</dt>
                        <dd class="font-medium text-foreground">PDPA Compliant</dd>
                    </div>
                </dl>
            </div>
        </div>

    </div>

</x-layouts.admin>
