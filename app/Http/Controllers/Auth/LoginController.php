<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Services\AuthRedirectService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * จัดการการแสดงหน้าฟอร์ม การยืนยันตัวตน และการออกจากระบบ
 */
class LoginController extends Controller
{
    /**
     * แสดงหน้าฟอร์มเข้าสู่ระบบ
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * ประมวลผลการเข้าสู่ระบบ
     */
    public function store(LoginRequest $request, AuthRedirectService $redirectService): RedirectResponse
    {
        // ยืนยันตัวตนผ่าน Form Request (มี Rate Limiting และตรวจ status = active)
        $request->authenticate();

        // ป้องกัน Session Fixation Attack
        $request->session()->regenerate();

        $user = $request->user();
        $targetUrl = $redirectService->redirectPath($user);

        return redirect()->intended($targetUrl)->with('success', 'เข้าสู่ระบบสำเร็จ ยินดีต้อนรับ '.$user->name);
    }

    /**
     * ออกจากระบบ (Logout)
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'ออกจากระบบเรียบร้อยแล้ว');
    }
}
