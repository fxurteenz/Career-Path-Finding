<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUserCsvImport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacultyImportUploadRequest;
use App\Http\Requests\Admin\UserImportConfirmRequest;
use App\Services\FacultyDirectoryService;
use App\Services\UserImportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * ควบคุมการแสดงรายชื่อและการนำเข้ารายชื่ออาจารย์และหัวหน้าสาขาสำหรับ Admin (F01)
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
            'summary' => $directory['summary'],
            'filters' => $filters,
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
}
