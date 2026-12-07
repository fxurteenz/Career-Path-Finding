<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Course;
use App\Models\CourseSkillMap;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * จัดการข้อมูลรายวิชาแบบเดี่ยว (CRUD), การผูกทักษะ และอาจารย์ผู้สอน (F04)
 */
class CourseService
{
    /**
     * เกณฑ์แปลงเกรดเป็นระดับทักษะเริ่มต้นตามข้อกำหนด F05 ใน SRS
     *
     * @return array<string, int>
     */
    public function getDefaultGradeConfig(int $levelCap): array
    {
        $capMinusOne = max(1, $levelCap - 1);

        return [
            'A' => $levelCap,
            'B+' => $levelCap,
            'B' => $capMinusOne,
            'C+' => $capMinusOne,
            'C' => 1,
            'D+' => 1,
            'D' => 0,
            'F' => 0,
            'W' => 0,
        ];
    }

    /**
     * ดึงรายการรายวิชาแบบแบ่งหน้า พร้อมค้นหาและกรองปีหลักสูตร
     */
    public function listCourses(?string $search = null, ?string $curriculumYear = null, int $perPage = 15): LengthAwarePaginator
    {
        return Course::query()
            ->withCount(['skills', 'instructors', 'gradeRecords'])
            ->when($search !== null && trim($search) !== '', function ($query) use ($search): void {
                $term = '%'.trim($search).'%';
                $query->where(function ($sub) use ($term): void {
                    $sub->where('course_code', 'like', $term)
                        ->orWhere('name_th', 'like', $term)
                        ->orWhere('name_en', 'like', $term);
                });
            })
            ->when($curriculumYear !== null && trim($curriculumYear) !== '', function ($query) use ($curriculumYear): void {
                $query->where('curriculum_year', trim($curriculumYear));
            })
            ->orderBy('course_code')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * ดึงรายการปีหลักสูตรที่มีอยู่ในระบบสำหรับตัวกรอง
     *
     * @return array<int, string>
     */
    public function getCurriculumYears(): array
    {
        return Course::query()
            ->select('curriculum_year')
            ->distinct()
            ->orderByDesc('curriculum_year')
            ->pluck('curriculum_year')
            ->all();
    }

    /**
     * สร้างรายวิชาใหม่แบบเดี่ยว
     *
     * @param  array<string, mixed>  $data
     */
    public function createCourse(array $data): Course
    {
        return DB::transaction(function () use ($data): Course {
            return Course::create([
                'course_code' => trim((string) $data['course_code']),
                'name_th' => trim((string) $data['name_th']),
                'name_en' => trim((string) $data['name_en']),
                'credit' => (int) $data['credit'],
                'prerequisites' => $this->parsePrerequisites($data['prerequisites'] ?? null),
                'curriculum_year' => trim((string) $data['curriculum_year']),
            ]);
        });
    }

    /**
     * อัปเดตข้อมูลรายวิชา พร้อมอาจารย์ผู้สอนและทักษะที่เกี่ยวข้อง
     *
     * @param  array<string, mixed>  $data
     */
    public function updateCourse(Course $course, array $data): Course
    {
        return DB::transaction(function () use ($course, $data): Course {
            $course->update([
                'course_code' => trim((string) $data['course_code']),
                'name_th' => trim((string) $data['name_th']),
                'name_en' => trim((string) $data['name_en']),
                'credit' => (int) $data['credit'],
                'prerequisites' => $this->parsePrerequisites($data['prerequisites'] ?? null),
                'curriculum_year' => trim((string) $data['curriculum_year']),
            ]);

            if (array_key_exists('instructor_ids', $data)) {
                $instructorIds = array_filter((array) ($data['instructor_ids'] ?? []));
                $course->instructors()->sync($instructorIds);
            }

            if (array_key_exists('skill_mappings', $data)) {
                $this->syncSkillMappings($course, (array) ($data['skill_mappings'] ?? []));
            }

            return $course->refresh();
        });
    }

    /**
     * ลบรายวิชา (ป้องกันการลบหากมีข้อมูลผลการเรียนนักศึกษาผูกอยู่แล้ว)
     */
    public function deleteCourse(Course $course): bool
    {
        if ($course->gradeRecords()->exists()) {
            return false;
        }

        DB::transaction(function () use ($course): void {
            $course->instructors()->detach();
            $course->courseSkillMaps()->delete();
            $course->delete();
        });

        return true;
    }

    /**
     * ซิงค์ข้อมูลการจับคู่ทักษะของรายวิชา โดยรักษาเกณฑ์เกรดเดิมไว้หากเคยตั้งค่าแล้ว
     *
     * @param  array<int, array<string, mixed>>  $mappings
     */
    private function syncSkillMappings(Course $course, array $mappings): void
    {
        $existingMaps = $course->courseSkillMaps()->get()->keyBy('skill_id');
        $keepSkillIds = [];

        foreach ($mappings as $mapping) {
            $skillId = (int) ($mapping['skill_id'] ?? 0);
            $levelCap = (int) ($mapping['level_cap'] ?? 0);

            if ($skillId <= 0 || $levelCap < 1 || $levelCap > 4) {
                continue;
            }

            $keepSkillIds[] = $skillId;
            $existing = $existingMaps->get($skillId);

            if ($existing instanceof CourseSkillMap) {
                $existing->update([
                    'level_cap' => $levelCap,
                ]);
            } else {
                CourseSkillMap::create([
                    'course_id' => $course->id,
                    'skill_id' => $skillId,
                    'level_cap' => $levelCap,
                    'grade_config' => $this->getDefaultGradeConfig($levelCap),
                ]);
            }
        }

        $course->courseSkillMaps()
            ->whereNotIn('skill_id', $keepSkillIds)
            ->delete();
    }

    /**
     * แปลงข้อความรหัสวิชาบังคับก่อน (คั่นด้วย , หรือ ;) เป็น Array
     *
     * @return array<int, string>
     */
    public function parsePrerequisites(?string $raw): array
    {
        if ($raw === null || trim($raw) === '') {
            return [];
        }

        $parts = preg_split('/[;,]+/', $raw);
        if ($parts === false) {
            return [];
        }

        $codes = [];
        foreach ($parts as $part) {
            $trimmed = trim($part);
            if ($trimmed !== '') {
                $codes[] = $trimmed;
            }
        }

        return array_values(array_unique($codes));
    }
}
