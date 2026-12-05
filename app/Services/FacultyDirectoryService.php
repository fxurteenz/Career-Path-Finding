<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * บริการจัดการและสืบค้นรายชื่ออาจารย์และหัวหน้าสาขาสำหรับ Admin (F01)
 */
class FacultyDirectoryService
{
    /**
     * ดึงข้อมูลรายชื่ออาจารย์พร้อมตัวกรอง (คำค้นหา, บทบาท) และสถิติภาพรวม
     *
     * @param  array{search?: string, role?: string}  $filters
     * @return array{
     *     facultyList: LengthAwarePaginator,
     *     summary: array{total_all: int, total_faculty: int, total_dept_head: int}
     * }
     */
    public function getFacultyDirectory(array $filters, int $perPage = 15): array
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $role = trim((string) ($filters['role'] ?? ''));

        $query = User::query()
            ->whereIn('role', ['faculty', 'dept_head'])
            ->withCount(['advisees', 'taughtCourses'])
            ->latest('id');

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (in_array($role, ['faculty', 'dept_head'], true)) {
            $query->where('role', $role);
        }

        $facultyList = $query->paginate($perPage)->withQueryString();

        return [
            'facultyList' => $facultyList,
            'summary' => $this->getSummaryMetrics(),
        ];
    }

    /**
     * สรุปตัวเลขภาพรวมของอาจารย์และหัวหน้าสาขาในระบบ
     *
     * @return array{total_all: int, total_faculty: int, total_dept_head: int}
     */
    protected function getSummaryMetrics(): array
    {
        $totalFaculty = User::query()->where('role', 'faculty')->count();
        $totalDeptHead = User::query()->where('role', 'dept_head')->count();

        return [
            'total_all' => $totalFaculty + $totalDeptHead,
            'total_faculty' => $totalFaculty,
            'total_dept_head' => $totalDeptHead,
        ];
    }
}
