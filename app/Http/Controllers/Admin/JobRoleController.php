<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBloomSkillRequest;
use App\Http\Requests\Admin\StoreJobRoleRequest;
use App\Http\Requests\Admin\UpdateJobRoleRequest;
use App\Http\Requests\Admin\UpdateJobRoleSkillsRequest;
use App\Models\JobRole;
use App\Models\Skill;
use App\Services\BloomSkillCatalogService;
use App\Services\JobRoleSkillService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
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

        return view('admin.job-roles.index', [
            'jobRoles' => $jobRoles,
            'priorityCatalog' => Skill::query()->where('framework', 'Bloom')->orderBy('code')->get(),
            'selectedRoleId' => $jobRoles->find(session('selected_job_role_id') ?? session('created_job_role_id'))?->id ?? $jobRoles->first()?->id,
        ]);
    }

    public function store(StoreJobRoleRequest $request, JobRoleSkillService $service): RedirectResponse
    {
        $jobRole = $service->saveRole($request->validated());

        return redirect()->route('admin.job-roles.index')
            ->with('created_job_role_id', $jobRole->id)
            ->with('success', 'เพิ่มตำแหน่งงานแล้ว');
    }

    /**
     * อัปเดตข้อมูลตำแหน่งงาน (F03)
     */
    public function update(UpdateJobRoleRequest $request, JobRole $jobRole, JobRoleSkillService $service): RedirectResponse
    {
        $service->saveRole($request->validated(), $jobRole);

        return redirect()->route('admin.job-roles.index')
            ->with('selected_job_role_id', $jobRole->id)
            ->with('success', 'แก้ไขตำแหน่งงานแล้ว');
    }

    public function destroy(JobRole $jobRole): RedirectResponse
    {
        $jobRole->delete();

        return redirect()->route('admin.job-roles.index')
            ->with('success', 'ลบตำแหน่งงานแล้ว');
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

    public function catalogSkills(?JobRole $jobRole = null): View
    {
        return view('admin.job-roles.catalog-skills', [
            'jobRole' => $jobRole,
            'catalog' => Skill::query()->where('framework', 'Bloom')->with(['levels', 'jobRoles'])->orderBy('code')->get(),
        ]);
    }

    public function storeCatalogSkill(
        StoreBloomSkillRequest $request,
        BloomSkillCatalogService $catalog,
        ?JobRole $jobRole = null,
    ): RedirectResponse {
        try {
            $catalog->create($request->validated());
        } catch (UniqueConstraintViolationException) {
            return back()
                ->withErrors(['code' => 'รหัสทักษะนี้มีอยู่ในคลังแล้ว'], 'createBloomSkill')
                ->withInput();
        }

        return redirect()->route(
            $jobRole ? 'admin.job-roles.catalog-skills.index' : 'admin.bloom-skills.index',
            $jobRole ? [$jobRole] : [],
        )
            ->with('success', 'เพิ่มทักษะลงในคลัง Bloom แล้ว');
    }

    public function editCatalogSkill(Skill $skill): View|RedirectResponse
    {
        if ($skill->framework !== 'Bloom') {
            return redirect()->route('admin.bloom-skills.index')
                ->with('error', 'ไม่พบทักษะในคลัง Bloom');
        }

        return view('admin.job-roles.edit-catalog-skill', ['skill' => $skill->load('levels')]);
    }

    public function updateCatalogSkill(
        StoreBloomSkillRequest $request,
        Skill $skill,
        BloomSkillCatalogService $catalog,
    ): RedirectResponse {
        abort_unless($skill->framework === 'Bloom', 404);

        try {
            $catalog->update($skill, $request->validated());
        } catch (UniqueConstraintViolationException) {
            return back()
                ->withErrors(['code' => 'รหัสทักษะนี้มีอยู่ในคลังแล้ว'], 'editBloomSkill'.$skill->id)
                ->withInput();
        }

        return redirect()->route('admin.bloom-skills.index')
            ->with('success', 'แก้ไขทักษะในคลัง Bloom แล้ว');
    }

    public function destroyCatalogSkill(Skill $skill): RedirectResponse
    {
        if ($skill->framework !== 'Bloom') {
            return redirect()->route('admin.bloom-skills.index')
                ->with('error', 'ไม่พบทักษะในคลัง Bloom');
        }

        $skill->delete();

        return redirect()->route('admin.bloom-skills.index')
            ->with('success', 'ลบทักษะออกจากคลัง Bloom แล้ว');
    }

    public function updateSkills(
        UpdateJobRoleSkillsRequest $request,
        JobRole $jobRole,
        JobRoleSkillService $service,
    ): RedirectResponse {
        $service->update(
            $jobRole,
            $request->validated('skills', []),
            $request->validated('skill_types', []),
        );

        return redirect()->route('admin.job-roles.skills.edit', $jobRole)
            ->with('success', 'บันทึกทักษะของตำแหน่งงานแล้ว');
    }
}
