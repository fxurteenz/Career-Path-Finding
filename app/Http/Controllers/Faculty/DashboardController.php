<?php

declare(strict_types=1);

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Services\FacultyDashboardService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * ควบคุมหน้าแดชบอร์ดรวมของอาจารย์ผู้สอน อาจารย์ที่ปรึกษา และหัวหน้าสาขา (F02)
 */
class DashboardController extends Controller
{
    /**
     * แสดงหน้าแดชบอร์ดพร้อมข้อมูลตัวชี้วัดจริงจากฐานข้อมูล
     */
    public function index(Request $request, FacultyDashboardService $dashboardService): View
    {
        $data = $dashboardService->getDashboardData($request->user());

        return view('faculty.dashboard', $data);
    }
}
