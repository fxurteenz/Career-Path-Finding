<?php

use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CourseGradeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacultyController as AdminFacultyController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\JobRoleController;
use App\Http\Controllers\Admin\UserImportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Employer\DashboardController as EmployerDashboardController;
use App\Http\Controllers\Faculty\DashboardController as FacultyDashboardController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // เส้นทางสำหรับนักศึกษาและบุคคลภายนอก (Student & External Learner)
    Route::middleware('role:student,external')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])
            ->name('dashboard');

        // F01: เปลี่ยนรหัสผ่านของนักศึกษาและบุคคลภายนอก
        Route::put('/password', [PasswordController::class, 'update'])
            ->name('password.update');
    });

    // เส้นทางสำหรับอาจารย์ผู้สอน, อาจารย์ที่ปรึกษา และหัวหน้าสาขา (Faculty & Dept Head)
    Route::middleware('role:faculty,dept_head')->prefix('faculty')->name('faculty.')->group(function () {
        Route::get('/dashboard', [FacultyDashboardController::class, 'index'])->name('dashboard');
    });

    // เส้นทางสำหรับผู้ประกอบการ (Employer)
    Route::middleware('role:employer')->prefix('employer')->name('employer.')->group(function () {
        Route::get('/dashboard', [EmployerDashboardController::class, 'index'])->name('dashboard');
    });

    // เส้นทางสำหรับผู้ดูแลระบบ (Admin)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // การจัดการข้อมูลตำแหน่งงานและทักษะ Bloom (F03)
        Route::get('/job-roles', [JobRoleController::class, 'index'])->name('job-roles.index');
        Route::post('/job-roles', [JobRoleController::class, 'store'])->name('job-roles.store');
        Route::put('/job-roles/{jobRole}', [JobRoleController::class, 'update'])->name('job-roles.update');
        Route::delete('/job-roles/{jobRole}', [JobRoleController::class, 'destroy'])->name('job-roles.destroy');
        Route::post('/job-roles/{jobRole}/confirm', [JobRoleController::class, 'confirm'])->name('job-roles.confirm');
        Route::get('/job-roles/{jobRole}/skills', [JobRoleController::class, 'editSkills'])->name('job-roles.skills.edit');
        Route::put('/job-roles/{jobRole}/skills', [JobRoleController::class, 'updateSkills'])->name('job-roles.skills.update');
        Route::get('/bloom-skills', [JobRoleController::class, 'catalogSkills'])->name('bloom-skills.index');
        Route::post('/bloom-skills', [JobRoleController::class, 'storeCatalogSkill'])->name('bloom-skills.store');
        Route::get('/bloom-skills/{skill}', fn () => redirect()->route('admin.bloom-skills.index'));
        Route::get('/bloom-skills/{skill}/edit', [JobRoleController::class, 'editCatalogSkill'])
            ->missing(fn () => redirect()->route('admin.bloom-skills.index')->with('error', 'ไม่พบทักษะในคลัง Bloom'))
            ->name('bloom-skills.edit');
        Route::put('/bloom-skills/{skill}', [JobRoleController::class, 'updateCatalogSkill'])->name('bloom-skills.update');
        Route::delete('/bloom-skills/{skill}', [JobRoleController::class, 'destroyCatalogSkill'])
            ->missing(fn () => redirect()->route('admin.bloom-skills.index')->with('error', 'ไม่พบทักษะในคลัง Bloom'))
            ->name('bloom-skills.destroy');
        Route::get('/job-roles/{jobRole}/catalog-skills', [JobRoleController::class, 'catalogSkills'])->name('job-roles.catalog-skills.index');
        Route::post('/job-roles/{jobRole}/catalog-skills', [JobRoleController::class, 'storeCatalogSkill'])->name('job-roles.catalog-skills.store');

        // การนำเข้าบัญชีผู้ใช้ CSV (F01)
        Route::get('/users/import', [UserImportController::class, 'index'])->name('users.import');
        Route::get('/users/import/template/{type}', [UserImportController::class, 'downloadTemplate'])->name('users.import.template');
        Route::post('/users/import/preview', [UserImportController::class, 'preview'])->name('users.import.preview');
        Route::post('/users/import/confirm', [UserImportController::class, 'confirm'])->name('users.import.confirm');

        // หมวดหมู่จัดการข้อมูลนักศึกษา (F01)
        Route::get('/students', [AdminStudentController::class, 'index'])->name('students.index');
        Route::get('/students/import', [AdminStudentController::class, 'import'])->name('students.import');
        Route::get('/students/import/template', [AdminStudentController::class, 'downloadTemplate'])->name('students.import.template');
        Route::post('/students/import/preview', [AdminStudentController::class, 'preview'])->name('students.import.preview');
        Route::post('/students/import/confirm', [AdminStudentController::class, 'confirm'])->name('students.import.confirm');
        Route::post('/students/bulk-assign-advisor', [AdminStudentController::class, 'bulkAssignAdvisor'])->name('students.bulk-assign-advisor');
        Route::put('/students/{student}', [AdminStudentController::class, 'update'])->whereNumber('student')->name('students.update');
        Route::delete('/students/{student}', [AdminStudentController::class, 'destroy'])->whereNumber('student')->name('students.destroy');
        Route::get('/students/{student}/history', [AdminStudentController::class, 'history'])->whereNumber('student')->name('students.history');
        Route::post('/students/{student}/rollback', [AdminStudentController::class, 'rollback'])->whereNumber('student')->name('students.rollback');

        // หมวดหมู่จัดการข้อมูลอาจารย์ (F01)
        Route::get('/faculty', [AdminFacultyController::class, 'index'])->name('faculty.index');
        Route::get('/faculty/import', [AdminFacultyController::class, 'import'])->name('faculty.import');
        Route::get('/faculty/import/template', [AdminFacultyController::class, 'downloadTemplate'])->name('faculty.import.template');
        Route::post('/faculty/import/preview', [AdminFacultyController::class, 'preview'])->name('faculty.import.preview');
        Route::post('/faculty/import/confirm', [AdminFacultyController::class, 'confirm'])->name('faculty.import.confirm');
        Route::get('/faculty/{faculty}', [AdminFacultyController::class, 'show'])->whereNumber('faculty')->name('faculty.show');
        Route::put('/faculty/{faculty}', [AdminFacultyController::class, 'update'])->whereNumber('faculty')->name('faculty.update');
        Route::delete('/faculty/{faculty}', [AdminFacultyController::class, 'destroy'])->whereNumber('faculty')->name('faculty.destroy');
        Route::get('/faculty/{faculty}/history', [AdminFacultyController::class, 'history'])->whereNumber('faculty')->name('faculty.history');
        Route::post('/faculty/{faculty}/rollback', [AdminFacultyController::class, 'rollback'])->whereNumber('faculty')->name('faculty.rollback');
        Route::get('/faculty/{faculty}/advisees/candidates', [AdminFacultyController::class, 'candidateAdvisees'])->whereNumber('faculty')->name('faculty.advisees.candidates');
        Route::post('/faculty/{faculty}/advisees/add', [AdminFacultyController::class, 'addAdvisees'])->whereNumber('faculty')->name('faculty.advisees.add');
        Route::post('/faculty/{faculty}/advisees/manage', [AdminFacultyController::class, 'manageAdvisees'])->whereNumber('faculty')->name('faculty.advisees.manage');
        Route::get('/faculty/{faculty}/courses/candidates', [AdminFacultyController::class, 'candidateCourses'])->whereNumber('faculty')->name('faculty.courses.candidates');
        Route::post('/faculty/{faculty}/courses/add', [AdminFacultyController::class, 'addCourses'])->whereNumber('faculty')->name('faculty.courses.add');
        Route::post('/faculty/{faculty}/courses/remove', [AdminFacultyController::class, 'removeCourses'])->whereNumber('faculty')->name('faculty.courses.remove');

        // การจัดการและนำเข้ารายวิชา CSV (F04)
        Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
        Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/template', [CourseController::class, 'downloadTemplate'])->name('courses.template');
        Route::post('/courses/import/preview', [CourseController::class, 'preview'])->name('courses.import.preview');
        Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
        Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

        // การนำเข้าและจัดการผลการเรียนรายวิชา (F04)
        Route::get('/courses/{course}/grades/template', [CourseGradeController::class, 'downloadTemplate'])->name('courses.grades.template');
        Route::post('/courses/{course}/grades/import/preview', [CourseGradeController::class, 'preview'])->name('courses.grades.preview');
        Route::put('/courses/{course}/grades/{gradeRecord}', [CourseGradeController::class, 'update'])->name('courses.grades.update');
        Route::delete('/courses/{course}/grades/{gradeRecord}', [CourseGradeController::class, 'destroy'])->name('courses.grades.destroy');
    });
});
