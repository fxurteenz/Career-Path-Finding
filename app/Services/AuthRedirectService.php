<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;

/**
 * จัดการทิศทางการเปลี่ยนหน้า (Redirect) ตามบทบาทของผู้ใช้งานหลังการยืนยันตัวตน
 */
class AuthRedirectService
{
    /**
     * คืนค่า URL ปลายทางที่เหมาะสมตามบทบาทของ User
     */
    public function redirectPath(User $user): string
    {
        return match ($user->role) {
            'admin' => route('admin.dashboard'),
            'dept_head', 'faculty' => route('faculty.dashboard'),
            'employer' => route('employer.dashboard'),
            'student', 'external' => route('student.dashboard'),
            default => route('home'),
        };
    }
}
