<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * กำหนดสิทธิ์ว่าใครสามารถส่ง Request นี้ได้
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * กฎการตรวจสอบความถูกต้องของข้อมูล (Validation Rules)
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
            'role' => ['required', 'string', 'in:external,employer'], // เฉพาะบุคคลภายนอกหรือนายจ้าง
            'company_name' => ['nullable', 'required_if:role,employer', 'string', 'max:200'],
            'contact_phone' => ['nullable', 'required_if:role,employer', 'string', 'max:20'],
            'pdpa_consent' => ['accepted'],
        ];
    }

    /**
     * ข้อความแจ้งเตือนภาษาไทยเมื่อเกิดข้อผิดพลาด
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'กรุณากรอกชื่อ',
            'last_name.required' => 'กรุณากรอกนามสกุล',
            'email.required' => 'กรุณากรอกอีเมล',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'email.unique' => 'อีเมลนี้มีผู้ใช้งานในระบบแล้ว',
            'password.required' => 'กรุณากำหนดรหัสผ่าน',
            'password.min' => 'รหัสผ่านต้องมีความยาวอย่างน้อย 8 ตัวอักษร',
            'password.confirmed' => 'การยืนยันรหัสผ่านไม่ตรงกัน',
            'role.required' => 'กรุณาเลือกประเภทบัญชีผู้ใช้งาน',
            'role.in' => 'ประเภทบัญชีผู้ใช้ไม่ถูกต้อง',
            'company_name.required_if' => 'กรุณาระบุชื่อบริษัทหรือหน่วยงาน',
            'contact_phone.required_if' => 'กรุณาระบุเบอร์โทรศัพท์ติดต่อ',
            'pdpa_consent.accepted' => 'กรุณายินยอมข้อตกลงการให้บริการและนโยบายคุ้มครองข้อมูลส่วนบุคคล (PDPA)',
        ];
    }
}
