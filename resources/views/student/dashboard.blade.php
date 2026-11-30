<x-layouts.student title="โปรไฟล์ RPG และระดับสมรรถนะ">

    {{-- =================================================================
      SECTION 1: DARK RPG CHARACTER STATUS SHEET & 6-AXIS SPIDER CHART
      ================================================================= --}}
    <section class="relative overflow-hidden rounded-3xl bg-sidebar text-white border border-sidebar-border shadow-soft-lg p-6 sm:p-8 mb-8">
        {{-- แสงพื้นหลังสไตล์ RPG Glow (ไม่ใช้ Inline Style) --}}
        <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-primary/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-secondary/15 blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

            {{-- คอลัมน์ซ้าย (7 Cols): ข้อมูลตัวละคร, ยศ/Rank, EXP Bar และตัวเลือก Target Class --}}
            <div class="lg:col-span-7 space-y-6">

                {{-- ป้ายสถานะยืนยันตัวตน + ยศตัวละคร --}}
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-primary text-white shadow-soft-sm">
                        <span>★</span>
                        <span>LV.{{ $rpgStatus['level'] }} &bull; {{ $rpgStatus['rank_title'] }}</span>
                    </span>

                    @if ($isExternal)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-neon-amber/20 text-neon-amber border border-neon-amber/30">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            บุคคลภายนอก &bull; Self-Declared
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-neon-mint/20 text-neon-mint border border-neon-mint/30">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            นักศึกษาในสถาบัน &bull; Verified Track
                        </span>
                    @endif
                </div>

                {{-- ชื่อตัวละคร & Avatar --}}
                <div class="flex items-center gap-4 sm:gap-5">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-primary to-secondary p-0.5 shrink-0 shadow-soft-md">
                        <div class="w-full h-full rounded-[14px] bg-sidebar-surface flex items-center justify-center text-2xl sm:text-3xl font-extrabold text-white">
                            {{ mb_substr($user->name, 0, 1) }}
                        </div>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-neon-cyan">
                            {{ $rpgStatus['class_badge'] }}
                        </p>
                        <h1 class="text-2xl sm:text-3xl font-bold font-heading text-white truncate mt-0.5">
                            {{ $user->name }}
                        </h1>
                        <p class="text-xs sm:text-sm text-sidebar-muted mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
                            @if ($profile?->student_code)
                                <span class="font-mono text-white/90">ID: {{ $profile->student_code }}</span>
                            @endif
                            <span>{{ $profile?->program_name ?? 'เทคโนโลยีสารสนเทศ' }}</span>
                            @if ($profile?->year_level)
                                <span>&bull; ชั้นปีที่ {{ $profile->year_level }}</span>
                            @endif
                            @if ($profile?->advisor)
                                <span>&bull; ที่ปรึกษา: {{ $profile->advisor->name }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                {{-- EXP Progress Bar --}}
                <div class="p-4 rounded-2xl bg-sidebar-surface/90 border border-sidebar-border space-y-2.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-semibold text-white">
                            Competency EXP &bull; <span class="text-sidebar-muted font-normal">{{ $rpgStatus['rank_sub'] }}</span>
                        </span>
                        <span class="font-mono font-bold text-neon-amber tabular-nums">
                            {{ number_format($rpgStatus['xp']) }} / {{ number_format($rpgStatus['max_xp']) }} XP
                        </span>
                    </div>
                    <div class="w-full h-3 rounded-full bg-sidebar border border-sidebar-border overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-primary via-neon-lavender to-secondary transition-all duration-700"
                            style="width: {{ $rpgStatus['xp_percent'] }}%"></div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-sidebar-muted">
                        <span>ปลดล็อกแล้ว <strong class="text-white">{{ $rpgStatus['unlocked_count'] }}</strong> ทักษะ (รับรองโดยสถาบัน {{ $rpgStatus['verified_count'] }} ทักษะ)</span>
                        <span>Bloom's Taxonomy Lv.1–4</span>
                    </div>
                </div>

                {{-- Target Class Selector (เปลี่ยนอาชีพเป้าหมายเพื่อเทียบกราฟทันที) --}}
                <form method="GET" action="{{ route('student.dashboard') }}" class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <label for="role_id" class="text-xs font-semibold text-sidebar-muted whitespace-nowrap">
                        สายอาชีพเป้าหมาย (Target Class):
                    </label>
                    <div class="flex items-center gap-2 flex-1">
                        <select id="role_id" name="role_id" onchange="this.form.submit()"
                            class="w-full sm:max-w-xs rounded-full bg-sidebar-surface border border-sidebar-border text-white text-xs font-semibold px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer">
                            @foreach ($allRoles as $role)
                                <option value="{{ $role->id }}" @selected($targetRole && $targetRole->id === $role->id)>
                                    {{ $role->title_th }} ({{ $role->title_en }})
                                </option>
                            @endforeach
                        </select>
                        <noscript>
                            <button type="submit" class="px-4 py-2 rounded-full bg-primary text-white text-xs font-semibold">สลับ</button>
                        </noscript>
                    </div>
                </form>

                {{-- แถบสรุป 6 Stat Pills แบบรวดเร็ว --}}
                <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                    @foreach ($radarData['axisDetails'] as $axis)
                        <div class="p-2.5 rounded-xl bg-sidebar-surface/70 border border-sidebar-border text-center">
                            <p class="text-[10px] font-semibold text-sidebar-muted truncate">{{ $axis['label'] }}</p>
                            <p class="text-base font-extrabold text-white tabular-nums mt-0.5">
                                {{ number_format($axis['player'], 1) }}
                            </p>
                            <p class="text-[10px] font-mono text-amber-300/90 tabular-nums">
                                เป้า {{ number_format($axis['target'], 1) }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- คอลัมน์ขวา (5 Cols): 6-Axis Chart.js RPG Spider/Radar Chart --}}
            <div class="lg:col-span-5">
                <div class="rounded-2xl bg-sidebar-surface/90 border border-sidebar-border p-4 sm:p-5 shadow-soft-md"
                    x-data="rpgSpiderChart(@js($radarData['labels']), @js($radarData['playerStats']), @js($radarData['targetStats']))"
                    x-init="initChart()">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h2 class="text-sm font-bold text-white">Character Stat Radar</h2>
                            <p class="text-[11px] text-sidebar-muted">ค่าพลัง 6 แกนเทียบเกณฑ์ {{ $targetRole?->title_en ?? 'Target' }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-primary/20 text-neon-lavender border border-primary/30">
                            Bloom 0–4
                        </span>
                    </div>

                    <div class="relative w-full aspect-square max-h-[310px] mx-auto">
                        <canvas x-ref="canvas"></canvas>
                    </div>

                    <div class="mt-3 pt-3 border-t border-sidebar-border flex items-center justify-center gap-5 text-[11px] text-sidebar-muted">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
                            ค่า Stat ปัจจุบัน
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full border-2 border-dashed border-secondary"></span>
                            เกณฑ์ Target Class
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- =================================================================
      SECTION 2: LIGHT BENTO GRID (JOB MATCH, QUESTS, BLOOM BADGES, INVENTORY)
      ================================================================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- Bento 1 (Span 4): Job Match % Gauge & Must-Have Alert Flag --}}
        <div class="lg:col-span-4 bg-surface rounded-2xl border border-border p-6 shadow-soft-sm hover:shadow-soft-md transition-all flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-muted">Job Match Analysis</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-primary-light text-primary">
                        {{ $matchAnalysis['met_count'] }}/{{ $matchAnalysis['total_required'] }} ผ่านเกณฑ์
                    </span>
                </div>
                <h2 class="text-lg font-bold text-foreground mt-1">
                    {{ $targetRole?->title_th ?? 'ยังไม่ได้เลือกตำแหน่งงาน' }}
                </h2>
                <p class="text-xs text-muted">{{ $targetRole?->title_en }}</p>

                {{-- วงแหวนแสดง % Job Match --}}
                <div class="my-6 flex items-center justify-center">
                    <div class="relative w-36 h-36 flex items-center justify-center">
                        <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36">
                            <path class="text-primary-light" stroke-width="3.5" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path class="text-primary" stroke-dasharray="{{ $matchAnalysis['match_percent'] }}, 100"
                                stroke-width="3.5" stroke-linecap="round" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <div class="absolute text-center">
                            <span class="text-3xl font-extrabold text-primary tabular-nums">{{ $matchAnalysis['match_percent'] }}%</span>
                            <span class="block text-[11px] text-muted font-medium">ความพร้อม</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Must-Have Alert Flag --}}
            @if (! empty($matchAnalysis['must_have_gaps']))
                <div class="p-3.5 rounded-xl bg-neon-rose/35 border border-rose-200 space-y-1.5">
                    <p class="text-xs font-bold text-neon-rose-text flex items-center gap-1.5">
                        <span>⚠️ Must-Have Gap ({{ count($matchAnalysis['must_have_gaps']) }} ทักษะ)</span>
                    </p>
                    <ul class="text-[11px] text-neon-rose-text space-y-0.5">
                        @foreach (array_slice($matchAnalysis['must_have_gaps'], 0, 2) as $gap)
                            <li>&bull; <strong>{{ $gap['code'] }}</strong> ({{ $gap['name_th'] }}): ปัจจุบัน Lv.{{ $gap['actual'] }} / ต้องการ Lv.{{ $gap['required'] }}</li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="p-3.5 rounded-xl bg-neon-mint/40 border border-emerald-200 text-xs font-semibold text-neon-mint-text">
                    ✓ ผ่านเกณฑ์ทักษะจำเป็น (Must-Have) ครบถ้วนแล้ว
                </div>
            @endif
        </div>

        {{-- Bento 2 (Span 8): Bloom Mastery Badges & Equipped Skills --}}
        <div class="lg:col-span-8 bg-surface rounded-2xl border border-border p-6 shadow-soft-sm hover:shadow-soft-md transition-all flex flex-col justify-between space-y-5">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-muted">Bloom's Taxonomy Mastery</span>
                        <h2 class="text-lg font-bold text-foreground">ระดับสมรรถนะที่ปลดล็อกแล้ว</h2>
                    </div>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-primary-light text-primary">
                        รวม {{ $rpgStatus['unlocked_count'] }} ทักษะ
                    </span>
                </div>

                {{-- 4 Neon Pastel Level Badges --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach ($bloomSummary as $tier)
                        <div class="p-3.5 rounded-2xl bg-canvas border border-border text-center">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $tier['bg'] }} {{ $tier['text'] }}">
                                Lv.{{ $tier['level'] }} &bull; {{ $tier['name'] }}
                            </span>
                            <p class="text-2xl font-extrabold text-foreground mt-2 tabular-nums">{{ $tier['count'] }}</p>
                            <p class="text-[11px] text-muted mt-0.5 truncate">{{ $tier['name_th'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Equipped Skills Tags --}}
            <div class="pt-4 border-t border-border">
                <p class="text-xs font-bold text-muted mb-2.5">ทักษะประจำตัว (Equipped Skills)</p>
                @if ($equippedSkills->isEmpty())
                    <div class="p-4 rounded-xl bg-canvas border border-dashed border-border-strong text-xs text-muted text-center">
                        ยังไม่มีบันทึกทักษะในระบบ — เมื่อมีเกรดรายวิชาหรือหลักฐานผลงาน ทักษะของคุณจะปรากฏที่นี่
                    </div>
                @else
                    <div class="flex flex-wrap gap-2">
                        @foreach ($equippedSkills as $studentSkill)
                            @if ($studentSkill->skill && $studentSkill->level > 0)
                                @php
                                    $pillClass = match ($studentSkill->level) {
                                        1 => 'bg-neon-mint text-neon-mint-text',
                                        2 => 'bg-neon-cyan text-neon-cyan-text',
                                        3 => 'bg-neon-lavender text-neon-lavender-text',
                                        default => 'bg-neon-amber text-neon-amber-text',
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold border border-border bg-canvas">
                                    <span class="font-mono font-bold text-foreground">{{ $studentSkill->skill->code }}</span>
                                    <span class="text-muted">{{ $studentSkill->skill->name_th }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $pillClass }}">
                                        Lv.{{ $studentSkill->level }}
                                    </span>
                                    @if (! $studentSkill->is_verified)
                                        <span class="text-[10px] text-amber-700 font-medium">(Self)</span>
                                    @endif
                                </span>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Bento 3 (Span 7): Active Quests Board (วิชาและกิจกรรมปิด Gap) --}}
        <div class="lg:col-span-7 bg-surface rounded-2xl border border-border p-6 shadow-soft-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-secondary-hover">Quest Board (F08)</span>
                    <h2 class="text-lg font-bold text-foreground">ภารกิจแนะนำเพื่ออัปเลเวลสู่ Target Class</h2>
                </div>
                <span class="text-xs text-muted">{{ count($activeQuests) }} ภารกิจ</span>
            </div>

            @if (empty($activeQuests))
                <div class="p-6 rounded-2xl bg-canvas border border-border text-center text-xs text-muted">
                    ยินดีด้วย! คุณมีทักษะครบตามเกณฑ์ของตำแหน่ง <strong>{{ $targetRole?->title_th }}</strong> แล้ว ลองเลือกสลับ Target Class อื่นเพื่อท้าทายตัวเอง
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($activeQuests as $quest)
                        <div class="p-4 rounded-2xl bg-canvas border border-border hover:border-primary/40 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $quest['track'] === 'academic' ? 'bg-neon-cyan text-neon-cyan-text' : 'bg-neon-amber text-neon-amber-text' }}">
                                        {{ $quest['track_label'] }}
                                    </span>
                                    <span class="font-mono text-[11px] font-bold text-primary">{{ $quest['skill_code'] }}</span>
                                    @if ($quest['is_must_have'])
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-neon-rose text-neon-rose-text">Must-Have</span>
                                    @endif
                                </div>
                                <p class="text-sm font-bold text-foreground">{{ $quest['title'] }}</p>
                                <p class="text-xs text-muted">รางวัล: <span class="text-primary font-semibold">{{ $quest['reward'] }}</span></p>
                            </div>

                            <span class="px-3 py-1.5 rounded-full text-[11px] font-semibold bg-surface border border-border text-muted shrink-0 self-start sm:self-center">
                                Roadmap F08
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Bento 4 (Span 5): Inventory & Recent Evidence Submissions --}}
        <div class="lg:col-span-5 bg-surface rounded-2xl border border-border p-6 shadow-soft-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-muted">Evidence Inventory</span>
                        <h2 class="text-lg font-bold text-foreground">คลังผลงานและกิจกรรมล่าสุด</h2>
                    </div>
                    <span class="text-xs text-muted">F10</span>
                </div>

                @if ($recentActivities->isEmpty())
                    <div class="p-6 rounded-2xl bg-canvas border border-dashed border-border-strong text-center text-xs text-muted">
                        ยังไม่มีประวัติการส่งผลงานหรือโครงงาน
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($recentActivities as $activity)
                            <div class="p-3.5 rounded-2xl bg-canvas border border-border flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-foreground truncate">{{ $activity->title }}</p>
                                    <p class="text-[11px] text-muted mt-0.5">
                                        {{ strtoupper($activity->activity_type) }}
                                        &bull; {{ $activity->activity_date?->format('d/m/Y') ?? '-' }}
                                    </p>
                                </div>
                                @php
                                    $statusBadge = match ($activity->status) {
                                        'verified' => ['label' => 'รับรองแล้ว', 'class' => 'bg-neon-mint text-neon-mint-text'],
                                        'rejected' => ['label' => 'ส่งกลับแก้ไข', 'class' => 'bg-neon-rose text-neon-rose-text'],
                                        default => ['label' => $isExternal ? 'Self-Declared' : 'รอตรวจ', 'class' => 'bg-neon-amber text-neon-amber-text'],
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold shrink-0 {{ $statusBadge['class'] }}">
                                    {{ $statusBadge['label'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="mt-5 pt-4 border-t border-border">
                <a href="#" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-hover text-white text-xs font-semibold transition-colors shadow-soft-sm">
                    <span>+ ยื่นหลักฐานผลงานใหม่ (เร็วๆ นี้ใน F10)</span>
                </a>
            </div>
        </div>

    </div>

    {{-- Alpine.js Controller สำหรับ Chart.js 6-Axis RPG Spider Chart --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('rpgSpiderChart', (labels, playerStats, targetStats) => ({
                chart: null,
                initChart() {
                    if (typeof window.Chart === 'undefined') {
                        setTimeout(() => this.initChart(), 50);
                        return;
                    }
                    const ctx = this.$refs.canvas.getContext('2d');
                    this.chart = new window.Chart(ctx, {
                        type: 'radar',
                        data: {
                            labels: labels,
                            datasets: [
                                {
                                    label: 'ค่า Stat ปัจจุบัน (Bloom)',
                                    data: playerStats,
                                    backgroundColor: 'rgba(124, 58, 237, 0.35)',
                                    borderColor: '#a78bfa',
                                    borderWidth: 2.5,
                                    pointBackgroundColor: '#bae6fd',
                                    pointBorderColor: '#7c3aed',
                                    pointBorderWidth: 2,
                                    pointRadius: 4,
                                    pointHoverRadius: 6,
                                },
                                {
                                    label: 'เกณฑ์ Target Class',
                                    data: targetStats,
                                    backgroundColor: 'rgba(245, 158, 11, 0.08)',
                                    borderColor: '#f59e0b',
                                    borderWidth: 2,
                                    borderDash: [5, 4],
                                    pointBackgroundColor: '#fde68a',
                                    pointBorderColor: '#f59e0b',
                                    pointRadius: 3,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    backgroundColor: '#18181b',
                                    titleColor: '#f4f4f5',
                                    bodyColor: '#ddd6fe',
                                    borderColor: '#3f3f46',
                                    borderWidth: 1,
                                    padding: 10,
                                }
                            },
                            scales: {
                                r: {
                                    min: 0,
                                    max: 4,
                                    ticks: {
                                        stepSize: 1,
                                        color: '#a1a1aa',
                                        backdropColor: 'transparent',
                                        font: { size: 10, family: "'Plus Jakarta Sans', sans-serif" }
                                    },
                                    grid: {
                                        color: 'rgba(255, 255, 255, 0.12)',
                                    },
                                    angleLines: {
                                        color: 'rgba(255, 255, 255, 0.15)',
                                    },
                                    pointLabels: {
                                        color: '#f4f4f5',
                                        font: {
                                            size: 11,
                                            weight: '600',
                                            family: "'Plus Jakarta Sans', 'Prompt', sans-serif"
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }));
        });
    </script>

</x-layouts.student>
