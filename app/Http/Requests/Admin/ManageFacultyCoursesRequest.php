<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * ตรวจสอบคำขอเพิ่มหรือถอดรายวิชาที่อาจารย์สอน (course_instructors - F01/F04)
 */
class ManageFacultyCoursesRequest extends FormRequest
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
            'course_ids' => ['required', 'array', 'min:1'],
            'course_ids.*' => ['integer', 'exists:courses,id'],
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
            'course_ids.required' => 'กรุณาเลือกรายวิชาอย่างน้อย 1 วิชา',
            'course_ids.array' => 'รูปแบบรายการรายวิชาไม่ถูกต้อง',
            'course_ids.min' => 'กรุณาเลือกรายวิชาอย่างน้อย 1 วิชา',
            'course_ids.*.exists' => 'พบรายวิชาที่ไม่มีอยู่ในระบบ',
        ];
    }
}
