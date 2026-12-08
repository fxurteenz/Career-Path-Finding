<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJobRoleRequest extends FormRequest
{
    protected $errorBag = 'createJobRole';

    public function rules(): array
    {
        return [
            'title_th' => ['required', 'string', 'max:150'],
            'title_en' => ['required', 'string', 'max:150'],
            'description_th' => ['nullable', 'string', 'max:16000'],
            'skill_priorities' => ['sometimes', 'array'],
            'skill_priorities.*' => ['required', 'array:skill_id,importance,type'],
            'skill_priorities.*.skill_id' => ['required', 'integer', 'distinct', Rule::exists('skills', 'id')->where('framework', 'Bloom')],
            'skill_priorities.*.importance' => ['nullable', 'integer', 'between:1,5'],
            'skill_priorities.*.type' => ['sometimes', Rule::in(['must_have', 'nice_to_have'])],
            'removed_priority_skills' => ['sometimes', 'array', 'list'],
            'removed_priority_skills.*' => ['required', 'integer', 'distinct'],
        ];
    }

    public function messages(): array
    {
        return [
            'title_th.required' => 'กรุณากรอกชื่อตำแหน่งงานภาษาไทย',
            'title_en.required' => 'กรุณากรอกชื่อตำแหน่งงานภาษาอังกฤษ',
            'title_th.max' => 'ชื่อภาษาไทยต้องไม่เกิน 150 ตัวอักษร',
            'title_en.max' => 'ชื่อภาษาอังกฤษต้องไม่เกิน 150 ตัวอักษร',
            'description_th.max' => 'คำอธิบายต้องไม่เกิน 16,000 ตัวอักษร',
            'skill_priorities.*.skill_id.*' => 'กรุณาเลือกทักษะ Bloom ที่มีอยู่และไม่ซ้ำกัน',
            'skill_priorities.*.importance.*' => 'ความสำคัญของทักษะต้องเป็นตัวเลขตั้งแต่ 1 ถึง 5',
            'skill_priorities.*.type.in' => 'กรุณาเลือกทักษะหลักหรือทักษะเสริม',
            'removed_priority_skills.*.*' => 'รายการทักษะที่จะนำออกไม่ถูกต้อง',
            '*.string' => 'กรุณากรอกข้อมูลเป็นข้อความ',
        ];
    }
}
