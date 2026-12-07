<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * ตรวจสอบคำขอเพิ่ม ถอด หรือโอนย้ายนักศึกษาในที่ปรึกษาของอาจารย์ (F01)
 */
class ManageFacultyAdviseesRequest extends FormRequest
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
        $targetAdvisorId = $this->input('target_advisor_id');

        $this->merge([
            'target_advisor_id' => ($targetAdvisorId === '' || $targetAdvisorId === null) ? null : $targetAdvisorId,
        ]);
    }

    /**
     * กฎการตรวจสอบข้อมูล
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => [
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'student')),
            ],
            'target_advisor_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(function ($query): void {
                    $query->whereIn('role', ['faculty', 'dept_head'])
                        ->where('status', 'active');
                }),
            ],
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
            'student_ids.required' => 'กรุณาเลือกนักศึกษาอย่างน้อย 1 รายการ',
            'student_ids.array' => 'รูปแบบรายการนักศึกษาไม่ถูกต้อง',
            'student_ids.min' => 'กรุณาเลือกนักศึกษาอย่างน้อย 1 รายการ',
            'student_ids.*.exists' => 'พบบัญชีผู้ใช้ที่ไม่ใช่นักศึกษาในรายการที่เลือก',
            'target_advisor_id.exists' => 'ไม่พบอาจารย์ที่ปรึกษาปลายทาง หรือบัญชีไม่ได้เปิดใช้งาน',
        ];
    }
}
