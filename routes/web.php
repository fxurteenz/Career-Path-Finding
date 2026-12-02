<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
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

        // การนำเข้าบัญชีผู้ใช้ CSV (F01)
        Route::get('/users/import', [UserImportController::class, 'index'])->name('users.import');
        Route::get('/users/import/template/{type}', [UserImportController::class, 'downloadTemplate'])->name('users.import.template');
        Route::post('/users/import/preview', [UserImportController::class, 'preview'])->name('users.import.preview');
        Route::post('/users/import/confirm', [UserImportController::class, 'confirm'])->name('users.import.confirm');
    });
});
