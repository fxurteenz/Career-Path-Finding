<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Services\CourseGradeService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * ตรวจสอบความถูกต้องของเกรดเมื่อแก้ไขผลการเรียนรายบุคคลในหน้ารายละเอียดวิชา (F04)
 */
class UpdateCourseGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('grade')) {
            $this->merge([
                'grade' => strtoupper(trim((string) $this->input('grade'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'grade' => ['required', 'string', Rule::in(CourseGradeService::ALLOWED_GRADES)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'grade.required' => 'กรุณาเลือกเกรด',
            'grade.in' => 'รูปแบบเกรดไม่ถูกต้อง (รองรับ A, B+, B, C+, C, D+, D, F, W)',
        ];
    }
}
