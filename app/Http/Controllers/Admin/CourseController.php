<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseImportUploadRequest;
use App\Http\Requests\Admin\StoreCourseRequest;
use App\Http\Requests\Admin\UpdateCourseRequest;
use App\Models\Course;
use App\Models\Skill;
use App\Models\User;
use App\Services\CourseGradeService;
use App\Services\CourseImportService;
use App\Services\CourseService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * ควบคุมการจัดการรายวิชาและการนำเข้าข้อมูลรายวิชาด้วยไฟล์ CSV (F04)
 */
class CourseController extends Controller
{
    public function __construct(
        private readonly CourseService $courseService,
        private readonly CourseImportService $courseImportService,
        private readonly CourseGradeService $courseGradeService,
    ) {}

    /**
     * แสดงหน้ารายการรายวิชาทั้งหมด พร้อมฟอร์มเพิ่มรายวิชาและอัปโหลดไฟล์ CSV
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $curriculumYear = $request->string('curriculum_year')->toString();

        return view('admin.courses.index', [
            'courses' => $this->courseService->listCourses($search, $curriculumYear),
            'curriculumYears' => $this->courseService->getCurriculumYears(),
            'search' => $search,
            'curriculumYear' => $curriculumYear,
        ]);
    }

    /**
     * บันทึกรายวิชาใหม่แบบเดี่ยว และส่งผลลัพธ์กลับไปแสดงใน Result Modal
     */
    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $course = $this->courseService->createCourse($request->validated());

        return redirect()
            ->route('admin.courses.index')
            ->with('course_create_result', [
                'status' => 'success',
                'title' => 'เพิ่มรายวิชาสำเร็จ',
                'message' => "เพิ่มรายวิชา {$course->course_code} ({$course->name_th}) เข้าสู่ระบบเรียบร้อยแล้ว",
            ]);
    }

    /**
     * แสดงหน้ารายละเอียดรายวิชา พร้อมเมนูแก้ไข ลบ ผูกทักษะ อาจารย์ผู้สอน และผลการเรียนนักศึกษา
     */
    public function show(Request $request, Course $course): View
    {
        $course->load(['skills', 'instructors', 'courseSkillMaps.skill']);

        $allSkills = Skill::query()
            ->orderBy('code')
            ->get();

        $facultyUsers = User::query()
            ->whereIn('role', ['faculty', 'dept_head'])
            ->where('status', 'active')
            ->orderBy('email')
            ->get();

        $gradeSearch = $request->string('grade_search')->toString();
        $gradeRecords = $this->courseGradeService->listCourseGrades($course, $gradeSearch);
        $filterOptions = $this->courseGradeService->getAvailableFilterOptions();

        return view('admin.courses.show', [
            'course' => $course,
            'allSkills' => $allSkills,
            'facultyUsers' => $facultyUsers,
            'gradeRecords' => $gradeRecords,
            'gradeSearch' => $gradeSearch,
            'availableYears' => $filterOptions['year_levels'],
            'availableSections' => $filterOptions['sections'],
            'allowedGrades' => CourseGradeService::ALLOWED_GRADES,
        ]);
    }

    /**
     * อัปเดตข้อมูลรายวิชา การผูกทักษะ และอาจารย์ผู้สอน พร้อมแสดง Toast แจ้งผล
     */
    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $updated = $this->courseService->updateCourse($course, $request->validated());

        return redirect()
            ->route('admin.courses.show', $updated)
            ->with('toast_success', "อัปเดตข้อมูลรายวิชา {$updated->course_code} เรียบร้อยแล้ว");
    }

    /**
     * ลบรายวิชา (ป้องกันหากมีข้อมูลผลการเรียนนักศึกษาผูกอยู่แล้ว)
     */
    public function destroy(Course $course): RedirectResponse
    {
        $courseCode = $course->course_code;
        $deleted = $this->courseService->deleteCourse($course);

        if (! $deleted) {
            return redirect()
                ->route('admin.courses.show', $course)
                ->with('toast_error', "ไม่สามารถลบรายวิชา {$courseCode} ได้ เนื่องจากมีข้อมูลผลการเรียนนักศึกษาผูกอยู่ในระบบแล้ว");
        }

        return redirect()
            ->route('admin.courses.index')
            ->with('toast_success', "ลบรายวิชา {$courseCode} ออกจากระบบเรียบร้อยแล้ว");
    }

    /**
     * ดาวน์โหลดไฟล์ตัวอย่าง CSV สำหรับนำเข้ารายวิชา
     */
    public function downloadTemplate(): Response
    {
        $content = $this->courseImportService->generateTemplateCsv();

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="course_import_template.csv"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * อ่านไฟล์ CSV และทำ Pre-validation ก่อนส่งเข้าหน้า Preview (Livewire)
     */
    public function preview(CourseImportUploadRequest $request): View|RedirectResponse
    {
        $file = $request->file('file');
        $rows = $this->courseImportService->parseCsv($file);

        if (empty($rows)) {
            return redirect()
                ->route('admin.courses.index')
                ->with('toast_error', 'ไม่พบข้อมูลในไฟล์ CSV หรือไฟล์ว่างเปล่า กรุณาตรวจสอบไฟล์อีกครั้ง');
        }

        $previewData = $this->courseImportService->validateCourseRows($rows);

        $request->session()->put('course_import_preview', [
            'file_name' => $file->getClientOriginalName(),
            'rows' => $previewData['rows'],
            'summary' => $previewData['summary'],
        ]);

        return view('admin.courses.preview', [
            'fileName' => $file->getClientOriginalName(),
        ]);
    }
}
