<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBloomSkillRequest extends FormRequest
{
    protected $errorBag = 'createBloomSkill';

    protected function prepareForValidation(): void
    {
        if ($skill = $this->route('skill')) {
            $this->errorBag = 'editBloomSkill'.$skill->id;
        }
    }

    public function rules(): array
    {
        $uniqueCode = Rule::unique('skills', 'code');
        if ($this->route('skill')) {
            $uniqueCode->ignore($this->route('skill'));
        }

        return [
            'code' => ['required', 'string', 'max:10', 'regex:/^[A-Z0-9-]+$/', $uniqueCode],
            'name_th' => ['required', 'string', 'max:150'],
            'name_en' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'description_th' => ['required', 'string', 'max:2000'],
            'descriptors' => ['required', 'array:1,2,3,4', 'size:4'],
            'descriptors.*' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'รหัสทักษะนี้มีอยู่ในคลังแล้ว',
            'code.regex' => 'รหัสทักษะต้องใช้ตัวพิมพ์ใหญ่ภาษาอังกฤษ ตัวเลข หรือเครื่องหมายขีดกลาง',
            '*.required' => 'กรุณากรอกข้อมูลทักษะและคำอธิบาย Bloom ให้ครบ',
            '*.max' => 'ข้อมูลที่กรอกยาวเกินกำหนด',
            '*.string' => 'กรุณากรอกข้อมูลเป็นข้อความ',
            'descriptors.array' => 'กรุณาระบุคำอธิบาย Bloom ระดับ 1–4',
            'descriptors.size' => 'กรุณาระบุคำอธิบาย Bloom ให้ครบ 4 ระดับ',
        ];
    }
}
