<x-layouts.admin title="แดชบอร์ดภาพรวมระบบ">

    {{-- แถบต้อนรับด้านบนและสถานะระบบ --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                ยินดีต้อนรับ, {{ Auth::user()->name }}
            </h1>
            <p class="text-muted text-sm mt-1">
                ศูนย์ควบคุมและติดตามงานปฏิบัติการแพลตฟอร์มวัดระดับทักษะและเรซูเม่อิงสมรรถนะ (Bloom's Taxonomy)
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-primary-light text-primary border border-primary/20">
                <span class="w-2 h-2 rounded-full bg-primary"></span>
                ผู้ดูแลระบบสูงสุด (Super Admin)
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-canvas text-muted border border-border">
                <svg class="w-3.5 h-3.5 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                อัปเดต: {{ $generatedAt->format('H:i') }} น.
            </span>
        </div>
    </div>

    {{-- แถบแจ้งเตือนสถานะงานค้างและสัญญาณระบบ (Operational Alerts) --}}
    @if (! empty($operationalAlerts))
        <div class="space-y-3 mb-8">
            @foreach ($operationalAlerts as $alert)
                <div class="p-4 rounded-2xl border transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-soft-sm {{ $alert['level'] === 'warning' ? 'bg-neon-rose/15 border-rose-200 text-rose-950' : 'bg-neon-amber/20 border-amber-200 text-amber-950' }}">
                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 {{ $alert['level'] === 'warning' ? 'bg-neon-rose text-neon-rose-text' : 'bg-neon-amber text-neon-amber-text' }}">
                            @if ($alert['level'] === 'warning')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @endif
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider {{ $alert['level'] === 'warning' ? 'bg-rose-200 text-rose-800' : 'bg-amber-200 text-amber-900' }}">
                                    {{ $alert['badge'] }}
                                </span>
                                <h2 class="text-sm font-bold">{{ $alert['title'] }}</h2>
                            </div>
                            <p class="text-xs mt-1 leading-relaxed text-muted/90">{{ $alert['description'] }}</p>
                        </div>
                    </div>

                    @if (! empty($alert['action_url']) && $alert['action_url'] !== '#')
                        <a href="{{ $alert['action_url'] }}"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold bg-surface border border-border text-foreground hover:bg-canvas transition-colors shrink-0 shadow-soft-sm">
                            <span>{{ $alert['action_label'] }}</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex items-center justify-between mb-8 shadow-soft-sm">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-neon-mint text-neon-mint-text flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div>
                    <span class="font-bold">ระบบทำงานสมบูรณ์ ไม่มีงานค้างตรวจ</span>
                    <p class="text-emerald-700 text-[11px] mt-0.5">ทุกกิจกรรมได้รับการอนุมัติ และข้อมูลรายวิชามีการจับคู่ทักษะ IT ครบถ้วน</p>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                All Clear
            </span>
        </div>
    @endif

    {{-- Bento Grid: 4 Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        {{-- Card 1: นักศึกษาและผู้เรียน --}}
        <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm hover:shadow-soft-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-muted">นักศึกษา & ผู้เรียน</span>
                <div class="w-9 h-9 rounded-xl bg-neon-cyan/40 text-neon-cyan-text flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-foreground tracking-tight tabular-nums">
                {{ number_format($summaryMetrics['total_students']) }}
            </div>
            <p class="text-xs text-muted mt-2 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>เปิดใช้งานแล้ว {{ number_format($summaryMetrics['active_students']) }} บัญชี</span>
            </p>
        </div>

        {{-- Card 2: ผู้ประกอบการ --}}
        <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm hover:shadow-soft-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-muted">ผู้ประกอบการ / บริษัท</span>
                <div class="w-9 h-9 rounded-xl bg-neon-amber/40 text-neon-amber-text flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-foreground tracking-tight tabular-nums">
                {{ number_format($summaryMetrics['total_employers']) }}
            </div>
            <p class="text-xs text-muted mt-2 flex items-center gap-1.5">
                <span class="text-amber-700 font-semibold">{{ number_format($summaryMetrics['total_shortlists']) }}</span>
                <span>รายการคัดเลือกผู้สมัคร (Shortlists)</span>
            </p>
        </div>

        {{-- Card 3: คิวงานค้างตรวจ --}}
        <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm hover:shadow-soft-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-muted">คิวงานค้างตรวจประเมิน</span>
                <div class="w-9 h-9 rounded-xl {{ $summaryMetrics['pending_reviews'] > 0 ? 'bg-neon-rose text-neon-rose-text' : 'bg-neon-mint text-neon-mint-text' }} flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold tracking-tight tabular-nums {{ $summaryMetrics['pending_reviews'] > 0 ? 'text-rose-600' : 'text-foreground' }}">
                {{ number_format($summaryMetrics['pending_reviews']) }}
            </div>
            <p class="text-xs text-muted mt-2 flex items-center gap-1.5">
                @if ($summaryMetrics['pending_reviews'] > 0)
                    <span class="text-rose-600 font-medium">รอการตรวจประเมินทักษะ</span>
                @else
                    <span class="text-emerald-600 font-medium">ไม่มีงานตกค้าง</span>
                @endif
            </p>
        </div>

        {{-- Card 4: เรซูเม่ที่ออกในระบบ --}}
        <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm hover:shadow-soft-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-muted">เรซูเม่สมรรถนะที่ออก</span>
                <div class="w-9 h-9 rounded-xl bg-primary-light text-primary flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-foreground tracking-tight tabular-nums">
                {{ number_format($summaryMetrics['total_resumes']) }}
            </div>
            <p class="text-xs text-muted mt-2 flex items-center gap-1.5">
                <span class="text-primary font-semibold">{{ number_format($summaryMetrics['total_resume_views']) }}</span>
                <span>ครั้งที่เปิดดู (Impressions)</span>
            </p>
        </div>
    </div>

    {{-- Interactive Tabbed Command Center (Alpine.js Lens Switcher) --}}
    <div x-data="{ activeTab: 'operations' }" class="space-y-6">

        {{-- Tab Navigation Pills --}}
        <div class="flex items-center justify-between border-b border-border pb-3">
            <div class="flex items-center gap-2 overflow-x-auto">
                <button type="button" @click="activeTab = 'operations'"
                    :class="activeTab === 'operations' ? 'bg-primary text-white font-semibold shadow-soft-sm' : 'bg-surface text-muted hover:text-foreground hover:bg-canvas border border-border'"
                    class="px-4 py-2 rounded-full text-xs transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <span>งานปฏิบัติการและคิวงานด่วน</span>
                    @if ($summaryMetrics['pending_reviews'] > 0)
                        <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                    @endif
                </button>

                <button type="button" @click="activeTab = 'growth'"
                    :class="activeTab === 'growth' ? 'bg-primary text-white font-semibold shadow-soft-sm' : 'bg-surface text-muted hover:text-foreground hover:bg-canvas border border-border'"
                    class="px-4 py-2 rounded-full text-xs transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    <span>การเติบโตและกิจกรรมผู้ใช้</span>
                </button>

                <button type="button" @click="activeTab = 'catalog'"
                    :class="activeTab === 'catalog' ? 'bg-primary text-white font-semibold shadow-soft-sm' : 'bg-surface text-muted hover:text-foreground hover:bg-canvas border border-border'"
                    class="px-4 py-2 rounded-full text-xs transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>ความพร้อมของหลักสูตร & ทักษะ</span>
                </button>
            </div>

            <div class="hidden sm:flex items-center gap-2 text-xs text-muted">
                <span>มุมมองข้อมูลแบบ Real-time</span>
            </div>
        </div>

        {{-- LENS 1: งานปฏิบัติการและคิวงานด่วน (Operations & Tasks) --}}
        <div x-show="activeTab === 'operations'" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- คอลัมน์ซ้าย (2 Cols): คิวงานยื่นหลักฐานล่าสุด --}}
            <div class="lg:col-span-2 bg-surface rounded-2xl border border-border p-6 shadow-soft-sm">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h2 class="text-base font-bold text-foreground">กิจกรรมและหลักฐานล่าสุดในระบบ</h2>
                        <p class="text-xs text-muted mt-0.5">รายการผลงานที่นักศึกษายื่นเข้ามาเพื่อขอรับรองระดับทักษะ Bloom</p>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-canvas text-muted border border-border">
                        5 รายการล่าสุด
                    </span>
                </div>

                @if ($growthMetrics['recent_activities']->isEmpty())
                    <div class="p-8 text-center rounded-xl bg-canvas/40 border border-border/60">
                        <div class="w-10 h-10 mx-auto rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-foreground">ยังไม่มีรายการยื่นหลักฐานใหม่</p>
                        <p class="text-[11px] text-muted mt-0.5">เมื่อนักศึกษายื่นหลักฐานผลงาน รายการจะปรากฏในส่วนนี้เพื่อการติดตาม</p>
                    </div>
                @else
                    <div class="divide-y divide-border/60">
                        @foreach ($growthMetrics['recent_activities'] as $activity)
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="text-xs font-bold text-foreground truncate">{{ $activity->title }}</p>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-canvas text-muted border border-border">
                                            {{ $activity->activity_type }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-muted mt-0.5">
                                        โดย: <span class="font-medium text-foreground">{{ $activity->student->name ?? 'นักศึกษา' }}</span>
                                        &bull; วันที่: {{ $activity->activity_date ? $activity->activity_date->format('d/m/Y') : '-' }}
                                    </p>
                                </div>

                                <div class="shrink-0">
                                    @if ($activity->status === 'approved')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-neon-mint text-neon-mint-text">
                                            อนุมัติแล้ว
                                        </span>
                                    @elseif ($activity->status === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-neon-rose text-neon-rose-text">
                                            ส่งกลับแก้ไข
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-neon-amber text-neon-amber-text">
                                            รอการตรวจ
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- คอลัมน์ขวา (1 Col): แผงทางลัดจัดการ Master Data & ข้อมูลระบบ --}}
            <div class="space-y-6">
                <div class="bg-surface rounded-2xl border border-border p-6 shadow-soft-sm">
                    <h2 class="text-base font-bold text-foreground mb-1">เมนูด่วนของผู้ดูแลระบบ</h2>
                    <p class="text-xs text-muted mb-4">เข้าถึงฟังก์ชันจัดการหลักได้ทันที</p>

                    <div class="space-y-2.5">
                        <a href="{{ route('admin.users.import') }}"
                            class="flex items-center justify-between p-3.5 rounded-xl border border-border bg-canvas/40 hover:bg-canvas hover:border-primary/40 transition-colors group">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-primary-light text-primary flex items-center justify-center font-bold text-xs">
                                    F01
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-foreground group-hover:text-primary transition-colors block">นำเข้าบัญชีผู้ใช้ CSV</span>
                                    <span class="text-[10px] text-muted">นักศึกษา, อาจารย์ และแอดมิน</span>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-muted group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>

                        <div class="flex items-center justify-between p-3.5 rounded-xl border border-border bg-canvas/40">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-neon-amber/50 text-neon-amber-text flex items-center justify-center font-bold text-xs">
                                    F03
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-foreground block">จัดการตำแหน่งงาน & ทักษะ</span>
                                    <span class="text-[10px] text-muted">นิยาม Bloom & Role Catalog</span>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-canvas text-muted border border-border">Active ({{ $catalogHealth['total_roles'] }})</span>
                        </div>

                        <div class="flex items-center justify-between p-3.5 rounded-xl border border-border bg-canvas/40">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-neon-cyan/50 text-neon-cyan-text flex items-center justify-center font-bold text-xs">
                                    F04
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-foreground block">นำเข้ารายวิชา & เกรด</span>
                                    <span class="text-[10px] text-muted">Pre-validation & Course Mapping</span>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-canvas text-muted border border-border">{{ $catalogHealth['total_courses'] }} วิชา</span>
                        </div>

                        <div class="flex items-center justify-between p-3.5 rounded-xl border border-border bg-canvas/40">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-neon-mint/50 text-neon-mint-text flex items-center justify-center font-bold text-xs">
                                    F17
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-foreground block">แดชบอร์ดสถิติ & วิจัย</span>
                                    <span class="text-[10px] text-muted">Curriculum Gap & Anonymized CSV</span>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-canvas text-muted border border-border">พร้อมใช้งาน</span>
                        </div>
                    </div>
                </div>

                {{-- System Health Info --}}
                <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm text-xs">
                    <h3 class="font-bold text-foreground mb-3 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                        ข้อมูลสเปกระบบ (System Specification)
                    </h3>
                    <dl class="space-y-2 text-muted">
                        <div class="flex justify-between">
                            <dt>Framework สมรรถนะ:</dt>
                            <dd class="font-medium text-foreground">Bloom's Taxonomy (ระดับ 1–4)</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Tech Stack:</dt>
                            <dd class="font-medium text-foreground">Laravel 12 + Livewire + Tailwind v4</dd>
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

            {{-- ตารางรายชื่อบัญชีที่มีการสร้างหรือนำเข้าล่าสุด --}}
            <div x-data="{ userRoleFilter: 'all' }" class="bg-surface rounded-2xl border border-border p-6 shadow-soft-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                    <div>
                        <h2 class="text-base font-bold text-foreground">ผู้ใช้งานล่าสุดในระบบ</h2>
                        <p class="text-xs text-muted mt-0.5">รายชื่อบัญชีที่มีการสร้างหรือนำเข้าล่าสุด</p>
                    </div>

                    {{-- Role Filter Buttons --}}
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                        <button type="button" @click="userRoleFilter = 'all'"
                            :class="userRoleFilter === 'all' ? 'bg-primary text-white font-semibold' : 'bg-canvas text-muted hover:text-foreground'"
                            class="px-3 py-1 rounded-full text-xs transition-colors cursor-pointer">
                            ทั้งหมด
                        </button>
                        <button type="button" @click="userRoleFilter = 'student'"
                            :class="userRoleFilter === 'student' ? 'bg-primary text-white font-semibold' : 'bg-canvas text-muted hover:text-foreground'"
                            class="px-3 py-1 rounded-full text-xs transition-colors cursor-pointer">
                            นักศึกษา
                        </button>
                        <button type="button" @click="userRoleFilter = 'employer'"
                            :class="userRoleFilter === 'employer' ? 'bg-primary text-white font-semibold' : 'bg-canvas text-muted hover:text-foreground'"
                            class="px-3 py-1 rounded-full text-xs transition-colors cursor-pointer">
                            ผู้ประกอบการ
                        </button>
                        <button type="button" @click="userRoleFilter = 'faculty'"
                            :class="userRoleFilter === 'faculty' ? 'bg-primary text-white font-semibold' : 'bg-canvas text-muted hover:text-foreground'"
                            class="px-3 py-1 rounded-full text-xs transition-colors cursor-pointer">
                            อาจารย์
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-border text-muted font-semibold">
                                <th class="pb-3 px-2">รหัสนักศึกษา</th>
                                <th class="pb-3 px-2">ชื่อผู้ใช้</th>
                                <th class="pb-3 px-2">อีเมล</th>
                                <th class="pb-3 px-2">บทบาท</th>
                                <th class="pb-3 px-2">สถานะ</th>
                                <th class="pb-3 px-2 text-right">วันที่สร้าง</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/60">
                            @forelse ($growthMetrics['recent_users'] as $user)
                                <tr x-show="userRoleFilter === 'all' || userRoleFilter === '{{ $user->role }}'"
                                    class="hover:bg-canvas/50 transition-colors">
                                    <td class="py-3 px-2 font-mono text-muted tabular-nums">
                                        {{ $user->studentProfile?->student_code ?? '-' }}
                                    </td>
                                    <td class="py-3 px-2 font-medium text-foreground">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-lg bg-primary/10 text-primary font-bold text-[10px] flex items-center justify-center">
                                                {{ mb_substr($user->name, 0, 1) }}
                                            </div>
                                            <span class="truncate max-w-[160px]">{{ $user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-2 text-muted truncate max-w-[180px]">{{ $user->email }}</td>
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
                                    <td class="py-3 px-2 text-right text-muted font-mono text-[11px] tabular-nums">
                                        {{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-muted">ยังไม่มีข้อมูลผู้ใช้ในระบบ</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- LENS 2: การเติบโตและกิจกรรมผู้ใช้ (Growth & User Activity) --}}
        <div x-show="activeTab === 'growth'" x-cloak class="space-y-6">

            {{-- 3 Summary Cards for Growth --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
                    <span class="text-xs font-semibold text-muted">ผู้ใช้งานใหม่ใน 7 วันล่าสุด</span>
                    <div class="text-2xl font-extrabold text-foreground mt-2 tabular-nums">
                        +{{ number_format($growthMetrics['new_users_7d']) }}
                    </div>
                    <p class="text-xs text-emerald-600 mt-1">มีการลงทะเบียนหรือนำเข้าบัญชีใหม่</p>
                </div>

                <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
                    <span class="text-xs font-semibold text-muted">การกระจายตัวของอาจารย์และบุคลากร</span>
                    <div class="text-2xl font-extrabold text-foreground mt-2 tabular-nums">
                        {{ number_format($summaryMetrics['total_faculty']) }}
                    </div>
                    <p class="text-xs text-muted mt-1">อาจารย์ผู้สอน & หัวหน้าสาขาวิชา</p>
                </div>

                <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
                    <span class="text-xs font-semibold text-muted">ความสนใจของผู้ประกอบการ</span>
                    <div class="text-2xl font-extrabold text-foreground mt-2 tabular-nums">
                        {{ number_format($summaryMetrics['total_shortlists']) }}
                    </div>
                    <p class="text-xs text-muted mt-1">การคัดเลือกผู้สมัครที่ตรงสมรรถนะ</p>
                </div>
            </div>
        </div>

        {{-- LENS 3: ความพร้อมของหลักสูตรและทักษะ Bloom (Catalog & Skill Health) --}}
        <div x-show="activeTab === 'catalog'" x-cloak class="space-y-6">

            {{-- 3 KPI Cards for Catalog Readiness --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
                    <span class="text-xs font-semibold text-muted">อัตราการแมปทักษะรายวิชา</span>
                    <div class="flex items-baseline gap-2 mt-2">
                        <span class="text-3xl font-extrabold text-foreground tabular-nums">{{ $catalogHealth['mapping_percentage'] }}%</span>
                        <span class="text-xs text-muted">({{ $catalogHealth['mapped_courses'] }}/{{ $catalogHealth['total_courses'] }} วิชา)</span>
                    </div>
                    <div class="w-full bg-canvas rounded-full h-2 mt-3 overflow-hidden border border-border">
                        <div class="bg-primary h-2 rounded-full transition-all duration-500" style="width: {{ $catalogHealth['mapping_percentage'] }}%"></div>
                    </div>
                </div>

                <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
                    <span class="text-xs font-semibold text-muted">นิยามสมรรถนะ IT (Bloom)</span>
                    <div class="text-3xl font-extrabold text-foreground mt-2 tabular-nums">
                        {{ number_format($catalogHealth['total_skills']) }}
                    </div>
                    <p class="text-xs text-muted mt-2">ครอบคลุมระดับ 1–4 ตามมาตรฐานสากล</p>
                </div>

                <div class="bg-surface rounded-2xl border border-border p-5 shadow-soft-sm">
                    <span class="text-xs font-semibold text-muted">ตำแหน่งงานเป้าหมาย</span>
                    <div class="text-3xl font-extrabold text-foreground mt-2 tabular-nums">
                        {{ number_format($catalogHealth['total_roles']) }}
                    </div>
                    <p class="text-xs text-muted mt-2">สายงานซอฟต์แวร์และข้อมูลในระบบ</p>
                </div>
            </div>

            {{-- Role Catalog Readiness Cards --}}
            <div class="bg-surface rounded-2xl border border-border p-6 shadow-soft-sm">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h2 class="text-base font-bold text-foreground">ความพร้อมของตำแหน่งงานเป้าหมาย (Role Catalog Readiness)</h2>
                        <p class="text-xs text-muted mt-0.5">การกำหนดทักษะจำเป็น (Must-have) และทักษะเสริม (Nice-to-have) ประจำตำแหน่ง</p>
                    </div>
                    <span class="text-xs font-medium text-muted">แสดง {{ $catalogHealth['roles_list']->count() }} ตำแหน่งแรก</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse ($catalogHealth['roles_list'] as $role)
                        <div class="p-4 rounded-xl border border-border bg-canvas/30 hover:border-primary/40 transition-colors">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <h3 class="text-xs font-bold text-foreground">{{ $role->title_th }}</h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-primary-light text-primary">
                                    {{ $role->title_en }}
                                </span>
                            </div>

                            <p class="text-[11px] text-muted line-clamp-2 mb-3">
                                {{ $role->description_th ?? 'กำหนดทักษะมาตรฐานสำหรับสายงาน' }}
                            </p>

                            <div class="flex items-center justify-between pt-2 border-t border-border/60 text-[11px]">
                                <span class="inline-flex items-center gap-1 text-rose-700 font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Must-have: {{ $role->must_have_skills_count }} ทักษะ
                                </span>
                                <span class="inline-flex items-center gap-1 text-muted">
                                    Nice-to-have: {{ $role->nice_to_have_skills_count }} ทักษะ
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 py-8 text-center text-muted text-xs">
                            ยังไม่มีข้อมูลตำแหน่งงานในระบบ
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</x-layouts.admin>
