<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Course;
use App\Models\StudentActivityRecord;
use App\Models\User;

/**
 * บริการดึงข้อมูลตัวชี้วัดเบื้องต้นสำหรับ Starter Dashboard ของอาจารย์และหัวหน้าสาขา (F02, F11)
 */
class FacultyDashboardService
{
    /**
     * รวบรวมข้อมูลภาพรวมงานสอนและงานที่ปรึกษา
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(User $user): array
    {
        $taughtCourses = $user->taughtCourses()
            ->with(['courseSkillMaps.skill'])
            ->withCount('gradeRecords')
            ->get();

        $advisees = $user->advisees()
            ->with('user')
            ->get();

        $adviseeIds = $advisees->pluck('id');

        $pendingAdviseeEvidence = $adviseeIds->isNotEmpty()
            ? StudentActivityRecord::query()
                ->whereIn('student_id', $adviseeIds)
                ->where('status', 'pending')
                ->with(['student.user'])
                ->latest('id')
                ->get()
            : collect();

        $deptSummary = null;
        if ($user->isDeptHead()) {
            $deptSummary = [
                'total_courses' => Course::count(),
                'total_pending_reviews' => StudentActivityRecord::where('status', 'pending')->count(),
            ];
        }

        return [
            'user' => $user,
            'isDeptHead' => $user->isDeptHead(),
            'taughtCourses' => $taughtCourses,
            'advisees' => $advisees,
            'pendingAdviseeEvidence' => $pendingAdviseeEvidence,
            'deptSummary' => $deptSummary,
        ];
    }
}
