<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * ตรวจสอบความถูกต้องของรายการทักษะและประเภททักษะประจำตำแหน่งงาน (F03)
 */
class UpdateJobRoleSkillsRequest extends FormRequest
{
    /**
     * กฎการตรวจสอบข้อมูลทักษะ Bloom และประเภท Must-have / Nice-to-have
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'skills' => ['sometimes', 'array', 'list'],
            'skills.*' => ['required', 'integer', 'distinct', Rule::exists('skills', 'id')->where('framework', 'Bloom')],
            'skill_types' => ['sometimes', 'array'],
            'skill_types.*' => ['required', 'string', Rule::in(['must_have', 'nice_to_have'])],
        ];
    }

    /**
     * ข้อความแจ้งเตือนภาษาไทยเมื่อข้อมูลไม่ผ่านการตรวจสอบ
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'skills.*' => 'กรุณาเลือกทักษะ Bloom ที่มีในระบบและไม่ซ้ำกัน',
            'skills.array' => 'รายการทักษะไม่ถูกต้อง',
            'skills.list' => 'รายการทักษะไม่ถูกต้อง',
            'skill_types.array' => 'ข้อมูลประเภททักษะไม่ถูกต้อง',
            'skill_types.*' => 'กรุณาระบุประเภททักษะเป็นทักษะจำเป็นหรือทักษะเสริมเท่านั้น',
        ];
    }
}
