<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * ตรวจสอบความถูกต้องของข้อมูลนักศึกษาเมื่อแก้ไขแบบ Inline Edit ในตาราง (F01)
 */
class UpdateStudentInlineRequest extends FormRequest
{
    /**
     * กำหนดสิทธิ์: เฉพาะ Admin เท่านั้น
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->isAdmin();
    }

    /**
     * เตรียมข้อมูลก่อนตรวจสอบ (แปลงค่าว่างของ advisor_id / section)
     */
    protected function prepareForValidation(): void
    {
        $advisorId = $this->input('advisor_id');

        $this->merge([
            'student_code' => trim((string) $this->input('student_code', '')),
            'first_name' => trim((string) $this->input('first_name', '')),
            'last_name' => trim((string) $this->input('last_name', '')),
            'email' => strtolower(trim((string) $this->input('email', ''))),
            'program_name' => trim((string) $this->input('program_name', '')),
            'section' => trim((string) $this->input('section', '')),
            'advisor_id' => ($advisorId === '' || $advisorId === null) ? null : $advisorId,
        ]);
    }

    /**
     * กฎการตรวจสอบข้อมูล
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        $studentRouteParam = $this->route('student');
        $studentUserId = $studentRouteParam instanceof User ? $studentRouteParam->id : (int) $studentRouteParam;
        $profileId = $studentRouteParam instanceof User ? $studentRouteParam->studentProfile?->id : null;

        return [
            'student_code' => [
                'required',
                'string',
                'regex:/^\d{12}$/',
                Rule::unique('student_profiles', 'student_code')->ignore($profileId),
            ],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($studentUserId),
            ],
            'program_name' => ['required', 'string', 'max:150'],
            'year_level' => ['required', 'integer', 'between:1,4'],
            'section' => ['nullable', 'string', 'max:50'],
            'advisor_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(function ($query): void {
                    $query->whereIn('role', ['faculty', 'dept_head'])
                        ->where('status', 'active');
                }),
            ],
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
            'student_code.required' => 'กรุณาระบุรหัสนักศึกษา',
            'student_code.regex' => 'รหัสนักศึกษาต้องเป็นตัวเลข 12 หลักเท่านั้น',
            'student_code.unique' => 'รหัสนักศึกษานี้ถูกใช้งานแล้วในระบบ',
            'first_name.required' => 'กรุณาระบุชื่อจริง',
            'first_name.max' => 'ชื่อจริงต้องไม่เกิน 100 ตัวอักษร',
            'last_name.required' => 'กรุณาระบุนามสกุล',
            'last_name.max' => 'นามสกุลต้องไม่เกิน 100 ตัวอักษร',
            'email.required' => 'กรุณาระบุอีเมล',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'email.unique' => 'อีเมลนี้ถูกใช้งานแล้วในระบบ',
            'program_name.required' => 'กรุณาระบุสาขาวิชา',
            'program_name.max' => 'ชื่อสาขาวิชาต้องไม่เกิน 150 ตัวอักษร',
            'year_level.required' => 'กรุณาระบุชั้นปี',
            'year_level.integer' => 'ชั้นปีต้องเป็นตัวเลข 1–4',
            'year_level.between' => 'ชั้นปีต้องอยู่ระหว่าง 1 ถึง 4',
            'section.max' => 'หมู่เรียนต้องมีความยาวไม่เกิน 50 ตัวอักษร',
            'advisor_id.exists' => 'ไม่พบอาจารย์ที่ปรึกษาที่เลือก หรือบัญชีอาจารย์ไม่ได้เปิดใช้งาน',
            'status.required' => 'กรุณาเลือกสถานะบัญชี',
            'status.in' => 'สถานะบัญชีไม่ถูกต้อง',
        ];
    }
}
