<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\StudentProfile;
use App\Models\User;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * บริการจัดการและสืบค้นรายชื่อนักศึกษา การแก้ไขข้อมูล และการกำหนดอาจารย์ที่ปรึกษาสำหรับ Admin (F01)
 */
class StudentDirectoryService
{
    public const REVISION_ENTITY_TYPE = 'StudentProfile';

    public const REVISION_ACTION = 'student_profile_history';

    public function __construct(protected AuditRevisionService $revisionService) {}

    /**
     * ดึงข้อมูลรายชื่อนักศึกษาพร้อมตัวกรอง (คำค้นหา, ชั้นปี, หมู่เรียน, อาจารย์ที่ปรึกษา) และสถิติภาพรวม
     *
     * @param  array{search?: string, year_level?: string, section?: string, advisor?: string}  $filters
     * @return array{
     *     students: LengthAwarePaginator,
     *     sections: Collection<int, string>,
     *     advisors: Collection<int, User>,
     *     revisionsCountMap: array<int, int>,
     *     summary: array{total_students: int, unassigned_section_count: int, unassigned_advisor_count: int}
     * }
     */
    public function getStudentsDirectory(array $filters, int $perPage = 15): array
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $yearLevel = trim((string) ($filters['year_level'] ?? ''));
        $section = trim((string) ($filters['section'] ?? ''));
        $advisor = trim((string) ($filters['advisor'] ?? ''));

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

        if ($advisor === '__none__') {
            $query->whereHas('studentProfile', function ($profileQuery): void {
                $profileQuery->whereNull('advisor_id');
            });
        } elseif ($advisor !== '' && ctype_digit($advisor)) {
            $query->whereHas('studentProfile', function ($profileQuery) use ($advisor): void {
                $profileQuery->where('advisor_id', (int) $advisor);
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

        // ดึงรายชื่ออาจารย์และหัวหน้าสาขาที่ใช้งานอยู่สำหรับ Searchable Dropdown และตัวกรอง
        $advisors = User::query()
            ->whereIn('role', ['faculty', 'dept_head'])
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role']);

        // ดึงจำนวนเวอร์ชันประวัติของนักศึกษาในหน้าปัจจุบันใน 1 Query
        $profileIds = $students->getCollection()
            ->map(fn (User $student): ?int => $student->studentProfile?->id)
            ->filter()
            ->values()
            ->all();

        $revisionsCountMap = $this->revisionService->getLatestRevisionsMap(
            self::REVISION_ENTITY_TYPE,
            $profileIds,
            self::REVISION_ACTION
        );

        return [
            'students' => $students,
            'sections' => $sections,
            'advisors' => $advisors,
            'revisionsCountMap' => $revisionsCountMap,
            'summary' => $this->getSummaryMetrics(),
        ];
    }

    /**
     * แก้ไขข้อมูลนักศึกษาแบบ Inline Edit และบันทึกประวัติเวอร์ชันลง audit_logs
     *
     * @param  array<string, mixed>  $data
     * @return array{changed: bool, student: array<string, mixed>, revision_count: int}
     */
    public function updateStudent(User $studentUser, array $data, User $actor, ?string $ipAddress = null): array
    {
        return DB::transaction(function () use ($studentUser, $data, $actor, $ipAddress): array {
            $studentUser->load(['studentProfile.advisor']);
            $profile = $studentUser->studentProfile;

            if (! $profile) {
                $profile = StudentProfile::create([
                    'user_id' => $studentUser->id,
                    'first_name' => $studentUser->name,
                    'last_name' => '',
                    'program_name' => 'เทคโนโลยีสารสนเทศ',
                    'year_level' => 1,
                ]);
                $studentUser->setRelation('studentProfile', $profile);
            }

            $before = $this->buildSnapshot($studentUser);

            $firstName = trim((string) $data['first_name']);
            $lastName = trim((string) $data['last_name']);
            $email = strtolower(trim((string) $data['email']));
            $studentCode = trim((string) $data['student_code']);
            $programName = trim((string) $data['program_name']);
            $yearLevel = (int) $data['year_level'];
            $sectionRaw = trim((string) ($data['section'] ?? ''));
            $section = $sectionRaw !== '' ? $sectionRaw : null;
            $advisorId = isset($data['advisor_id']) && $data['advisor_id'] !== '' && $data['advisor_id'] !== null
                ? (int) $data['advisor_id']
                : null;
            $status = (string) $data['status'];

            $studentUser->update([
                'name' => trim($firstName.' '.$lastName),
                'email' => $email,
                'status' => $status,
            ]);

            $profile->update([
                'student_code' => $studentCode,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'program_name' => $programName,
                'year_level' => $yearLevel,
                'section' => $section,
                'advisor_id' => $advisorId,
            ]);

            $refreshed = $studentUser->fresh(['studentProfile.advisor']);
            $after = $this->buildSnapshot($refreshed);

            $changed = $before !== $after;
            if ($changed) {
                $this->revisionService->recordRevision(
                    self::REVISION_ENTITY_TYPE,
                    $profile->id,
                    self::REVISION_ACTION,
                    'inline_edit',
                    'แก้ไขข้อมูลนักศึกษาแบบ Inline',
                    $before,
                    $after,
                    $actor,
                    $ipAddress
                );
            }

            $revisions = $this->revisionService->getEntityRevisions(
                self::REVISION_ENTITY_TYPE,
                $profile->id,
                self::REVISION_ACTION
            );

            return [
                'changed' => $changed,
                'student' => $this->formatStudentPayload($refreshed),
                'revision_count' => count($revisions),
                'summary' => $this->getSummaryMetrics(),
            ];
        });
    }

    /**
     * กำหนดหรือถอดอาจารย์ที่ปรึกษาแบบกลุ่ม (Bulk Assign) พร้อมบันทึกประวัติลง audit_logs รายบุคคล
     *
     * @param  array<int, int|string>  $studentUserIds
     * @return array{updated_count: int, skipped_count: int, overwritten_count: int, advisor_name: string|null}
     */
    public function bulkAssignAdvisor(array $studentUserIds, ?int $advisorId, User $actor, ?string $ipAddress = null): array
    {
        return DB::transaction(function () use ($studentUserIds, $advisorId, $actor, $ipAddress): array {
            $normalizedIds = array_values(array_unique(array_map('intval', $studentUserIds)));

            $advisorName = null;
            if ($advisorId !== null) {
                $advisorName = User::query()
                    ->where('id', $advisorId)
                    ->whereIn('role', ['faculty', 'dept_head'])
                    ->where('status', 'active')
                    ->value('name');
            }

            $students = User::query()
                ->where('role', 'student')
                ->whereIn('id', $normalizedIds)
                ->with(['studentProfile.advisor'])
                ->get();

            $updatedCount = 0;
            $skippedCount = 0;
            $overwrittenCount = 0;

            foreach ($students as $student) {
                $profile = $student->studentProfile;
                if (! $profile) {
                    $skippedCount++;

                    continue;
                }

                $currentAdvisorId = $profile->advisor_id !== null ? (int) $profile->advisor_id : null;
                if ($currentAdvisorId === $advisorId) {
                    $skippedCount++;

                    continue;
                }

                if ($currentAdvisorId !== null) {
                    $overwrittenCount++;
                }

                $before = $this->buildSnapshot($student);

                $profile->update([
                    'advisor_id' => $advisorId,
                ]);

                $refreshed = $student->fresh(['studentProfile.advisor']);
                $after = $this->buildSnapshot($refreshed);

                $summary = $advisorId !== null
                    ? "กำหนดอาจารย์ที่ปรึกษาแบบกลุ่มเป็น {$advisorName}"
                    : 'ถอดอาจารย์ที่ปรึกษาแบบกลุ่ม';

                $this->revisionService->recordRevision(
                    self::REVISION_ENTITY_TYPE,
                    $profile->id,
                    self::REVISION_ACTION,
                    'bulk_assign_advisor',
                    $summary,
                    $before,
                    $after,
                    $actor,
                    $ipAddress
                );

                $updatedCount++;
            }

            return [
                'updated_count' => $updatedCount,
                'skipped_count' => $skippedCount,
                'overwritten_count' => $overwrittenCount,
                'advisor_name' => $advisorName,
                'summary' => $this->getSummaryMetrics(),
            ];
        });
    }

    /**
     * ดึงรายการเวอร์ชันประวัติการแก้ไขของนักศึกษา 1 คน (สูงสุด 5 เวอร์ชันล่าสุด)
     *
     * @return array<int, array<string, mixed>>
     */
    public function getStudentRevisions(User $studentUser): array
    {
        $profileId = $studentUser->studentProfile?->id;
        if (! $profileId) {
            return [];
        }

        return $this->revisionService->getEntityRevisions(
            self::REVISION_ENTITY_TYPE,
            $profileId,
            self::REVISION_ACTION
        );
    }

    /**
     * ย้อนกลับข้อมูลนักศึกษาไปยังค่าก่อนการแก้ไขของเวอร์ชันที่ระบุ (Rollback)
     *
     * @return array{student: array<string, mixed>, revision_count: int}
     */
    public function rollbackStudentToVersion(User $studentUser, int $version, User $actor, ?string $ipAddress = null): array
    {
        return DB::transaction(function () use ($studentUser, $version, $actor, $ipAddress): array {
            $studentUser->load(['studentProfile.advisor']);
            $profile = $studentUser->studentProfile;

            if (! $profile) {
                throw new DomainException('ไม่พบโปรไฟล์นักศึกษาสำหรับย้อนกลับข้อมูล');
            }

            $revision = $this->revisionService->findRevision(
                self::REVISION_ENTITY_TYPE,
                $profile->id,
                self::REVISION_ACTION,
                $version
            );

            if (! $revision || ! is_array($revision['before'] ?? null)) {
                throw new DomainException("ไม่พบประวัติการแก้ไขเวอร์ชัน #{$version} ของนักศึกษารายนี้");
            }

            $target = $revision['before'];
            $targetEmail = strtolower(trim((string) ($target['email'] ?? '')));
            $targetStudentCode = trim((string) ($target['student_code'] ?? ''));
            $targetAdvisorId = isset($target['advisor_id']) && $target['advisor_id'] !== null
                ? (int) $target['advisor_id']
                : null;

            // ตรวจสอบความซ้ำซ้อนของอีเมลและรหัสนักศึกษาก่อนย้อนกลับ
            if ($targetEmail === '' || User::query()->where('email', $targetEmail)->where('id', '!=', $studentUser->id)->exists()) {
                throw new DomainException("ไม่สามารถย้อนกลับได้ เนื่องจากอีเมล {$targetEmail} ถูกใช้งานโดยบัญชีอื่นแล้ว");
            }

            if ($targetStudentCode === '' || StudentProfile::query()->where('student_code', $targetStudentCode)->where('id', '!=', $profile->id)->exists()) {
                throw new DomainException("ไม่สามารถย้อนกลับได้ เนื่องจากรหัสนักศึกษา {$targetStudentCode} ถูกใช้งานโดยนักศึกษาคนอื่นแล้ว");
            }

            if ($targetAdvisorId !== null) {
                $advisorActive = User::query()
                    ->where('id', $targetAdvisorId)
                    ->whereIn('role', ['faculty', 'dept_head'])
                    ->where('status', 'active')
                    ->exists();

                if (! $advisorActive) {
                    $advisorLabel = (string) ($target['advisor_name'] ?? "ID {$targetAdvisorId}");
                    throw new DomainException("ไม่สามารถย้อนกลับได้ เนื่องจากอาจารย์ที่ปรึกษาในเวอร์ชันเดิม ({$advisorLabel}) ไม่ได้อยู่ในสถานะใช้งานแล้ว");
                }
            }

            $before = $this->buildSnapshot($studentUser);

            $firstName = trim((string) ($target['first_name'] ?? ''));
            $lastName = trim((string) ($target['last_name'] ?? ''));

            $studentUser->update([
                'name' => trim($firstName.' '.$lastName),
                'email' => $targetEmail,
                'status' => (string) ($target['status'] ?? 'active'),
            ]);

            $profile->update([
                'student_code' => $targetStudentCode,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'program_name' => (string) ($target['program_name'] ?? 'เทคโนโลยีสารสนเทศ'),
                'year_level' => (int) ($target['year_level'] ?? 1),
                'section' => isset($target['section']) && trim((string) $target['section']) !== ''
                    ? trim((string) $target['section'])
                    : null,
                'advisor_id' => $targetAdvisorId,
            ]);

            $refreshed = $studentUser->fresh(['studentProfile.advisor']);
            $after = $this->buildSnapshot($refreshed);

            $this->revisionService->recordRevision(
                self::REVISION_ENTITY_TYPE,
                $profile->id,
                self::REVISION_ACTION,
                'rollback',
                "ย้อนกลับข้อมูลก่อนการแก้ไขเวอร์ชัน #{$version}",
                $before,
                $after,
                $actor,
                $ipAddress
            );

            $revisions = $this->revisionService->getEntityRevisions(
                self::REVISION_ENTITY_TYPE,
                $profile->id,
                self::REVISION_ACTION
            );

            return [
                'student' => $this->formatStudentPayload($refreshed),
                'revision_count' => count($revisions),
                'summary' => $this->getSummaryMetrics(),
            ];
        });
    }

    /**
     * ลบข้อมูลนักศึกษาแบบถาวร (Hard Delete) พร้อมบันทึก Snapshot ข้อมูลเดิมลง audit_logs ก่อนลบ
     *
     * @return array{deleted_name: string, student_code: string|null, summary: array{total_students: int, unassigned_section_count: int, unassigned_advisor_count: int}}
     */
    public function deleteStudent(User $studentUser, User $actor, ?string $ipAddress = null): array
    {
        return DB::transaction(function () use ($studentUser, $actor, $ipAddress): array {
            $studentUser->load(['studentProfile.advisor']);
            $profile = $studentUser->studentProfile;
            $snapshot = $this->buildSnapshot($studentUser);
            $deletedName = $studentUser->name;

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'delete_student',
                'entity_type' => self::REVISION_ENTITY_TYPE,
                'entity_id' => $profile?->id ?? $studentUser->id,
                'details' => [
                    'deleted_user_id' => $studentUser->id,
                    'deleted_by' => $actor->id,
                    'deleted_by_name' => $actor->name,
                    'deleted_by_email' => $actor->email,
                    'deleted_at' => now()->toIso8601String(),
                    'snapshot' => $snapshot,
                ],
                'ip_address' => $ipAddress,
            ]);

            $studentUser->delete();

            return [
                'deleted_name' => $deletedName,
                'student_code' => $snapshot['student_code'],
                'summary' => $this->getSummaryMetrics(),
            ];
        });
    }

    /**
     * สร้าง Snapshot ข้อมูลนักศึกษาสำหรับเปรียบเทียบและเก็บประวัติ
     *
     * @return array<string, mixed>
     */
    protected function buildSnapshot(User $studentUser): array
    {
        $profile = $studentUser->studentProfile;

        return [
            'student_code' => $profile?->student_code,
            'first_name' => $profile?->first_name ?? '',
            'last_name' => $profile?->last_name ?? '',
            'email' => $studentUser->email,
            'program_name' => $profile?->program_name ?? 'เทคโนโลยีสารสนเทศ',
            'year_level' => $profile?->year_level !== null ? (int) $profile->year_level : null,
            'section' => $profile?->section,
            'advisor_id' => $profile?->advisor_id !== null ? (int) $profile->advisor_id : null,
            'advisor_name' => $profile?->advisor?->name,
            'status' => $studentUser->status,
        ];
    }

    /**
     * แปลงข้อมูลนักศึกษาสำหรับส่งกลับไปยัง Frontend JSON Response
     *
     * @return array<string, mixed>
     */
    protected function formatStudentPayload(User $studentUser): array
    {
        $snapshot = $this->buildSnapshot($studentUser);

        return array_merge($snapshot, [
            'id' => $studentUser->id,
            'profile_id' => $studentUser->studentProfile?->id,
            'name' => $studentUser->name,
        ]);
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
