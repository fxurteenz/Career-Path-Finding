<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * ตรวจสอบความถูกต้องของข้อมูลแถวที่ยืนยันการนำเข้า
 */
class UserImportConfirmRequest extends FormRequest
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
            'type' => ['required', 'string', 'in:student,faculty'],
            'rows_json' => ['required', 'string'],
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
            'type.required' => 'กรุณาระบุประเภทบทบาท',
            'type.in' => 'ประเภทบทบาทไม่ถูกต้อง',
            'rows_json.required' => 'ไม่พบข้อมูลแถวที่ผ่านการตรวจสอบ กรุณาอัปโหลดไฟล์ใหม่อีกครั้ง',
        ];
    }

    /**
     * คืนค่า Array ของแถวที่ผ่านเกณฑ์จาก JSON
     *
     * @return array<int, array<string, mixed>>
     */
    public function validatedRows(): array
    {
        $decoded = json_decode($this->input('rows_json'), true);

        return is_array($decoded) ? $decoded : [];
    }
}
