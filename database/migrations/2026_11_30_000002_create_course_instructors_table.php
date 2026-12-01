<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * สร้างตารางเชื่อมโยงรายวิชากับอาจารย์ผู้สอน (F02, F04)
     */
    public function up(): void
    {
        Schema::create('course_instructors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['course_id', 'instructor_id']);
        });
    }

    /**
     * ลบตาราง course_instructors
     */
    public function down(): void
    {
        Schema::dropIfExists('course_instructors');
    }
};
