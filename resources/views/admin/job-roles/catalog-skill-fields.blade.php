@php
    $fieldErrors = $errors->getBag($errorBag ?? 'createBloomSkill');
    $readValue = static function (string $key, mixed $default = null) use ($fieldErrors): string {
        $value = $fieldErrors->any() ? old($key, $default) : $default;
        return is_string($value) ? $value : '';
    };
@endphp

@if ($fieldErrors->any())
    <ul role="alert" class="list-disc rounded-xl bg-rose-50 py-3 pl-8 pr-3 text-sm text-rose-800">
        @foreach ($fieldErrors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<div class="grid gap-4 sm:grid-cols-2">
    @foreach (['code' => ['รหัสทักษะ', 10], 'category' => ['หมวดหมู่', 100], 'name_th' => ['ชื่อภาษาไทย', 150], 'name_en' => ['ชื่อภาษาอังกฤษ', 150]] as $field => [$label, $limit])
        <label class="block text-sm font-semibold">
            {{ $label }}
            <input name="{{ $field }}" value="{{ $readValue($field, $values[$field] ?? null) }}" maxlength="{{ $limit }}" required
                class="mt-1 min-h-11 w-full rounded-xl border border-border bg-canvas px-3 text-sm font-normal">
        </label>
    @endforeach
</div>

<label class="block text-sm font-semibold">
    คำอธิบายทักษะภาษาไทย
    <textarea name="description_th" rows="2" maxlength="2000" required
        class="mt-1 w-full rounded-xl border border-border bg-canvas p-3 text-sm font-normal">{{ $readValue('description_th', $values['description_th'] ?? null) }}</textarea>
</label>

<fieldset class="space-y-3">
    <legend class="mb-2 text-sm font-semibold">คำอธิบายภาษาไทยตามระดับ Bloom</legend>
    @foreach ([1 => 'จดจำ', 2 => 'เข้าใจ', 3 => 'ประยุกต์ใช้', 4 => 'วิเคราะห์'] as $level => $label)
        <label class="block text-sm font-semibold">
            ระดับ {{ $level }} · {{ $label }}
            <textarea name="descriptors[{{ $level }}]" rows="2" maxlength="2000" required
                class="mt-1 w-full rounded-xl border border-border bg-canvas p-3 text-sm font-normal">{{ $readValue("descriptors.$level", $descriptors[$level] ?? null) }}</textarea>
        </label>
    @endforeach
</fieldset>
