<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobRoleSkillsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'skills' => ['sometimes', 'array', 'list'],
            'skills.*' => ['required', 'integer', 'distinct', Rule::exists('skills', 'id')->where('framework', 'Bloom')],
        ];
    }

    public function messages(): array
    {
        return [
            'skills.*' => 'กรุณาเลือกทักษะ Bloom ที่มีในระบบและไม่ซ้ำกัน',
            'skills.array' => 'รายการทักษะไม่ถูกต้อง',
            'skills.list' => 'รายการทักษะไม่ถูกต้อง',
        ];
    }
}
