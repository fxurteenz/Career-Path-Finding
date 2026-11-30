<?php

declare(strict_types=1);

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Services\EmployerDashboardService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * ควบคุมหน้าแดชบอร์ดของผู้ประกอบการ (F15, F16 Starter)
 */
class DashboardController extends Controller
{
    /**
     * แสดงภาพรวมผู้สมัครที่เปิด Opt-in และสถานะ Shortlist
     */
    public function index(Request $request, EmployerDashboardService $dashboardService): View
    {
        $data = $dashboardService->getDashboardData($request->user());

        return view('employer.dashboard', $data);
    }
}
