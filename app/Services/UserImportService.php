<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * จัดการการอ่านไฟล์ CSV, การตรวจสอบความถูกต้องล่วงหน้า (Pre-validation),
 * และการบันทึกข้อมูลบัญชีผู้ใช้งานแบบ Batch (User Provisioning)
 */
class UserImportService
{
    /**
     * แปลงไฟล์ CSV เป็น Array ของข้อมูลแต่ละแถว
     *
     * @return array<int, array<string, string>>
     */
    public function parseCsv(UploadedFile $file): array
    {
        $path = $file->getRealPath();
        $content = file_get_contents($path);

        if ($content === false) {
            return [];
        }

        // ลบ UTF-8 BOM ถ้ามี เพื่อป้องกันปัญหา Header ตัวแรกเพี้ยน
        if (str_starts_with($content, "\xEF\xBB\xBF")) {
            $content = substr($content, 3);
        }

        // แยกแถวโดยรองรับทั้ง \r\n, \r, และ \n
        $lines = preg_split('/\r\n|\r|\n/', trim($content));
        if (empty($lines)) {
            return [];
        }

        // อ่าน Header
        $headerLine = array_shift($lines);
        $headers = str_getcsv($headerLine);
        $cleanHeaders = array_map(fn ($h) => trim(str_replace(["\xEF\xBB\xBF", '"', "'"], '', $h)), $headers);

        $rows = [];
        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }

            $values = str_getcsv($line);
            if (count($values) !== count($cleanHeaders)) {
                // หากจำนวนคอลัมน์ไม่เท่ากัน พยายามปรับขนาดให้ตรง
                $values = array_pad(array_slice($values, 0, count($cleanHeaders)), count($cleanHeaders), '');
            }

            $row = [];
            foreach ($cleanHeaders as $index => $key) {
                $row[$key] = trim($values[$index] ?? '');
            }

            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * รวมชื่อและนามสกุลให้อยู่ในรูปแบบมาตรฐานสำหรับตรวจสอบความซ้ำซ้อน
     */
    private function normalizeFullName(string $firstName, string $lastName): string
    {
        $fullName = preg_replace('/\s+/u', ' ', trim($firstName).' '.trim($lastName));

        return mb_strtolower(trim((string) $fullName), 'UTF-8');
    }

    /**
     * ดึงรายชื่อ-นามสกุลที่มีอยู่ในระบบแล้ว (normalized) สำหรับตรวจสอบความซ้ำซ้อน
     *
     * @param  array<int, string>  $roles
     * @return array<string, bool>
     */
    private function getExistingNormalizedNames(array $roles, bool $includeStudentProfiles = false): array
    {
        $existingNames = [];

        if ($includeStudentProfiles) {
            foreach (StudentProfile::select('first_name', 'last_name')->get() as $profile) {
                $key = $this->normalizeFullName((string) $profile->first_name, (string) $profile->last_name);
                if ($key !== '') {
                    $existingNames[$key] = true;
                }
            }
        }

        foreach (User::whereIn('role', $roles)->pluck('name') as $name) {
            $key = $this->normalizeFullName((string) $name, '');
            if ($key !== '') {
                $existingNames[$key] = true;
            }
        }

        return $existingNames;
    }

    /**
     * ตรวจสอบข้อมูลแถวนักศึกษาก่อนนำเข้า (Pre-validation)
     *
     * @param  array<int, array<string, string>>  $rows
     * @return array{items: array<int, mixed>, total: int, valid_count: int, invalid_count: int}
     */
    public function validateStudentRows(array $rows): array
    {
        // ดึงอีเมล รหัสนักศึกษา ชื่อ-นามสกุล และรายชื่ออาจารย์ที่ปรึกษาที่มีอยู่แล้วในระบบมาเช็คในหน่วยความจำ
        $existingEmails = User::pluck('email')->map(fn ($e) => strtolower(trim((string) $e)))->flip()->toArray();
        $existingCodes = StudentProfile::whereNotNull('student_code')->pluck('student_code')->flip()->toArray();
        $existingNames = $this->getExistingNormalizedNames(['student'], true);
        $advisorIdsByEmail = User::whereIn('role', ['faculty', 'dept_head'])
            ->pluck('id', 'email')
            ->mapWithKeys(fn ($id, $email) => [strtolower(trim((string) $email)) => $id])
            ->toArray();

        $seenEmailsInFile = [];
        $seenCodesInFile = [];
        $seenNamesInFile = [];

        $items = [];
        $validCount = 0;
        $invalidCount = 0;

        foreach ($rows as $index => $row) {
            $errors = [];
            $studentCode = trim($row['student_code'] ?? '');
            $firstName = trim($row['first_name'] ?? '');
            $lastName = trim($row['last_name'] ?? '');
            $email = strtolower(trim($row['email'] ?? ''));
            $programName = trim($row['program_name'] ?? 'เทคโนโลยีสารสนเทศ');
            $yearLevelRaw = trim((string) ($row['year_level'] ?? ''));
            $section = trim((string) ($row['section'] ?? ''));
            $advisorEmail = strtolower(trim($row['advisor_email'] ?? ''));
            $advisorId = null;
            $fullNameKey = ($firstName !== '' && $lastName !== '') ? $this->normalizeFullName($firstName, $lastName) : '';

            // ตรวจสอบฟิลด์จำเป็น
            if ($studentCode === '') {
                $errors[] = 'กรุณาระบุรหัสนักศึกษา';
            } elseif (! preg_match('/^\d{12}$/', $studentCode)) {
                $errors[] = 'รหัสนักศึกษาต้องเป็นตัวเลข 12 หลักเท่านั้น';
            }
            if ($firstName === '') {
                $errors[] = 'กรุณาระบุชื่อจริง';
            }
            if ($lastName === '') {
                $errors[] = 'กรุณาระบุนามสกุล';
            }
            if ($email === '') {
                $errors[] = 'กรุณาระบุอีเมล';
            } elseif (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'รูปแบบอีเมลไม่ถูกต้อง';
            }

            // ตรวจสอบชั้นปี (1-4)
            $yearLevel = null;
            if ($yearLevelRaw === '' || ! ctype_digit($yearLevelRaw) || (int) $yearLevelRaw < 1 || (int) $yearLevelRaw > 4) {
                $errors[] = 'กรุณาระบุชั้นปีเป็นตัวเลข 1–4';
            } else {
                $yearLevel = (int) $yearLevelRaw;
            }

            // ตรวจสอบหมู่เรียน (ไม่บังคับกรอก แต่หากระบุต้องไม่เกิน 50 ตัวอักษร)
            if ($section !== '' && mb_strlen($section, 'UTF-8') > 50) {
                $errors[] = 'หมู่เรียนต้องมีความยาวไม่เกิน 50 ตัวอักษร';
            }

            // ตรวจสอบอีเมลอาจารย์ที่ปรึกษา (ถ้ามีการระบุ)
            if ($advisorEmail !== '') {
                if (! filter_var($advisorEmail, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'รูปแบบอีเมลอาจารย์ที่ปรึกษาไม่ถูกต้อง';
                } elseif (! isset($advisorIdsByEmail[$advisorEmail])) {
                    $errors[] = 'ไม่พบอาจารย์ที่ปรึกษาจากอีเมลที่ระบุในระบบ';
                } else {
                    $advisorId = $advisorIdsByEmail[$advisorEmail];
                }
            }

            // ตรวจสอบความซ้ำในไฟล์เดียวกัน (อีเมล, รหัสนักศึกษา, ชื่อ+นามสกุล)
            if ($email !== '' && isset($seenEmailsInFile[$email])) {
                $errors[] = 'อีเมลนักศึกษาซ้ำกับแถวอื่นในไฟล์เดียวกัน';
            }
            if ($studentCode !== '' && isset($seenCodesInFile[$studentCode])) {
                $errors[] = 'รหัสนักศึกษาซ้ำกับแถวอื่นในไฟล์เดียวกัน';
            }
            if ($fullNameKey !== '' && isset($seenNamesInFile[$fullNameKey])) {
                $errors[] = 'ชื่อ-นามสกุลซ้ำกับแถวอื่นในไฟล์เดียวกัน';
            }

            // ตรวจสอบความซ้ำกับฐานข้อมูล
            $isDuplicateInDb = false;
            if ($email !== '' && isset($existingEmails[$email])) {
                $errors[] = 'อีเมลนักศึกษานี้มีอยู่ในระบบแล้ว (จะข้ามแถวนี้)';
                $isDuplicateInDb = true;
            }
            if ($studentCode !== '' && isset($existingCodes[$studentCode])) {
                $errors[] = 'รหัสนักศึกษานี้มีอยู่ในระบบแล้ว (จะข้ามแถวนี้)';
                $isDuplicateInDb = true;
            }
            if ($fullNameKey !== '' && isset($existingNames[$fullNameKey])) {
                $errors[] = 'ชื่อ-นามสกุลนี้มีอยู่ในระบบแล้ว (จะข้ามแถวนี้)';
                $isDuplicateInDb = true;
            }

            if ($email !== '') {
                $seenEmailsInFile[$email] = true;
            }
            if ($studentCode !== '') {
                $seenCodesInFile[$studentCode] = true;
            }
            if ($fullNameKey !== '') {
                $seenNamesInFile[$fullNameKey] = true;
            }

            $isValid = empty($errors);
            $status = $isValid ? 'valid' : ($isDuplicateInDb ? 'duplicate' : 'invalid');

            if ($isValid) {
                $validCount++;
            } else {
                $invalidCount++;
            }

            $items[] = [
                'row_number' => $index + 2, // บรรทัดที่ในไฟล์ (นับ Header เป็น 1)
                'student_code' => $studentCode,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'program_name' => $programName !== '' ? $programName : 'เทคโนโลยีสารสนเทศ',
                'year_level' => $yearLevel ?? 1,
                'section' => $section !== '' ? $section : null,
                'advisor_email' => $advisorEmail,
                'advisor_id' => $advisorId,
                'status' => $status,
                'errors' => $errors,
                'is_valid' => $isValid,
            ];
        }

        return [
            'items' => $items,
            'total' => count($rows),
            'valid_count' => $validCount,
            'invalid_count' => $invalidCount,
        ];
    }

    /**
     * ตรวจสอบข้อมูลแถวอาจารย์ก่อนนำเข้า (Pre-validation)
     *
     * @param  array<int, array<string, string>>  $rows
     * @return array{items: array<int, mixed>, total: int, valid_count: int, invalid_count: int}
     */
    public function validateFacultyRows(array $rows): array
    {
        $existingEmails = User::pluck('email')->map(fn ($e) => strtolower(trim((string) $e)))->flip()->toArray();
        $existingNames = $this->getExistingNormalizedNames(['faculty', 'dept_head']);
        $seenEmailsInFile = [];
        $seenNamesInFile = [];

        $items = [];
        $validCount = 0;
        $invalidCount = 0;

        foreach ($rows as $index => $row) {
            $errors = [];
            $firstName = trim($row['first_name'] ?? '');
            $lastName = trim($row['last_name'] ?? '');
            $email = strtolower(trim($row['email'] ?? ''));
            $role = strtolower(trim($row['role'] ?? 'faculty'));
            $fullNameKey = ($firstName !== '' && $lastName !== '') ? $this->normalizeFullName($firstName, $lastName) : '';

            if ($firstName === '') {
                $errors[] = 'กรุณาระบุชื่ออาจารย์';
            }
            if ($lastName === '') {
                $errors[] = 'กรุณาระบุนามสกุล';
            }
            if ($email === '') {
                $errors[] = 'กรุณาระบุอีเมล';
            } elseif (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'รูปแบบอีเมลไม่ถูกต้อง';
            }

            if (! in_array($role, ['faculty', 'dept_head'], true)) {
                $errors[] = "บทบาทไม่ถูกต้อง (ต้องเป็น 'faculty' หรือ 'dept_head')";
            }

            if ($email !== '' && isset($seenEmailsInFile[$email])) {
                $errors[] = 'อีเมลซ้ำกับแถวอื่นในไฟล์เดียวกัน';
            }
            if ($fullNameKey !== '' && isset($seenNamesInFile[$fullNameKey])) {
                $errors[] = 'ชื่อ-นามสกุลซ้ำกับแถวอื่นในไฟล์เดียวกัน';
            }

            $isDuplicateInDb = false;
            if ($email !== '' && isset($existingEmails[$email])) {
                $errors[] = 'อีเมลนี้มีอยู่ในระบบแล้ว (จะข้ามแถวนี้)';
                $isDuplicateInDb = true;
            }
            if ($fullNameKey !== '' && isset($existingNames[$fullNameKey])) {
                $errors[] = 'ชื่อ-นามสกุลนี้มีอยู่ในระบบแล้ว (จะข้ามแถวนี้)';
                $isDuplicateInDb = true;
            }

            if ($email !== '') {
                $seenEmailsInFile[$email] = true;
            }
            if ($fullNameKey !== '') {
                $seenNamesInFile[$fullNameKey] = true;
            }

            $isValid = empty($errors);
            $status = $isValid ? 'valid' : ($isDuplicateInDb ? 'duplicate' : 'invalid');

            if ($isValid) {
                $validCount++;
            } else {
                $invalidCount++;
            }

            $items[] = [
                'row_number' => $index + 2,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'role' => in_array($role, ['faculty', 'dept_head'], true) ? $role : 'faculty',
                'status' => $status,
                'errors' => $errors,
                'is_valid' => $isValid,
            ];
        }

        return [
            'items' => $items,
            'total' => count($rows),
            'valid_count' => $validCount,
            'invalid_count' => $invalidCount,
        ];
    }

    /**
     * ดำเนินการบันทึกบัญชีนักศึกษาเฉพาะแถวที่ผ่านเกณฑ์ (Batch Insert)
     *
     * @param  array<int, array<string, mixed>>  $validRows
     * @return array{imported_count: int, skipped_count: int}
     */
    public function importStudents(array $validRows): array
    {
        return DB::transaction(function () use ($validRows) {
            $importedCount = 0;
            $skippedCount = 0;

            $existingEmails = User::pluck('email')->map(fn ($e) => strtolower(trim((string) $e)))->flip()->toArray();
            $existingCodes = StudentProfile::whereNotNull('student_code')->pluck('student_code')->flip()->toArray();
            $existingNames = $this->getExistingNormalizedNames(['student'], true);

            foreach ($validRows as $row) {
                $email = strtolower(trim((string) ($row['email'] ?? '')));
                $studentCode = trim((string) ($row['student_code'] ?? ''));
                $firstName = trim((string) ($row['first_name'] ?? ''));
                $lastName = trim((string) ($row['last_name'] ?? ''));
                $fullNameKey = $this->normalizeFullName($firstName, $lastName);

                // ตรวจสอบความซ้ำซ้อนอีกครั้งทั้งอีเมล รหัสนักศึกษา และชื่อ-นามสกุล
                if (
                    $email === '' ||
                    $studentCode === '' ||
                    $fullNameKey === '' ||
                    isset($existingEmails[$email]) ||
                    isset($existingCodes[$studentCode]) ||
                    isset($existingNames[$fullNameKey])
                ) {
                    $skippedCount++;

                    continue;
                }

                // สร้าง User โดยรหัสผ่านเริ่มต้นคือรหัสนักศึกษา
                $user = User::create([
                    'name' => trim($firstName.' '.$lastName),
                    'email' => $email,
                    'password' => Hash::make($studentCode), // รหัสผ่านเริ่มต้น = รหัสนักศึกษา
                    'role' => 'student',
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]);

                $advisorId = null;
                if (! empty($row['advisor_id'])) {
                    $advisorId = (int) $row['advisor_id'];
                } elseif (! empty($row['advisor_email'])) {
                    $advisorId = User::where('email', strtolower(trim((string) $row['advisor_email'])))
                        ->whereIn('role', ['faculty', 'dept_head'])
                        ->value('id');
                }

                $section = trim((string) ($row['section'] ?? ''));

                // สร้าง StudentProfile
                StudentProfile::create([
                    'user_id' => $user->id,
                    'advisor_id' => $advisorId,
                    'student_code' => $studentCode,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'program_name' => $row['program_name'] ?? 'เทคโนโลยีสารสนเทศ',
                    'year_level' => in_array((int) ($row['year_level'] ?? 0), [1, 2, 3, 4], true) ? (int) $row['year_level'] : 1,
                    'section' => $section !== '' ? $section : null,
                    'opt_in_employer' => true,
                    'visibility_settings' => [
                        'show_phone' => false,
                        'show_grades' => false,
                        'hidden_projects' => [],
                    ],
                ]);

                $existingEmails[$email] = true;
                $existingCodes[$studentCode] = true;
                $existingNames[$fullNameKey] = true;
                $importedCount++;
            }

            return [
                'imported_count' => $importedCount,
                'skipped_count' => $skippedCount,
            ];
        });
    }

    /**
     * ดำเนินการบันทึกบัญชีอาจารย์เฉพาะแถวที่ผ่านเกณฑ์ (Batch Insert)
     *
     * @param  array<int, array<string, mixed>>  $validRows
     * @return array{imported_count: int, skipped_count: int}
     */
    public function importFaculty(array $validRows): array
    {
        return DB::transaction(function () use ($validRows) {
            $importedCount = 0;
            $skippedCount = 0;
            $defaultPassword = Hash::make('password123');

            $existingEmails = User::pluck('email')->map(fn ($e) => strtolower(trim((string) $e)))->flip()->toArray();
            $existingNames = $this->getExistingNormalizedNames(['faculty', 'dept_head']);

            foreach ($validRows as $row) {
                $email = strtolower(trim((string) ($row['email'] ?? '')));
                $firstName = trim((string) ($row['first_name'] ?? ''));
                $lastName = trim((string) ($row['last_name'] ?? ''));
                $fullNameKey = $this->normalizeFullName($firstName, $lastName);

                if (
                    $email === '' ||
                    $fullNameKey === '' ||
                    isset($existingEmails[$email]) ||
                    isset($existingNames[$fullNameKey])
                ) {
                    $skippedCount++;

                    continue;
                }

                User::create([
                    'name' => trim($firstName.' '.$lastName),
                    'email' => $email,
                    'password' => $defaultPassword,
                    'role' => $row['role'],
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]);

                $existingEmails[$email] = true;
                $existingNames[$fullNameKey] = true;
                $importedCount++;
            }

            return [
                'imported_count' => $importedCount,
                'skipped_count' => $skippedCount,
            ];
        });
    }

    /**
     * สร้างเนื้อหา Template CSV สำหรับนักศึกษา (ใส่ BOM ภาษาไทย)
     */
    public function generateStudentTemplateCsv(): string
    {
        $bom = "\xEF\xBB\xBF";
        $header = "student_code,first_name,last_name,email,program_name,year_level,section\n";
        $sample1 = "660700010002,กิตติศักดิ์,รักการเรียน,kittisak.r@mail.kmutt.ac.th,เทคโนโลยีสารสนเทศ,2,1\n";
        $sample2 = "660700010003,นภัสสร,เจริญสุข,napatsorn.c@mail.kmutt.ac.th,เทคโนโลยีสารสนเทศ,1,2\n";

        return $bom.$header.$sample1.$sample2;
    }

    /**
     * สร้างเนื้อหา Template CSV สำหรับอาจารย์ (ใส่ BOM ภาษาไทย)
     */
    public function generateFacultyTemplateCsv(): string
    {
        $bom = "\xEF\xBB\xBF";
        $header = "first_name,last_name,email,role\n";
        $sample1 = "ปิยะ,ปัญญาเลิศ,piya.p@mail.kmutt.ac.th,faculty\n";
        $sample2 = "วิภาดา,ชาญการสอน,wiphada.c@mail.kmutt.ac.th,dept_head\n";

        return $bom.$header.$sample1.$sample2;
    }
}
