<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * คลาสฐานสำหรับตรวจสอบการอัปโหลดไฟล์ CSV ของผู้ดูแลระบบ (F01)
 */
abstract class BaseCsvUploadRequest extends FormRequest
{
    /**
     * กำหนดสิทธิ์: เฉพาะ Admin เท่านั้น
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->isAdmin();
    }

    /**
     * กฎการตรวจสอบไฟล์ CSV
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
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
        ];
    }
}
