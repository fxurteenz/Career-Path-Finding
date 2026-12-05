<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * เพิ่มคอลัมน์ section (หมู่เรียน) ในตาราง student_profiles เพื่อรองรับการนำเข้าและกรองรายชื่อนักศึกษา (F01)
     */
    public function up(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->string('section', 50)
                ->nullable()
                ->index()
                ->after('year_level');
        });
    }

    /**
     * ย้อนกลับการเพิ่มคอลัมน์ section
     */
    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropIndex(['section']);
            $table->dropColumn('section');
        });
    }
};
