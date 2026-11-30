<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CourseSkillMap;
use App\Models\JobRole;
use App\Models\Skill;
use App\Models\SkillLevel;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * บริการเตรียมข้อมูลสำหรับหน้าแดชบอร์ดสไตล์ Hybrid RPG ของนักศึกษาและบุคคลภายนอก
 */
class StudentDashboardService
{
    /**
     * นิยาม 6 แกน RPG Stat คงที่ สำหรับพล็อต Spider/Radar Chart
     *
     * @var array<string, array{label: string, label_th: string, codes: array<int, string>}>
     */
    private const STAT_AXES = [
        'coding' => [
            'label' => 'Coding',
            'label_th' => 'เขียนโปรแกรม',
            'codes' => ['IT-PROG', 'PROG'],
        ],
        'design' => [
            'label' => 'System Design',
            'label_th' => 'ออกแบบระบบ',
            'codes' => ['IT-DESN', 'DESN'],
        ],
        'database' => [
            'label' => 'Database',
            'label_th' => 'ฐานข้อมูล',
            'codes' => ['IT-DBDS', 'DBDS'],
        ],
        'analytics' => [
            'label' => 'Analytics',
            'label_th' => 'วิเคราะห์ข้อมูล',
            'codes' => ['IT-DATM', 'DATM'],
        ],
        'testing' => [
            'label' => 'Testing & QA',
            'label_th' => 'ทดสอบระบบ',
            'codes' => ['IT-TEST', 'TEST'],
        ],
        'devops' => [
            'label' => 'Cloud & Ops',
            'label_th' => 'คลาวด์และปรับใช้',
            'codes' => ['IT-PORT', 'PORT'],
        ],
    ];

    /**
     * รวบรวมข้อมูลทั้งหมดสำหรับแสดงบนหน้า Student RPG Dashboard
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(User $user, ?int $selectedRoleId = null): array
    {
        $profile = $user->studentProfile()->with('advisor')->first();
        $isExternal = $user->isExternal();

        $allRoles = JobRole::query()
            ->where('status', 'active')
            ->with(['roleSkills.skill'])
            ->orderByDesc('is_initial_seed')
            ->orderBy('id')
            ->get();

        $targetRole = $this->resolveTargetRole($allRoles, $selectedRoleId);
        $studentSkills = $this->loadStudentSkills($profile);
        $allSkills = Skill::query()->orderBy('id')->get();

        $radarData = $this->buildRadarData($allSkills, $studentSkills, $targetRole);
        $matchAnalysis = $this->calculateJobMatch($targetRole, $studentSkills);
        $rpgStatus = $this->buildRpgStatus($studentSkills, $allSkills->count(), $isExternal);
        $bloomSummary = $this->buildBloomSummary($studentSkills);
        $activeQuests = $this->buildActiveQuests($matchAnalysis['gaps']);
        $recentActivities = $profile
            ? $profile->activityRecords()->latest('activity_date')->latest('id')->take(5)->get()
            : collect();

        return [
            'user' => $user,
            'profile' => $profile,
            'isExternal' => $isExternal,
            'allRoles' => $allRoles,
            'targetRole' => $targetRole,
            'radarData' => $radarData,
            'matchAnalysis' => $matchAnalysis,
            'rpgStatus' => $rpgStatus,
            'bloomSummary' => $bloomSummary,
            'equippedSkills' => $studentSkills->values(),
            'activeQuests' => $activeQuests,
            'recentActivities' => $recentActivities,
        ];
    }

    /**
     * เลือกตำแหน่งงานเป้าหมาย (Target Class) จากพารามิเตอร์หรือค่าเริ่มต้น
     *
     * @param  Collection<int, JobRole>  $roles
     */
    protected function resolveTargetRole(Collection $roles, ?int $selectedRoleId): ?JobRole
    {
        if ($roles->isEmpty()) {
            return null;
        }

        if ($selectedRoleId !== null) {
            $matched = $roles->firstWhere('id', $selectedRoleId);
            if ($matched) {
                return $matched;
            }
        }

        return $roles->first();
    }

    /**
     * ดึงข้อมูลทักษะล่าสุดของผู้เรียนจัดทำดัชนีตาม skill_id
     *
     * @return Collection<int, mixed>
     */
    protected function loadStudentSkills(?StudentProfile $profile): Collection
    {
        if (! $profile) {
            return collect();
        }

        return $profile->skills()
            ->with('skill')
            ->get()
            ->keyBy('skill_id');
    }

    /**
     * สร้างชุดข้อมูล 6 แกนสำหรับ Chart.js Spider/Radar Chart
     *
     * @param  Collection<int, Skill>  $allSkills
     * @param  Collection<int, mixed>  $studentSkills
     * @return array<string, mixed>
     */
    protected function buildRadarData(Collection $allSkills, Collection $studentSkills, ?JobRole $targetRole): array
    {
        $playerBuckets = [];
        $targetBuckets = [];

        foreach (array_keys(self::STAT_AXES) as $axisKey) {
            $playerBuckets[$axisKey] = [];
            $targetBuckets[$axisKey] = [];
        }

        // จัดกลุ่มระดับทักษะปัจจุบันของผู้เรียนลง 6 แกน
        foreach ($allSkills as $skill) {
            $axis = $this->resolveStatAxis($skill);
            $level = (float) ($studentSkills->get($skill->id)->level ?? 0);
            $playerBuckets[$axis][] = $level;
        }

        // จัดกลุ่มระดับทักษะที่ตำแหน่งงานเป้าหมายต้องการลง 6 แกน
        if ($targetRole) {
            foreach ($targetRole->roleSkills as $roleSkill) {
                if (! $roleSkill->skill) {
                    continue;
                }
                $axis = $this->resolveStatAxis($roleSkill->skill);
                $targetBuckets[$axis][] = (float) $roleSkill->required_level;
            }
        }

        $labels = [];
        $playerStats = [];
        $targetStats = [];
        $axisDetails = [];

        foreach (self::STAT_AXES as $axisKey => $meta) {
            $labels[] = $meta['label'];

            $playerAvg = count($playerBuckets[$axisKey]) > 0
                ? round(array_sum($playerBuckets[$axisKey]) / count($playerBuckets[$axisKey]), 2)
                : 0.0;

            $targetAvg = count($targetBuckets[$axisKey]) > 0
                ? round(array_sum($targetBuckets[$axisKey]) / count($targetBuckets[$axisKey]), 2)
                : 0.0;

            $playerStats[] = $playerAvg;
            $targetStats[] = $targetAvg;

            $axisDetails[] = [
                'key' => $axisKey,
                'label' => $meta['label'],
                'label_th' => $meta['label_th'],
                'player' => $playerAvg,
                'target' => $targetAvg,
            ];
        }

        return [
            'labels' => $labels,
            'playerStats' => $playerStats,
            'targetStats' => $targetStats,
            'axisDetails' => $axisDetails,
        ];
    }

    /**
     * จับคู่ทักษะเข้ากับ 1 ใน 6 แกน RPG Stat (รองรับทักษะใหม่ในอนาคตผ่าน category)
     */
    protected function resolveStatAxis(Skill $skill): string
    {
        $code = strtoupper($skill->code);

        foreach (self::STAT_AXES as $axisKey => $meta) {
            if (in_array($code, $meta['codes'], true)) {
                return $axisKey;
            }
        }

        return match ($skill->category) {
            'Data and analytics' => 'analytics',
            'Delivery and operation' => 'devops',
            default => 'coding',
        };
    }

    /**
     * คำนวณ % Job Match ตามสูตร SRS v1.1 (Cap 100% ต่อทักษะ ถ่วงน้ำหนัก importance 1–5)
     *
     * @param  Collection<int, mixed>  $studentSkills
     * @return array<string, mixed>
     */
    protected function calculateJobMatch(?JobRole $targetRole, Collection $studentSkills): array
    {
        if (! $targetRole || $targetRole->roleSkills->isEmpty()) {
            return [
                'match_percent' => 0,
                'must_have_gaps' => [],
                'gaps' => [],
                'met_count' => 0,
                'total_required' => 0,
            ];
        }

        $weightedSum = 0.0;
        $totalWeight = 0;
        $mustHaveGaps = [];
        $allGaps = [];
        $metCount = 0;

        foreach ($targetRole->roleSkills as $roleSkill) {
            $skill = $roleSkill->skill;
            if (! $skill) {
                continue;
            }

            $actual = (int) ($studentSkills->get($skill->id)->level ?? 0);
            $required = max(1, (int) $roleSkill->required_level);
            $importance = max(1, (int) $roleSkill->importance);

            $score = min($actual / $required, 1.0);
            $weightedSum += $score * $importance;
            $totalWeight += $importance;

            if ($actual >= $required) {
                $metCount++;
            } else {
                $gapItem = [
                    'skill_id' => $skill->id,
                    'code' => $skill->code,
                    'name_th' => $skill->name_th,
                    'actual' => $actual,
                    'required' => $required,
                    'diff' => $required - $actual,
                    'type' => $roleSkill->type,
                    'importance' => $importance,
                ];

                $allGaps[] = $gapItem;
                if ($roleSkill->type === 'must_have') {
                    $mustHaveGaps[] = $gapItem;
                }
            }
        }

        // เรียง Gap โดยให้ must_have และความสำคัญสูงขึ้นก่อน
        usort($allGaps, function (array $a, array $b): int {
            if ($a['type'] !== $b['type']) {
                return $a['type'] === 'must_have' ? -1 : 1;
            }

            return $b['importance'] <=> $a['importance'];
        });

        $matchPercent = $totalWeight > 0 ? (int) round(($weightedSum / $totalWeight) * 100) : 0;

        return [
            'match_percent' => $matchPercent,
            'must_have_gaps' => $mustHaveGaps,
            'gaps' => $allGaps,
            'met_count' => $metCount,
            'total_required' => $targetRole->roleSkills->count(),
        ];
    }

    /**
     * คำนวณ Rank, Level และ EXP สำหรับการ์ดตัวละคร RPG
     *
     * @param  Collection<int, mixed>  $studentSkills
     * @return array<string, mixed>
     */
    protected function buildRpgStatus(Collection $studentSkills, int $totalCatalogSkills, bool $isExternal): array
    {
        $totalLevels = (int) $studentSkills->sum('level');
        $unlockedCount = $studentSkills->where('level', '>', 0)->count();
        $verifiedCount = $studentSkills->where('level', '>', 0)->where('is_verified', true)->count();

        $xp = $totalLevels * 100;
        $maxXp = max(400, $totalCatalogSkills * 400);
        $xpPercent = min(100, (int) round(($xp / $maxXp) * 100));

        [$levelNumber, $rankTitle, $rankSub] = match (true) {
            $xp >= 1400 => [4, 'Tech Architect', 'ผู้เชี่ยวชาญการวิเคราะห์ระบบ'],
            $xp >= 900 => [3, 'Code Practitioner', 'นักประยุกต์สมรรถนะตัวจริง'],
            $xp >= 400 => [2, 'Skill Apprentice', 'ผู้เข้าใจโครงสร้างและพร้อมลุย'],
            $xp >= 100 => [1, 'Digital Explorer', 'นักสำรวจเส้นทางสายไอที'],
            default => [0, 'Novice Adventurer', 'ผู้เริ่มต้นผจญภัยสายอาชีพ'],
        };

        return [
            'level' => $levelNumber,
            'rank_title' => $rankTitle,
            'rank_sub' => $rankSub,
            'xp' => $xp,
            'max_xp' => $maxXp,
            'xp_percent' => $xpPercent,
            'unlocked_count' => $unlockedCount,
            'verified_count' => $verifiedCount,
            'class_badge' => $isExternal ? 'Freelancer • Self-Declared' : 'IT Cadet • Verified Track',
        ];
    }

    /**
     * นับจำนวนทักษะแยกตามระดับ Bloom 1–4
     *
     * @param  Collection<int, mixed>  $studentSkills
     * @return array<int, array<string, mixed>>
     */
    protected function buildBloomSummary(Collection $studentSkills): array
    {
        $definitions = [
            1 => ['name' => 'Remember', 'name_th' => 'จำและอธิบายพื้นฐาน', 'bg' => 'bg-neon-mint', 'text' => 'text-neon-mint-text'],
            2 => ['name' => 'Understand', 'name_th' => 'เข้าใจและประยุกต์ตามแบบ', 'bg' => 'bg-neon-cyan', 'text' => 'text-neon-cyan-text'],
            3 => ['name' => 'Apply', 'name_th' => 'ใช้งานจริงในโครงงาน', 'bg' => 'bg-neon-lavender', 'text' => 'text-neon-lavender-text'],
            4 => ['name' => 'Analyze', 'name_th' => 'วิเคราะห์และออกแบบขั้นสูง', 'bg' => 'bg-neon-amber', 'text' => 'text-neon-amber-text'],
        ];

        $result = [];
        foreach ($definitions as $lvl => $meta) {
            $result[$lvl] = array_merge($meta, [
                'level' => $lvl,
                'count' => $studentSkills->where('level', $lvl)->count(),
            ]);
        }

        return $result;
    }

    /**
     * สร้างรายการ Active Quests แนะนำรายวิชาและกิจกรรมเสริมเพื่อปิด Gap
     *
     * @param  array<int, array<string, mixed>>  $gaps
     * @return array<int, array<string, mixed>>
     */
    protected function buildActiveQuests(array $gaps): array
    {
        if (empty($gaps)) {
            return [];
        }

        $topGaps = array_slice($gaps, 0, 3);
        $quests = [];

        foreach ($topGaps as $gap) {
            $skillId = $gap['skill_id'];

            // 1. ค้นหารายวิชาในหลักสูตรที่ช่วยเพิ่มทักษะนี้ (แทร็กที่ 1)
            $courseMap = CourseSkillMap::query()
                ->with('course')
                ->where('skill_id', $skillId)
                ->orderByDesc('level_cap')
                ->first();

            if ($courseMap && $courseMap->course) {
                $quests[] = [
                    'track' => 'academic',
                    'track_label' => 'Quest รายวิชา',
                    'skill_code' => $gap['code'],
                    'is_must_have' => $gap['type'] === 'must_have',
                    'title' => "{$courseMap->course->course_code} : {$courseMap->course->name_th}",
                    'reward' => "ปลดล็อกได้ถึง Bloom Lv.{$courseMap->level_cap}",
                ];
            }

            // 2. ค้นหากิจกรรมเสริมแนะนำสำหรับระดับ 3–4 (แทร็กที่ 2)
            if ($gap['required'] >= 3) {
                $skillLevel = SkillLevel::query()
                    ->where('skill_id', $skillId)
                    ->where('level', '>=', 3)
                    ->whereNotNull('recommended_activities')
                    ->orderBy('level')
                    ->first();

                $firstActivity = $skillLevel?->recommended_activities[0] ?? null;
                if ($firstActivity && ! empty($firstActivity['title'])) {
                    $quests[] = [
                        'track' => 'activity',
                        'track_label' => 'Boss Quest (กิจกรรม)',
                        'skill_code' => $gap['code'],
                        'is_must_have' => $gap['type'] === 'must_have',
                        'title' => $firstActivity['title'],
                        'reward' => "อัปเกรดสู่ Bloom Lv.{$gap['required']} (ใช้หลักฐาน ≥ 2 แหล่ง)",
                    ];
                }
            }
        }

        return array_slice($quests, 0, 4);
    }
}
