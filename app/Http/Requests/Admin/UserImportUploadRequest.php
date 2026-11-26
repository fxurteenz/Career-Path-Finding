<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * ตรวจสอบความถูกต้องของไฟล์ CSV และประเภทบทบาทที่อัปโหลด
 */
class UserImportUploadRequest extends FormRequest
{
    /**
     * กำหนดสิทธิ์: เฉพาะ Admin เท่านั้น
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->isAdmin();
    }

    /**
     * กฎการตรวจสอบ
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
            'type' => ['required', 'string', 'in:student,faculty'],
        ];
    }

    /**
     * ข้อความแจ้งเตือนภาษาไทย
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'กรุณาเลือกไฟล์ CSV ที่ต้องการนำเข้า',
            'file.mimes' => 'ไฟล์ที่อัปโหลดต้องเป็นไฟล์นามสกุล .csv เท่านั้น',
            'file.max' => 'ขนาดไฟล์ต้องไม่เกิน 5 MB',
            'type.required' => 'กรุณาระบุประเภทบทบาทที่ต้องการนำเข้า',
            'type.in' => 'ประเภทบทบาทไม่ถูกต้อง',
        ];
    }
}
