<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateJobRoleSkillsRequest;
use App\Models\JobRole;
use App\Models\Skill;
use App\Services\JobRoleSkillService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class JobRoleController extends Controller
{
    public function index(): View
    {
        $jobRoles = JobRole::query()
            ->with('skills.levels')
            ->orderBy('title_en')
            ->orderBy('id')
            ->get();

        return view('admin.job-roles.index', ['jobRoles' => $jobRoles]);
    }

    public function confirm(JobRole $jobRole): RedirectResponse
    {
        return redirect()->route('admin.job-roles.skills.edit', $jobRole)
            ->with('success', 'ยืนยันตำแหน่งงานแล้ว');
    }

    public function editSkills(JobRole $jobRole): View
    {
        return view('admin.job-roles.edit-skills', [
            'jobRole' => $jobRole->load('skills'),
            'catalog' => Skill::query()->where('framework', 'Bloom')->orderBy('code')->get(),
        ]);
    }

    public function updateSkills(
        UpdateJobRoleSkillsRequest $request,
        JobRole $jobRole,
        JobRoleSkillService $service,
    ): RedirectResponse {
        $service->update($jobRole, $request->validated('skills', []));

        return redirect()->route('admin.job-roles.skills.edit', $jobRole)
            ->with('success', 'บันทึกทักษะของตำแหน่งงานแล้ว');
    }
}
