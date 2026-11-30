<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\JobRole;
use App\Models\Shortlist;
use App\Models\StudentProfile;
use App\Models\User;

/**
 * บริการดึงข้อมูลตัวชี้วัดเบื้องต้นสำหรับ Starter Dashboard ของผู้ประกอบการ (F15, F16)
 */
class EmployerDashboardService
{
    /**
     * รวบรวมข้อมูลภาพรวมผู้สมัครที่ Opt-in และรายการ Shortlist ของบริษัท
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(User $user): array
    {
        $employer = $user->employerProfile;

        $optInVerifiedCount = StudentProfile::query()
            ->where('opt_in_employer', true)
            ->whereHas('user', fn ($q) => $q->where('role', 'student')->where('status', 'active'))
            ->count();

        $optInExternalCount = StudentProfile::query()
            ->where('opt_in_employer', true)
            ->whereHas('user', fn ($q) => $q->where('role', 'external')->where('status', 'active'))
            ->count();

        $shortlistCount = $employer
            ? Shortlist::where('employer_id', $employer->id)->count()
            : 0;

        $featuredCandidates = StudentProfile::query()
            ->where('opt_in_employer', true)
            ->whereHas('user', fn ($q) => $q->where('status', 'active'))
            ->with(['user', 'skills.skill'])
            ->latest('id')
            ->take(6)
            ->get();

        $rolesCount = JobRole::where('status', 'active')->count();

        return [
            'user' => $user,
            'employer' => $employer,
            'optInVerifiedCount' => $optInVerifiedCount,
            'optInExternalCount' => $optInExternalCount,
            'shortlistCount' => $shortlistCount,
            'rolesCount' => $rolesCount,
            'featuredCandidates' => $featuredCandidates,
        ];
    }
}
