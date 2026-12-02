<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    // แยกข้อผิดพลาดของฟอร์มเปลี่ยนรหัสผ่านออกจากฟอร์มอื่น
    protected $errorBag = 'changePassword';

    // เมื่อข้อมูลไม่ผ่าน ให้กลับหน้าแดชบอร์ดและเปิดฟอร์มอีกครั้ง
    protected $redirectRoute = 'student.dashboard';

    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null
            && $user->status === 'active'
            && in_array($user->role, ['student', 'external'], true);
    }

    /**
     * กฎตรวจสอบรหัสผ่านก่อนบันทึก
     *
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        return [
            'current_password' => [
                'bail',
                'required',
                'string',
                'current_password:web',
            ],
            'password' => [
                'bail',
                'required',
                'string',
                'min:8',
                'different:current_password',
                'confirmed',

                // จำกัดขนาดตามที่ Bcrypt รองรับ รวมกรณีใช้ตัวอักษรภาษาไทย
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('รหัสผ่านใหม่ยาวเกินไป กรุณาใช้ไม่เกิน 72 ไบต์ โดยตัวอักษรไทยใช้หลายไบต์ต่อหนึ่งตัว');
                    }
                },
            ],
            'password_confirmation' => [
                'required',
                'string',
            ],
        ];
    }

    /**
     * ข้อความแจ้งข้อผิดพลาดภาษาไทย
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'current_password.required' => 'กรุณากรอกรหัสผ่านปัจจุบัน',
            'current_password.string' => 'รูปแบบรหัสผ่านปัจจุบันไม่ถูกต้อง',
            'current_password.current_password' => 'รหัสผ่านปัจจุบันไม่ถูกต้อง',

            'password.required' => 'กรุณากรอกรหัสผ่านใหม่',
            'password.string' => 'รูปแบบรหัสผ่านใหม่ไม่ถูกต้อง',
            'password.min' => 'รหัสผ่านใหม่ต้องมีอย่างน้อย 8 ตัวอักษร',
            'password.different' => 'รหัสผ่านใหม่ต้องแตกต่างจากรหัสผ่านปัจจุบัน',
            'password.confirmed' => 'การยืนยันรหัสผ่านใหม่ไม่ตรงกัน',

            'password_confirmation.required' => 'กรุณากรอกยืนยันรหัสผ่านใหม่',
            'password_confirmation.string' => 'รูปแบบการยืนยันรหัสผ่านไม่ถูกต้อง',
        ];
    }
}
