<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * จัดการการตรวจสอบข้อมูลและ Rate Limiting สำหรับการเข้าสู่ระบบ
 */
class LoginRequest extends FormRequest
{
    /**
     * กำหนดสิทธิ์การส่ง Request
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * กฎการตรวจสอบความถูกต้องของข้อมูล
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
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
            'email.required' => 'กรุณากรอกอีเมล',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'password.required' => 'กรุณากรอกรหัสผ่าน',
        ];
    }

    /**
     * พยายามยืนยันตัวตนพร้อมระบบป้องกันการสุ่มรหัสผ่าน (Throttle / Rate Limiting)
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = $this->only('email', 'password');
        $remember = $this->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง',
            ]);
        }

        // ตรวจสอบสถานะการใช้งานของบัญชี
        $user = Auth::user();
        if ($user && $user->status !== 'active') {
            Auth::logout();
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'บัญชีผู้ใช้นี้ยังไม่เปิดใช้งานหรือถูกระงับการเข้าสู่ระบบ กรุณาติดต่อผู้ดูแลระบบ',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * ตรวจสอบว่าถูกระงับการล็อกอินชั่วคราวหรือไม่
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "คุณพยายามเข้าสู่ระบบผิดเกินกำหนด กรุณารออีก {$seconds} วินาทีแล้วลองใหม่อีกครั้ง",
        ]);
    }

    /**
     * คืนค่า Key สำหรับ Rate Limiter
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('email')).'|'.$this->ip());
    }
}
