<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Route;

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
            'admin' => Route::has('admin.dashboard') ? route('admin.dashboard') : '/admin/dashboard',
            'dept_head', 'faculty' => Route::has('faculty.dashboard') ? route('faculty.dashboard') : '/',
            'employer' => Route::has('employer.dashboard') ? route('employer.dashboard') : '/',
            default => '/', // สำหรับ student และ external
        };
    }
}
