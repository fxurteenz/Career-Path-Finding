<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\JobRole;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * บริการจัดการความสัมพันธ์ระหว่างตำแหน่งงานและทักษะ Bloom (F03)
 */
class JobRoleSkillService
{
    public function saveRole(array $data, ?JobRole $jobRole = null): JobRole
    {
        return DB::transaction(function () use ($data, $jobRole): JobRole {
            $role = $jobRole ? JobRole::query()->lockForUpdate()->findOrFail($jobRole->id) : new JobRole;
            $role->fill(Arr::except($data, ['skill_priorities', 'removed_priority_skills']))->save();

            if (! empty($data['removed_priority_skills'])) {
                $role->skills()->detach($data['removed_priority_skills']);
            }

            foreach ($data['skill_priorities'] ?? [] as $priority) {
                if (($priority['importance'] ?? null) === null) {
                    continue;
                }

                $roleSkill = $role->roleSkills()->firstOrNew(['skill_id' => $priority['skill_id']]);
                if (! $roleSkill->exists) {
                    $roleSkill->fill(['required_level' => 1, 'type' => 'nice_to_have']);
                }

                $roleSkill->importance = (int) $priority['importance'];
                $roleSkill->type = $priority['type'] ?? $roleSkill->type;
                $role->roleSkills()->save($roleSkill);
            }

            return $role;
        });
    }

    /**
     * อัปเดตรายการทักษะและประเภททักษะ (must_have / nice_to_have) ของตำแหน่งงาน
     *
     * @param  array<int, int|string>  $skillIds
     * @param  array<int|string, string>  $skillTypes
     */
    public function update(JobRole $jobRole, array $skillIds, array $skillTypes = []): void
    {
        $normalizedIds = array_values(array_map('intval', $skillIds));

        DB::transaction(function () use ($jobRole, $normalizedIds, $skillTypes): void {
            $role = JobRole::query()->lockForUpdate()->findOrFail($jobRole->id);
            $skills = $role->skills();
            $existingIds = array_map('intval', $skills->allRelatedIds()->all());

            $skills->detach(array_diff($existingIds, $normalizedIds));

            // เพิ่มทักษะใหม่พร้อมระบุประเภททักษะที่เลือก
            foreach (array_diff($normalizedIds, $existingIds) as $newSkillId) {
                $skills->attach($newSkillId, [
                    'required_level' => 1,
                    'importance' => 1,
                    'type' => $skillTypes[$newSkillId] ?? 'nice_to_have',
                ]);
            }

            // อัปเดตประเภททักษะสำหรับทักษะที่มีอยู่เดิมโดยคงระดับ Bloom และความสำคัญไว้
            foreach (array_intersect($existingIds, $normalizedIds) as $existingSkillId) {
                if (isset($skillTypes[$existingSkillId])) {
                    $skills->updateExistingPivot($existingSkillId, [
                        'type' => $skillTypes[$existingSkillId],
                    ]);
                }
            }
        });
    }
}
