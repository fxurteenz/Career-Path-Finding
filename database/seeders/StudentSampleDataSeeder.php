<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Skill;
use App\Models\StudentActivityRecord;
use App\Models\StudentSkill;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder ข้อมูลทักษะและกิจกรรมจำลองสำหรับทดสอบ RPG Dashboard (สมชาย และ วิชัย)
 */
class StudentSampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $skillsByCode = Skill::whereIn('code', [
            'IT-PROG',
            'IT-DESN',
            'IT-DBDS',
            'IT-DATM',
            'IT-TEST',
            'IT-PORT',
        ])->get()->keyBy('code');

        if ($skillsByCode->isEmpty()) {
            return;
        }

        // 1. ข้อมูลตัวอย่างของ สมชาย สายชล (Student - Verified)
        $somchaiProfile = User::where('email', 'somchai.s@mail.kmutt.ac.th')
            ->first()
            ?->studentProfile;

        if ($somchaiProfile) {
            $somchaiStats = [
                'IT-PROG' => ['level' => 3, 'verified' => true],
                'IT-DESN' => ['level' => 2, 'verified' => true],
                'IT-DBDS' => ['level' => 2, 'verified' => true],
                'IT-DATM' => ['level' => 1, 'verified' => true],
                'IT-TEST' => ['level' => 2, 'verified' => true],
                'IT-PORT' => ['level' => 1, 'verified' => true],
            ];

            foreach ($somchaiStats as $code => $stat) {
                if (isset($skillsByCode[$code])) {
                    StudentSkill::updateOrCreate(
                        [
                            'student_id' => $somchaiProfile->id,
                            'skill_id' => $skillsByCode[$code]->id,
                        ],
                        [
                            'level' => $stat['level'],
                            'is_verified' => $stat['verified'],
                            'derived_from' => ['sample_seed' => true],
                        ]
                    );
                }
            }

            StudentActivityRecord::updateOrCreate(
                [
                    'student_id' => $somchaiProfile->id,
                    'title' => 'ระบบจองห้องประชุมออนไลน์ (Full-stack Project)',
                ],
                [
                    'activity_type' => 'project',
                    'role_description' => 'Backend & API Developer พัฒนาระบบ Laravel + MySQL',
                    'activity_date' => '2026-09-15',
                    'external_url' => 'https://github.com/somchai/meet-app',
                    'status' => 'verified',
                ]
            );

            StudentActivityRecord::updateOrCreate(
                [
                    'student_id' => $somchaiProfile->id,
                    'title' => 'การแข่งขันพัฒนาซอฟต์แวร์ Hackathon ประจำปี',
                ],
                [
                    'activity_type' => 'competition',
                    'role_description' => 'ออกแบบฐานข้อมูลและระบบแจ้งเตือนอัตโนมัติ',
                    'activity_date' => '2026-11-10',
                    'external_url' => 'https://github.com/somchai/hackathon-2026',
                    'status' => 'pending',
                ]
            );
        }

        // 2. ข้อมูลตัวอย่างของ วิชัย มั่นคง (External Learner - Self-declared)
        $wichaiProfile = User::where('email', 'external.wichai@gmail.com')
            ->first()
            ?->studentProfile;

        if ($wichaiProfile) {
            $wichaiStats = [
                'IT-PROG' => ['level' => 2, 'verified' => false],
                'IT-DESN' => ['level' => 1, 'verified' => false],
                'IT-DBDS' => ['level' => 2, 'verified' => false],
                'IT-DATM' => ['level' => 3, 'verified' => false],
                'IT-TEST' => ['level' => 1, 'verified' => false],
                'IT-PORT' => ['level' => 1, 'verified' => false],
            ];

            foreach ($wichaiStats as $code => $stat) {
                if (isset($skillsByCode[$code])) {
                    StudentSkill::updateOrCreate(
                        [
                            'student_id' => $wichaiProfile->id,
                            'skill_id' => $skillsByCode[$code]->id,
                        ],
                        [
                            'level' => $stat['level'],
                            'is_verified' => $stat['verified'],
                            'derived_from' => ['self_declared' => true],
                        ]
                    );
                }
            }

            StudentActivityRecord::updateOrCreate(
                [
                    'student_id' => $wichaiProfile->id,
                    'title' => 'Google Data Analytics Portfolio Dashboard',
                ],
                [
                    'activity_type' => 'certification',
                    'role_description' => 'วิเคราะห์ข้อมูลยอดขายและสร้าง Interactive Dashboard',
                    'activity_date' => '2026-10-05',
                    'external_url' => 'https://github.com/wichai/data-portfolio',
                    'status' => 'pending',
                ]
            );
        }
    }
}
