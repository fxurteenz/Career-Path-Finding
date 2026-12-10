<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Course;
use App\Models\StudentGradeRecord;
use App\Models\StudentProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * จัดการข้อมูลผลการเรียนของนักศึกษาภายในรายวิชา (แสดงรายชื่อ, แก้ไขเกรด, และลบรายการ) (F04)
 */
class CourseGradeService
{
    /**
     * เกรดที่ระบบรองรับสำหรับการบันทึกและแก้ไข
     *
     * @var array<int, string>
     */
    public const ALLOWED_GRADES = ['A', 'B+', 'B', 'C+', 'C', 'D+', 'D', 'F', 'W'];

    /**
     * ดึงรายชื่อนักศึกษาที่มีผลการเรียนในรายวิชานี้แบบแบ่งหน้า พร้อมค้นหาด้วยรหัสหรือชื่อ
     */
    public function listCourseGrades(Course $course, ?string $search = null, int $perPage = 20): LengthAwarePaginator
    {
        return StudentGradeRecord::query()
            ->where('course_id', $course->id)
            ->with(['student.user'])
            ->when($search !== null && trim($search) !== '', function ($query) use ($search): void {
                $term = '%'.trim($search).'%';
                $query->whereHas('student', function ($sub) use ($term): void {
                    $sub->where('student_code', 'like', $term)
                        ->orWhere('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term);
                });
            })
            ->orderBy(
                StudentProfile::query()
                    ->select('student_code')
                    ->whereColumn('student_profiles.id', 'student_grade_records.student_id')
                    ->limit(1)
            )
            ->paginate($perPage, ['*'], 'grade_page')
            ->withQueryString();
    }

    /**
     * ดึงตัวเลือกชั้นปีและหมู่เรียนที่มีอยู่ในระบบสำหรับกรองก่อนดาวน์โหลดไฟล์ CSV ตั้งต้น
     *
     * @return array{year_levels: array<int, int>, sections: array<int, string>}
     */
    public function getAvailableFilterOptions(): array
    {
        $baseQuery = StudentProfile::query()
            ->whereHas('user', fn ($q) => $q->where('role', 'student')->where('status', 'active'));

        $yearLevels = (clone $baseQuery)
            ->whereNotNull('year_level')
            ->distinct()
            ->orderBy('year_level')
            ->pluck('year_level')
            ->map(fn ($y): int => (int) $y)
            ->all();

        $sections = (clone $baseQuery)
            ->whereNotNull('section')
            ->where('section', '!=', '')
            ->distinct()
            ->orderBy('section')
            ->pluck('section')
            ->map(fn ($s): string => (string) $s)
            ->all();

        return [
            'year_levels' => $yearLevels,
            'sections' => $sections,
        ];
    }

    /**
     * แก้ไขเกรดของนักศึกษารายบุคคล หากเกรดเปลี่ยนแปลงให้ปรับสถานะกลับเป็น pending เพื่อรออาจารย์ยืนยันใน F02
     */
    public function updateGrade(StudentGradeRecord $record, string $newGrade): StudentGradeRecord
    {
        $normalizedGrade = strtoupper(trim($newGrade));

        return DB::transaction(function () use ($record, $normalizedGrade): StudentGradeRecord {
            if ($record->grade !== $normalizedGrade) {
                $record->update([
                    'grade' => $normalizedGrade,
                    'status' => 'pending',
                ]);
            }

            return $record->refresh();
        });
    }

    /**
     * ลบระเบียนผลการเรียนของนักศึกษาออกจากรายวิชา (กรณีนำเข้าผิดคน)
     */
    public function deleteGrade(StudentGradeRecord $record): void
    {
        DB::transaction(function () use ($record): void {
            $record->delete();
        });
    }
}
