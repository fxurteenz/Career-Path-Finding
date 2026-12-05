<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Concerns;

use App\Http\Requests\Admin\UserImportConfirmRequest;
use App\Services\UserImportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;

/**
 * รวมตรรกะกลางสำหรับการดาวน์โหลด Template, Preview และยืนยันนำเข้า CSV แยกตามบทบาท (F01)
 */
trait HandlesUserCsvImport
{
    /**
     * ส่งออกไฟล์ตัวอย่าง CSV พร้อม Header มาตรฐาน
     */
    protected function csvDownloadResponse(string $content, string $filename): Response
    {
        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * ประมวลผลและแสดงหน้า Preview ของการนำเข้าบัญชีแยกประเภท
     */
    protected function renderCsvPreview(
        UploadedFile $file,
        string $type,
        string $viewName,
        string $importRoute,
        UserImportService $service,
    ): View|RedirectResponse {
        $rows = $service->parseCsv($file);

        if (empty($rows)) {
            return redirect()
                ->route($importRoute)
                ->with('error', 'ไม่พบข้อมูลในไฟล์ CSV หรือไฟล์ว่างเปล่า กรุณาตรวจสอบไฟล์');
        }

        $previewData = $type === 'student'
            ? $service->validateStudentRows($rows)
            : $service->validateFacultyRows($rows);

        return view($viewName, [
            'previewData' => $previewData,
            'type' => $type,
            'fileName' => $file->getClientOriginalName(),
        ]);
    }

    /**
     * ยืนยันการนำเข้าเฉพาะแถวที่ผ่านเกณฑ์และ Redirect กลับหน้ารายชื่อที่กำหนด
     */
    protected function processCsvConfirm(
        UserImportConfirmRequest $request,
        string $expectedType,
        string $roleLabel,
        string $importRoute,
        string $redirectRoute,
        UserImportService $service,
    ): RedirectResponse {
        $validRows = $request->validatedRows();

        if (empty($validRows)) {
            return redirect()
                ->route($importRoute)
                ->with('error', 'ไม่มีข้อมูลแถวที่ผ่านเกณฑ์สำหรับการบันทึกเข้าสู่ระบบ');
        }

        $summary = $expectedType === 'student'
            ? $service->importStudents($validRows)
            : $service->importFaculty($validRows);

        $successMessage = "นำเข้าบัญชี{$roleLabel}สำเร็จ {$summary['imported_count']} บัญชี (ข้ามข้อมูลที่ซ้ำในระบบ {$summary['skipped_count']} บัญชี)";

        return redirect()
            ->route($redirectRoute)
            ->with('success', $successMessage);
    }
}
