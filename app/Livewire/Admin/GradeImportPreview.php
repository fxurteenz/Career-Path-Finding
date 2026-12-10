<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Services\GradeImportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * คอมโพเนนต์ Livewire สำหรับหน้า Preview ตรวจสอบข้อมูลผลการเรียนจาก CSV ก่อนยืนยันนำเข้า (F04)
 */
class GradeImportPreview extends Component
{
    public Course $course;

    public int $semester = 1;

    public string $academicYear = '';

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

    public function mount(Course $course): void
    {
        $this->course = $course;

        $previewData = session('grade_import_preview');
        if (! is_array($previewData) || (int) ($previewData['course_id'] ?? 0) !== $course->id) {
            return;
        }

        $this->semester = (int) ($previewData['semester'] ?? 1);
        $this->academicYear = (string) ($previewData['academic_year'] ?? '');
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
    public function exportSkippedPdf(GradeImportService $service): ?StreamedResponse
    {
        $skippedRows = array_values(array_filter(
            $this->rows,
            fn (array $row): bool => ($row['status'] ?? '') === 'skipped'
        ));

        if (empty($skippedRows)) {
            return null;
        }

        $pdfBytes = $service->generateSkippedPdf(
            $this->course,
            $skippedRows,
            $this->semester,
            $this->academicYear,
            $this->fileName
        );

        $downloadName = "skipped_grades_{$this->course->course_code}_".now()->format('Ymd_His').'.pdf';

        return response()->streamDownload(function () use ($pdfBytes): void {
            echo $pdfBytes;
        }, $downloadName, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * ยืนยันนำเข้าเฉพาะรายการที่ผ่านการตรวจสอบลงฐานข้อมูล (สถานะเริ่มต้น pending)
     */
    public function confirmImport(GradeImportService $service): RedirectResponse
    {
        $validRows = array_values(array_filter(
            $this->rows,
            fn (array $row): bool => ($row['status'] ?? '') === 'valid'
        ));

        if (empty($validRows)) {
            return redirect()
                ->route('admin.courses.show', $this->course)
                ->with('toast_error', 'ไม่มีรายการผลการเรียนที่ผ่านการตรวจสอบสำหรับนำเข้าสู่ระบบ');
        }

        $importedCount = $service->importValidGrades(
            $this->course,
            $validRows,
            $this->semester,
            $this->academicYear
        );

        session()->forget('grade_import_preview');

        $skippedCount = (int) ($this->summary['skipped_count'] ?? 0);

        return redirect()
            ->route('admin.courses.show', $this->course)
            ->with('toast_success', "นำเข้าผลการเรียนวิชา {$this->course->course_code} สำเร็จ {$importedCount} รายการ (สถานะ: รอยืนยัน, ข้าม {$skippedCount} รายการ)");
    }

    public function render(): View
    {
        $filteredRows = match ($this->filter) {
            'valid' => array_values(array_filter($this->rows, fn (array $r): bool => ($r['status'] ?? '') === 'valid')),
            'skipped' => array_values(array_filter($this->rows, fn (array $r): bool => ($r['status'] ?? '') === 'skipped')),
            default => $this->rows,
        };

        return view('livewire.admin.grade-import-preview', [
            'filteredRows' => $filteredRows,
        ]);
    }
}
