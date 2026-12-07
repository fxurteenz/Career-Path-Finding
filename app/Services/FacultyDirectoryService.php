<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Course;
use App\Models\StudentProfile;
use App\Models\User;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * บริการจัดการ สืบค้น แก้ไข ลบ ประวัติเวอร์ชัน และรายละเอียดอาจารย์/หัวหน้าสาขาสำหรับ Admin (F01)
 */
class FacultyDirectoryService
{
    public const REVISION_ENTITY_TYPE = 'FacultyUser';

    public const REVISION_ACTION = 'faculty_profile_history';

    public function __construct(
        protected AuditRevisionService $revisionService,
        protected StudentDirectoryService $studentDirectoryService,
    ) {}

    /**
     * ดึงข้อมูลรายชื่ออาจารย์พร้อมตัวกรอง (คำค้นหา, บทบาท) สถิติภาพรวม และจำนวนประวัติการแก้ไข
     *
     * @param  array{search?: string, role?: string}  $filters
     * @return array{
     *     facultyList: LengthAwarePaginator,
     *     revisionsCountMap: array<int, int>,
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

        $facultyIds = $facultyList->getCollection()
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->values()
            ->all();

        $revisionsCountMap = $this->revisionService->getLatestRevisionsMap(
            self::REVISION_ENTITY_TYPE,
            $facultyIds,
            self::REVISION_ACTION
        );

        return [
            'facultyList' => $facultyList,
            'revisionsCountMap' => $revisionsCountMap,
            'summary' => $this->getSummaryMetrics(),
        ];
    }

    /**
     * แก้ไขข้อมูลอาจารย์แบบ Inline Edit และบันทึกประวัติเวอร์ชันลง audit_logs
     *
     * @param  array<string, mixed>  $data
     * @return array{changed: bool, faculty: array<string, mixed>, revision_count: int, summary: array{total_all: int, total_faculty: int, total_dept_head: int}}
     */
    public function updateFaculty(User $facultyUser, array $data, User $actor, ?string $ipAddress = null): array
    {
        return DB::transaction(function () use ($facultyUser, $data, $actor, $ipAddress): array {
            $before = $this->buildSnapshot($facultyUser);

            $facultyUser->update([
                'name' => trim((string) $data['name']),
                'email' => strtolower(trim((string) $data['email'])),
                'role' => (string) $data['role'],
                'status' => (string) $data['status'],
            ]);

            $refreshed = $facultyUser->fresh()->loadCount(['advisees', 'taughtCourses']);
            $after = $this->buildSnapshot($refreshed);

            $changed = $before !== $after;
            if ($changed) {
                $this->revisionService->recordRevision(
                    self::REVISION_ENTITY_TYPE,
                    $facultyUser->id,
                    self::REVISION_ACTION,
                    'inline_edit',
                    'แก้ไขข้อมูลอาจารย์แบบ Inline',
                    $before,
                    $after,
                    $actor,
                    $ipAddress
                );
            }

            $revisions = $this->getFacultyRevisions($refreshed);

            return [
                'changed' => $changed,
                'faculty' => $this->formatFacultyPayload($refreshed),
                'revision_count' => count($revisions),
                'summary' => $this->getSummaryMetrics(),
            ];
        });
    }

    /**
     * ลบอาจารย์ถาวร (Hard Delete) พร้อมบันทึก Snapshot (รวม นศ. และรายวิชาที่เคยผูก) ลง audit_logs ก่อนลบ
     *
     * @return array{deleted_name: string, advisees_count: int, taught_courses_count: int, summary: array{total_all: int, total_faculty: int, total_dept_head: int}}
     */
    public function deleteFaculty(User $facultyUser, User $actor, ?string $ipAddress = null): array
    {
        return DB::transaction(function () use ($facultyUser, $actor, $ipAddress): array {
            $facultyUser->load([
                'advisees:id,user_id,advisor_id,student_code',
                'taughtCourses:id,course_code',
            ]);

            $snapshot = $this->buildSnapshot($facultyUser);
            $deletedName = $facultyUser->name;
            $adviseeStudentIds = $facultyUser->advisees->pluck('user_id')->map(fn ($id): int => (int) $id)->values()->all();
            $taughtCourseIds = $facultyUser->taughtCourses->pluck('id')->map(fn ($id): int => (int) $id)->values()->all();
            $adviseesCount = count($adviseeStudentIds);
            $taughtCoursesCount = count($taughtCourseIds);

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'delete_faculty',
                'entity_type' => self::REVISION_ENTITY_TYPE,
                'entity_id' => $facultyUser->id,
                'details' => [
                    'deleted_user_id' => $facultyUser->id,
                    'deleted_by' => $actor->id,
                    'deleted_by_name' => $actor->name,
                    'deleted_by_email' => $actor->email,
                    'deleted_at' => now()->toIso8601String(),
                    'snapshot' => $snapshot,
                    'advisees_count' => $adviseesCount,
                    'advisee_student_ids' => $adviseeStudentIds,
                    'taught_courses_count' => $taughtCoursesCount,
                    'taught_course_ids' => $taughtCourseIds,
                ],
                'ip_address' => $ipAddress,
            ]);

            $facultyUser->delete();

            return [
                'deleted_name' => $deletedName,
                'advisees_count' => $adviseesCount,
                'taught_courses_count' => $taughtCoursesCount,
                'summary' => $this->getSummaryMetrics(),
            ];
        });
    }

    /**
     * ดึงประวัติการแก้ไขย้อนหลัง (สูงสุด 5 เวอร์ชันล่าสุด) ของอาจารย์ 1 ท่าน
     *
     * @return array<int, array<string, mixed>>
     */
    public function getFacultyRevisions(User $facultyUser): array
    {
        return $this->revisionService->getEntityRevisions(
            self::REVISION_ENTITY_TYPE,
            $facultyUser->id,
            self::REVISION_ACTION
        );
    }

    /**
     * ย้อนกลับข้อมูลอาจารย์ไปยังค่าก่อนการแก้ไขของเวอร์ชันที่ระบุ (Rollback)
     *
     * @return array{faculty: array<string, mixed>, revision_count: int, summary: array{total_all: int, total_faculty: int, total_dept_head: int}}
     */
    public function rollbackFacultyToVersion(User $facultyUser, int $version, User $actor, ?string $ipAddress = null): array
    {
        return DB::transaction(function () use ($facultyUser, $version, $actor, $ipAddress): array {
            $revision = $this->revisionService->findRevision(
                self::REVISION_ENTITY_TYPE,
                $facultyUser->id,
                self::REVISION_ACTION,
                $version
            );

            if (! $revision || ! is_array($revision['before'] ?? null)) {
                throw new DomainException("ไม่พบประวัติการแก้ไขเวอร์ชัน #{$version} ของอาจารย์ท่านนี้");
            }

            $target = $revision['before'];
            $targetEmail = strtolower(trim((string) ($target['email'] ?? '')));
            $targetRole = (string) ($target['role'] ?? 'faculty');

            if ($targetEmail === '' || User::query()->where('email', $targetEmail)->where('id', '!=', $facultyUser->id)->exists()) {
                throw new DomainException("ไม่สามารถย้อนกลับได้ เนื่องจากอีเมล {$targetEmail} ถูกใช้งานโดยบัญชีอื่นแล้ว");
            }

            if (! in_array($targetRole, ['faculty', 'dept_head'], true)) {
                throw new DomainException('บทบาทในประวัติเวอร์ชันเดิมไม่ถูกต้อง');
            }

            $before = $this->buildSnapshot($facultyUser);

            $facultyUser->update([
                'name' => trim((string) ($target['name'] ?? $facultyUser->name)),
                'email' => $targetEmail,
                'role' => $targetRole,
                'status' => (string) ($target['status'] ?? 'active'),
            ]);

            $refreshed = $facultyUser->fresh()->loadCount(['advisees', 'taughtCourses']);
            $after = $this->buildSnapshot($refreshed);

            $this->revisionService->recordRevision(
                self::REVISION_ENTITY_TYPE,
                $facultyUser->id,
                self::REVISION_ACTION,
                'rollback',
                "ย้อนกลับข้อมูลก่อนการแก้ไขเวอร์ชัน #{$version}",
                $before,
                $after,
                $actor,
                $ipAddress
            );

            $revisions = $this->getFacultyRevisions($refreshed);

            return [
                'faculty' => $this->formatFacultyPayload($refreshed),
                'revision_count' => count($revisions),
                'summary' => $this->getSummaryMetrics(),
            ];
        });
    }

    /**
     * ดึงข้อมูลรายละเอียดอาจารย์ครบชุด (โปรไฟล์ วิชาที่สอน รายชื่อ นศ. ในที่ปรึกษา และตัวเลือกโอนย้าย)
     *
     * @return array{
     *     faculty: User,
     *     courses: array<int, array<string, mixed>>,
     *     advisees: array<int, array<string, mixed>>,
     *     otherAdvisors: Collection<int, User>,
     *     sections: Collection<int, string>
     * }
     */
    public function getFacultyDetail(User $facultyUser): array
    {
        $otherAdvisors = User::query()
            ->whereIn('role', ['faculty', 'dept_head'])
            ->where('status', 'active')
            ->where('id', '!=', $facultyUser->id)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role']);

        $sections = StudentProfile::query()
            ->whereHas('user', fn ($q) => $q->where('role', 'student'))
            ->whereNotNull('section')
            ->where('section', '!=', '')
            ->distinct()
            ->orderBy('section')
            ->pluck('section');

        return [
            'faculty' => $facultyUser,
            'courses' => $this->formatCoursesPayload($facultyUser),
            'advisees' => $this->formatAdviseesPayload($facultyUser),
            'otherAdvisors' => $otherAdvisors,
            'sections' => $sections,
        ];
    }

    /**
     * ดึงรายชื่อนักศึกษาที่ยังไม่ได้อยู่ในที่ปรึกษาของอาจารย์ท่านนี้ สำหรับ Modal เพิ่มนักศึกษา
     *
     * @param  array{search?: string, year_level?: string, section?: string, only_unassigned?: bool}  $filters
     * @return array<int, array<string, mixed>>
     */
    public function getCandidateAdvisees(User $facultyUser, array $filters): array
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $yearLevel = trim((string) ($filters['year_level'] ?? ''));
        $section = trim((string) ($filters['section'] ?? ''));
        $onlyUnassigned = (bool) ($filters['only_unassigned'] ?? false);

        $query = User::query()
            ->where('role', 'student')
            ->with(['studentProfile.advisor'])
            ->whereHas('studentProfile', function ($profileQuery) use ($facultyUser, $onlyUnassigned, $yearLevel, $section): void {
                if ($onlyUnassigned) {
                    $profileQuery->whereNull('advisor_id');
                } else {
                    $profileQuery->where(function ($sub) use ($facultyUser): void {
                        $sub->whereNull('advisor_id')
                            ->orWhere('advisor_id', '!=', $facultyUser->id);
                    });
                }

                if ($yearLevel !== '' && in_array($yearLevel, ['1', '2', '3', '4'], true)) {
                    $profileQuery->where('year_level', (int) $yearLevel);
                }

                if ($section === '__none__') {
                    $profileQuery->where(function ($sub): void {
                        $sub->whereNull('section')->orWhere('section', '');
                    });
                } elseif ($section !== '') {
                    $profileQuery->where('section', $section);
                }
            });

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

        return $query->orderBy('name')
            ->limit(100)
            ->get()
            ->map(function (User $student): array {
                $profile = $student->studentProfile;

                return [
                    'id' => $student->id,
                    'student_code' => $profile?->student_code ?? '',
                    'name' => $student->name,
                    'email' => $student->email,
                    'year_level' => $profile?->year_level !== null ? (int) $profile->year_level : null,
                    'section' => $profile?->section ?? '',
                    'advisor_id' => $profile?->advisor_id !== null ? (int) $profile->advisor_id : null,
                    'advisor_name' => $profile?->advisor?->name,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * เพิ่มนักศึกษาเข้าสู่ความดูแลของอาจารย์ที่ปรึกษาท่านนี้ (บันทึกประวัติลง audit_logs ของนักศึกษาอัตโนมัติ)
     *
     * @param  array<int, int|string>  $studentUserIds
     * @return array{summary: array<string, mixed>, advisees: array<int, array<string, mixed>>}
     */
    public function addAdvisees(User $facultyUser, array $studentUserIds, User $actor, ?string $ipAddress = null): array
    {
        $summary = $this->studentDirectoryService->bulkAssignAdvisor(
            $studentUserIds,
            $facultyUser->id,
            $actor,
            $ipAddress
        );

        return [
            'summary' => $summary,
            'advisees' => $this->formatAdviseesPayload($facultyUser),
        ];
    }

    /**
     * ถอดหรือโอนย้ายนักศึกษาที่อยู่ในที่ปรึกษาของอาจารย์ท่านนี้ไปยังอาจารย์ท่านอื่น (หรือยังไม่ระบุ)
     *
     * @param  array<int, int|string>  $studentUserIds
     * @return array{summary: array<string, mixed>, advisees: array<int, array<string, mixed>>}
     */
    public function manageAdvisees(
        User $facultyUser,
        array $studentUserIds,
        ?int $targetAdvisorId,
        User $actor,
        ?string $ipAddress = null
    ): array {
        if ($targetAdvisorId === $facultyUser->id) {
            throw new DomainException('นักศึกษากลุ่มนี้อยู่ในความดูแลของอาจารย์ท่านนี้อยู่แล้ว');
        }

        $normalizedIds = array_values(array_unique(array_map('intval', $studentUserIds)));

        $ownedStudentUserIds = StudentProfile::query()
            ->where('advisor_id', $facultyUser->id)
            ->whereIn('user_id', $normalizedIds)
            ->pluck('user_id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        if (empty($ownedStudentUserIds)) {
            throw new DomainException('ไม่พบนักศึกษาที่อยู่ในความดูแลของอาจารย์ท่านนี้ในรายการที่เลือก');
        }

        $summary = $this->studentDirectoryService->bulkAssignAdvisor(
            $ownedStudentUserIds,
            $targetAdvisorId,
            $actor,
            $ipAddress
        );

        return [
            'summary' => $summary,
            'advisees' => $this->formatAdviseesPayload($facultyUser),
        ];
    }

    /**
     * ดึงรายวิชาที่อาจารย์ท่านนี้ยังไม่ได้สอน สำหรับ Modal เพิ่มรายวิชาที่สอน
     *
     * @param  array{search?: string}  $filters
     * @return array<int, array<string, mixed>>
     */
    public function getCandidateCourses(User $facultyUser, array $filters): array
    {
        $search = trim((string) ($filters['search'] ?? ''));

        $query = Course::query()
            ->whereDoesntHave('instructors', fn ($q) => $q->where('users.id', $facultyUser->id))
            ->with(['courseSkillMaps.skill'])
            ->withCount('instructors');

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('course_code', 'like', "%{$search}%")
                    ->orWhere('name_th', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%")
                    ->orWhere('curriculum_year', 'like', "%{$search}%");
            });
        }

        return $query->orderByDesc('curriculum_year')
            ->orderBy('course_code')
            ->limit(100)
            ->get()
            ->map(fn (Course $course): array => $this->formatCourseItem($course, $course->instructors_count))
            ->values()
            ->all();
    }

    /**
     * เพิ่มรายวิชาที่สอนให้อาจารย์ท่านนี้ใน course_instructors พร้อมบันทึก AuditLog
     *
     * @param  array<int, int|string>  $courseIds
     * @return array{added_count: int, courses: array<int, array<string, mixed>>}
     */
    public function addTaughtCourses(User $facultyUser, array $courseIds, User $actor, ?string $ipAddress = null): array
    {
        return DB::transaction(function () use ($facultyUser, $courseIds, $actor, $ipAddress): array {
            $normalizedIds = array_values(array_unique(array_map('intval', $courseIds)));

            $existingIds = $facultyUser->taughtCourses()
                ->whereIn('courses.id', $normalizedIds)
                ->pluck('courses.id')
                ->map(fn ($id): int => (int) $id)
                ->all();

            $newIds = array_values(array_diff($normalizedIds, $existingIds));

            if (! empty($newIds)) {
                $facultyUser->taughtCourses()->syncWithoutDetaching($newIds);

                $addedCourses = Course::query()->whereIn('id', $newIds)->get(['id', 'course_code', 'name_th']);

                AuditLog::create([
                    'user_id' => $actor->id,
                    'action' => 'assign_faculty_courses',
                    'entity_type' => self::REVISION_ENTITY_TYPE,
                    'entity_id' => $facultyUser->id,
                    'details' => [
                        'faculty_name' => $facultyUser->name,
                        'course_ids' => $addedCourses->pluck('id')->all(),
                        'course_codes' => $addedCourses->pluck('course_code')->all(),
                        'assigned_by' => $actor->id,
                        'assigned_by_name' => $actor->name,
                        'assigned_at' => now()->toIso8601String(),
                    ],
                    'ip_address' => $ipAddress,
                ]);
            }

            return [
                'added_count' => count($newIds),
                'courses' => $this->formatCoursesPayload($facultyUser),
            ];
        });
    }

    /**
     * ถอดรายวิชาที่สอนออกจากอาจารย์ท่านนี้ใน course_instructors พร้อมบันทึก AuditLog
     *
     * @param  array<int, int|string>  $courseIds
     * @return array{removed_count: int, courses: array<int, array<string, mixed>>}
     */
    public function removeTaughtCourses(User $facultyUser, array $courseIds, User $actor, ?string $ipAddress = null): array
    {
        return DB::transaction(function () use ($facultyUser, $courseIds, $actor, $ipAddress): array {
            $normalizedIds = array_values(array_unique(array_map('intval', $courseIds)));

            $attachedCourses = $facultyUser->taughtCourses()
                ->whereIn('courses.id', $normalizedIds)
                ->get(['courses.id', 'courses.course_code', 'courses.name_th']);

            $detachIds = $attachedCourses->pluck('id')->map(fn ($id): int => (int) $id)->all();

            if (! empty($detachIds)) {
                $facultyUser->taughtCourses()->detach($detachIds);

                AuditLog::create([
                    'user_id' => $actor->id,
                    'action' => 'detach_faculty_courses',
                    'entity_type' => self::REVISION_ENTITY_TYPE,
                    'entity_id' => $facultyUser->id,
                    'details' => [
                        'faculty_name' => $facultyUser->name,
                        'course_ids' => $detachIds,
                        'course_codes' => $attachedCourses->pluck('course_code')->all(),
                        'detached_by' => $actor->id,
                        'detached_by_name' => $actor->name,
                        'detached_at' => now()->toIso8601String(),
                    ],
                    'ip_address' => $ipAddress,
                ]);
            }

            return [
                'removed_count' => count($detachIds),
                'courses' => $this->formatCoursesPayload($facultyUser),
            ];
        });
    }

    /**
     * แปลงรายการวิชาที่สอนของอาจารย์เป็น Array สำหรับหน้า Detail
     *
     * @return array<int, array<string, mixed>>
     */
    protected function formatCoursesPayload(User $facultyUser): array
    {
        return $facultyUser->taughtCourses()
            ->with(['courseSkillMaps.skill'])
            ->orderByDesc('curriculum_year')
            ->orderBy('course_code')
            ->get()
            ->map(fn (Course $course): array => $this->formatCourseItem($course))
            ->values()
            ->all();
    }

    /**
     * จัดรูปแบบข้อมูลรายวิชา 1 รายการพร้อมทักษะที่จับคู่ไว้
     *
     * @return array<string, mixed>
     */
    protected function formatCourseItem(Course $course, ?int $instructorsCount = null): array
    {
        $skills = $course->courseSkillMaps
            ->map(function ($map): ?array {
                if (! $map->skill) {
                    return null;
                }

                return [
                    'code' => $map->skill->code,
                    'name_th' => $map->skill->name_th,
                    'level_cap' => (int) $map->level_cap,
                ];
            })
            ->filter()
            ->values()
            ->all();

        $payload = [
            'id' => $course->id,
            'course_code' => $course->course_code,
            'name_th' => $course->name_th,
            'name_en' => $course->name_en,
            'credit' => (int) $course->credit,
            'curriculum_year' => $course->curriculum_year,
            'skills' => $skills,
        ];

        if ($instructorsCount !== null) {
            $payload['instructors_count'] = $instructorsCount;
        }

        return $payload;
    }

    /**
     * แปลงรายการนักศึกษาในที่ปรึกษาของอาจารย์เป็น Array สำหรับหน้า Detail
     *
     * @return array<int, array<string, mixed>>
     */
    protected function formatAdviseesPayload(User $facultyUser): array
    {
        return StudentProfile::query()
            ->where('advisor_id', $facultyUser->id)
            ->whereHas('user', fn ($q) => $q->where('role', 'student'))
            ->with('user')
            ->orderBy('year_level')
            ->orderBy('student_code')
            ->get()
            ->map(function (StudentProfile $profile): array {
                $user = $profile->user;

                return [
                    'id' => $user->id,
                    'profile_id' => $profile->id,
                    'student_code' => $profile->student_code ?? '',
                    'name' => $user->name,
                    'email' => $user->email,
                    'year_level' => $profile->year_level !== null ? (int) $profile->year_level : null,
                    'section' => $profile->section ?? '',
                    'status' => $user->status,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * สร้าง Snapshot ข้อมูลอาจารย์สำหรับเปรียบเทียบและเก็บประวัติ
     *
     * @return array<string, mixed>
     */
    protected function buildSnapshot(User $facultyUser): array
    {
        return [
            'name' => $facultyUser->name,
            'email' => $facultyUser->email,
            'role' => $facultyUser->role,
            'status' => $facultyUser->status,
        ];
    }

    /**
     * แปลงข้อมูลอาจารย์สำหรับส่งกลับไปยัง Frontend JSON Response
     *
     * @return array<string, mixed>
     */
    protected function formatFacultyPayload(User $facultyUser): array
    {
        return array_merge($this->buildSnapshot($facultyUser), [
            'id' => $facultyUser->id,
            'advisees_count' => (int) ($facultyUser->advisees_count ?? 0),
            'taught_courses_count' => (int) ($facultyUser->taught_courses_count ?? 0),
        ]);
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
