<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * เพิ่มคอลัมน์ recommended_activities สำหรับแนะนำกิจกรรมเสริมใน Roadmap แทร็ก 2 (F08)
     */
    public function up(): void
    {
        Schema::table('skill_levels', function (Blueprint $table) {
            $table->json('recommended_activities')->nullable()->after('descriptor_th');
        });
    }

    /**
     * ย้อนกลับการเพิ่มคอลัมน์ recommended_activities
     */
    public function down(): void
    {
        Schema::table('skill_levels', function (Blueprint $table) {
            $table->dropColumn('recommended_activities');
        });
    }
};
