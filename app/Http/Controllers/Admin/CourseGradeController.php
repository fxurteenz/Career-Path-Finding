<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GradeImportUploadRequest;
use App\Http\Requests\Admin\UpdateCourseGradeRequest;
use App\Models\Course;
use App\Models\StudentGradeRecord;
use App\Services\CourseGradeService;
use App\Services\GradeImportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * ควบคุมการนำเข้าผลการเรียนประจำภาคเรียนและการจัดการเกรดรายบุคคลภายในรายวิชา (F04)
 */
class CourseGradeController extends Controller
{
    public function __construct(
        private readonly CourseGradeService $courseGradeService,
        private readonly GradeImportService $gradeImportService,
    ) {}

    /**
     * ดาวน์โหลดไฟล์ CSV รายชื่อนักศึกษาที่ยังไม่มีเกรดในรายวิชานี้
     */
    public function downloadTemplate(Request $request, Course $course): Response
    {
        $yearLevelRaw = $request->query('year_level');
        $yearLevel = is_numeric($yearLevelRaw) ? (int) $yearLevelRaw : null;
        $section = $request->string('section')->toString();

        $content = $this->gradeImportService->generateUngradedStudentsCsv(
            $course,
            $yearLevel,
            $section !== '' ? $section : null
        );

        $filename = "grades_template_{$course->course_code}.csv";

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * อ่านไฟล์ CSV ผลการเรียนและทำ Pre-validation ก่อนเข้าสู่หน้า Preview (Livewire)
     */
    public function preview(GradeImportUploadRequest $request, Course $course): View|RedirectResponse
    {
        $file = $request->file('file');
        $rows = $this->gradeImportService->parseCsv($file);

        if (empty($rows)) {
            return redirect()
                ->route('admin.courses.show', $course)
                ->with('toast_error', 'ไม่พบข้อมูลในไฟล์ CSV หรือไฟล์ว่างเปล่า กรุณาตรวจสอบไฟล์อีกครั้ง');
        }

        $previewData = $this->gradeImportService->validateGradeRows($course, $rows);
        $semester = (int) $request->input('semester');
        $academicYear = trim((string) $request->input('academic_year'));

        $request->session()->put('grade_import_preview', [
            'course_id' => $course->id,
            'semester' => $semester,
            'academic_year' => $academicYear,
            'file_name' => $file->getClientOriginalName(),
            'rows' => $previewData['rows'],
            'summary' => $previewData['summary'],
        ]);

        return view('admin.courses.grades-preview', [
            'course' => $course,
            'semester' => $semester,
            'academicYear' => $academicYear,
            'fileName' => $file->getClientOriginalName(),
        ]);
    }

    /**
     * แก้ไขเกรดของนักศึกษารายบุคคลในรายวิชานี้
     */
    public function update(UpdateCourseGradeRequest $request, Course $course, StudentGradeRecord $gradeRecord): RedirectResponse
    {
        if ($gradeRecord->course_id !== $course->id) {
            abort(404);
        }

        $gradeRecord->loadMissing('student');
        $oldGrade = $gradeRecord->grade;
        $updated = $this->courseGradeService->updateGrade($gradeRecord, (string) $request->validated('grade'));
        $studentName = trim(($gradeRecord->student?->first_name ?? '').' '.($gradeRecord->student?->last_name ?? ''));

        $message = $oldGrade !== $updated->grade
            ? "อัปเดตเกรดของ {$studentName} เป็น {$updated->grade} เรียบร้อยแล้ว (สถานะ: รอยืนยัน)"
            : "บันทึกข้อมูลเกรดของ {$studentName} เรียบร้อยแล้ว";

        return redirect()
            ->route('admin.courses.show', $course)
            ->with('toast_success', $message);
    }

    /**
     * ลบประวัติผลการเรียนของนักศึกษาออกจากรายวิชานี้ (กรณีนำเข้าผิดคน)
     */
    public function destroy(Course $course, StudentGradeRecord $gradeRecord): RedirectResponse
    {
        if ($gradeRecord->course_id !== $course->id) {
            abort(404);
        }

        $gradeRecord->loadMissing('student');
        $studentName = trim(($gradeRecord->student?->first_name ?? '').' '.($gradeRecord->student?->last_name ?? ''));

        $this->courseGradeService->deleteGrade($gradeRecord);

        return redirect()
            ->route('admin.courses.show', $course)
            ->with('toast_success', "ลบข้อมูลผลการเรียนของ {$studentName} ออกจากวิชา {$course->course_code} เรียบร้อยแล้ว");
    }
}
