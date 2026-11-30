<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminDashboardService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

/**
 * จัดการแสดงผลแดชบอร์ดภาพรวมและสถิติสำคัญของผู้ดูแลระบบ (Admin Dashboard)
 */
class DashboardController extends Controller
{
    public function __construct(
        protected AdminDashboardService $dashboardService
    ) {}

    /**
     * แสดงหน้าแดชบอร์ดภาพรวมของผู้ดูแลระบบ
     */
    public function index(): View
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        // ตรวจสอบสิทธิ์ว่าผู้ใช้เป็น Admin หรือไม่
        if (! $currentUser->isAdmin()) {
            abort(403, 'คุณไม่มีสิทธิ์เข้าถึงส่วนนี้ เฉพาะผู้ดูแลระบบ (Admin) เท่านั้น');
        }

        $data = $this->dashboardService->getDashboardData();

        return view('admin.dashboard', $data);
    }
}
