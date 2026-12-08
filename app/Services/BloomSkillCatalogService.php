<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Skill;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class BloomSkillCatalogService
{
    public function create(array $data): Skill
    {
        return DB::transaction(function () use ($data): Skill {
            $skill = Skill::create(Arr::except($data, 'descriptors') + ['framework' => 'Bloom']);

            $this->saveLevels($skill, $data['descriptors']);

            return $skill;
        });
    }

    public function update(Skill $skill, array $data): void
    {
        DB::transaction(function () use ($skill, $data): void {
            $lockedSkill = Skill::query()->lockForUpdate()->findOrFail($skill->id);
            $lockedSkill->update(Arr::except($data, 'descriptors'));
            $this->saveLevels($lockedSkill, $data['descriptors']);
        });
    }

    private function saveLevels(Skill $skill, array $descriptors): void
    {
        foreach ($descriptors as $level => $descriptor) {
            $skill->levels()->updateOrCreate(
                ['level' => $level],
                ['descriptor_th' => $descriptor],
            );
        }
    }
}
