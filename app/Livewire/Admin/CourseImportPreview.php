<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Services\CourseImportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * คอมโพเนนต์ Livewire สำหรับหน้า Preview ตรวจสอบข้อมูลรายวิชาจาก CSV ก่อนยืนยันนำเข้า (F04)
 */
class CourseImportPreview extends Component
{
    public string $fileName = '';

    /** @var array<int, array<string, mixed>> */
    public array $rows = [];

    /** @var array{total: int, valid_count: int, skipped_count: int} */
    public array $summary = [
        'total' => 0,
        'valid_count' => 0,
        'skipped_count' => 0,
    ];

    /** ตัวกรองสถานะ: all (ค่าเริ่มต้น), valid, skipped */
    public string $filter = 'all';

    public function mount(): void
    {
        $previewData = session('course_import_preview');
        if (! is_array($previewData)) {
            return;
        }

        $this->fileName = (string) ($previewData['file_name'] ?? '');
        $this->rows = (array) ($previewData['rows'] ?? []);
        $this->summary = (array) ($previewData['summary'] ?? $this->summary);
    }

    /**
     * เปลี่ยนตัวกรองการแสดงผลรายการในตาราง Preview
     */
    public function setFilter(string $filter): void
    {
        if (in_array($filter, ['all', 'valid', 'skipped'], true)) {
            $this->filter = $filter;
        }
    }

    /**
     * ส่งออกเฉพาะรายการที่ถูกข้ามเป็นไฟล์ PDF
     */
    public function exportSkippedPdf(CourseImportService $service): ?StreamedResponse
    {
        $skippedRows = array_values(array_filter(
            $this->rows,
            fn (array $row): bool => ($row['status'] ?? '') === 'skipped'
        ));

        if (empty($skippedRows)) {
            return null;
        }

        $pdfBytes = $service->generateSkippedPdf($skippedRows, $this->fileName);
        $downloadName = 'skipped_courses_'.now()->format('Ymd_His').'.pdf';

        return response()->streamDownload(function () use ($pdfBytes): void {
            echo $pdfBytes;
        }, $downloadName, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * ยืนยันนำเข้าเฉพาะรายการที่ผ่านการตรวจสอบลงฐานข้อมูล
     */
    public function confirmImport(CourseImportService $service): RedirectResponse
    {
        $validRows = array_values(array_filter(
            $this->rows,
            fn (array $row): bool => ($row['status'] ?? '') === 'valid'
        ));

        if (empty($validRows)) {
            return redirect()
                ->route('admin.courses.index')
                ->with('toast_error', 'ไม่มีรายการที่ผ่านการตรวจสอบสำหรับนำเข้าสู่ระบบ');
        }

        $importedCount = $service->importValidCourses($validRows);
        session()->forget('course_import_preview');

        $skippedCount = (int) ($this->summary['skipped_count'] ?? 0);

        return redirect()
            ->route('admin.courses.index')
            ->with('toast_success', "นำเข้ารายวิชาสำเร็จ {$importedCount} รายวิชา (ข้ามข้อมูลที่ไม่ผ่าน {$skippedCount} รายการ)");
    }

    public function render(): View
    {
        $filteredRows = match ($this->filter) {
            'valid' => array_values(array_filter($this->rows, fn (array $r): bool => ($r['status'] ?? '') === 'valid')),
            'skipped' => array_values(array_filter($this->rows, fn (array $r): bool => ($r['status'] ?? '') === 'skipped')),
            default => $this->rows,
        };

        return view('livewire.admin.course-import-preview', [
            'filteredRows' => $filteredRows,
        ]);
    }
}
