<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * ตรวจสอบความถูกต้องของไฟล์ CSV ที่อัปโหลดเข้าสู่ระบบนำเข้ารายวิชา (F04)
 */
class CourseImportUploadRequest extends FormRequest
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
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'กรุณาเลือกไฟล์ CSV รายวิชาที่ต้องการนำเข้า',
            'file.file' => 'ไฟล์ที่อัปโหลดไม่ถูกต้อง',
            'file.mimes' => 'รองรับเฉพาะไฟล์นามสกุล .csv หรือ .txt เท่านั้น',
            'file.max' => 'ขนาดไฟล์ต้องไม่เกิน 5 MB',
        ];
    }
}
