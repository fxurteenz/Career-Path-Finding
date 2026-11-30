<?php

declare(strict_types=1);

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\StudentDashboardService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * ควบคุมหน้าแดชบอร์ดสไตล์ RPG สำหรับนักศึกษาและบุคคลภายนอก
 */
class DashboardController extends Controller
{
    /**
     * แสดงหน้าแดชบอร์ดพร้อมโปรไฟล์ตัวละคร RPG และกราฟ Spider Chart
     */
    public function index(Request $request, StudentDashboardService $dashboardService): View
    {
        $selectedRoleId = $request->integer('role_id') ?: null;
        $data = $dashboardService->getDashboardData($request->user(), $selectedRoleId);

        return view('student.dashboard', $data);
    }
}
