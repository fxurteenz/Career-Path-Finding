<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * ตรวจสอบความถูกต้องของข้อมูลอาจารย์เมื่อแก้ไขแบบ Inline Edit ในตาราง (F01)
 */
class UpdateFacultyInlineRequest extends FormRequest
{
    /**
     * กำหนดสิทธิ์: เฉพาะ Admin เท่านั้น
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->isAdmin();
    }

    /**
     * เตรียมข้อมูลก่อนตรวจสอบ
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name', '')),
            'email' => strtolower(trim((string) $this->input('email', ''))),
        ]);
    }

    /**
     * กฎการตรวจสอบข้อมูล
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        $facultyParam = $this->route('faculty');
        $facultyUserId = $facultyParam instanceof User ? $facultyParam->id : (int) $facultyParam;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($facultyUserId),
            ],
            'role' => ['required', 'string', Rule::in(['faculty', 'dept_head'])],
            'status' => ['required', 'string', Rule::in(['active', 'pending', 'suspended'])],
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
            'name.required' => 'กรุณาระบุชื่อ-นามสกุลอาจารย์',
            'name.max' => 'ชื่อ-นามสกุลต้องไม่เกิน 255 ตัวอักษร',
            'email.required' => 'กรุณาระบุอีเมล',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'email.unique' => 'อีเมลนี้ถูกใช้งานแล้วในระบบ',
            'role.required' => 'กรุณาเลือกบทบาท',
            'role.in' => 'บทบาทต้องเป็น faculty หรือ dept_head เท่านั้น',
            'status.required' => 'กรุณาเลือกสถานะบัญชี',
            'status.in' => 'สถานะบัญชีไม่ถูกต้อง',
        ];
    }
}
