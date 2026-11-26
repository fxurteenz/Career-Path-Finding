<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\JobRole;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

/**
 * จัดการแสดงผลแดชบอร์ดภาพรวมและสถิติสำคัญของผู้ดูแลระบบ (Admin Dashboard)
 */
class DashboardController extends Controller
{
    /**
     * แสดงหน้าแดชบอร์ดภาพรวม
     */
    public function index(): View
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        // ตรวจสอบสิทธิ์ว่าผู้ใช้เป็น Admin หรือไม่
        if (! $currentUser->isAdmin()) {
            abort(403, 'คุณไม่มีสิทธิ์เข้าถึงส่วนนี้ เฉพาะผู้ดูแลระบบ (Admin) เท่านั้น');
        }

        // รวบรวมตัวเลขสถิติภาพรวมของระบบ
        $stats = [
            'total_students' => User::whereIn('role', ['student', 'external'])->count(),
            'total_employers' => User::where('role', 'employer')->count(),
            'total_faculty' => User::whereIn('role', ['faculty', 'dept_head'])->count(),
            'total_roles' => JobRole::count(),
            'total_skills' => Skill::count(),
            'total_courses' => Course::count(),
        ];

        // รายชื่อผู้ใช้งานที่ลงทะเบียนหรือถูกนำเข้าล่าสุด 6 บัญชี
        $recentUsers = User::query()
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
        ]);
    }
}
