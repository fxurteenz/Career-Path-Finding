<x-layouts.student title="โปรไฟล์ RPG และระดับสมรรถนะ">

    {{-- หมายเหตุสไตล์ (DESIGN.md "Notebook Arcade"):
         สี 60-30-10 = 60% พื้นขาว/paper, 30% ม่วง, 7% เหลือง (ดาวเลเวล, ปลายหลอด EXP, เควสกิจกรรม, เกณฑ์ในกราฟ), 3% ชมพู Bubblegum (ตกแต่งเท่านั้น)
         การ์ดหลัก = พื้นขาว + ขอบ ink 2px + เงาทึบ shadow-hard, ไทล์ย่อยในการ์ด = bg-paper + ขอบ ink/15 (ไม่มีเงา)
         ป้าย/สติกเกอร์ = ขอบ ink 1px, ปุ่มหลัก = ขอบ ink 2px + shadow-hard-sm และยุบลงเมื่อกด
         Micro-interaction ขยับเฉพาะภาชนะ/ของตกแต่ง ไม่เปลี่ยนตัวเลขหรือข้อความที่ต้องอ่าน
         ตัวหนังสือ: คำอธิบายภาษาไทยใช้ text-sm + leading-relaxed + text-ink-muted, ป้ายสั้นใช้ text-xs ได้, รหัส/ตัวเลขใช้ tabular-nums (ไม่ใช้ฟอนต์ monospace ของระบบ) --}}
    <div x-data="studentDashboard(@js($rolePayloads), @js((string) ($targetRole?->id ?? '')), @js($equippedSkillItems))"
        @keydown.escape.window="showBloomGuide = false"
        class="space-y-6">

        {{-- =================================================================
          SECTION 1: HERO PROFILE, TARGET CLASS & 6-AXIS SPIDER RADAR
          ================================================================= --}}
        <section class="group/hero relative rounded-3xl bg-surface text-foreground border-2 border-ink shadow-hard p-5 sm:p-8 animate-pop-in">
            {{-- เทปกาวสีชมพู Bubblegum แปะมุมการ์ด (ตกแต่งเท่านั้น) เอียงเพิ่มเมื่อ hover การ์ด --}}
            <span aria-hidden="true" class="absolute -top-3 left-8 sm:left-12 w-20 sm:w-24 h-6 rounded-sm bg-bubblegum/90 border border-ink/15 -rotate-3 transition-transform duration-500 ease-spring group-hover/hero:-rotate-6"></span>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start lg:items-center">

                {{-- คอลัมน์ซ้าย (7 Cols): ตัวตนผู้เรียน, EXP, สถานะ PDPA และตัวเลือก Target Class --}}
                <div class="lg:col-span-7 space-y-5">

                    {{-- แถวป้ายสถานะ: ยศ, Track การรับรอง และสถานะ PDPA --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-primary text-white border-2 border-ink whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 shrink-0 text-secondary" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            <span>LV.{{ $rpgStatus['level'] }} &bull; {{ $rpgStatus['rank_title'] }}</span>
                        </span>

                        @if ($isExternal)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-neon-amber text-neon-amber-text border border-ink whitespace-nowrap">
                                <span class="w-2 h-2 rounded-full bg-amber-600" aria-hidden="true"></span>
                                <span>บุคคลภายนอก &bull; Self-Declared</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-neon-mint text-neon-mint-text border border-ink whitespace-nowrap">
                                <span class="w-2 h-2 rounded-full bg-emerald-600" aria-hidden="true"></span>
                                <span>นักศึกษาในสถาบัน &bull; Verified Track</span>
                            </span>
                        @endif

                        <span title="{{ $pdpaStatus['hint'] }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $pdpaStatus['is_public'] ? 'bg-primary-light text-primary border border-ink' : 'bg-surface text-ink-muted border border-dashed border-ink/40' }}">
                            <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <span>{{ $pdpaStatus['label'] }}</span>
                        </span>
                    </div>

                    {{-- ข้อมูลตัวละคร, Avatar และปุ่มคู่มือ Bloom & EXP --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 sm:gap-4">
                        <div class="flex items-center gap-4 sm:gap-6 min-w-0">
                            {{-- Avatar สติกเกอร์สีม่วง + ดาวหยักสีเหลืองบอกเลเวล (ตกแต่ง, ระดับอ่านจากป้าย LV ด้านบนแล้ว)
                                 Hover: Avatar ตั้งตรง และดาวหมุนเด้ง --}}
                            <div class="group/avatar relative shrink-0">
                                <div class="w-14 h-14 sm:w-18 sm:h-18 rounded-2xl bg-primary border-2 border-ink shadow-hard-sm -rotate-3 transition-transform duration-300 ease-spring group-hover/avatar:rotate-0 group-hover/avatar:scale-105 flex items-center justify-center text-xl sm:text-3xl font-extrabold text-white">
                                    {{ mb_substr($user->name, 0, 1) }}
                                </div>
                                <span aria-hidden="true" class="absolute -bottom-2 -right-3 w-8 h-8 sm:w-9 sm:h-9 rotate-12 animate-star-pop transition-transform duration-500 ease-spring group-hover/avatar:rotate-[100deg] group-hover/avatar:scale-110">
                                    <svg class="w-full h-full" viewBox="0 0 40 40">
                                        <polygon class="fill-secondary stroke-ink" stroke-width="2.5" stroke-linejoin="round"
                                            points="20.0,1.0 23.9,5.3 29.5,3.5 30.7,9.3 36.5,10.5 34.7,16.1 39.0,20.0 34.7,23.9 36.5,29.5 30.7,30.7 29.5,36.5 23.9,34.7 20.0,39.0 16.1,34.7 10.5,36.5 9.3,30.7 3.5,29.5 5.3,23.9 1.0,20.0 5.3,16.1 3.5,10.5 9.3,9.3 10.5,3.5 16.1,5.3" />
                                    </svg>
                                    <span class="absolute inset-0 flex items-center justify-center text-xs font-extrabold text-ink tabular-nums">{{ $rpgStatus['level'] }}</span>
                                </span>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-primary">
                                    {{ $rpgStatus['class_badge'] }}
                                </p>
                                <h1 class="text-xl sm:text-3xl font-bold font-heading text-ink truncate mt-0.5">
                                    {{ $user->name }}
                                </h1>
                                <p class="text-sm text-ink-muted mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
                                    @if ($profile?->student_code)
                                        <span class="font-semibold text-foreground tabular-nums tracking-wide">ID: {{ $profile->student_code }}</span>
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
                            class="group min-h-[44px] sm:min-h-[38px] self-start sm:self-center shrink-0 inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold bg-surface text-primary hover:bg-primary-light border-2 border-ink shadow-hard-sm transition duration-200 ease-spring hover:-translate-y-0.5 hover:shadow-hard active:translate-y-0 active:shadow-none motion-reduce:transition-none cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 whitespace-nowrap">
                            <svg class="w-4 h-4 shrink-0 transition-transform duration-300 ease-spring group-hover:rotate-12 group-hover:scale-110" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>เกณฑ์ Bloom &amp; EXP</span>
                        </button>
                    </div>

                    {{-- EXP Progress Bar แบบหลอดพลังแบ่งช่อง (ใช้ SVG เพื่อเลี่ยง Inline Style และรองรับ ARIA Progressbar) --}}
                    <div class="p-4 rounded-2xl bg-paper border border-ink/15 space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1 text-xs">
                            <span class="font-bold text-ink">
                                Competency EXP &bull; <span class="text-ink-muted font-normal">{{ $rpgStatus['rank_sub'] }}</span>
                            </span>
                            <span class="font-extrabold text-primary tabular-nums whitespace-nowrap tracking-wide">
                                {{ number_format($rpgStatus['xp']) }} / {{ number_format($rpgStatus['max_xp']) }} XP
                            </span>
                        </div>

                        <div class="relative h-4 rounded-full border-2 border-ink bg-primary-light overflow-hidden">
                            <svg class="w-full h-full block"
                                role="progressbar"
                                aria-label="ความคืบหน้า Competency EXP"
                                aria-valuenow="{{ $rpgStatus['xp_percent'] }}"
                                aria-valuemin="0"
                                aria-valuemax="100">
                                <defs>
                                    {{-- ไล่สีม่วง → ม่วงสว่าง (กลุ่ม 30% สีม่วง อ่านค่าจาก Design Token) --}}
                                    <linearGradient id="xp-progress-gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" class="[stop-color:var(--color-primary)]" />
                                        <stop offset="100%" class="[stop-color:var(--color-primary-bright)]" />
                                    </linearGradient>
                                </defs>
                                {{-- หลอดค่อย ๆ เติมจากซ้ายตอนโหลด (ค่าตัวเลข XP ด้านบนแสดงค่าจริงตลอด) --}}
                                <g class="origin-left animate-bar-grow">
                                    <rect x="0" y="0" width="{{ $rpgStatus['xp_percent'] }}%" height="100%" fill="url(#xp-progress-gradient)" />
                                </g>
                                {{-- เส้นแบ่งช่องทุก 10% ให้ดูเป็นหลอดพลังแบบเกม --}}
                                @for ($tick = 1; $tick < 10; $tick++)
                                    <line x1="{{ $tick * 10 }}%" y1="0" x2="{{ $tick * 10 }}%" y2="100%" class="stroke-surface/80" stroke-width="2" />
                                @endfor
                                {{-- จุดเหลืองที่ปลายหลอด = ตำแหน่ง EXP ล่าสุด (accent 10%) --}}
                                @if ($rpgStatus['xp_percent'] > 0)
                                    <g class="origin-left animate-bar-grow">
                                        <circle cx="{{ max(2, min($rpgStatus['xp_percent'], 98)) }}%" cy="50%" r="4" class="fill-secondary stroke-ink" stroke-width="1.5" />
                                    </g>
                                @endif
                            </svg>
                            {{-- แสงวิ่งผ่านหลอด 1 รอบหลังโหลด (ตกแต่ง) --}}
                            <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 w-1/4 bg-linear-to-r from-transparent via-white/70 to-transparent animate-shine"></span>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 text-sm text-ink-muted leading-relaxed">
                            @if ($isExternal)
                                <span>ปลดล็อกแล้ว <strong class="text-ink">{{ $rpgStatus['unlocked_count'] }}</strong> ทักษะ (ประเมินตนเองทั้งหมด)</span>
                            @else
                                <span>ปลดล็อกแล้ว <strong class="text-ink">{{ $rpgStatus['unlocked_count'] }}</strong> ทักษะ (รับรองโดยสถาบัน {{ $rpgStatus['verified_count'] }} ทักษะ)</span>
                            @endif
                            <span class="whitespace-nowrap">Bloom's Taxonomy Lv.1–4</span>
                        </div>
                    </div>

                    {{-- Target Class Selector (สลับสายอาชีพทันทีฝั่ง Client ด้วย Alpine + Fallback GET) --}}
                    <form method="GET" action="{{ route('student.dashboard') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5 sm:gap-3">
                        <label for="role_id" class="text-sm font-bold text-ink whitespace-nowrap">
                            สายอาชีพเป้าหมาย (Target Class):
                        </label>
                        <div class="flex items-center gap-2.5 flex-1">
                            <select id="role_id" name="role_id"
                                x-model="selectedRoleId"
                                @change="selectRole()"
                                class="w-full sm:max-w-sm min-h-[44px] rounded-full bg-surface border-2 border-ink shadow-hard-sm text-ink text-xs sm:text-sm font-semibold px-4 py-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cursor-pointer">
                                @forelse ($allRoles as $role)
                                    <option value="{{ $role->id }}" @selected($targetRole && $targetRole->id === $role->id)>
                                        {{ $role->title_th }} ({{ $role->title_en }})
                                    </option>
                                @empty
                                    <option value="">ยังไม่มีตำแหน่งงานในระบบ</option>
                                @endforelse
                            </select>

                            <noscript>
                                <button type="submit" class="min-h-[44px] px-4 py-2 rounded-full bg-primary text-white border-2 border-ink text-xs font-semibold cursor-pointer">สลับ</button>
                            </noscript>

                            {{-- สรุปความพร้อมแบบเร็วบนจอมือถือ (เห็นเหนือ Fold คู่กับตัวเลือกสายอาชีพ) --}}
                            <div class="lg:hidden shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-full bg-primary text-white border-2 border-ink text-xs font-extrabold tabular-nums whitespace-nowrap"
                                :class="bump ? 'animate-bump' : ''">
                                <span x-text="currentMatch.has_criteria ? currentMatch.match_percent + '% พร้อม' : 'รอเกณฑ์'"></span>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- คอลัมน์ขวา (5 Cols): 6-Axis Chart.js Spider Radar + ตารางสรุปตัวเลขแบบกางดูได้ --}}
                <div class="lg:col-span-5">
                    <div class="rounded-2xl bg-paper border border-ink/15 p-4 sm:p-5">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <div class="min-w-0">
                                <h2 class="font-heading text-base font-bold text-ink">
                                    <span class="marker-highlight">กราฟสมรรถนะ 6 ด้าน</span>
                                </h2>
                                <p class="text-sm text-ink-muted truncate mt-0.5">
                                    เทียบเกณฑ์ <span class="font-semibold text-foreground" x-text="currentPayload ? currentPayload.title_en : 'Target Class'">{{ $targetRole?->title_en ?? 'Target Class' }}</span>
                                </p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-primary-light text-primary border border-ink shrink-0 whitespace-nowrap">
                                Bloom 0–4
                            </span>
                        </div>

                        <div class="relative w-full aspect-square max-h-[300px] mx-auto">
                            <canvas x-ref="canvas"
                                role="img"
                                :aria-label="'กราฟเรดาร์แสดงระดับสมรรถนะ 6 ด้านเทียบกับสายอาชีพ ' + (currentPayload ? currentPayload.title_th : '')"></canvas>

                            {{-- Fallback กรณีโหลด Chart.js ไม่สำเร็จ --}}
                            <div x-show="chartError" x-cloak
                                class="absolute inset-0 flex flex-col items-center justify-center text-center p-4 bg-surface/90 rounded-xl border-2 border-dashed border-ink/30 text-sm text-ink-muted leading-relaxed">
                                <p class="font-semibold text-foreground">ไม่สามารถแสดงผลกราฟเรดาร์ได้ชั่วคราว</p>
                                <p class="mt-1">กดดูตารางตัวเลข 6 แกนด้านล่างเพื่อเช็กคะแนนได้ทันที</p>
                            </div>
                        </div>

                        <div class="mt-2 pt-3 border-t border-ink/10 flex flex-wrap items-center justify-between gap-3 text-xs text-ink-muted">
                            <div class="flex flex-wrap items-center gap-4">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-3 h-3 rounded-full bg-primary border border-ink" aria-hidden="true"></span>
                                    <span>ค่า Stat ปัจจุบัน</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-3 h-3 rounded-full bg-secondary/60 border-2 border-dashed border-ink" aria-hidden="true"></span>
                                    <span>เกณฑ์ Target Class</span>
                                </span>
                            </div>

                            <button type="button"
                                @click="showStatTable = !showStatTable"
                                :aria-expanded="showStatTable.toString()"
                                class="min-h-[36px] inline-flex items-center gap-1 text-xs font-bold text-primary hover:text-primary-hover cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-lg px-2 py-1">
                                <span x-text="showStatTable ? 'ซ่อนตารางตัวเลข' : 'ดูตารางตัวเลข 6 แกน'">ดูตารางตัวเลข 6 แกน</span>
                                <svg class="w-3.5 h-3.5 transition-transform motion-reduce:transition-none" :class="showStatTable ? 'rotate-180' : ''" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>

                        {{-- ตารางสรุปตัวเลข 6 แกน (Progressive Disclosure + ข้อมูลเข้าถึงได้สำหรับ Screen Reader) --}}
                        <div x-show="showStatTable" x-cloak x-transition class="mt-3 pt-3 border-t border-ink/10">
                            <table class="w-full text-xs text-left">
                                <thead>
                                    <tr class="text-ink-muted border-b border-ink/15">
                                        <th class="py-1.5 font-semibold">ด้านสมรรถนะ</th>
                                        <th class="py-1.5 font-semibold text-right">ปัจจุบัน</th>
                                        <th class="py-1.5 font-semibold text-right">เป้าหมาย</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-ink/10">
                                    <template x-for="axis in currentAxes" :key="axis.key">
                                        <tr>
                                            <td class="py-1.5 text-foreground font-medium">
                                                <span x-text="axis.label"></span>
                                                <span class="text-ink-muted" x-text="' (' + axis.label_th + ')'"></span>
                                            </td>
                                            <td class="py-1.5 text-right font-bold text-primary tabular-nums tracking-wide" x-text="Number(axis.player).toFixed(1)"></td>
                                            <td class="py-1.5 text-right font-bold text-secondary-text tabular-nums tracking-wide" x-text="Number(axis.target).toFixed(1)"></td>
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
          SECTION 2: STICKER BENTO GRID (JOB MATCH, BLOOM, QUESTS, INVENTORY)
          การ์ดลอยขึ้นและเงาทึบยาวขึ้นเมื่อ Hover (ปิด animation เมื่อผู้ใช้ตั้ง reduced motion)
          ================================================================= --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- Bento 1 (Span 4): Job Match % Gauge & Must-Have Alert Flag --}}
            <div class="lg:col-span-4 bg-surface rounded-bento border-2 border-ink shadow-hard p-6 animate-pop-in [animation-delay:80ms] transition duration-300 ease-spring hover:-translate-y-1 hover:shadow-hard-lg motion-reduce:transition-none motion-reduce:hover:translate-y-0 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="font-heading text-lg font-bold text-ink">
                                <span class="marker-highlight" x-text="currentPayload ? currentPayload.title_th : 'ยังไม่ได้เลือกตำแหน่งงาน'">{{ $targetRole?->title_th ?? 'ยังไม่ได้เลือกตำแหน่งงาน' }}</span>
                            </h2>
                            <p class="text-sm text-ink-muted mt-1" x-text="currentPayload ? currentPayload.title_en : ''">
                                {{ $targetRole?->title_en }}
                            </p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-primary-light text-primary border border-ink whitespace-nowrap shrink-0 tabular-nums">
                            <span x-text="currentMatch.has_criteria ? (currentMatch.met_count + '/' + currentMatch.total_required + ' ผ่านเกณฑ์') : 'ยังไม่มีเกณฑ์'">
                                {{ $matchAnalysis['has_criteria'] ? $matchAnalysis['met_count'] . '/' . $matchAnalysis['total_required'] . ' ผ่านเกณฑ์' : 'ยังไม่มีเกณฑ์' }}
                            </span>
                        </span>
                    </div>

                    {{-- วงแหวนแสดง % Job Match (สติกเกอร์วงกลมขอบ ink) วาดเส้นจาก 0 ตอนโหลด และเด้งเมื่อสลับ Target Class --}}
                    <div class="my-6 flex items-center justify-center">
                        <div class="relative w-36 h-36 rounded-full bg-surface border-2 border-ink shadow-hard p-1.5 flex items-center justify-center"
                            :class="bump ? 'animate-bump' : ''">
                            <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36" role="img"
                                :aria-label="'ความพร้อมต่อตำแหน่งงาน ' + currentMatch.match_percent + ' เปอร์เซ็นต์'">
                                <path class="text-primary-light" stroke-width="4" stroke="currentColor" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                {{-- ซ่อนเส้นเมื่อ 0% เพราะ stroke-linecap="round" จะวาดเป็นจุดค้างบนวงแหวน --}}
                                <path class="text-primary transition-all duration-500 motion-reduce:transition-none animate-ring-draw"
                                    :class="currentMatch.match_percent > 0 ? 'opacity-100' : 'opacity-0'"
                                    :stroke-dasharray="currentMatch.match_percent + ', 100'"
                                    stroke-dasharray="{{ $matchAnalysis['match_percent'] }}, 100"
                                    stroke-width="4" stroke-linecap="round" stroke="currentColor" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            </svg>
                            <div class="absolute text-center">
                                <span class="text-3xl font-extrabold text-ink tabular-nums" x-text="currentMatch.match_percent + '%'">{{ $matchAnalysis['match_percent'] }}%</span>
                                <span class="block text-xs text-ink-muted font-semibold">ความพร้อม</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Must-Have Alert Flag / Empty Criteria Guardrail --}}
                <template x-if="!currentMatch.has_criteria">
                    <div class="p-3.5 rounded-xl bg-paper border-2 border-dashed border-ink/30 text-sm font-medium text-ink-muted leading-relaxed">
                        ยังไม่มีเกณฑ์ทักษะสำหรับสายอาชีพนี้ ระบบจะคำนวณความพร้อมเมื่อมีการกำหนดเกณฑ์แล้ว
                    </div>
                </template>

                <template x-if="currentMatch.has_criteria && currentMatch.must_have_gaps.length > 0">
                    <div class="p-3.5 rounded-xl bg-neon-rose border-2 border-ink text-neon-rose-text space-y-1.5">
                        <p class="text-sm font-bold flex items-center gap-1.5">
                            <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span x-text="'ทักษะบังคับที่ยังขาด (' + currentMatch.must_have_gaps.length + ' ทักษะ)'"></span>
                        </p>
                        <ul class="text-sm space-y-1 leading-relaxed">
                            <template x-for="gap in currentMatch.must_have_gaps.slice(0, 2)" :key="gap.skill_id">
                                <li>
                                    &bull; <strong class="tabular-nums tracking-wide" x-text="gap.code"></strong>
                                    <span x-text="' (' + gap.name_th + '): ปัจจุบัน Lv.' + gap.actual + ' / ต้องการ Lv.' + gap.required"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>

                <template x-if="currentMatch.has_criteria && currentMatch.must_have_gaps.length === 0">
                    <div class="p-3.5 rounded-xl bg-neon-mint border-2 border-ink text-sm font-semibold text-neon-mint-text leading-relaxed flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>ผ่านเกณฑ์ทักษะจำเป็น (Must-Have) ครบถ้วนแล้ว</span>
                    </div>
                </template>
            </div>

            {{-- Bento 2 (Span 8): Bloom Mastery Badges & Equipped Skills (กรองตาม Target Class + แหล่งที่มา) --}}
            <div class="lg:col-span-8 bg-surface rounded-bento border-2 border-ink shadow-hard p-6 animate-pop-in [animation-delay:160ms] transition duration-300 ease-spring hover:-translate-y-1 hover:shadow-hard-lg motion-reduce:transition-none motion-reduce:hover:translate-y-0 flex flex-col justify-between space-y-5">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h2 class="font-heading text-lg font-bold text-ink">
                            <span class="marker-highlight">ระดับสมรรถนะตามกรอบ Bloom</span>
                        </h2>
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-primary-light text-primary border border-ink whitespace-nowrap">
                            รวม {{ $rpgStatus['unlocked_count'] }} ทักษะ
                        </span>
                    </div>

                    {{-- 4 Neon Pastel Level Badges --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach ($bloomSummary as $tier)
                            <div class="group/tier p-3.5 rounded-xl bg-paper border border-ink/15 text-center transition duration-200 ease-spring hover:-translate-y-0.5 hover:-rotate-1 hover:border-ink/40">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold border border-ink {{ $tier['bg'] }} {{ $tier['text'] }} whitespace-nowrap transition-transform duration-200 ease-spring group-hover/tier:scale-110">
                                    Lv.{{ $tier['level'] }} &bull; {{ $tier['name'] }}
                                </span>
                                <p class="text-3xl font-extrabold text-ink mt-2 tabular-nums">{{ $tier['count'] }}</p>
                                <p class="text-sm text-ink-muted mt-1 leading-relaxed">{{ $tier['name_th'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Equipped Skills Tags + ตัวกรอง Target Class --}}
                <div class="pt-4 border-t border-ink/10 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-ink">ทักษะประจำตัวและที่มาการรับรอง</h3>

                        {{-- ตัวกรองแบบแถบเลื่อน: พื้นม่วงเลื่อนไปหาตัวเลือกที่กด (ปุ่มกว้างเท่ากันด้วย grid-cols-2) --}}
                        <div class="relative grid grid-cols-2 rounded-full bg-paper p-1 border-2 border-ink" role="group" aria-label="กรองทักษะประจำตัว">
                            <span aria-hidden="true"
                                class="absolute inset-y-1 left-1 w-[calc(50%-0.25rem)] rounded-full bg-primary transition-transform duration-300 ease-spring"
                                :class="skillFilter === 'target' ? 'translate-x-full' : 'translate-x-0'"></span>
                            <button type="button"
                                @click="skillFilter = 'all'"
                                :aria-pressed="(skillFilter === 'all').toString()"
                                :class="skillFilter === 'all' ? 'text-white' : 'text-ink-muted hover:text-ink'"
                                class="relative min-h-[36px] px-3 py-1 rounded-full text-xs font-bold transition-colors duration-300 cursor-pointer whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                ทั้งหมด (<span x-text="equippedSkills.length">{{ count($equippedSkillItems) }}</span>)
                            </button>
                            <button type="button"
                                @click="skillFilter = 'target'"
                                :aria-pressed="(skillFilter === 'target').toString()"
                                :class="skillFilter === 'target' ? 'text-white' : 'text-ink-muted hover:text-ink'"
                                class="relative min-h-[36px] px-3 py-1 rounded-full text-xs font-bold transition-colors duration-300 cursor-pointer whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                เฉพาะ Target Class
                            </button>
                        </div>
                    </div>

                    <template x-if="filteredSkills.length === 0">
                        <div class="p-4 rounded-xl bg-paper border-2 border-dashed border-ink/30 text-sm text-ink-muted text-center leading-relaxed">
                            <span x-text="equippedSkills.length === 0 ? 'ยังไม่มีบันทึกทักษะในระบบ — เมื่อมีเกรดรายวิชาหรือหลักฐานผลงาน ทักษะของคุณจะปรากฏที่นี่' : 'ยังไม่มีทักษะที่ปลดล็อกในกลุ่มที่ตรงกับ Target Class นี้'"></span>
                        </div>
                    </template>

                    <div x-show="filteredSkills.length > 0" class="flex flex-wrap gap-2.5">
                        <template x-for="(skill, skillIdx) in filteredSkills" :key="skill.skill_id">
                            <div :title="skill.source_label"
                                :class="staggerClass(skillIdx)"
                                class="group/chip inline-flex flex-wrap items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold border-2 border-ink bg-surface shadow-hard-sm animate-pop-in transition duration-200 ease-spring hover:-translate-y-0.5 hover:shadow-hard">
                                <span class="font-bold text-ink whitespace-nowrap shrink-0 tabular-nums tracking-wide" x-text="skill.code"></span>
                                <span class="text-foreground font-medium" x-text="skill.name_th"></span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold border border-ink whitespace-nowrap shrink-0 transition-transform duration-200 ease-spring group-hover/chip:scale-110"
                                    :class="bloomBadgeClass(skill.level)"
                                    x-text="'Lv.' + skill.level"></span>
                                <span class="text-xs font-semibold whitespace-nowrap"
                                    :class="skill.is_verified ? 'text-neon-mint-text' : 'text-neon-amber-text'"
                                    x-text="skill.source_short"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Bento 3 (Span 7): Active Quests Board (วิชาและกิจกรรมปิด Gap) --}}
            <div class="lg:col-span-7 bg-surface rounded-bento border-2 border-ink shadow-hard p-6 animate-pop-in [animation-delay:240ms] transition duration-300 ease-spring hover:-translate-y-1 hover:shadow-hard-lg motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <h2 class="font-heading text-lg font-bold text-ink">
                        <span class="marker-highlight">ภารกิจแนะนำเพื่ออัปเลเวลสู่ Target Class</span>
                    </h2>
                    <span class="px-2.5 py-1 rounded-full bg-surface border-2 border-ink text-xs font-bold text-ink whitespace-nowrap shrink-0 tabular-nums"
                        x-text="currentQuests.length + ' ภารกิจ'">
                        {{ count($activeQuests) }} ภารกิจ
                    </span>
                </div>

                <template x-if="!currentMatch.has_criteria">
                    <div class="p-6 rounded-xl bg-paper border-2 border-dashed border-ink/30 text-center text-sm text-ink-muted leading-relaxed">
                        ยังไม่มีรายการภารกิจ เนื่องจากสายอาชีพนี้ยังไม่ได้กำหนดเกณฑ์ทักษะในระบบ
                    </div>
                </template>

                <template x-if="currentMatch.has_criteria && currentQuests.length === 0">
                    <div class="p-6 rounded-xl bg-paper border-2 border-dashed border-ink/30 text-center space-y-2">
                        <p class="text-sm font-bold text-ink">
                            คุณมีทักษะครบตามเกณฑ์ของ <span x-text="currentPayload ? currentPayload.title_th : ''"></span> แล้ว
                        </p>
                        <p class="text-sm text-ink-muted leading-relaxed">
                            ก้าวต่อไปที่แนะนำ: สะสมหลักฐานผลงานเพื่อไต่ระดับสู่ Bloom Lv.4 หรือลองสลับ Target Class ด้านบนเพื่อเทียบเป้าหมายสายอาชีพอื่น
                        </p>
                    </div>
                </template>

                <div x-show="currentMatch.has_criteria && currentQuests.length > 0" class="space-y-3">
                    {{-- แถบสีซ้ายบอกแทร็ก: ม่วง = รายวิชาในหลักสูตร, เหลือง = กิจกรรมเสริม --}}
                    <template x-for="(quest, idx) in currentQuests" :key="(currentPayload ? currentPayload.id : 0) + '-' + idx">
                        <div class="p-4 rounded-xl bg-paper border border-ink/15 border-l-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 animate-pop-in transition-transform duration-200 ease-spring hover:translate-x-1"
                            :class="[quest.track === 'academic' ? 'border-l-primary' : 'border-l-secondary', staggerClass(idx)]">
                            <div class="space-y-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border border-ink whitespace-nowrap"
                                        :class="quest.track === 'academic' ? 'bg-primary text-white' : 'bg-secondary text-ink'"
                                        x-text="quest.track_label"></span>
                                    <span class="text-xs font-bold text-primary whitespace-nowrap tabular-nums tracking-wide" x-text="quest.skill_code"></span>
                                    <span x-show="quest.is_must_have"
                                        class="px-2 py-0.5 rounded-full text-xs font-bold bg-neon-rose text-neon-rose-text border border-ink whitespace-nowrap">
                                        Must-Have
                                    </span>
                                </div>
                                <p class="text-sm font-bold text-ink" x-text="quest.title"></p>
                                <p class="text-sm text-ink-muted">
                                    รางวัล: <span class="text-primary font-bold" x-text="quest.reward"></span>
                                </p>
                            </div>

                            <span class="text-xs font-medium text-ink-muted shrink-0 whitespace-nowrap self-start sm:self-center"
                                x-text="quest.track === 'academic' ? 'แผนเรียนในหลักสูตร' : 'กิจกรรมเสริมทักษะ'"></span>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Bento 4 (Span 5): Inventory & Recent Evidence Submissions --}}
            <div class="lg:col-span-5 bg-surface rounded-bento border-2 border-ink shadow-hard p-6 animate-pop-in [animation-delay:320ms] transition duration-300 ease-spring hover:-translate-y-1 hover:shadow-hard-lg motion-reduce:transition-none motion-reduce:hover:translate-y-0 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h2 class="font-heading text-lg font-bold text-ink">
                            <span class="marker-highlight">คลังผลงานและกิจกรรมล่าสุด</span>
                        </h2>
                        <span class="text-xs text-ink-muted whitespace-nowrap">สูงสุด 5 รายการ</span>
                    </div>

                    @if (empty($recentActivityItems))
                        <div class="p-6 rounded-xl bg-paper border-2 border-dashed border-ink/30 text-center text-sm text-ink-muted leading-relaxed">
                            ยังไม่มีประวัติการส่งผลงานหรือโครงงาน
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach ($recentActivityItems as $activity)
                                <div class="p-3.5 rounded-xl bg-paper border border-ink/15 space-y-2 transition-transform duration-200 ease-spring hover:translate-x-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-ink leading-relaxed">{{ $activity['title'] }}</p>
                                            <p class="text-sm text-ink-muted mt-0.5">
                                                {{ $activity['type_label'] }} &bull; {{ $activity['date_label'] }}
                                            </p>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border border-ink shrink-0 whitespace-nowrap {{ $activity['status_class'] }}">
                                            {{ $activity['status_label'] }}
                                        </span>
                                    </div>

                                    @if (! empty($activity['skill_tags']))
                                        <div class="flex flex-wrap items-center gap-1.5 pt-1">
                                            @foreach ($activity['skill_tags'] as $tag)
                                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-primary-light text-primary border border-primary/30 whitespace-nowrap tabular-nums tracking-wide">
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

                <div class="mt-5 pt-4 border-t border-ink/10">
                    <button type="button" disabled aria-disabled="true"
                        class="group w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-paper text-ink-muted border-2 border-dashed border-ink/30 text-xs font-semibold cursor-not-allowed">
                        <svg class="w-4 h-4 shrink-0 group-hover:animate-wiggle" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                class="fixed inset-0 bg-ink/60 backdrop-blur-xs"></div>

            <div x-show="showBloomGuide"
                x-transition:enter="transition ease-spring duration-300"
                x-transition:enter-start="opacity-0 scale-90 rotate-2"
                x-transition:enter-end="opacity-100 scale-100 rotate-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative w-full max-w-lg rounded-2xl bg-surface text-foreground border-2 border-ink shadow-hard-lg p-6 space-y-4 max-h-[85vh] overflow-y-auto">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="bloom-guide-title" class="font-heading text-lg font-bold text-ink">
                        <span class="marker-highlight">กติกาการวัดสมรรถนะ Bloom's Taxonomy &amp; EXP</span>
                    </h2>
                    <button type="button" @click="showBloomGuide = false" aria-label="ปิดหน้าต่างคู่มือ"
                        class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-full border-2 border-transparent hover:border-ink hover:bg-paper text-ink-muted hover:text-ink cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-3 text-sm text-foreground leading-relaxed">
                    <div class="p-3.5 rounded-xl bg-paper border border-ink/15 space-y-1.5">
                        <p class="font-bold text-primary">1. ระบบรับรองสองชั้น (Dual-Verification)</p>
                        <p class="text-ink-muted">
                            <strong class="text-ink">เกรดรายวิชา:</strong> ปลดล็อกสมรรถนะได้สูงสุด <strong class="text-ink">Bloom Lv.1–2</strong> (Remember / Understand) เพื่อยืนยันพื้นฐานทางวิชาการ
                        </p>
                        <p class="text-ink-muted">
                            <strong class="text-ink">หลักฐานผลงาน (Lv.3–4):</strong> การเลื่อนระดับเป็น Apply และ Analyze ต้องยื่นหลักฐานผลงานจากอย่างน้อย <strong class="text-ink">2 แหล่งที่แตกต่างกัน</strong> และผ่านการรับรองจากอาจารย์ที่ปรึกษา
                        </p>
                    </div>

                    <div class="p-3.5 rounded-xl bg-paper border border-ink/15 space-y-1.5">
                        <p class="font-bold text-primary">2. ระดับ Bloom 1–4</p>
                        <ul class="space-y-1 text-ink-muted">
                            <li>&bull; <strong class="text-neon-mint-text">Lv.1 Remember:</strong> จำและอธิบายแนวคิดพื้นฐานได้</li>
                            <li>&bull; <strong class="text-neon-cyan-text">Lv.2 Understand:</strong> เข้าใจและประยุกต์ทำตามแบบแผนได้</li>
                            <li>&bull; <strong class="text-neon-lavender-text">Lv.3 Apply:</strong> นำไปสร้างโครงงานหรือแก้ปัญหาจริงได้</li>
                            <li>&bull; <strong class="text-neon-amber-text">Lv.4 Analyze:</strong> วิเคราะห์ ออกแบบระบบ และปรับปรุงเชิงลึกได้</li>
                        </ul>
                    </div>

                    <div class="p-3.5 rounded-xl bg-paper border border-ink/15 space-y-1">
                        <p class="font-bold text-primary">3. วิธีคำนวณ Competency EXP</p>
                        <p class="text-ink-muted">
                            ระบบคำนวณ <strong class="text-ink">EXP = ผลรวมระดับ Bloom ของทุกทักษะ &times; 100 XP</strong> โดยบัญชีบุคคลภายนอกจะแสดงสถานะ <strong class="text-ink">Self-Declared</strong> แยกจากบัญชีนักศึกษาในสถาบันอย่างชัดเจน
                        </p>
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="button" @click="showBloomGuide = false"
                        class="min-h-[44px] px-6 py-2 rounded-full bg-primary hover:bg-primary-hover text-white text-xs font-bold border-2 border-ink shadow-hard-sm transition duration-200 ease-spring hover:-translate-y-0.5 hover:shadow-hard active:translate-y-0 active:shadow-none motion-reduce:transition-none cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                        เข้าใจแล้ว
                    </button>
                </div>
            </div>
        </div>

    </div>

    {{-- Alpine.js Controller สำหรับ Student Dashboard & Chart.js 6-Axis Spider Chart --}}
    <script>
        document.addEventListener('alpine:init', () => {
            /**
             * อ่านค่าสีจาก Design Token ใน app.css (ตัวแปร --color-*) เพื่อไม่ต้อง hard-code HEX ซ้ำใน Blade
             * ถ้าอ่านไม่ได้ (เช่น CSS ยังโหลดไม่เสร็จ) จะใช้ค่าสำรองแทน
             */
            const readToken = (name, fallback) => {
                const value = getComputedStyle(document.documentElement).getPropertyValue(`--color-${name}`).trim();
                return value || fallback;
            };

            /**
             * แปลงสี HEX เป็น rgba() เพื่อใส่ความโปร่งใสให้พื้นที่กราฟเรดาร์
             */
            const withAlpha = (color, alpha) => {
                const match = /^#([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(color);
                if (!match) {
                    return `color-mix(in srgb, ${color} ${Math.round(alpha * 100)}%, transparent)`;
                }
                let hex = match[1];
                if (hex.length === 3) {
                    hex = hex.split('').map((char) => char + char).join('');
                }
                const num = parseInt(hex, 16);
                return `rgba(${(num >> 16) & 255}, ${(num >> 8) & 255}, ${num & 255}, ${alpha})`;
            };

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
                    // bump = true ชั่วคราวเมื่อสลับ Target Class เพื่อให้วงแหวน/ป้าย % เด้งย้ำ (ค่าตัวเลขไม่เปลี่ยนเพราะ animation)
                    bump: false,
                    bumpTimer: null,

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

                    /**
                     * คืนค่า class หน่วงเวลา animation ให้รายการเด้งเข้าทีละชิ้น (สูงสุด 6 จังหวะ)
                     * เขียน class เต็มไว้ในไฟล์เพื่อให้ Tailwind สแกนเจอ
                     */
                    staggerClass(index) {
                        const delays = [
                            '[animation-delay:0ms]',
                            '[animation-delay:50ms]',
                            '[animation-delay:100ms]',
                            '[animation-delay:150ms]',
                            '[animation-delay:200ms]',
                            '[animation-delay:250ms]',
                        ];
                        return delays[Math.min(index, delays.length - 1)];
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
                        // เด้งย้ำวงแหวน % และป้ายความพร้อม แล้วถอด class ออกเพื่อให้เล่นซ้ำได้ครั้งถัดไป
                        this.bump = true;
                        clearTimeout(this.bumpTimer);
                        this.bumpTimer = setTimeout(() => {
                            this.bump = false;
                        }, 450);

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

                        // ชุดสีของกราฟ: ม่วง = ค่าปัจจุบัน, เหลือง + เส้นประ ink = เกณฑ์เป้าหมาย
                        const colors = {
                            primary: readToken('primary', '#5b21b6'),
                            primaryLight: readToken('primary-light', '#ede9fe'),
                            primarySoft: readToken('primary-soft', '#ddd6fe'),
                            secondary: readToken('secondary', '#facc15'),
                            ink: readToken('ink', '#1e1033'),
                            muted: readToken('muted', '#64748b'),
                            surface: readToken('surface', '#ffffff'),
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
                                        backgroundColor: withAlpha(colors.primary, 0.22),
                                        borderColor: colors.primary,
                                        borderWidth: 2.5,
                                        pointBackgroundColor: colors.surface,
                                        pointBorderColor: colors.primary,
                                        pointBorderWidth: 2,
                                        pointRadius: 4,
                                        pointHoverRadius: 6,
                                    },
                                    {
                                        label: 'เกณฑ์ Target Class',
                                        data: Array.from(radar.targetStats || []),
                                        backgroundColor: withAlpha(colors.secondary, 0.2),
                                        borderColor: colors.ink,
                                        borderWidth: 2,
                                        borderDash: [6, 4],
                                        pointBackgroundColor: colors.secondary,
                                        pointBorderColor: colors.ink,
                                        pointBorderWidth: 1.5,
                                        pointRadius: 3.5,
                                    },
                                ],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: true,
                                // กราฟขยายออกจากจุดกลางแบบเด้งเล็กน้อย (ปิดเมื่อผู้ใช้ตั้งค่าลดการเคลื่อนไหว)
                                animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches
                                    ? false
                                    : { duration: 900, easing: 'easeOutBack' },
                                layout: {
                                    padding: isMobile
                                        ? { top: 10, right: 18, bottom: 10, left: 18 }
                                        : { top: 4, right: 10, bottom: 4, left: 10 },
                                },
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: colors.ink,
                                        titleColor: colors.surface,
                                        bodyColor: colors.primaryLight,
                                        borderColor: colors.primarySoft,
                                        borderWidth: 2,
                                        padding: 10,
                                        cornerRadius: 10,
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
                                            color: colors.muted,
                                            backdropColor: 'transparent',
                                            font: {
                                                size: 11,
                                                family: "'Plus Jakarta Sans', sans-serif",
                                            },
                                        },
                                        grid: {
                                            color: withAlpha(colors.ink, 0.1),
                                        },
                                        angleLines: {
                                            color: withAlpha(colors.ink, 0.16),
                                        },
                                        pointLabels: {
                                            color: colors.ink,
                                            padding: 6,
                                            font: {
                                                size: isMobile ? 11 : 12,
                                                weight: '700',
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
