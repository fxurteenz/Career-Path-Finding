<x-layouts.employer title="แดชบอร์ดผู้ประกอบการ">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold font-heading text-foreground">
                {{ $employer?->company_name ?? $user->name }}
            </h1>
            <p class="text-sm text-muted mt-1">
                พื้นที่ค้นหาบุคลากรสาย IT ที่ผ่านการวัดระดับสมรรถนะ Bloom's Taxonomy และเปิด Opt-in แล้ว
            </p>
        </div>

        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-neon-mint text-neon-mint-text self-start">
            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
            Instant Access พร้อมค้นหา
        </span>
    </div>

    {{-- Starter KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
            <span class="text-xs font-semibold text-muted">นักศึกษาในสถาบัน (Opt-in)</span>
            <p class="text-3xl font-extrabold text-primary mt-2 tabular-nums">{{ $optInVerifiedCount }}</p>
            <p class="text-xs text-muted mt-1">ผ่านการรับรองโดยสถาบัน (Verified)</p>
        </div>

        <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
            <span class="text-xs font-semibold text-muted">บุคคลภายนอก (Opt-in)</span>
            <p class="text-3xl font-extrabold text-foreground mt-2 tabular-nums">{{ $optInExternalCount }}</p>
            <p class="text-xs text-muted mt-1">ติดป้าย Self-Declared ชัดเจน</p>
        </div>

        <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
            <span class="text-xs font-semibold text-muted">รายชื่อใน Shortlist</span>
            <p class="text-3xl font-extrabold text-secondary-hover mt-2 tabular-nums">{{ $shortlistCount }}</p>
            <p class="text-xs text-muted mt-1">พร้อมส่งออก CSV ใน F16</p>
        </div>

        <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
            <span class="text-xs font-semibold text-muted">ตำแหน่งงานมาตรฐาน</span>
            <p class="text-3xl font-extrabold text-foreground mt-2 tabular-nums">{{ $rolesCount }}</p>
            <p class="text-xs text-muted mt-1">เกณฑ์เทียบสมรรถนะในระบบ</p>
        </div>
    </div>

    {{-- Preview ผู้สมัครที่เปิด Opt-in --}}
    <div class="bg-surface rounded-2xl border border-border p-6 shadow-soft-sm space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-foreground">ผู้สมัครล่าสุดที่เปิดให้ค้นพบ (Talent Pool Preview)</h2>
                <p class="text-xs text-muted mt-0.5">หน้าตัวกรองเต็มรูปแบบและปุ่ม Express Interest จะเชื่อมต่อในฟีเจอร์ F15–F16</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-primary-light text-primary">F15 Starter</span>
        </div>

        @if ($featuredCandidates->isEmpty())
            <div class="p-8 rounded-xl bg-canvas border border-dashed border-border-strong text-center text-xs text-muted">
                ยังไม่มีผู้สมัครที่เปิด Opt-in ในระบบ
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($featuredCandidates as $candidate)
                    <div class="p-4 rounded-2xl bg-canvas border border-border space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            @if ($candidate->user?->isExternal())
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-neon-amber text-neon-amber-text">
                                    บุคคลภายนอก (Self-declared)
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-neon-mint text-neon-mint-text">
                                    นักศึกษาในสถาบัน (Verified)
                                </span>
                            @endif
                        </div>

                        <div>
                            <h3 class="text-sm font-bold text-foreground">{{ $candidate->full_name }}</h3>
                            <p class="text-xs text-muted">
                                {{ $candidate->program_name ?? 'สายงาน IT' }}
                                @if ($candidate->year_level)
                                    &bull; ชั้นปีที่ {{ $candidate->year_level }}
                                @endif
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-1.5">
                            @forelse ($candidate->skills->where('level', '>', 0)->take(4) as $cSkill)
                                @if ($cSkill->skill)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-primary-light text-primary">
                                        {{ $cSkill->skill->code }} Lv.{{ $cSkill->level }}
                                    </span>
                                @endif
                            @empty
                                <span class="text-[11px] text-muted">ยังไม่มีข้อมูลทักษะ</span>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</x-layouts.employer>
