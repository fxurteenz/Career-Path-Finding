<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * ตรวจสอบความถูกต้องของไฟล์ CSV ผลการเรียน, ภาคเรียน และปีการศึกษา (F04)
 */
class GradeImportUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'semester' => ['required', 'integer', 'in:1,2,3'],
            'academic_year' => ['required', 'string', 'max:10', 'regex:/^\d{4}$/'],
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'semester.required' => 'กรุณาเลือกภาคเรียน',
            'semester.integer' => 'ภาคเรียนต้องเป็นตัวเลข',
            'semester.in' => 'ภาคเรียนต้องเป็น 1, 2 หรือ 3 เท่านั้น',
            'academic_year.required' => 'กรุณากรอกปีการศึกษา',
            'academic_year.max' => 'ปีการศึกษาต้องไม่เกิน 10 ตัวอักษร',
            'academic_year.regex' => 'ปีการศึกษาต้องเป็นตัวเลข พ.ศ. 4 หลัก เช่น 2567',
            'file.required' => 'กรุณาเลือกไฟล์ CSV ผลการเรียนที่ต้องการนำเข้า',
            'file.file' => 'ไฟล์ที่อัปโหลดไม่ถูกต้อง',
            'file.mimes' => 'รองรับเฉพาะไฟล์นามสกุล .csv หรือ .txt เท่านั้น',
            'file.max' => 'ขนาดไฟล์ต้องไม่เกิน 5 MB',
        ];
    }
}
