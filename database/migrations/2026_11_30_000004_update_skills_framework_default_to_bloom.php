<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * เปลี่ยนค่าเริ่มต้นของ skills.framework จาก SFIA 9 เป็น Bloom ตาม SRS v1.1
     */
    public function up(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            $table->string('framework', 20)->default('Bloom')->change();
        });

        DB::table('skills')
            ->where('framework', 'SFIA 9')
            ->update(['framework' => 'Bloom']);
    }

    /**
     * ย้อนกลับค่าเริ่มต้นของ skills.framework เป็น SFIA 9
     */
    public function down(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            $table->string('framework', 20)->default('SFIA 9')->change();
        });

        DB::table('skills')
            ->where('framework', 'Bloom')
            ->update(['framework' => 'SFIA 9']);
    }
};
