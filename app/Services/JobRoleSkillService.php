<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\JobRole;
use Illuminate\Support\Facades\DB;

class JobRoleSkillService
{
    public function update(JobRole $jobRole, array $skillIds): void
    {
        DB::transaction(function () use ($jobRole, $skillIds): void {
            $role = JobRole::query()->lockForUpdate()->findOrFail($jobRole->id);
            $skills = $role->skills();
            $existingIds = $skills->allRelatedIds()->all();

            $skills->detach(array_diff($existingIds, $skillIds));
            $skills->attach(array_diff($skillIds, $existingIds), [
                'required_level' => 1,
                'importance' => 1,
                'type' => 'nice_to_have',
            ]);
        });
    }
}
