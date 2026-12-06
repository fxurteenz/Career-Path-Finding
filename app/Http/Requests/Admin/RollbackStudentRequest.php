<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * ตรวจสอบความถูกต้องของคำขอย้อนกลับข้อมูลนักศึกษาไปยังเวอร์ชันก่อนหน้า (F01)
 */
class RollbackStudentRequest extends FormRequest
{
    /**
     * กำหนดสิทธิ์: เฉพาะ Admin เท่านั้น
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->isAdmin();
    }

    /**
     * กฎการตรวจสอบข้อมูล
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'version' => ['required', 'integer', 'min:1'],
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
            'version.required' => 'กรุณาระบุหมายเลขเวอร์ชันที่ต้องการย้อนกลับ',
            'version.integer' => 'หมายเลขเวอร์ชันต้องเป็นตัวเลขเท่านั้น',
            'version.min' => 'หมายเลขเวอร์ชันไม่ถูกต้อง',
        ];
    }
}
