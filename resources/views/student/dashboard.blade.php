<x-layouts.student title="โปรไฟล์ RPG และระดับสมรรถนะ">

    <div x-data="studentDashboard(@js($rolePayloads), @js((string) ($targetRole?->id ?? '')), @js($equippedSkillItems))"
        @keydown.escape.window="showBloomGuide = false"
        class="space-y-6">

        {{-- =================================================================
          SECTION 1: HERO PROFILE, TARGET CLASS & 6-AXIS SPIDER RADAR (พื้นสว่างตาม DESIGN.md)
          ================================================================= --}}
        <section class="rounded-3xl bg-surface text-foreground border border-primary/20 shadow-soft-sm p-5 sm:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start lg:items-center">

                {{-- คอลัมน์ซ้าย (7 Cols): ตัวตนผู้เรียน, EXP, สถานะ PDPA และตัวเลือก Target Class --}}
                <div class="lg:col-span-7 space-y-5">

                    {{-- แถวป้ายสถานะ: ยศ, Track การรับรอง และสถานะ PDPA --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-primary text-white shadow-soft-sm whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            <span>LV.{{ $rpgStatus['level'] }} &bull; {{ $rpgStatus['rank_title'] }}</span>
                        </span>

                        @if ($isExternal)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-neon-amber text-neon-amber-text whitespace-nowrap">
                                <span class="w-2 h-2 rounded-full bg-amber-600" aria-hidden="true"></span>
                                <span>บุคคลภายนอก &bull; Self-Declared</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-neon-mint text-neon-mint-text whitespace-nowrap">
                                <span class="w-2 h-2 rounded-full bg-emerald-600" aria-hidden="true"></span>
                                <span>นักศึกษาในสถาบัน &bull; Verified Track</span>
                            </span>
                        @endif

                        <span title="{{ $pdpaStatus['hint'] }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium border whitespace-nowrap {{ $pdpaStatus['is_public'] ? 'bg-primary-light/70 text-primary border-primary/20' : 'bg-canvas text-muted border-border' }}">
                            <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <span>{{ $pdpaStatus['label'] }}</span>
                        </span>
                    </div>

                    {{-- ข้อมูลตัวละคร, Avatar และปุ่มคู่มือ Bloom & EXP --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 sm:gap-4">
                        <div class="flex items-center gap-3.5 sm:gap-5 min-w-0">
                            <div class="w-14 h-14 sm:w-18 sm:h-18 rounded-2xl bg-gradient-to-br from-primary to-secondary p-0.5 shrink-0 shadow-soft-sm">
                                <div class="w-full h-full rounded-[14px] bg-surface flex items-center justify-center text-xl sm:text-3xl font-extrabold text-primary">
                                    {{ mb_substr($user->name, 0, 1) }}
                                </div>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-semibold text-primary">
                                    {{ $rpgStatus['class_badge'] }}
                                </p>
                                <h1 class="text-xl sm:text-3xl font-bold font-heading text-foreground truncate mt-0.5">
                                    {{ $user->name }}
                                </h1>
                                <p class="text-xs sm:text-sm text-muted mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
                                    @if ($profile?->student_code)
                                        <span class="font-mono font-semibold text-foreground">ID: {{ $profile->student_code }}</span>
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

                        <button type="button"
                            @click="showBloomGuide = true"
                            class="min-h-[44px] sm:min-h-[38px] self-start sm:self-center shrink-0 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-canvas hover:bg-surface-hover text-foreground border border-border transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary whitespace-nowrap">
                            <svg class="w-4 h-4 text-primary shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>เกณฑ์ Bloom &amp; EXP</span>
                        </button>
                    </div>

                    {{-- EXP Progress Bar (ใช้ SVG เพื่อเลี่ยง Inline Style และรองรับ ARIA Progressbar) --}}
                    <div class="p-4 rounded-2xl bg-canvas border border-border space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1 text-xs">
                            <span class="font-semibold text-foreground">
                                Competency EXP &bull; <span class="text-muted font-normal">{{ $rpgStatus['rank_sub'] }}</span>
                            </span>
                            <span class="font-mono font-bold text-primary tabular-nums whitespace-nowrap">
                                {{ number_format($rpgStatus['xp']) }} / {{ number_format($rpgStatus['max_xp']) }} XP
                            </span>
                        </div>

                        <svg class="w-full h-3 rounded-full overflow-hidden block bg-primary-light"
                            role="progressbar"
                            aria-label="ความคืบหน้า Competency EXP"
                            aria-valuenow="{{ $rpgStatus['xp_percent'] }}"
                            aria-valuemin="0"
                            aria-valuemax="100">
                            <defs>
                                <linearGradient id="xp-progress-gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#7c3aed" />
                                    <stop offset="100%" stop-color="#f59e0b" />
                                </linearGradient>
                            </defs>
                            <rect x="0" y="0" width="100%" height="100%" rx="6" fill="#ede9fe" />
                            <rect x="0" y="0" width="{{ $rpgStatus['xp_percent'] }}%" height="100%" rx="6" fill="url(#xp-progress-gradient)" />
                        </svg>

                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-muted">
                            @if ($isExternal)
                                <span>ปลดล็อกแล้ว <strong class="text-foreground">{{ $rpgStatus['unlocked_count'] }}</strong> ทักษะ (ประเมินตนเองทั้งหมด)</span>
                            @else
                                <span>ปลดล็อกแล้ว <strong class="text-foreground">{{ $rpgStatus['unlocked_count'] }}</strong> ทักษะ (รับรองโดยสถาบัน {{ $rpgStatus['verified_count'] }} ทักษะ)</span>
                            @endif
                            <span class="whitespace-nowrap">Bloom's Taxonomy Lv.1–4</span>
                        </div>
                    </div>

                    {{-- Target Class Selector (สลับสายอาชีพทันทีฝั่ง Client ด้วย Alpine + Fallback GET) --}}
                    <form method="GET" action="{{ route('student.dashboard') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5 sm:gap-3">
                        <label for="role_id" class="text-xs font-semibold text-foreground whitespace-nowrap">
                            สายอาชีพเป้าหมาย (Target Class):
                        </label>
                        <div class="flex items-center gap-2.5 flex-1">
                            <select id="role_id" name="role_id"
                                x-model="selectedRoleId"
                                @change="selectRole()"
                                class="w-full sm:max-w-sm min-h-[44px] rounded-full bg-canvas border border-border-strong text-foreground text-xs sm:text-sm font-semibold px-4 py-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cursor-pointer">
                                @forelse ($allRoles as $role)
                                    <option value="{{ $role->id }}" @selected($targetRole && $targetRole->id === $role->id)>
                                        {{ $role->title_th }} ({{ $role->title_en }})
                                    </option>
                                @empty
                                    <option value="">ยังไม่มีตำแหน่งงานในระบบ</option>
                                @endforelse
                            </select>

                            <noscript>
                                <button type="submit" class="min-h-[44px] px-4 py-2 rounded-full bg-primary text-white text-xs font-semibold cursor-pointer">สลับ</button>
                            </noscript>

                            {{-- สรุปความพร้อมแบบเร็วบนจอมือถือ (เห็นเหนือ Fold คู่กับตัวเลือกสายอาชีพ) --}}
                            <div class="lg:hidden shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-full bg-primary-light text-primary text-xs font-bold tabular-nums whitespace-nowrap">
                                <span x-text="currentMatch.has_criteria ? currentMatch.match_percent + '% พร้อม' : 'รอเกณฑ์'"></span>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- คอลัมน์ขวา (5 Cols): 6-Axis Chart.js Spider Radar + ตารางสรุปตัวเลขแบบกางดูได้ --}}
                <div class="lg:col-span-5">
                    <div class="rounded-2xl bg-canvas border border-border p-4 sm:p-5">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <div class="min-w-0">
                                <h2 class="font-heading text-base font-bold text-foreground">กราฟสมรรถนะ 6 ด้าน</h2>
                                <p class="text-xs text-muted truncate">
                                    เทียบเกณฑ์ <span class="font-semibold text-foreground" x-text="currentPayload ? currentPayload.title_en : 'Target Class'">{{ $targetRole?->title_en ?? 'Target Class' }}</span>
                                </p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-primary-light text-primary shrink-0 whitespace-nowrap">
                                Bloom 0–4
                            </span>
                        </div>

                        <div class="relative w-full aspect-square max-h-[300px] mx-auto">
                            <canvas x-ref="canvas"
                                role="img"
                                :aria-label="'กราฟเรดาร์แสดงระดับสมรรถนะ 6 ด้านเทียบกับสายอาชีพ ' + (currentPayload ? currentPayload.title_th : '')"></canvas>

                            {{-- Fallback กรณีโหลด Chart.js ไม่สำเร็จ --}}
                            <div x-show="chartError" x-cloak
                                class="absolute inset-0 flex flex-col items-center justify-center text-center p-4 bg-surface/90 rounded-xl border border-border text-xs text-muted">
                                <p class="font-semibold text-foreground">ไม่สามารถแสดงผลกราฟเรดาร์ได้ชั่วคราว</p>
                                <p class="mt-1">กดดูตารางตัวเลข 6 แกนด้านล่างเพื่อเช็กคะแนนได้ทันที</p>
                            </div>
                        </div>

                        <div class="mt-2 pt-3 border-t border-border flex flex-wrap items-center justify-between gap-3 text-xs text-muted">
                            <div class="flex flex-wrap items-center gap-4">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-primary" aria-hidden="true"></span>
                                    <span>ค่า Stat ปัจจุบัน</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full border-2 border-dashed border-secondary" aria-hidden="true"></span>
                                    <span>เกณฑ์ Target Class</span>
                                </span>
                            </div>

                            <button type="button"
                                @click="showStatTable = !showStatTable"
                                :aria-expanded="showStatTable.toString()"
                                class="min-h-[36px] inline-flex items-center gap-1 text-xs font-semibold text-primary hover:text-primary-hover cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-lg px-2 py-1">
                                <span x-text="showStatTable ? 'ซ่อนตารางตัวเลข' : 'ดูตารางตัวเลข 6 แกน'">ดูตารางตัวเลข 6 แกน</span>
                                <svg class="w-3.5 h-3.5 transition-transform" :class="showStatTable ? 'rotate-180' : ''" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>

                        {{-- ตารางสรุปตัวเลข 6 แกน (Progressive Disclosure + ข้อมูลเข้าถึงได้สำหรับ Screen Reader) --}}
                        <div x-show="showStatTable" x-cloak x-transition class="mt-3 pt-3 border-t border-border">
                            <table class="w-full text-xs text-left">
                                <thead>
                                    <tr class="text-muted border-b border-border">
                                        <th class="py-1.5 font-semibold">ด้านสมรรถนะ</th>
                                        <th class="py-1.5 font-semibold text-right">ปัจจุบัน</th>
                                        <th class="py-1.5 font-semibold text-right">เป้าหมาย</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border/60">
                                    <template x-for="axis in currentAxes" :key="axis.key">
                                        <tr>
                                            <td class="py-1.5 text-foreground font-medium">
                                                <span x-text="axis.label"></span>
                                                <span class="text-muted" x-text="' (' + axis.label_th + ')'"></span>
                                            </td>
                                            <td class="py-1.5 text-right font-mono font-bold text-primary tabular-nums" x-text="Number(axis.player).toFixed(1)"></td>
                                            <td class="py-1.5 text-right font-mono font-semibold text-secondary-hover tabular-nums" x-text="Number(axis.target).toFixed(1)"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        {{-- ตารางซ่อนสำหรับ Screen Reader เมื่อตารางหลักถูกพับอยู่ --}}
                        <div class="sr-only" x-show="!showStatTable">
                            <table>
                                <caption>สรุปค่าสมรรถนะ 6 ด้านเทียบกับสายอาชีพเป้าหมาย</caption>
                                <thead>
                                    <tr>
                                        <th>ด้าน</th>
                                        <th>ปัจจุบัน</th>
                                        <th>เป้าหมาย</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="axis in currentAxes" :key="'sr-' + axis.key">
                                        <tr>
                                            <td x-text="axis.label + ' (' + axis.label_th + ')'"></td>
                                            <td x-text="Number(axis.player).toFixed(1)"></td>
                                            <td x-text="Number(axis.target).toFixed(1)"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- =================================================================
          SECTION 2: LIGHT BENTO GRID (JOB MATCH, BLOOM, QUESTS, INVENTORY)
          ================================================================= --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- Bento 1 (Span 4): Job Match % Gauge & Must-Have Alert Flag --}}
            <div class="lg:col-span-4 bg-surface rounded-2xl border border-border p-6 transition-all hover:shadow-soft-md hover:-translate-y-0.5 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="font-heading text-lg font-bold text-foreground" x-text="currentPayload ? currentPayload.title_th : 'ยังไม่ได้เลือกตำแหน่งงาน'">
                                {{ $targetRole?->title_th ?? 'ยังไม่ได้เลือกตำแหน่งงาน' }}
                            </h2>
                            <p class="text-xs text-muted mt-0.5" x-text="currentPayload ? currentPayload.title_en : ''">
                                {{ $targetRole?->title_en }}
                            </p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-primary-light text-primary whitespace-nowrap shrink-0 tabular-nums">
                            <span x-text="currentMatch.has_criteria ? (currentMatch.met_count + '/' + currentMatch.total_required + ' ผ่านเกณฑ์') : 'ยังไม่มีเกณฑ์'">
                                {{ $matchAnalysis['has_criteria'] ? $matchAnalysis['met_count'] . '/' . $matchAnalysis['total_required'] . ' ผ่านเกณฑ์' : 'ยังไม่มีเกณฑ์' }}
                            </span>
                        </span>
                    </div>

                    {{-- วงแหวนแสดง % Job Match --}}
                    <div class="my-6 flex items-center justify-center">
                        <div class="relative w-36 h-36 flex items-center justify-center">
                            <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36" role="img"
                                :aria-label="'ความพร้อมต่อตำแหน่งงาน ' + currentMatch.match_percent + ' เปอร์เซ็นต์'">
                                <path class="text-primary-light" stroke-width="3.5" stroke="currentColor" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path class="text-primary transition-all duration-500"
                                    :stroke-dasharray="currentMatch.match_percent + ', 100'"
                                    stroke-dasharray="{{ $matchAnalysis['match_percent'] }}, 100"
                                    stroke-width="3.5" stroke-linecap="round" stroke="currentColor" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            </svg>
                            <div class="absolute text-center">
                                <span class="text-3xl font-extrabold text-primary tabular-nums" x-text="currentMatch.match_percent + '%'">{{ $matchAnalysis['match_percent'] }}%</span>
                                <span class="block text-xs text-muted font-medium">ความพร้อม</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Must-Have Alert Flag / Empty Criteria Guardrail --}}
                <template x-if="!currentMatch.has_criteria">
                    <div class="p-3.5 rounded-xl bg-canvas border border-border text-xs font-medium text-muted">
                        ยังไม่มีเกณฑ์ทักษะสำหรับสายอาชีพนี้ ระบบจะคำนวณความพร้อมเมื่อมีการกำหนดเกณฑ์แล้ว
                    </div>
                </template>

                <template x-if="currentMatch.has_criteria && currentMatch.must_have_gaps.length > 0">
                    <div class="p-3.5 rounded-xl bg-neon-rose border border-rose-300 text-neon-rose-text space-y-1.5">
                        <p class="text-xs font-bold flex items-center gap-1.5">
                            <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span x-text="'ทักษะบังคับที่ยังขาด (' + currentMatch.must_have_gaps.length + ' ทักษะ)'"></span>
                        </p>
                        <ul class="text-xs space-y-1">
                            <template x-for="gap in currentMatch.must_have_gaps.slice(0, 2)" :key="gap.skill_id">
                                <li>
                                    &bull; <strong class="font-mono" x-text="gap.code"></strong>
                                    <span x-text="' (' + gap.name_th + '): ปัจจุบัน Lv.' + gap.actual + ' / ต้องการ Lv.' + gap.required"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>

                <template x-if="currentMatch.has_criteria && currentMatch.must_have_gaps.length === 0">
                    <div class="p-3.5 rounded-xl bg-neon-mint/55 border border-emerald-300 text-xs font-semibold text-neon-mint-text flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>ผ่านเกณฑ์ทักษะจำเป็น (Must-Have) ครบถ้วนแล้ว</span>
                    </div>
                </template>
            </div>

            {{-- Bento 2 (Span 8): Bloom Mastery Badges & Equipped Skills (กรองตาม Target Class + แหล่งที่มา) --}}
            <div class="lg:col-span-8 bg-surface rounded-2xl border border-border p-6 transition-all hover:shadow-soft-md hover:-translate-y-0.5 flex flex-col justify-between space-y-5">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h2 class="font-heading text-lg font-bold text-foreground">ระดับสมรรถนะตามกรอบ Bloom</h2>
                        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-primary-light text-primary whitespace-nowrap">
                            รวม {{ $rpgStatus['unlocked_count'] }} ทักษะ
                        </span>
                    </div>

                    {{-- 4 Neon Pastel Level Badges --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach ($bloomSummary as $tier)
                            <div class="p-3.5 rounded-xl bg-canvas border border-border/80 text-center">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold {{ $tier['bg'] }} {{ $tier['text'] }} whitespace-nowrap">
                                    Lv.{{ $tier['level'] }} &bull; {{ $tier['name'] }}
                                </span>
                                <p class="text-2xl font-extrabold text-foreground mt-2 tabular-nums">{{ $tier['count'] }}</p>
                                <p class="text-xs text-muted mt-1 leading-snug">{{ $tier['name_th'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Equipped Skills Tags + ตัวกรอง Target Class --}}
                <div class="pt-4 border-t border-border space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-xs font-bold text-foreground">ทักษะประจำตัวและที่มาการรับรอง</h3>

                        <div class="inline-flex rounded-full bg-canvas p-1 border border-border" role="group" aria-label="กรองทักษะประจำตัว">
                            <button type="button"
                                @click="skillFilter = 'all'"
                                :class="skillFilter === 'all' ? 'bg-primary text-white shadow-soft-sm' : 'text-muted hover:text-foreground'"
                                class="min-h-[36px] px-3 py-1 rounded-full text-xs font-semibold transition-colors cursor-pointer whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                ทั้งหมด (<span x-text="equippedSkills.length">{{ count($equippedSkillItems) }}</span>)
                            </button>
                            <button type="button"
                                @click="skillFilter = 'target'"
                                :class="skillFilter === 'target' ? 'bg-primary text-white shadow-soft-sm' : 'text-muted hover:text-foreground'"
                                class="min-h-[36px] px-3 py-1 rounded-full text-xs font-semibold transition-colors cursor-pointer whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                เฉพาะ Target Class
                            </button>
                        </div>
                    </div>

                    <template x-if="filteredSkills.length === 0">
                        <div class="p-4 rounded-xl bg-canvas border border-dashed border-border-strong text-xs text-muted text-center">
                            <span x-text="equippedSkills.length === 0 ? 'ยังไม่มีบันทึกทักษะในระบบ — เมื่อมีเกรดรายวิชาหรือหลักฐานผลงาน ทักษะของคุณจะปรากฏที่นี่' : 'ยังไม่มีทักษะที่ปลดล็อกในกลุ่มที่ตรงกับ Target Class นี้'"></span>
                        </div>
                    </template>

                    <div x-show="filteredSkills.length > 0" class="flex flex-wrap gap-2.5">
                        <template x-for="skill in filteredSkills" :key="skill.skill_id">
                            <div :title="skill.source_label"
                                class="inline-flex flex-wrap items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold border border-border bg-canvas">
                                <span class="font-mono font-bold text-foreground whitespace-nowrap shrink-0" x-text="skill.code"></span>
                                <span class="text-foreground font-medium" x-text="skill.name_th"></span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold whitespace-nowrap shrink-0"
                                    :class="bloomBadgeClass(skill.level)"
                                    x-text="'Lv.' + skill.level"></span>
                                <span class="text-xs font-medium whitespace-nowrap"
                                    :class="skill.is_verified ? 'text-neon-mint-text' : 'text-neon-amber-text'"
                                    x-text="skill.source_short"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Bento 3 (Span 7): Active Quests Board (วิชาและกิจกรรมปิด Gap) --}}
            <div class="lg:col-span-7 bg-surface rounded-2xl border border-border p-6 transition-all hover:shadow-soft-md hover:-translate-y-0.5">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <h2 class="font-heading text-lg font-bold text-foreground">ภารกิจแนะนำเพื่ออัปเลเวลสู่ Target Class</h2>
                    <span class="px-2.5 py-1 rounded-full bg-canvas border border-border text-xs font-semibold text-muted whitespace-nowrap shrink-0 tabular-nums"
                        x-text="currentQuests.length + ' ภารกิจ'">
                        {{ count($activeQuests) }} ภารกิจ
                    </span>
                </div>

                <template x-if="!currentMatch.has_criteria">
                    <div class="p-6 rounded-xl bg-canvas border border-border text-center text-xs text-muted">
                        ยังไม่มีรายการภารกิจ เนื่องจากสายอาชีพนี้ยังไม่ได้กำหนดเกณฑ์ทักษะในระบบ
                    </div>
                </template>

                <template x-if="currentMatch.has_criteria && currentQuests.length === 0">
                    <div class="p-6 rounded-xl bg-canvas border border-border text-center space-y-2">
                        <p class="text-sm font-bold text-foreground">
                            คุณมีทักษะครบตามเกณฑ์ของ <span x-text="currentPayload ? currentPayload.title_th : ''"></span> แล้ว
                        </p>
                        <p class="text-xs text-muted">
                            ก้าวต่อไปที่แนะนำ: สะสมหลักฐานผลงานเพื่อไต่ระดับสู่ Bloom Lv.4 หรือลองสลับ Target Class ด้านบนเพื่อเทียบเป้าหมายสายอาชีพอื่น
                        </p>
                    </div>
                </template>

                <div x-show="currentMatch.has_criteria && currentQuests.length > 0" class="space-y-3">
                    <template x-for="(quest, idx) in currentQuests" :key="idx">
                        <div class="p-4 rounded-xl bg-canvas border border-border/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold whitespace-nowrap"
                                        :class="quest.track === 'academic' ? 'bg-neon-cyan text-neon-cyan-text' : 'bg-neon-amber text-neon-amber-text'"
                                        x-text="quest.track_label"></span>
                                    <span class="font-mono text-xs font-bold text-primary whitespace-nowrap" x-text="quest.skill_code"></span>
                                    <span x-show="quest.is_must_have"
                                        class="px-2 py-0.5 rounded-full text-xs font-bold bg-neon-rose text-neon-rose-text whitespace-nowrap">
                                        Must-Have
                                    </span>
                                </div>
                                <p class="text-sm font-bold text-foreground" x-text="quest.title"></p>
                                <p class="text-xs text-muted">
                                    รางวัล: <span class="text-primary font-semibold" x-text="quest.reward"></span>
                                </p>
                            </div>

                            <span class="text-xs font-medium text-muted shrink-0 whitespace-nowrap self-start sm:self-center"
                                x-text="quest.track === 'academic' ? 'แผนเรียนในหลักสูตร' : 'กิจกรรมเสริมทักษะ'"></span>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Bento 4 (Span 5): Inventory & Recent Evidence Submissions --}}
            <div class="lg:col-span-5 bg-surface rounded-2xl border border-border p-6 transition-all hover:shadow-soft-md hover:-translate-y-0.5 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h2 class="font-heading text-lg font-bold text-foreground">คลังผลงานและกิจกรรมล่าสุด</h2>
                        <span class="text-xs text-muted whitespace-nowrap">สูงสุด 5 รายการ</span>
                    </div>

                    @if (empty($recentActivityItems))
                        <div class="p-6 rounded-xl bg-canvas border border-dashed border-border-strong text-center text-xs text-muted">
                            ยังไม่มีประวัติการส่งผลงานหรือโครงงาน
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach ($recentActivityItems as $activity)
                                <div class="p-3.5 rounded-xl bg-canvas border border-border/80 space-y-2">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-xs sm:text-sm font-bold text-foreground leading-snug">{{ $activity['title'] }}</p>
                                            <p class="text-xs text-muted mt-0.5">
                                                {{ $activity['type_label'] }} &bull; {{ $activity['date_label'] }}
                                            </p>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold shrink-0 whitespace-nowrap {{ $activity['status_class'] }}">
                                            {{ $activity['status_label'] }}
                                        </span>
                                    </div>

                                    @if (! empty($activity['skill_tags']))
                                        <div class="flex flex-wrap items-center gap-1.5 pt-1">
                                            @foreach ($activity['skill_tags'] as $tag)
                                                <span class="px-2 py-0.5 rounded-full text-xs font-mono font-semibold bg-primary-light text-primary whitespace-nowrap">
                                                    {{ $tag['code'] }}@if ($tag['level']) Lv.{{ $tag['level'] }}@endif
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mt-5 pt-4 border-t border-border">
                    <button type="button" disabled aria-disabled="true"
                        class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-canvas text-muted border border-border text-xs font-semibold cursor-not-allowed">
                        <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>เปิดให้ยื่นหลักฐานผลงานใหม่เร็วๆ นี้</span>
                    </button>
                </div>
            </div>

        </div>

        {{-- =================================================================
          MODAL คู่มือเกณฑ์ Bloom's Taxonomy, EXP และ Dual-Verification
          ================================================================= --}}
        <div x-show="showBloomGuide"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="bloom-guide-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div x-show="showBloomGuide" x-transition.opacity @click="showBloomGuide = false"
                class="fixed inset-0 bg-foreground/50 backdrop-blur-xs"></div>

            <div x-show="showBloomGuide"
                x-transition
                class="relative w-full max-w-lg rounded-2xl bg-surface text-foreground border border-border shadow-soft-lg p-6 space-y-4 max-h-[85vh] overflow-y-auto">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="bloom-guide-title" class="font-heading text-lg font-bold text-foreground">
                        กติกาการวัดสมรรถนะ Bloom's Taxonomy &amp; EXP
                    </h2>
                    <button type="button" @click="showBloomGuide = false" aria-label="ปิดหน้าต่างคู่มือ"
                        class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-full hover:bg-canvas text-muted hover:text-foreground cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-3 text-xs text-foreground leading-relaxed">
                    <div class="p-3.5 rounded-xl bg-canvas border border-border space-y-1.5">
                        <p class="font-bold text-primary">1. ระบบรับรองสองชั้น (Dual-Verification)</p>
                        <p class="text-muted">
                            <strong class="text-foreground">เกรดรายวิชา:</strong> ปลดล็อกสมรรถนะได้สูงสุด <strong class="text-foreground">Bloom Lv.1–2</strong> (Remember / Understand) เพื่อยืนยันพื้นฐานทางวิชาการ
                        </p>
                        <p class="text-muted">
                            <strong class="text-foreground">หลักฐานผลงาน (Lv.3–4):</strong> การเลื่อนระดับเป็น Apply และ Analyze ต้องยื่นหลักฐานผลงานจากอย่างน้อย <strong class="text-foreground">2 แหล่งที่แตกต่างกัน</strong> และผ่านการรับรองจากอาจารย์ที่ปรึกษา
                        </p>
                    </div>

                    <div class="p-3.5 rounded-xl bg-canvas border border-border space-y-1.5">
                        <p class="font-bold text-primary">2. ระดับ Bloom 1–4</p>
                        <ul class="space-y-1 text-muted">
                            <li>&bull; <strong class="text-neon-mint-text">Lv.1 Remember:</strong> จำและอธิบายแนวคิดพื้นฐานได้</li>
                            <li>&bull; <strong class="text-neon-cyan-text">Lv.2 Understand:</strong> เข้าใจและประยุกต์ทำตามแบบแผนได้</li>
                            <li>&bull; <strong class="text-neon-lavender-text">Lv.3 Apply:</strong> นำไปสร้างโครงงานหรือแก้ปัญหาจริงได้</li>
                            <li>&bull; <strong class="text-neon-amber-text">Lv.4 Analyze:</strong> วิเคราะห์ ออกแบบระบบ และปรับปรุงเชิงลึกได้</li>
                        </ul>
                    </div>

                    <div class="p-3.5 rounded-xl bg-canvas border border-border space-y-1">
                        <p class="font-bold text-primary">3. วิธีคำนวณ Competency EXP</p>
                        <p class="text-muted">
                            ระบบคำนวณ <strong class="text-foreground">EXP = ผลรวมระดับ Bloom ของทุกทักษะ &times; 100 XP</strong> โดยบัญชีบุคคลภายนอกจะแสดงสถานะ <strong class="text-foreground">Self-Declared</strong> แยกจากบัญชีนักศึกษาในสถาบันอย่างชัดเจน
                        </p>
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="button" @click="showBloomGuide = false"
                        class="min-h-[44px] px-5 py-2 rounded-full bg-primary hover:bg-primary-hover text-white text-xs font-semibold cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        เข้าใจแล้ว
                    </button>
                </div>
            </div>
        </div>

    </div>

    {{-- Alpine.js Controller สำหรับ Student Dashboard & Chart.js 6-Axis Spider Chart --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('studentDashboard', (rolePayloads, initialRoleId, equippedSkills) => {
                // เก็บ Chart instance นอก Alpine Proxy เพื่อป้องกัน infinite recursion ตอน update()
                let chartInstance = null;

                return {
                    rolePayloads: rolePayloads || {},
                    selectedRoleId: initialRoleId || '',
                    equippedSkills: equippedSkills || [],
                    skillFilter: 'all',
                    showStatTable: false,
                    showBloomGuide: false,
                    chartError: false,
                    chartRetries: 0,

                    get currentPayload() {
                        return this.rolePayloads[this.selectedRoleId] || null;
                    },

                    get currentMatch() {
                        return this.currentPayload?.matchAnalysis || {
                            match_percent: 0,
                            must_have_gaps: [],
                            gaps: [],
                            met_count: 0,
                            total_required: 0,
                            has_criteria: false,
                        };
                    },

                    get currentQuests() {
                        return this.currentPayload?.activeQuests || [];
                    },

                    get currentAxes() {
                        return this.currentPayload?.radarData?.axisDetails || [];
                    },

                    get filteredSkills() {
                        if (this.skillFilter !== 'target') {
                            return this.equippedSkills;
                        }
                        const reqIds = this.currentPayload?.requiredSkillIds || [];
                        return this.equippedSkills.filter((skill) => reqIds.includes(skill.skill_id));
                    },

                    bloomBadgeClass(level) {
                        if (level === 1) return 'bg-neon-mint text-neon-mint-text';
                        if (level === 2) return 'bg-neon-cyan text-neon-cyan-text';
                        if (level === 3) return 'bg-neon-lavender text-neon-lavender-text';
                        return 'bg-neon-amber text-neon-amber-text';
                    },

                    formatRadarLabels(labels) {
                        const raw = Array.from(labels || []);
                        const compactMap = {
                            'System Design': ['System', 'Design'],
                            'Testing & QA': ['Testing', '& QA'],
                            'Cloud & Ops': ['Cloud', '& Ops'],
                        };
                        if (window.innerWidth < 640) {
                            return raw.map((label) => compactMap[label] || label);
                        }
                        return raw;
                    },

                    init() {
                        this.$nextTick(() => this.initChart());
                    },

                    selectRole() {
                        if (this.selectedRoleId) {
                            const url = new URL(window.location.href);
                            url.searchParams.set('role_id', this.selectedRoleId);
                            window.history.replaceState({}, '', url);
                        }

                        if (chartInstance && this.currentPayload?.radarData) {
                            const radar = this.currentPayload.radarData;
                            chartInstance.data.labels = this.formatRadarLabels(radar.labels);
                            chartInstance.data.datasets[0].data = Array.from(radar.playerStats || []);
                            chartInstance.data.datasets[1].data = Array.from(radar.targetStats || []);
                            chartInstance.update();
                        }
                    },

                    initChart() {
                        if (typeof window.Chart === 'undefined') {
                            if (this.chartRetries >= 20) {
                                this.chartError = true;
                                return;
                            }
                            this.chartRetries++;
                            setTimeout(() => this.initChart(), 100);
                            return;
                        }

                        const canvas = this.$refs.canvas;
                        if (!canvas) {
                            return;
                        }

                        const existingChart = window.Chart.getChart(canvas);
                        if (existingChart) {
                            existingChart.destroy();
                        }

                        const radar = this.currentPayload?.radarData || {
                            labels: [],
                            playerStats: [],
                            targetStats: [],
                        };

                        const ctx = canvas.getContext('2d');
                        const isMobile = window.innerWidth < 640;

                        chartInstance = new window.Chart(ctx, {
                            type: 'radar',
                            data: {
                                labels: this.formatRadarLabels(radar.labels),
                                datasets: [
                                    {
                                        label: 'ค่า Stat ปัจจุบัน (Bloom)',
                                        data: Array.from(radar.playerStats || []),
                                        backgroundColor: 'rgba(124, 58, 237, 0.18)',
                                        borderColor: '#7c3aed',
                                        borderWidth: 2.5,
                                        pointBackgroundColor: '#ffffff',
                                        pointBorderColor: '#7c3aed',
                                        pointBorderWidth: 2,
                                        pointRadius: 4,
                                        pointHoverRadius: 6,
                                    },
                                    {
                                        label: 'เกณฑ์ Target Class',
                                        data: Array.from(radar.targetStats || []),
                                        backgroundColor: 'rgba(245, 158, 11, 0.08)',
                                        borderColor: '#f59e0b',
                                        borderWidth: 2,
                                        borderDash: [5, 4],
                                        pointBackgroundColor: '#fef3c7',
                                        pointBorderColor: '#d97706',
                                        pointRadius: 3,
                                    },
                                ],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: true,
                                layout: {
                                    padding: isMobile
                                        ? { top: 10, right: 18, bottom: 10, left: 18 }
                                        : { top: 4, right: 10, bottom: 4, left: 10 },
                                },
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: '#18181b',
                                        titleColor: '#f4f4f5',
                                        bodyColor: '#ede9fe',
                                        borderColor: '#3f3f46',
                                        borderWidth: 1,
                                        padding: 10,
                                        callbacks: {
                                            label: (context) => `${context.dataset.label}: Lv.${Number(context.raw).toFixed(1)}`,
                                        },
                                    },
                                },
                                scales: {
                                    r: {
                                        min: 0,
                                        max: 4,
                                        ticks: {
                                            stepSize: 1,
                                            color: '#64748b',
                                            backdropColor: 'transparent',
                                            font: {
                                                size: 11,
                                                family: "'Plus Jakarta Sans', sans-serif",
                                            },
                                        },
                                        grid: {
                                            color: 'rgba(15, 23, 42, 0.08)',
                                        },
                                        angleLines: {
                                            color: 'rgba(15, 23, 42, 0.12)',
                                        },
                                        pointLabels: {
                                            color: '#0f172a',
                                            padding: 6,
                                            font: {
                                                size: isMobile ? 11 : 12,
                                                weight: '600',
                                                family: "'Plus Jakarta Sans', 'Prompt', sans-serif",
                                            },
                                        },
                                    },
                                },
                            },
                        });
                    },
                };
            });
        });
    </script>

</x-layouts.student>
