<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * ข้อมูลรายวิชาในหลักสูตร
 */
class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_code',
        'name_th',
        'name_en',
        'credit',
        'prerequisites',
        'curriculum_year',
    ];

    protected function casts(): array
    {
        return [
            'credit' => 'integer',
            'prerequisites' => 'array',
        ];
    }

    /**
     * การจับคู่รายวิชากับทักษะ IT (Bloom)
     */
    public function courseSkillMaps(): HasMany
    {
        return $this->hasMany(CourseSkillMap::class, 'course_id');
    }

    /**
     * ทักษะ IT ที่เกี่ยวข้องกับรายวิชานี้
     */
    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'course_skill_maps', 'course_id', 'skill_id')
            ->withPivot(['level_cap', 'grade_config'])
            ->withTimestamps();
    }

    /**
     * อาจารย์ผู้สอนที่รับผิดชอบรายวิชานี้ (F02, F04)
     */
    public function instructors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_instructors', 'course_id', 'instructor_id')
            ->withTimestamps();
    }

    /**
     * ประวัติผลการเรียนของนักศึกษาในวิชานี้
     */
    public function gradeRecords(): HasMany
    {
        return $this->hasMany(StudentGradeRecord::class, 'course_id');
    }
}
