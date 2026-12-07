<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Course;
use App\Services\CourseService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * ตรวจสอบความถูกต้องของข้อมูลเมื่อแก้ไขรายวิชา การผูกทักษะ และอาจารย์ผู้สอน (F04)
 */
class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Course|null $course */
        $course = $this->route('course');
        $courseId = $course?->id;

        return [
            'course_code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'course_code')->ignore($courseId),
            ],
            'name_th' => [
                'required',
                'string',
                'max:150',
                Rule::unique('courses', 'name_th')->ignore($courseId),
            ],
            'name_en' => [
                'required',
                'string',
                'max:150',
                Rule::unique('courses', 'name_en')->ignore($courseId),
            ],
            'credit' => ['required', 'integer', 'min:1', 'max:12'],
            'curriculum_year' => ['required', 'string', 'max:10'],
            'prerequisites' => ['nullable', 'string', 'max:255'],
            'instructor_ids' => ['nullable', 'array'],
            'instructor_ids.*' => ['integer', 'exists:users,id'],
            'skill_mappings' => ['nullable', 'array'],
            'skill_mappings.*.skill_id' => ['required_with:skill_mappings.*', 'integer', 'exists:skills,id'],
            'skill_mappings.*.level_cap' => ['required_with:skill_mappings.*', 'integer', 'min:1', 'max:4'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'course_code.required' => 'กรุณากรอกรหัสวิชา',
            'course_code.max' => 'รหัสวิชาต้องไม่เกิน 20 ตัวอักษร',
            'course_code.unique' => 'รหัสวิชานี้มีอยู่ในระบบแล้ว',
            'name_th.required' => 'กรุณากรอกชื่อวิชา (ภาษาไทย)',
            'name_th.max' => 'ชื่อวิชา (ภาษาไทย) ต้องไม่เกิน 150 ตัวอักษร',
            'name_th.unique' => 'ชื่อวิชา (ภาษาไทย) นี้มีอยู่ในระบบแล้ว',
            'name_en.required' => 'กรุณากรอกชื่อวิชา (ภาษาอังกฤษ)',
            'name_en.max' => 'ชื่อวิชา (ภาษาอังกฤษ) ต้องไม่เกิน 150 ตัวอักษร',
            'name_en.unique' => 'ชื่อวิชา (ภาษาอังกฤษ) นี้มีอยู่ในระบบแล้ว',
            'credit.required' => 'กรุณากรอกจำนวนหน่วยกิต',
            'credit.integer' => 'หน่วยกิตต้องเป็นตัวเลขจำนวนเต็ม',
            'credit.min' => 'หน่วยกิตต้องมีค่าอย่างน้อย 1',
            'credit.max' => 'หน่วยกิตต้องไม่เกิน 12',
            'curriculum_year.required' => 'กรุณากรอกปีหลักสูตร',
            'curriculum_year.max' => 'ปีหลักสูตรต้องไม่เกิน 10 ตัวอักษร',
            'skill_mappings.*.level_cap.min' => 'ระดับ Bloom ต้องอยู่ระหว่าง 1 ถึง 4',
            'skill_mappings.*.level_cap.max' => 'ระดับ Bloom ต้องอยู่ระหว่าง 1 ถึง 4',
        ];
    }

    /**
     * ตรวจสอบรหัสวิชาบังคับก่อนว่ามีอยู่จริงในระบบและไม่อ้างอิงถึงตัวเอง
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $rawPrereqs = $this->input('prerequisites');
                $codes = app(CourseService::class)->parsePrerequisites(is_string($rawPrereqs) ? $rawPrereqs : null);
                if (empty($codes)) {
                    return;
                }

                $selfCode = mb_strtolower(trim((string) $this->input('course_code', '')), 'UTF-8');
                $existingCodes = Course::query()
                    ->pluck('course_code')
                    ->map(fn (string $c): string => mb_strtolower(trim($c), 'UTF-8'))
                    ->all();

                $missing = [];
                foreach ($codes as $code) {
                    $norm = mb_strtolower($code, 'UTF-8');
                    if ($selfCode !== '' && $norm === $selfCode) {
                        $validator->errors()->add('prerequisites', 'ห้ามระบุรหัสวิชาตัวเองเป็นวิชาบังคับก่อน');

                        return;
                    }
                    if (! in_array($norm, $existingCodes, true)) {
                        $missing[] = $code;
                    }
                }

                if (! empty($missing)) {
                    $validator->errors()->add('prerequisites', 'ไม่พบรหัสวิชาบังคับก่อนในระบบ: '.implode(', ', $missing));
                }
            },
        ];
    }
}
