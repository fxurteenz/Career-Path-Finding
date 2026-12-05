<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUserCsvImport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudentImportUploadRequest;
use App\Http\Requests\Admin\UserImportConfirmRequest;
use App\Services\StudentDirectoryService;
use App\Services\UserImportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * ควบคุมการแสดงรายชื่อและการนำเข้ารายชื่อนักศึกษาสำหรับ Admin (F01)
 */
class StudentController extends Controller
{
    use HandlesUserCsvImport;

    /**
     * แสดงหน้ารายชื่อนักศึกษาพร้อมตัวกรองตามชั้นปีและหมู่เรียน
     */
    public function index(Request $request, StudentDirectoryService $service): View
    {
        $filters = [
            'search' => (string) $request->query('search', ''),
            'year_level' => (string) $request->query('year_level', ''),
            'section' => (string) $request->query('section', ''),
        ];

        $directory = $service->getStudentsDirectory($filters);

        return view('admin.students.index', [
            'students' => $directory['students'],
            'sections' => $directory['sections'],
            'summary' => $directory['summary'],
            'filters' => $filters,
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
}
