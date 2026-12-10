<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Course;
use App\Models\StudentGradeRecord;
use App\Models\StudentProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;

/**
 * จัดการการสร้างไฟล์ CSV รายชื่อนักศึกษาที่ยังไม่มีเกรด, การอ่านไฟล์ CSV,
 * การตรวจสอบความถูกต้องล่วงหน้า (Pre-validation), การบันทึกเกรดแบบ Batch และส่งออก PDF (F04)
 */
class GradeImportService
{
    /**
     * สร้างไฟล์ CSV รายชื่อนักศึกษาที่ยังไม่มีผลการเรียนในรายวิชาที่ระบุ
     */
    public function generateUngradedStudentsCsv(Course $course, ?int $yearLevel = null, ?string $section = null): string
    {
        $students = StudentProfile::query()
            ->whereHas('user', fn ($q) => $q->where('role', 'student')->where('status', 'active'))
            ->whereNotNull('student_code')
            ->where('student_code', '!=', '')
            ->whereDoesntHave('gradeRecords', fn ($q) => $q->where('course_id', $course->id))
            ->when($yearLevel !== null, fn ($q) => $q->where('year_level', $yearLevel))
            ->when($section !== null && trim($section) !== '', fn ($q) => $q->where('section', trim($section)))
            ->orderBy('student_code')
            ->get(['student_code', 'first_name', 'last_name']);

        $headers = ['student_code', 'first_name', 'last_name', 'grade'];
        $lines = [implode(',', $headers)];

        foreach ($students as $student) {
            $row = [
                (string) $student->student_code,
                (string) $student->first_name,
                (string) $student->last_name,
                '',
            ];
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
     * ตรวจสอบความถูกต้องล่วงหน้า (Pre-validation) ของข้อมูลผลการเรียนแต่ละแถวสำหรับรายวิชาที่ระบุ
     *
     * @param  array<int, array<string, string>>  $rows
     * @return array{
     *     rows: array<int, array<string, mixed>>,
     *     summary: array{total: int, valid_count: int, skipped_count: int}
     * }
     */
    public function validateGradeRows(Course $course, array $rows): array
    {
        // ดึงข้อมูลนักศึกษาทั้งหมดที่มีรหัส 12 หลักและสถานะ active
        $studentsByCode = StudentProfile::query()
            ->whereHas('user', fn ($q) => $q->where('role', 'student')->where('status', 'active'))
            ->whereNotNull('student_code')
            ->get(['id', 'student_code', 'first_name', 'last_name'])
            ->keyBy('student_code');

        // ดึง student_id ที่มีผลการเรียนในวิชานี้แล้ว (1 คนมีเกรดต่อ 1 วิชาได้รายการเดียว)
        $existingStudentIds = StudentGradeRecord::query()
            ->where('course_id', $course->id)
            ->pluck('student_id')
            ->flip()
            ->all();

        $seenCodesInCsv = [];
        $validatedRows = [];
        $validCount = 0;
        $skippedCount = 0;

        foreach ($rows as $index => $raw) {
            $lineNumber = $index + 2;
            $studentCode = trim((string) ($raw['student_code'] ?? ''));
            $firstName = trim((string) ($raw['first_name'] ?? ''));
            $lastName = trim((string) ($raw['last_name'] ?? ''));
            $grade = strtoupper(trim((string) ($raw['grade'] ?? '')));

            $reasons = [];
            $studentId = null;
            $displayName = trim($firstName.' '.$lastName);

            // 1. ตรวจสอบรหัสนักศึกษา (ห้ามว่าง และต้องเป็นตัวเลข 12 หลักเท่านั้น)
            if ($studentCode === '') {
                $reasons[] = 'รหัสนักศึกษาห้ามว่าง';
            } elseif (! preg_match('/^\d{12}$/', $studentCode)) {
                $reasons[] = 'รหัสนักศึกษาต้องเป็นตัวเลข 12 หลักเท่านั้น';
            }

            // 2. ตรวจสอบเกรด (ห้ามว่าง และต้องอยู่ในรายการเกรดที่ระบบรองรับ)
            if ($grade === '') {
                $reasons[] = 'เกรดห้ามว่าง';
            } elseif (! in_array($grade, CourseGradeService::ALLOWED_GRADES, true)) {
                $reasons[] = 'รูปแบบเกรดไม่ถูกต้อง (รองรับ A, B+, B, C+, C, D+, D, F, W)';
            }

            // 3. ตรวจสอบการมีอยู่จริงของนักศึกษาในฐานข้อมูล และความตรงกันของชื่อ-นามสกุล
            if ($studentCode !== '' && preg_match('/^\d{12}$/', $studentCode)) {
                /** @var StudentProfile|null $student */
                $student = $studentsByCode->get($studentCode);
                if (! $student instanceof StudentProfile) {
                    $reasons[] = 'ไม่พบรหัสนักศึกษานี้ในระบบ';
                } else {
                    $studentId = $student->id;
                    $dbFullName = trim($student->first_name.' '.$student->last_name);
                    if ($displayName === '') {
                        $displayName = $dbFullName;
                    } else {
                        $csvNormName = $this->normalizeText($displayName);
                        $dbNormName = $this->normalizeText($dbFullName);
                        if ($csvNormName !== $dbNormName) {
                            $reasons[] = "ชื่อ-นามสกุลไม่ตรงกับรหัสนักศึกษา ({$dbFullName})";
                        }
                    }
                }
            }

            // 4. ตรวจสอบความซ้ำซ้อนภายในไฟล์ CSV เดียวกัน
            if ($studentCode !== '') {
                if (isset($seenCodesInCsv[$studentCode])) {
                    $reasons[] = 'รหัสนักศึกษาซ้ำในไฟล์ CSV';
                }
                $seenCodesInCsv[$studentCode] = true;
            }

            // 5. ตรวจสอบว่านักศึกษามีเกรดในรายวิชานี้อยู่แล้วในฐานข้อมูลหรือไม่
            if ($studentId !== null && isset($existingStudentIds[$studentId])) {
                $reasons[] = 'นักศึกษามีข้อมูลเกรดในวิชานี้แล้ว';
            }

            $isValid = empty($reasons);
            if ($isValid) {
                $validCount++;
            } else {
                $skippedCount++;
            }

            $validatedRows[] = [
                'row_number' => $lineNumber,
                'student_id' => $studentId,
                'student_code' => $studentCode,
                'full_name' => $displayName !== '' ? $displayName : '-',
                'grade' => $grade,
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
     * บันทึกผลการเรียนที่ผ่านการตรวจสอบลงตาราง student_grade_records ด้วยสถานะ pending
     *
     * @param  array<int, array<string, mixed>>  $validRows
     */
    public function importValidGrades(Course $course, array $validRows, int $semester, string $academicYear): int
    {
        $importedCount = 0;

        DB::transaction(function () use ($course, $validRows, $semester, $academicYear, &$importedCount): void {
            foreach ($validRows as $row) {
                if (($row['status'] ?? '') !== 'valid') {
                    continue;
                }

                $studentId = (int) ($row['student_id'] ?? 0);
                if ($studentId <= 0) {
                    continue;
                }

                $exists = StudentGradeRecord::query()
                    ->where('course_id', $course->id)
                    ->where('student_id', $studentId)
                    ->exists();

                if ($exists) {
                    continue;
                }

                StudentGradeRecord::create([
                    'student_id' => $studentId,
                    'course_id' => $course->id,
                    'grade' => (string) $row['grade'],
                    'semester' => $semester,
                    'academic_year' => $academicYear,
                    'status' => 'pending',
                ]);

                $importedCount++;
            }
        });

        return $importedCount;
    }

    /**
     * สร้างไฟล์ PDF สำหรับรายการผลการเรียนที่ถูกข้ามในหน้า Preview
     *
     * @param  array<int, array<string, mixed>>  $skippedRows
     */
    public function generateSkippedPdf(Course $course, array $skippedRows, int $semester, string $academicYear, string $fileName): string
    {
        $tempDir = storage_path('app/mpdf');
        File::ensureDirectoryExists($tempDir);

        $html = view('admin.courses.grades-skipped-pdf', [
            'course' => $course,
            'skippedRows' => $skippedRows,
            'semester' => $semester,
            'academicYear' => $academicYear,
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

        $mpdf->SetTitle("รายงานผลการเรียนที่ถูกข้าม - {$course->course_code}");
        $mpdf->WriteHTML($html);

        return $mpdf->Output('', 'S');
    }

    /**
     * แปลงข้อความให้เป็นมาตรฐานเดียวกันสำหรับเปรียบเทียบชื่อ-นามสกุล
     */
    private function normalizeText(string $value): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($value));

        return mb_strtolower(trim((string) $collapsed), 'UTF-8');
    }
}
