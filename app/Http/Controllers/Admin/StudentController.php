<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUserCsvImport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BulkAssignAdvisorRequest;
use App\Http\Requests\Admin\RollbackStudentRequest;
use App\Http\Requests\Admin\StudentImportUploadRequest;
use App\Http\Requests\Admin\UpdateStudentInlineRequest;
use App\Http\Requests\Admin\UserImportConfirmRequest;
use App\Models\User;
use App\Services\StudentDirectoryService;
use App\Services\UserImportService;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * ควบคุมการแสดงรายชื่อ การแก้ไขแบบ Inline การกำหนดอาจารย์ที่ปรึกษา และการนำเข้ารายชื่อนักศึกษา (F01)
 */
class StudentController extends Controller
{
    use HandlesUserCsvImport;

    /**
     * แสดงหน้ารายชื่อนักศึกษาพร้อมตัวกรองตามชั้นปี หมู่เรียน และอาจารย์ที่ปรึกษา
     */
    public function index(Request $request, StudentDirectoryService $service): View
    {
        $filters = [
            'search' => (string) $request->query('search', ''),
            'year_level' => (string) $request->query('year_level', ''),
            'section' => (string) $request->query('section', ''),
            'advisor' => (string) $request->query('advisor', ''),
        ];

        $directory = $service->getStudentsDirectory($filters);

        return view('admin.students.index', [
            'students' => $directory['students'],
            'sections' => $directory['sections'],
            'advisors' => $directory['advisors'],
            'revisionsCountMap' => $directory['revisionsCountMap'],
            'summary' => $directory['summary'],
            'filters' => $filters,
        ]);
    }

    /**
     * แก้ไขข้อมูลนักศึกษาแบบ Inline Edit พร้อมบันทึกประวัติเวอร์ชัน
     */
    public function update(
        UpdateStudentInlineRequest $request,
        User $student,
        StudentDirectoryService $service
    ): JsonResponse {
        $this->ensureStudentUser($student);

        $result = $service->updateStudent(
            $student,
            $request->validated(),
            $request->user(),
            $request->ip()
        );

        $message = $result['changed']
            ? "บันทึกข้อมูลของ {$result['student']['name']} เรียบร้อยแล้ว"
            : "ข้อมูลของ {$result['student']['name']} ไม่มีการเปลี่ยนแปลง";

        return response()->json([
            'message' => $message,
            'changed' => $result['changed'],
            'student' => $result['student'],
            'revision_count' => $result['revision_count'],
            'summary' => $result['summary'],
        ]);
    }

    /**
     * กำหนดหรือถอดอาจารย์ที่ปรึกษาแบบกลุ่ม (Bulk Assign)
     */
    public function bulkAssignAdvisor(
        BulkAssignAdvisorRequest $request,
        StudentDirectoryService $service
    ): JsonResponse {
        $validated = $request->validated();
        $advisorId = $validated['advisor_id'] !== null ? (int) $validated['advisor_id'] : null;

        $summary = $service->bulkAssignAdvisor(
            $validated['student_ids'],
            $advisorId,
            $request->user(),
            $request->ip()
        );

        if ($summary['updated_count'] === 0) {
            $message = 'ไม่มีรายการที่ต้องอัปเดต เนื่องจากอาจารย์ที่ปรึกษาตรงกับค่าปัจจุบันอยู่แล้ว';
        } elseif ($advisorId !== null) {
            $message = "กำหนดอาจารย์ที่ปรึกษา \"{$summary['advisor_name']}\" ให้นักศึกษาจำนวน {$summary['updated_count']} คนเรียบร้อยแล้ว";
        } else {
            $message = "ถอดอาจารย์ที่ปรึกษาของนักศึกษาจำนวน {$summary['updated_count']} คนเรียบร้อยแล้ว";
        }

        return response()->json([
            'message' => $message,
            'summary' => $summary,
            'metrics' => $summary['summary'],
        ]);
    }

    /**
     * ดึงประวัติการแก้ไขย้อนหลัง (สูงสุด 5 เวอร์ชันล่าสุด) ของนักศึกษา 1 คน
     */
    public function history(User $student, StudentDirectoryService $service): JsonResponse
    {
        $this->ensureStudentUser($student);

        return response()->json([
            'student_name' => $student->name,
            'student_code' => $student->studentProfile?->student_code,
            'versions' => $service->getStudentRevisions($student),
        ]);
    }

    /**
     * ย้อนกลับข้อมูลนักศึกษาไปยังค่าก่อนการแก้ไขของเวอร์ชันที่ระบุ
     */
    public function rollback(
        RollbackStudentRequest $request,
        User $student,
        StudentDirectoryService $service
    ): JsonResponse {
        $this->ensureStudentUser($student);

        try {
            $version = (int) $request->validated()['version'];
            $result = $service->rollbackStudentToVersion(
                $student,
                $version,
                $request->user(),
                $request->ip()
            );

            return response()->json([
                'message' => "ย้อนกลับข้อมูลของ {$result['student']['name']} ก่อนเวอร์ชัน #{$version} เรียบร้อยแล้ว",
                'student' => $result['student'],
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
     * ลบบัญชีนักศึกษาออกจากระบบถาวรพร้อมบันทึก Snapshot ลง audit_logs
     */
    public function destroy(
        Request $request,
        User $student,
        StudentDirectoryService $service
    ): JsonResponse {
        $this->ensureStudentUser($student);

        $result = $service->deleteStudent(
            $student,
            $request->user(),
            $request->ip()
        );

        return response()->json([
            'message' => "ลบข้อมูลนักศึกษา \"{$result['deleted_name']}\" ออกจากระบบเรียบร้อยแล้ว",
            'summary' => $result['summary'],
        ]);
    }

    /**
     * แสดงหน้าอัปโหลด CSV นำเข้านักศึกษา
     */
    public function import(): View
    {
        return view('admin.students.import');
    }

    /**
     * ดาวน์โหลดไฟล์ตัวอย่าง CSV สำหรับนักศึกษา
     */
    public function downloadTemplate(UserImportService $service): Response
    {
        return $this->csvDownloadResponse(
            $service->generateStudentTemplateCsv(),
            'student_import_template.csv'
        );
    }

    /**
     * ตรวจสอบไฟล์ CSV และแสดงหน้า Preview รายชื่อนักศึกษา
     */
    public function preview(StudentImportUploadRequest $request, UserImportService $service): View|RedirectResponse
    {
        return $this->renderCsvPreview(
            $request->file('file'),
            'student',
            'admin.students.preview',
            'admin.students.import',
            $service
        );
    }

    /**
     * ยืนยันการนำเข้านักศึกษาเฉพาะแถวที่ผ่านเกณฑ์
     */
    public function confirm(UserImportConfirmRequest $request, UserImportService $service): RedirectResponse
    {
        return $this->processCsvConfirm(
            $request,
            'student',
            'นักศึกษา',
            'admin.students.import',
            'admin.students.index',
            $service
        );
    }

    /**
     * ตรวจสอบว่า User ที่ส่งเข้ามาเป็นบัญชีนักศึกษาจริง
     */
    protected function ensureStudentUser(User $student): void
    {
        if (! $student->isStudent()) {
            abort(404, 'ไม่พบข้อมูลนักศึกษาที่ระบุ');
        }
    }
}
