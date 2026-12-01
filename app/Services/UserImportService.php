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
     * ตรวจสอบข้อมูลแถวนักศึกษาก่อนนำเข้า (Pre-validation)
     *
     * @param  array<int, array<string, string>>  $rows
     * @return array{items: array<int, mixed>, total: int, valid_count: int, invalid_count: int}
     */
    public function validateStudentRows(array $rows): array
    {
        // ดึงอีเมล รหัสนักศึกษา และรายชื่ออาจารย์ที่ปรึกษาที่มีอยู่แล้วในระบบมาเช็คในหน่วยความจำ
        $existingEmails = User::pluck('email')->map(fn ($e) => strtolower($e))->flip()->toArray();
        $existingCodes = StudentProfile::whereNotNull('student_code')->pluck('student_code')->flip()->toArray();
        $advisorIdsByEmail = User::whereIn('role', ['faculty', 'dept_head'])
            ->pluck('id', 'email')
            ->mapWithKeys(fn ($id, $email) => [strtolower($email) => $id])
            ->toArray();

        $seenEmailsInFile = [];
        $seenCodesInFile = [];

        $items = [];
        $validCount = 0;
        $invalidCount = 0;

        foreach ($rows as $index => $row) {
            $errors = [];
            $studentCode = $row['student_code'] ?? '';
            $firstName = $row['first_name'] ?? '';
            $lastName = $row['last_name'] ?? '';
            $email = strtolower($row['email'] ?? '');
            $programName = $row['program_name'] ?? 'เทคโนโลยีสารสนเทศ';
            $yearLevel = (int) ($row['year_level'] ?? 1);
            $advisorEmail = strtolower(trim($row['advisor_email'] ?? ''));
            $advisorId = null;

            // ตรวจสอบฟิลด์จำเป็น
            if ($studentCode === '') {
                $errors[] = 'กรุณาระบุรหัสนักศึกษา';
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

            // ตรวจสอบความซ้ำในไฟล์เดียวกัน
            if ($email !== '' && isset($seenEmailsInFile[$email])) {
                $errors[] = 'อีเมลซ้ำกับแถวอื่นในไฟล์เดียวกัน';
            }
            if ($studentCode !== '' && isset($seenCodesInFile[$studentCode])) {
                $errors[] = 'รหัสนักศึกษาซ้ำกับแถวอื่นในไฟล์เดียวกัน';
            }

            // ตรวจสอบความซ้ำกับฐานข้อมูล
            $isDuplicateInDb = false;
            if ($email !== '' && isset($existingEmails[$email])) {
                $errors[] = 'อีเมลนี้มีอยู่ในระบบแล้ว (จะข้ามแถวนี้)';
                $isDuplicateInDb = true;
            }
            if ($studentCode !== '' && isset($existingCodes[$studentCode])) {
                $errors[] = 'รหัสนักศึกษานี้มีอยู่ในระบบแล้ว (จะข้ามแถวนี้)';
                $isDuplicateInDb = true;
            }

            if ($email !== '') {
                $seenEmailsInFile[$email] = true;
            }
            if ($studentCode !== '') {
                $seenCodesInFile[$studentCode] = true;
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
                'year_level' => $yearLevel > 0 && $yearLevel <= 4 ? $yearLevel : 1,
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
        $existingEmails = User::pluck('email')->map(fn ($e) => strtolower($e))->flip()->toArray();
        $seenEmailsInFile = [];

        $items = [];
        $validCount = 0;
        $invalidCount = 0;

        foreach ($rows as $index => $row) {
            $errors = [];
            $firstName = $row['first_name'] ?? '';
            $lastName = $row['last_name'] ?? '';
            $email = strtolower($row['email'] ?? '');
            $role = strtolower(trim($row['role'] ?? 'faculty'));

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

            $isDuplicateInDb = false;
            if ($email !== '' && isset($existingEmails[$email])) {
                $errors[] = 'อีเมลนี้มีอยู่ในระบบแล้ว (จะข้ามแถวนี้)';
                $isDuplicateInDb = true;
            }

            if ($email !== '') {
                $seenEmailsInFile[$email] = true;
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

            foreach ($validRows as $row) {
                $email = strtolower($row['email']);
                $studentCode = $row['student_code'];

                // Double check duplicate in DB
                if (User::where('email', $email)->exists() || StudentProfile::where('student_code', $studentCode)->exists()) {
                    $skippedCount++;

                    continue;
                }

                // สร้าง User โดยรหัสผ่านเริ่มต้นคือนักศึกษา
                $user = User::create([
                    'name' => trim($row['first_name'].' '.$row['last_name']),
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

                // สร้าง StudentProfile
                StudentProfile::create([
                    'user_id' => $user->id,
                    'advisor_id' => $advisorId,
                    'student_code' => $studentCode,
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'],
                    'program_name' => $row['program_name'] ?? 'เทคโนโลยีสารสนเทศ',
                    'year_level' => (int) ($row['year_level'] ?? 1),
                    'opt_in_employer' => true,
                    'visibility_settings' => [
                        'show_phone' => false,
                        'show_grades' => false,
                        'hidden_projects' => [],
                    ],
                ]);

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

            foreach ($validRows as $row) {
                $email = strtolower($row['email']);

                if (User::where('email', $email)->exists()) {
                    $skippedCount++;

                    continue;
                }

                User::create([
                    'name' => trim($row['first_name'].' '.$row['last_name']),
                    'email' => $email,
                    'password' => $defaultPassword,
                    'role' => $row['role'],
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]);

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
        $header = "student_code,first_name,last_name,email,program_name,year_level,advisor_email\n";
        $sample1 = "66070002,กิตติศักดิ์,รักการเรียน,kittisak.r@mail.kmutt.ac.th,เทคโนโลยีสารสนเทศ,2,faculty.sompong@mail.kmutt.ac.th\n";
        $sample2 = "66070003,นภัสสร,เจริญสุข,napatsorn.c@mail.kmutt.ac.th,เทคโนโลยีสารสนเทศ,1,faculty.sompong@mail.kmutt.ac.th\n";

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
