<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthRedirectService;
use App\Services\RegistrationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * แสดงหน้าฟอร์มลงทะเบียน
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * ประมวลผลการลงทะเบียน
     */
    public function store(RegisterRequest $request, RegistrationService $service, AuthRedirectService $redirectService): RedirectResponse
    {
        // 1. เรียกใช้ Service เพื่อสร้างบัญชี (ผ่านการ Validate มาแล้วใน RegisterRequest)
        $user = $service->register($request->validated());

        // 2. สั่ง Login ผู้ใช้งานทันที
        Auth::login($user);

        // 3. กำหนดปลายทางตามบทบาท
        $targetUrl = $redirectService->redirectPath($user);

        return redirect($targetUrl)->with('success', 'สมัครสมาชิกสำเร็จ ยินดีต้อนรับเข้าสู่ระบบ');
    }
}
