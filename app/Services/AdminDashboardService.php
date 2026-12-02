<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Course;
use App\Models\JobRole;
use App\Models\Resume;
use App\Models\Shortlist;
use App\Models\Skill;
use App\Models\StudentActivityRecord;
use App\Models\User;
use Illuminate\Support\Carbon;

/**
 * บริการรวบรวมข้อมูลสถิติและการทำงานสำหรับแอดมินแดชบอร์ด (Admin Dashboard Service)
 *
 * ทำหน้าที่ประมวลผลตัวชี้วัดเชิงปฏิบัติการ (Operations), การเติบโตและการมีส่วนร่วม (Growth),
 * และความสมบูรณ์ของฐานข้อมูลหลักสูตรและทักษะ IT ตามกรอบ Bloom's Taxonomy (Catalog Readiness)
 */
class AdminDashboardService
{
    /**
     * ดึงข้อมูลชุดสมบูรณ์สำหรับแสดงผลบนแดชบอร์ดผู้ดูแลระบบ
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(): array
    {
        $summaryMetrics = $this->getSummaryMetrics();
        $operationalAlerts = $this->getOperationalAlerts($summaryMetrics);
        $growthMetrics = $this->getGrowthMetrics();
        $catalogHealth = $this->getCatalogHealth();

        return [
            'summaryMetrics' => $summaryMetrics,
            'operationalAlerts' => $operationalAlerts,
            'growthMetrics' => $growthMetrics,
            'catalogHealth' => $catalogHealth,
            'generatedAt' => Carbon::now(),
        ];
    }

    /**
     * รวบรวมตัวชี้วัดหลัก 4 มิติเชิงปฏิบัติการ
     *
     * @return array<string, int>
     */
    protected function getSummaryMetrics(): array
    {
        $totalStudents = User::query()
            ->whereIn('role', ['student', 'external'])
            ->count();

        $activeStudents = User::query()
            ->whereIn('role', ['student', 'external'])
            ->where('status', 'active')
            ->count();

        $totalEmployers = User::query()
            ->where('role', 'employer')
            ->count();

        $activeEmployers = User::query()
            ->where('role', 'employer')
            ->where('status', 'active')
            ->count();

        $pendingReviews = StudentActivityRecord::query()
            ->where('status', 'pending')
            ->count();

        $totalResumes = Resume::count();
        $totalResumeViews = (int) Resume::sum('view_count');
        $totalShortlists = Shortlist::count();

        $totalFaculty = User::query()
            ->whereIn('role', ['faculty', 'dept_head'])
            ->count();

        $pendingUsers = User::query()
            ->where('status', 'pending')
            ->count();

        return [
            'total_students' => $totalStudents,
            'active_students' => $activeStudents,
            'total_employers' => $totalEmployers,
            'active_employers' => $activeEmployers,
            'pending_reviews' => $pendingReviews,
            'total_resumes' => $totalResumes,
            'total_resume_views' => $totalResumeViews,
            'total_shortlists' => $totalShortlists,
            'total_faculty' => $totalFaculty,
            'pending_users' => $pendingUsers,
        ];
    }

    /**
     * สรุปการแจ้งเตือนงานค้างและสัญญาณเตือนระบบที่ต้องจัดการด่วน
     *
     * @param  array<string, int>  $metrics
     * @return array<int, array<string, string>>
     */
    protected function getOperationalAlerts(array $metrics): array
    {
        $alerts = [];

        // 1. ตรวจสอบคิวงานค้างตรวจหลักฐานกิจกรรม
        if ($metrics['pending_reviews'] > 0) {
            $alerts[] = [
                'level' => 'warning',
                'badge' => 'งานค้างตรวจ',
                'title' => 'มีผลงานและกิจกรรมรอการตรวจประเมินทักษะ',
                'description' => "มีรายการกิจกรรมและหลักฐานจำนวน {$metrics['pending_reviews']} รายการที่ยื่นเข้ามาและรอการพิจารณาจากอาจารย์ผู้สอนหรือหัวหน้าสาขาวิชา",
                'action_label' => 'ไปที่คิวงานตรวจ',
                'action_url' => '#',
            ];
        }

        // 2. ตรวจสอบรายวิชาที่ยังไม่ได้จับคู่สมรรถนะทักษะ IT
        $unmappedCourses = Course::query()
            ->doesntHave('courseSkillMaps')
            ->count();

        if ($unmappedCourses > 0) {
            $alerts[] = [
                'level' => 'info',
                'badge' => 'หลักสูตร',
                'title' => 'พบรายวิชาที่ยังไม่ได้แมปทักษะ IT (Bloom)',
                'description' => "มีรายวิชาจำนวน {$unmappedCourses} วิชาในหลักสูตรที่ยังไม่ได้กำหนดทักษะเป้าหมาย (ส่งผลต่อการคำนวณ Skill Level อัตโนมัติ)",
                'action_label' => 'จัดการรายวิชา',
                'action_url' => '#',
            ];
        }

        // 3. ตรวจสอบบัญชีผู้ใช้ที่รอยืนยันตัวตน
        if ($metrics['pending_users'] > 0) {
            $alerts[] = [
                'level' => 'info',
                'badge' => 'บัญชีผู้ใช้',
                'title' => 'มีบัญชีผู้ใช้รอการเปิดใช้งานหรือยืนยันสิทธิ์',
                'description' => "มีผู้ใช้งานจำนวน {$metrics['pending_users']} บัญชีที่ยังอยู่ในสถานะรอยืนยัน (Pending)",
                'action_label' => 'ตรวจสอบบัญชี',
                'action_url' => route('admin.users.import'),
            ];
        }

        return $alerts;
    }

    /**
     * ข้อมูลแนวโน้มการเติบโตและการมีส่วนร่วมของผู้ใช้
     *
     * @return array<string, mixed>
     */
    protected function getGrowthMetrics(): array
    {
        $newUsers7Days = User::query()
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->count();

        $roleDistribution = [
            'student' => User::where('role', 'student')->count(),
            'external' => User::where('role', 'external')->count(),
            'faculty' => User::where('role', 'faculty')->count(),
            'dept_head' => User::where('role', 'dept_head')->count(),
            'employer' => User::where('role', 'employer')->count(),
            'admin' => User::where('role', 'admin')->count(),
        ];

        $recentUsers = User::query()
            ->with('studentProfile')
            ->latest()
            ->take(8)
            ->get();

        $recentActivities = StudentActivityRecord::query()
            ->with('student')
            ->latest()
            ->take(5)
            ->get();

        return [
            'new_users_7d' => $newUsers7Days,
            'role_distribution' => $roleDistribution,
            'recent_users' => $recentUsers,
            'recent_activities' => $recentActivities,
        ];
    }

    /**
     * สถิติความสมบูรณ์ของแค็ตตาล็อกรายวิชา ทักษะ และตำแหน่งงาน (Catalog Health)
     *
     * @return array<string, mixed>
     */
    protected function getCatalogHealth(): array
    {
        $totalCourses = Course::count();
        $mappedCourses = Course::has('courseSkillMaps')->count();
        $mappingPercentage = $totalCourses > 0
            ? (int) round(($mappedCourses / $totalCourses) * 100)
            : 0;

        $totalSkills = Skill::count();
        $totalRoles = JobRole::count();

        $rolesList = JobRole::query()
            ->withCount(['mustHaveSkills', 'niceToHaveSkills'])
            ->take(6)
            ->get();

        return [
            'total_courses' => $totalCourses,
            'mapped_courses' => $mappedCourses,
            'mapping_percentage' => $mappingPercentage,
            'total_skills' => $totalSkills,
            'total_roles' => $totalRoles,
            'roles_list' => $rolesList,
        ];
    }
}
