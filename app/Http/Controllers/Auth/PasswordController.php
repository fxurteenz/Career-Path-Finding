<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Services\PasswordService;
use Illuminate\Http\RedirectResponse;

class PasswordController extends Controller
{
    /**
     * เปลี่ยนรหัสผ่านของผู้ใช้ที่เข้าสู่ระบบอยู่
     */
    public function update(
        ChangePasswordRequest $request,
        PasswordService $service,
    ): RedirectResponse {
        $data = $request->validated();

        $service->update($request->user(), $data['password']);

        // เปลี่ยนหมายเลขเซสชันหลังแก้ไขข้อมูลบัญชี
        $request->session()->regenerate();

        return redirect()
            ->route('student.dashboard')
            ->with('password_success', 'เปลี่ยนรหัสผ่านสำเร็จ กรุณาใช้รหัสผ่านใหม่ในการเข้าสู่ระบบครั้งถัดไป');
    }
}
