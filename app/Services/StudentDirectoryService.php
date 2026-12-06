<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * บริการจัดการและสืบค้นรายชื่อนักศึกษาสำหรับ Admin (F01)
 */
class StudentDirectoryService
{
    /**
     * ดึงข้อมูลรายชื่อนักศึกษาพร้อมตัวกรอง (คำค้นหา, ชั้นปี, หมู่เรียน) และสถิติภาพรวม
     *
     * @param  array{search?: string, year_level?: string, section?: string}  $filters
     * @return array{
     *     students: LengthAwarePaginator,
     *     sections: Collection<int, string>,
     *     summary: array{total_students: int, unassigned_section_count: int, unassigned_advisor_count: int}
     * }
     */
    public function getStudentsDirectory(array $filters, int $perPage = 15): array
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $yearLevel = trim((string) ($filters['year_level'] ?? ''));
        $section = trim((string) ($filters['section'] ?? ''));

        $query = User::query()
            ->where('role', 'student')
            ->with(['studentProfile.advisor'])
            ->latest('id');

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('studentProfile', function ($profileQuery) use ($search): void {
                        $profileQuery->where('student_code', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($yearLevel !== '' && in_array($yearLevel, ['1', '2', '3', '4'], true)) {
            $query->whereHas('studentProfile', function ($profileQuery) use ($yearLevel): void {
                $profileQuery->where('year_level', (int) $yearLevel);
            });
        }

        if ($section === '__none__') {
            $query->whereHas('studentProfile', function ($profileQuery): void {
                $profileQuery->whereNull('section')
                    ->orWhere('section', '');
            });
        } elseif ($section !== '') {
            $query->whereHas('studentProfile', function ($profileQuery) use ($section): void {
                $profileQuery->where('section', $section);
            });
        }

        $students = $query->paginate($perPage)->withQueryString();

        // ดึงรายการหมู่เรียนที่มีอยู่ในระบบสำหรับ Dropdown ตัวกรอง
        $sections = StudentProfile::query()
            ->whereHas('user', fn ($q) => $q->where('role', 'student'))
            ->whereNotNull('section')
            ->where('section', '!=', '')
            ->distinct()
            ->orderBy('section')
            ->pluck('section');

        return [
            'students' => $students,
            'sections' => $sections,
            'summary' => $this->getSummaryMetrics(),
        ];
    }

    /**
     * สรุปตัวเลขภาพรวมของนักศึกษาในระบบ
     *
     * @return array{total_students: int, unassigned_section_count: int, unassigned_advisor_count: int}
     */
    protected function getSummaryMetrics(): array
    {
        $baseProfileQuery = StudentProfile::query()
            ->whereHas('user', fn ($q) => $q->where('role', 'student'));

        $totalStudents = (clone $baseProfileQuery)->count();

        $unassignedSectionCount = (clone $baseProfileQuery)
            ->where(function ($query): void {
                $query->whereNull('section')->orWhere('section', '');
            })
            ->count();

        $unassignedAdvisorCount = (clone $baseProfileQuery)
            ->whereNull('advisor_id')
            ->count();

        return [
            'total_students' => $totalStudents,
            'unassigned_section_count' => $unassignedSectionCount,
            'unassigned_advisor_count' => $unassignedAdvisorCount,
        ];
    }
}
