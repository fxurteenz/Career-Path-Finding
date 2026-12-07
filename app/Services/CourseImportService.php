<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Course;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;

/**
 * จัดการการอ่านไฟล์ CSV รายวิชา, การตรวจสอบความถูกต้องล่วงหน้า (Pre-validation),
 * การบันทึกรายวิชาแบบ Batch และการส่งออกรายการที่ถูกข้ามเป็น PDF (F04)
 */
class CourseImportService
{
    public function __construct(
        private readonly CourseService $courseService,
    ) {}
    /**
     * สร้างไฟล์ตัวอย่าง CSV สำหรับการนำเข้ารายวิชา (พร้อม UTF-8 BOM สำหรับ Excel ภาษาไทย)
     */
    public function generateTemplateCsv(): string
    {
        $headers = ['course_code', 'name_th', 'name_en', 'credit', 'prerequisites', 'curriculum_year'];
        $sampleRows = [
            ['IT301', 'วิศวกรรมซอฟต์แวร์เบื้องต้น', 'Introduction to Software Engineering', '3', '', '2565'],
            ['IT302', 'การออกแบบสถาปัตยกรรมซอฟต์แวร์', 'Software Architecture Design', '3', 'IT301', '2565'],
        ];

        $lines = [implode(',', $headers)];
        foreach ($sampleRows as $row) {
            $escaped = array_map(
                fn (string $value): string => '"'.str_replace('"', '""', $value).'"',
                $row
            );
            $lines[] = implode(',', $escaped);
        }

        return "\xEF\xBB\xBF".implode("\r\n", $lines)."\r\n";
    }

    /**
     * แปลงไฟล์ CSV เป็น Array ของข้อมูลแต่ละแถว
     *
     * @return array<int, array<string, string>>
     */
    public function parseCsv(UploadedFile $file): array
    {
        $path = $file->getRealPath();
        if ($path === false) {
            return [];
        }

        $content = file_get_contents($path);
        if ($content === false) {
            return [];
        }

        // ลบ UTF-8 BOM ถ้ามี เพื่อป้องกันปัญหา Header ตัวแรกเพี้ยน
        if (str_starts_with($content, "\xEF\xBB\xBF")) {
            $content = substr($content, 3);
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($content));
        if (empty($lines)) {
            return [];
        }

        $headerLine = array_shift($lines);
        $headers = str_getcsv($headerLine);
        $cleanHeaders = array_map(
            fn (?string $h): string => trim(str_replace(["\xEF\xBB\xBF", '"', "'"], '', (string) $h)),
            $headers
        );

        $rows = [];
        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }

            $values = str_getcsv($line);
            if (count($values) !== count($cleanHeaders)) {
                $values = array_pad(array_slice($values, 0, count($cleanHeaders)), count($cleanHeaders), '');
            }

            $row = [];
            foreach ($cleanHeaders as $index => $key) {
                $row[$key] = trim((string) ($values[$index] ?? ''));
            }

            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * ตรวจสอบความถูกต้องล่วงหน้า (Pre-validation) ของข้อมูลรายวิชาแต่ละแถว
     *
     * @param  array<int, array<string, string>>  $rows
     * @return array{
     *     rows: array<int, array<string, mixed>>,
     *     summary: array{total: int, valid_count: int, skipped_count: int}
     * }
     */
    public function validateCourseRows(array $rows): array
    {
        // ดึงข้อมูลที่มีอยู่แล้วในฐานข้อมูลเพื่อตรวจสอบความซ้ำซ้อนและ Prerequisites
        $existingCourses = Course::query()
            ->select(['course_code', 'name_th', 'name_en'])
            ->get();

        $existingCodes = [];
        $existingNamesTh = [];
        $existingNamesEn = [];

        foreach ($existingCourses as $course) {
            $existingCodes[$this->normalizeText($course->course_code)] = true;
            $existingNamesTh[$this->normalizeText($course->name_th)] = true;
            $existingNamesEn[$this->normalizeText($course->name_en)] = true;
        }

        // รวบรวมรหัสวิชาทั้งหมดที่มีในไฟล์ CSV เพื่ออนุญาตให้อ้างอิง Prerequisite ภายในไฟล์เดียวกันได้
        $csvCodesPool = [];
        foreach ($rows as $row) {
            $code = $this->normalizeText($row['course_code'] ?? '');
            if ($code !== '') {
                $csvCodesPool[$code] = true;
            }
        }

        $seenCodesInCsv = [];
        $seenNamesThInCsv = [];
        $seenNamesEnInCsv = [];

        $validatedRows = [];
        $validCount = 0;
        $skippedCount = 0;

        foreach ($rows as $index => $raw) {
            $lineNumber = $index + 2; // แถวที่ 1 คือ Header
            $courseCode = trim((string) ($raw['course_code'] ?? ''));
            $nameTh = trim((string) ($raw['name_th'] ?? ''));
            $nameEn = trim((string) ($raw['name_en'] ?? ''));
            $creditRaw = trim((string) ($raw['credit'] ?? ''));
            $prerequisitesRaw = trim((string) ($raw['prerequisites'] ?? ''));
            $curriculumYear = trim((string) ($raw['curriculum_year'] ?? ''));

            $reasons = [];

            // 1. ตรวจสอบฟิลด์บังคับไม่ให้เป็นค่าว่าง
            if ($courseCode === '') {
                $reasons[] = 'รหัสวิชาห้ามว่าง';
            }
            if ($nameTh === '') {
                $reasons[] = 'ชื่อวิชา (ไทย) ห้ามว่าง';
            }
            if ($nameEn === '') {
                $reasons[] = 'ชื่อวิชา (อังกฤษ) ห้ามว่าง';
            }
            if ($creditRaw === '') {
                $reasons[] = 'หน่วยกิตห้ามว่าง';
            }
            if ($curriculumYear === '') {
                $reasons[] = 'ปีหลักสูตรห้ามว่าง';
            }

            // 2. ตรวจสอบขนาดความยาวและรูปแบบข้อมูล
            if ($courseCode !== '' && mb_strlen($courseCode, 'UTF-8') > 20) {
                $reasons[] = 'รหัสวิชาต้องไม่เกิน 20 ตัวอักษร';
            }
            if ($nameTh !== '' && mb_strlen($nameTh, 'UTF-8') > 150) {
                $reasons[] = 'ชื่อวิชา (ไทย) ต้องไม่เกิน 150 ตัวอักษร';
            }
            if ($nameEn !== '' && mb_strlen($nameEn, 'UTF-8') > 150) {
                $reasons[] = 'ชื่อวิชา (อังกฤษ) ต้องไม่เกิน 150 ตัวอักษร';
            }
            if ($curriculumYear !== '' && mb_strlen($curriculumYear, 'UTF-8') > 10) {
                $reasons[] = 'ปีหลักสูตรต้องไม่เกิน 10 ตัวอักษร';
            }

            $credit = null;
            if ($creditRaw !== '') {
                if (! ctype_digit($creditRaw) || (int) $creditRaw < 1 || (int) $creditRaw > 12) {
                    $reasons[] = 'หน่วยกิตต้องเป็นตัวเลข 1–12';
                } else {
                    $credit = (int) $creditRaw;
                }
            }

            // 3. ตรวจสอบความซ้ำซ้อนในฐานข้อมูลและภายในไฟล์ CSV
            $normCode = $this->normalizeText($courseCode);
            $normNameTh = $this->normalizeText($nameTh);
            $normNameEn = $this->normalizeText($nameEn);

            if ($normCode !== '') {
                if (isset($existingCodes[$normCode])) {
                    $reasons[] = 'รหัสวิชาซ้ำในระบบ';
                } elseif (isset($seenCodesInCsv[$normCode])) {
                    $reasons[] = 'รหัสวิชาซ้ำในไฟล์ CSV';
                }
                $seenCodesInCsv[$normCode] = true;
            }

            if ($normNameTh !== '') {
                if (isset($existingNamesTh[$normNameTh])) {
                    $reasons[] = 'ชื่อวิชา (ไทย) ซ้ำในระบบ';
                } elseif (isset($seenNamesThInCsv[$normNameTh])) {
                    $reasons[] = 'ชื่อวิชา (ไทย) ซ้ำในไฟล์ CSV';
                }
                $seenNamesThInCsv[$normNameTh] = true;
            }

            if ($normNameEn !== '') {
                if (isset($existingNamesEn[$normNameEn])) {
                    $reasons[] = 'ชื่อวิชา (อังกฤษ) ซ้ำในระบบ';
                } elseif (isset($seenNamesEnInCsv[$normNameEn])) {
                    $reasons[] = 'ชื่อวิชา (อังกฤษ) ซ้ำในไฟล์ CSV';
                }
                $seenNamesEnInCsv[$normNameEn] = true;
            }

            // 4. ตรวจสอบวิชาบังคับก่อน (Prerequisites)
            $prerequisites = $this->courseService->parsePrerequisites($prerequisitesRaw);
            $missingPrereqs = [];
            foreach ($prerequisites as $prereqCode) {
                $normPrereq = $this->normalizeText($prereqCode);
                if ($normCode !== '' && $normPrereq === $normCode) {
                    $reasons[] = 'ห้ามระบุรหัสวิชาตัวเองเป็น Prerequisite';
                    continue;
                }
                if (! isset($existingCodes[$normPrereq]) && ! isset($csvCodesPool[$normPrereq])) {
                    $missingPrereqs[] = $prereqCode;
                }
            }

            if (! empty($missingPrereqs)) {
                $reasons[] = 'ไม่พบวิชาบังคับก่อน: '.implode(', ', $missingPrereqs);
            }

            $isValid = empty($reasons);
            if ($isValid) {
                $validCount++;
            } else {
                $skippedCount++;
            }

            $validatedRows[] = [
                'row_number' => $lineNumber,
                'course_code' => $courseCode,
                'name_th' => $nameTh,
                'name_en' => $nameEn,
                'credit' => $credit ?? $creditRaw,
                'prerequisites' => $prerequisites,
                'prerequisites_display' => implode(', ', $prerequisites),
                'curriculum_year' => $curriculumYear,
                'status' => $isValid ? 'valid' : 'skipped',
                'reasons' => $reasons,
                'note' => $isValid ? 'พร้อมนำเข้า' : implode(' / ', $reasons),
            ];
        }

        return [
            'rows' => $validatedRows,
            'summary' => [
                'total' => count($validatedRows),
                'valid_count' => $validCount,
                'skipped_count' => $skippedCount,
            ],
        ];
    }

    /**
     * บันทึกรายวิชาที่ผ่านการตรวจสอบลงฐานข้อมูลแบบ Batch
     *
     * @param  array<int, array<string, mixed>>  $validRows
     */
    public function importValidCourses(array $validRows): int
    {
        $importedCount = 0;

        DB::transaction(function () use ($validRows, &$importedCount): void {
            foreach ($validRows as $row) {
                if (($row['status'] ?? '') !== 'valid') {
                    continue;
                }

                $exists = Course::query()
                    ->where('course_code', $row['course_code'])
                    ->exists();

                if ($exists) {
                    continue;
                }

                Course::create([
                    'course_code' => $row['course_code'],
                    'name_th' => $row['name_th'],
                    'name_en' => $row['name_en'],
                    'credit' => (int) $row['credit'],
                    'prerequisites' => $row['prerequisites'] ?? [],
                    'curriculum_year' => $row['curriculum_year'],
                ]);

                $importedCount++;
            }
        });

        return $importedCount;
    }

    /**
     * สร้างไฟล์ PDF สำหรับรายการรายวิชาที่ถูกข้ามในหน้า Preview
     *
     * @param  array<int, array<string, mixed>>  $skippedRows
     */
    public function generateSkippedPdf(array $skippedRows, string $fileName): string
    {
        $tempDir = storage_path('app/mpdf');
        File::ensureDirectoryExists($tempDir);

        $html = view('admin.courses.skipped-pdf', [
            'skippedRows' => $skippedRows,
            'fileName' => $fileName,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'default_font' => 'garuda',
            'tempDir' => $tempDir,
            'margin_left' => 12,
            'margin_right' => 12,
            'margin_top' => 12,
            'margin_bottom' => 12,
        ]);

        $mpdf->SetTitle('รายงานรายวิชาที่ถูกข้ามจากการนำเข้า CSV');
        $mpdf->WriteHTML($html);

        return $mpdf->Output('', 'S');
    }

    /**
     * แปลงข้อความให้เป็นมาตรฐานเดียวกันสำหรับการเปรียบเทียบความซ้ำซ้อน
     */
    private function normalizeText(string $value): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($value));

        return mb_strtolower(trim((string) $collapsed), 'UTF-8');
    }
}
