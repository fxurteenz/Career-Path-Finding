<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUserCsvImport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacultyImportUploadRequest;
use App\Http\Requests\Admin\ManageFacultyAdviseesRequest;
use App\Http\Requests\Admin\ManageFacultyCoursesRequest;
use App\Http\Requests\Admin\RollbackFacultyRequest;
use App\Http\Requests\Admin\UpdateFacultyInlineRequest;
use App\Http\Requests\Admin\UserImportConfirmRequest;
use App\Models\User;
use App\Services\FacultyDirectoryService;
use App\Services\UserImportService;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * ควบคุมการแสดงรายชื่อ แก้ไข ลบ ดูประวัติ จัดการรายละเอียด และนำเข้ารายชื่ออาจารย์/หัวหน้าสาขา (F01)
 */
class FacultyController extends Controller
{
    use HandlesUserCsvImport;

    /**
     * แสดงหน้ารายชื่ออาจารย์และหัวหน้าสาขาพร้อมตัวกรองบทบาท
     */
    public function index(Request $request, FacultyDirectoryService $service): View
    {
        $filters = [
            'search' => (string) $request->query('search', ''),
            'role' => (string) $request->query('role', ''),
        ];

        $directory = $service->getFacultyDirectory($filters);

        return view('admin.faculty.index', [
            'facultyList' => $directory['facultyList'],
            'revisionsCountMap' => $directory['revisionsCountMap'],
            'summary' => $directory['summary'],
            'filters' => $filters,
        ]);
    }

    /**
     * แสดงหน้ารายละเอียดอาจารย์ (รายวิชาที่สอน และรายชื่อนักศึกษาในที่ปรึกษา)
     */
    public function show(User $faculty, FacultyDirectoryService $service): View
    {
        $this->ensureFacultyUser($faculty);

        $detail = $service->getFacultyDetail($faculty);

        return view('admin.faculty.show', $detail);
    }

    /**
     * แก้ไขข้อมูลอาจารย์แบบ Inline Edit พร้อมบันทึกประวัติเวอร์ชัน
     */
    public function update(
        UpdateFacultyInlineRequest $request,
        User $faculty,
        FacultyDirectoryService $service
    ): JsonResponse {
        $this->ensureFacultyUser($faculty);

        $result = $service->updateFaculty(
            $faculty,
            $request->validated(),
            $request->user(),
            $request->ip()
        );

        $message = $result['changed']
            ? "บันทึกข้อมูลของ {$result['faculty']['name']} เรียบร้อยแล้ว"
            : "ข้อมูลของ {$result['faculty']['name']} ไม่มีการเปลี่ยนแปลง";

        return response()->json([
            'message' => $message,
            'changed' => $result['changed'],
            'faculty' => $result['faculty'],
            'revision_count' => $result['revision_count'],
            'summary' => $result['summary'],
        ]);
    }

    /**
     * ลบอาจารย์ถาวรพร้อมบันทึก Snapshot ลง audit_logs
     */
    public function destroy(
        Request $request,
        User $faculty,
        FacultyDirectoryService $service
    ): JsonResponse {
        $this->ensureFacultyUser($faculty);

        $result = $service->deleteFaculty(
            $faculty,
            $request->user(),
            $request->ip()
        );

        return response()->json([
            'message' => "ลบข้อมูลอาจารย์ \"{$result['deleted_name']}\" ออกจากระบบเรียบร้อยแล้ว",
            'summary' => $result['summary'],
        ]);
    }

    /**
     * ดึงประวัติการแก้ไขย้อนหลัง (สูงสุด 5 เวอร์ชันล่าสุด) ของอาจารย์ 1 ท่าน
     */
    public function history(User $faculty, FacultyDirectoryService $service): JsonResponse
    {
        $this->ensureFacultyUser($faculty);

        return response()->json([
            'faculty_name' => $faculty->name,
            'faculty_email' => $faculty->email,
            'versions' => $service->getFacultyRevisions($faculty),
        ]);
    }

    /**
     * ย้อนกลับข้อมูลอาจารย์ไปยังค่าก่อนการแก้ไขของเวอร์ชันที่ระบุ
     */
    public function rollback(
        RollbackFacultyRequest $request,
        User $faculty,
        FacultyDirectoryService $service
    ): JsonResponse {
        $this->ensureFacultyUser($faculty);

        try {
            $version = (int) $request->validated()['version'];
            $result = $service->rollbackFacultyToVersion(
                $faculty,
                $version,
                $request->user(),
                $request->ip()
            );

            return response()->json([
                'message' => "ย้อนกลับข้อมูลของ {$result['faculty']['name']} ก่อนเวอร์ชัน #{$version} เรียบร้อยแล้ว",
                'faculty' => $result['faculty'],
                'revision_count' => $result['revision_count'],
                'summary' => $result['summary'],
            ]);
        } catch (DomainException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    /**
     * ดึงรายชื่อนักศึกษาที่ยังไม่ได้อยู่ในที่ปรึกษาของอาจารย์ท่านนี้สำหรับ Modal เพิ่มนักศึกษา
     */
    public function candidateAdvisees(
        Request $request,
        User $faculty,
        FacultyDirectoryService $service
    ): JsonResponse {
        $this->ensureFacultyUser($faculty);

        $candidates = $service->getCandidateAdvisees($faculty, [
            'search' => (string) $request->query('search', ''),
            'year_level' => (string) $request->query('year_level', ''),
            'section' => (string) $request->query('section', ''),
            'only_unassigned' => $request->boolean('only_unassigned', false),
        ]);

        return response()->json([
            'candidates' => $candidates,
        ]);
    }

    /**
     * เพิ่มนักศึกษาเข้าสู่ความดูแลของอาจารย์ท่านนี้
     */
    public function addAdvisees(
        ManageFacultyAdviseesRequest $request,
        User $faculty,
        FacultyDirectoryService $service
    ): JsonResponse {
        $this->ensureFacultyUser($faculty);

        $result = $service->addAdvisees(
            $faculty,
            $request->validated()['student_ids'],
            $request->user(),
            $request->ip()
        );

        $count = $result['summary']['updated_count'];
        $message = $count > 0
            ? "เพิ่มนักศึกษาเข้าในที่ปรึกษาของ {$faculty->name} จำนวน {$count} คนเรียบร้อยแล้ว"
            : 'ไม่มีรายการนักศึกษาที่ต้องเพิ่มใหม่';

        return response()->json([
            'message' => $message,
            'advisees' => $result['advisees'],
        ]);
    }

    /**
     * ถอดหรือโอนย้ายนักศึกษาในที่ปรึกษาของอาจารย์ท่านนี้ไปยังอาจารย์ท่านอื่น
     */
    public function manageAdvisees(
        ManageFacultyAdviseesRequest $request,
        User $faculty,
        FacultyDirectoryService $service
    ): JsonResponse {
        $this->ensureFacultyUser($faculty);

        try {
            $validated = $request->validated();
            $targetAdvisorId = $validated['target_advisor_id'] !== null
                ? (int) $validated['target_advisor_id']
                : null;

            $result = $service->manageAdvisees(
                $faculty,
                $validated['student_ids'],
                $targetAdvisorId,
                $request->user(),
                $request->ip()
            );

            $count = $result['summary']['updated_count'];
            $message = $targetAdvisorId !== null
                ? "โอนย้ายนักศึกษาจำนวน {$count} คน ไปยังอาจารย์ \"{$result['summary']['advisor_name']}\" เรียบร้อยแล้ว"
                : "ถอดนักศึกษาจำนวน {$count} คน ออกจากที่ปรึกษาเรียบร้อยแล้ว";

            return response()->json([
                'message' => $message,
                'advisees' => $result['advisees'],
            ]);
        } catch (DomainException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    /**
     * ดึงรายวิชาที่อาจารย์ท่านนี้ยังไม่ได้สอนสำหรับ Modal เพิ่มรายวิชา
     */
    public function candidateCourses(
        Request $request,
        User $faculty,
        FacultyDirectoryService $service
    ): JsonResponse {
        $this->ensureFacultyUser($faculty);

        $candidates = $service->getCandidateCourses($faculty, [
            'search' => (string) $request->query('search', ''),
        ]);

        return response()->json([
            'candidates' => $candidates,
        ]);
    }

    /**
     * เพิ่มรายวิชาที่สอนให้อาจารย์ท่านนี้
     */
    public function addCourses(
        ManageFacultyCoursesRequest $request,
        User $faculty,
        FacultyDirectoryService $service
    ): JsonResponse {
        $this->ensureFacultyUser($faculty);

        $result = $service->addTaughtCourses(
            $faculty,
            $request->validated()['course_ids'],
            $request->user(),
            $request->ip()
        );

        $count = $result['added_count'];
        $message = $count > 0
            ? "เพิ่มรายวิชาที่สอนให้ {$faculty->name} จำนวน {$count} วิชาเรียบร้อยแล้ว"
            : 'รายวิชาที่เลือกถูกกำหนดให้อาจารย์ท่านนี้สอนอยู่แล้ว';

        return response()->json([
            'message' => $message,
            'courses' => $result['courses'],
        ]);
    }

    /**
     * ถอดรายวิชาที่สอนออกจากอาจารย์ท่านนี้
     */
    public function removeCourses(
        ManageFacultyCoursesRequest $request,
        User $faculty,
        FacultyDirectoryService $service
    ): JsonResponse {
        $this->ensureFacultyUser($faculty);

        $result = $service->removeTaughtCourses(
            $faculty,
            $request->validated()['course_ids'],
            $request->user(),
            $request->ip()
        );

        $count = $result['removed_count'];
        $message = $count > 0
            ? "ถอดรายวิชาที่สอนออกจาก {$faculty->name} จำนวน {$count} วิชาเรียบร้อยแล้ว"
            : 'ไม่พบรายวิชาที่ต้องถอดออก';

        return response()->json([
            'message' => $message,
            'courses' => $result['courses'],
        ]);
    }

    /**
     * แสดงหน้าอัปโหลด CSV นำเข้าอาจารย์
     */
    public function import(): View
    {
        return view('admin.faculty.import');
    }

    /**
     * ดาวน์โหลดไฟล์ตัวอย่าง CSV สำหรับอาจารย์
     */
    public function downloadTemplate(UserImportService $service): Response
    {
        return $this->csvDownloadResponse(
            $service->generateFacultyTemplateCsv(),
            'faculty_import_template.csv'
        );
    }

    /**
     * ตรวจสอบไฟล์ CSV และแสดงหน้า Preview รายชื่ออาจารย์
     */
    public function preview(FacultyImportUploadRequest $request, UserImportService $service): View|RedirectResponse
    {
        return $this->renderCsvPreview(
            $request->file('file'),
            'faculty',
            'admin.faculty.preview',
            'admin.faculty.import',
            $service
        );
    }

    /**
     * ยืนยันการนำเข้าอาจารย์เฉพาะแถวที่ผ่านเกณฑ์
     */
    public function confirm(UserImportConfirmRequest $request, UserImportService $service): RedirectResponse
    {
        return $this->processCsvConfirm(
            $request,
            'faculty',
            'อาจารย์/หัวหน้าสาขา',
            'admin.faculty.import',
            'admin.faculty.index',
            $service
        );
    }

    /**
     * ตรวจสอบว่า User ที่ส่งเข้ามาเป็นบัญชีอาจารย์หรือหัวหน้าสาขาจริง
     */
    protected function ensureFacultyUser(User $faculty): void
    {
        if (! $faculty->isFaculty() && ! $faculty->isDeptHead()) {
            abort(404, 'ไม่พบข้อมูลอาจารย์ที่ระบุ');
        }
    }
}
