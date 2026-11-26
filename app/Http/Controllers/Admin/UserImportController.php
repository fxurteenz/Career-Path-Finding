<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserImportConfirmRequest;
use App\Http\Requests\Admin\UserImportUploadRequest;
use App\Services\UserImportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

/**
 * ควบคุมขั้นตอนการนำเข้าบัญชีผู้ใช้งานผ่านไฟล์ CSV (F01: User Provisioning)
 */
class UserImportController extends Controller
{
    /**
     * แสดงหน้าจอหลักสำหรับนำเข้าบัญชีผู้ใช้ (มีแท็บนักศึกษาและอาจารย์)
     */
    public function index(): View
    {
        return view('admin.users.import');
    }

    /**
     * ดาวน์โหลดไฟล์ตัวอย่าง CSV (Template)
     */
    public function downloadTemplate(string $type, UserImportService $service): Response
    {
        if ($type === 'student') {
            $content = $service->generateStudentTemplateCsv();
            $filename = 'student_import_template.csv';
        } elseif ($type === 'faculty') {
            $content = $service->generateFacultyTemplateCsv();
            $filename = 'faculty_import_template.csv';
        } else {
            abort(404, 'ไม่พบเทมเพลตที่ระบุ');
        }

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * ประมวลผลและแสดงหน้า Preview ตรวจสอบข้อมูลก่อนนำเข้าจริง
     */
    public function preview(UserImportUploadRequest $request, UserImportService $service): View|RedirectResponse
    {
        $type = $request->input('type');
        $file = $request->file('file');

        $rows = $service->parseCsv($file);

        if (empty($rows)) {
            return redirect()
                ->route('admin.users.import')
                ->with('error', 'ไม่พบข้อมูลในไฟล์ CSV หรือไฟล์ว่างเปล่า กรุณาตรวจสอบไฟล์');
        }

        $previewData = match ($type) {
            'student' => $service->validateStudentRows($rows),
            'faculty' => $service->validateFacultyRows($rows),
            default => abort(400, 'ประเภทบทบาทไม่ถูกต้อง'),
        };

        return view('admin.users.preview', [
            'previewData' => $previewData,
            'type' => $type,
            'fileName' => $file->getClientOriginalName(),
        ]);
    }

    /**
     * ยืนยันการนำเข้าเฉพาะแถวที่ผ่านเกณฑ์ (Batch Insert)
     */
    public function confirm(UserImportConfirmRequest $request, UserImportService $service): RedirectResponse
    {
        $type = $request->input('type');
        $validRows = $request->validatedRows();

        if (empty($validRows)) {
            return redirect()
                ->route('admin.users.import')
                ->with('error', 'ไม่มีข้อมูลแถวที่ผ่านเกณฑ์สำหรับการบันทึกเข้าสู่ระบบ');
        }

        if ($type === 'student') {
            $summary = $service->importStudents($validRows);
            $roleLabel = 'นักศึกษา';
        } else {
            $summary = $service->importFaculty($validRows);
            $roleLabel = 'อาจารย์/หัวหน้าสาขา';
        }

        $successMessage = "นำเข้าบัญชี{$roleLabel}สำเร็จ {$summary['imported_count']} บัญชี (ข้ามข้อมูลที่ซ้ำในระบบ {$summary['skipped_count']} บัญชี)";

        return redirect()
            ->route('admin.dashboard')
            ->with('success', $successMessage);
    }
}
