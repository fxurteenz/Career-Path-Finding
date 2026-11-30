<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\JobRole;
use App\Models\RoleSkill;
use App\Models\Skill;
use App\Models\SkillLevel;
use Illuminate\Database\Seeder;

/**
 * Seeder สำหรับแค็ตตาล็อกทักษะ Custom IT Competency (กรอบ Bloom's Taxonomy 1–4) และ 5 ตำแหน่งงานตั้งต้น
 */
class RoleAndSkillSeeder extends Seeder
{
    public function run(): void
    {
        // แปลงรหัสทักษะเดิม (SFIA) เป็นรหัสภายในใหม่หากมีข้อมูลเก่าค้างอยู่
        $legacyCodeMap = [
            'PROG' => 'IT-PROG',
            'TEST' => 'IT-TEST',
            'DBDS' => 'IT-DBDS',
            'DATM' => 'IT-DATM',
            'PORT' => 'IT-PORT',
            'DESN' => 'IT-DESN',
        ];
        foreach ($legacyCodeMap as $oldCode => $newCode) {
            if (Skill::where('code', $oldCode)->exists() && ! Skill::where('code', $newCode)->exists()) {
                Skill::where('code', $oldCode)->update(['code' => $newCode, 'framework' => 'Bloom']);
            }
        }

        // 1. เพิ่มทักษะ Custom IT Competency และคำอธิบายระดับ Bloom 1–4
        $skillsData = [
            [
                'code' => 'IT-PROG',
                'name_th' => 'การพัฒนาซอฟต์แวร์ / การเขียนโปรแกรม',
                'name_en' => 'Software Development',
                'category' => 'Development and implementation',
                'description_th' => 'การออกแบบ เขียนโค้ด ทดสอบ และแก้ไขข้อผิดพลาดของโปรแกรมและแอปพลิเคชัน',
                'levels' => [
                    1 => 'Remember: จดจำไวยากรณ์ภาษาโปรแกรม โครงสร้างควบคุม และชนิดข้อมูลพื้นฐานได้',
                    2 => 'Understand: เข้าใจตรรกะการทำงานของโปรแกรม อธิบายโค้ด และแก้ไขข้อผิดพลาดเบื้องต้นตามคำแนะนำได้',
                    3 => 'Apply: ประยุกต์ใช้ภาษาโปรแกรมและเฟรมเวิร์กในการพัฒนาและทดสอบแอปพลิเคชันที่ซับซ้อนได้จริง',
                    4 => 'Analyze: วิเคราะห์โครงสร้างโค้ด ตรวจหาคอขวดด้านประสิทธิภาพ และออกแบบสถาปัตยกรรมซอฟต์แวร์ได้',
                ],
                'recommended_activities' => [
                    3 => [
                        ['title' => 'พัฒนาโครงงานเว็บหรือแอปพลิเคชันแบบ Full-stack (GitHub Repository)', 'type' => 'project'],
                        ['title' => 'เข้าร่วมการแข่งขัน Hackathon หรือ Coding Challenge', 'type' => 'competition'],
                    ],
                    4 => [
                        ['title' => 'ออกแบบและทำ Code Review ระบบขนาดกลางในโครงการสหกิจศึกษา/Capstone', 'type' => 'project'],
                    ],
                ],
            ],
            [
                'code' => 'IT-TEST',
                'name_th' => 'การทดสอบซอฟต์แวร์',
                'name_en' => 'Software Testing',
                'category' => 'Development and implementation',
                'description_th' => 'การวางแผน ออกแบบ ดำเนินการ และรายงานผลการทดสอบซอฟต์แวร์เพื่อประกันคุณภาพ',
                'levels' => [
                    1 => 'Remember: จดจำหลักการทดสอบซอฟต์แวร์ ประเภทการทดสอบ และขั้นตอนการรายงานบั๊กได้',
                    2 => 'Understand: เข้าใจข้อกำหนดระบบ สามารถเขียน Test Case พื้นฐานและทดสอบตามขั้นตอนได้',
                    3 => 'Apply: ประยุกต์ใช้เครื่องมือทดสอบอัตโนมัติ (Automated Test) และสร้างชุดทดสอบครอบคลุมระบบจริงได้',
                    4 => 'Analyze: วิเคราะห์ความเสี่ยงเชิงคุณภาพ วางกลยุทธ์การทดสอบ และประเมินความครอบคลุมของระบบได้',
                ],
                'recommended_activities' => [
                    3 => [
                        ['title' => 'เขียนชุดทดสอบ Automated Test (PHPUnit / Playwright / Cypress) ในโครงงาน', 'type' => 'project'],
                        ['title' => 'สอบใบรับรอง ISTQB Certified Tester Foundation Level (CTFL)', 'type' => 'certification'],
                    ],
                    4 => [
                        ['title' => 'จัดทำแผนประกันคุณภาพ (QA Test Plan) และวิเคราะห์ Defect Metrics ของระบบจริง', 'type' => 'project'],
                    ],
                ],
            ],
            [
                'code' => 'IT-DBDS',
                'name_th' => 'การออกแบบฐานข้อมูล',
                'name_en' => 'Database Design',
                'category' => 'Development and implementation',
                'description_th' => 'การวิเคราะห์ ออกแบบ และปรับแต่งโครงสร้างฐานข้อมูลเชิงสัมพันธ์และแบบจำลองข้อมูล',
                'levels' => [
                    1 => 'Remember: จดจำคำสั่ง SQL พื้นฐานและแนวคิดตาราง คีย์หลัก และคีย์นอกได้',
                    2 => 'Understand: เข้าใจการทำ Normalization และเขียนคำสั่ง Query เชื่อมตารางตามแบบจำลองข้อมูลได้',
                    3 => 'Apply: ประยุกต์ออกแบบ ER Diagram สร้างฐานข้อมูลจริง และปรับแต่ง Index เพื่อเพิ่มความเร็วได้',
                    4 => 'Analyze: วิเคราะห์ Query Execution Plan ออกแบบฐานข้อมูลขนาดใหญ่และรองรับความพร้อมใช้งานสูงได้',
                ],
                'recommended_activities' => [
                    3 => [
                        ['title' => 'ออกแบบฐานข้อมูลเชิงสัมพันธ์และทำ Migration จริงสำหรับระบบสารสนเทศ', 'type' => 'project'],
                    ],
                    4 => [
                        ['title' => 'อบรม Database Performance Tuning หรือสอบใบรับรองด้านฐานข้อมูล (MySQL / PostgreSQL)', 'type' => 'certification'],
                    ],
                ],
            ],
            [
                'code' => 'IT-DATM',
                'name_th' => 'การจัดการและการวิเคราะห์ข้อมูล',
                'name_en' => 'Data Management & Analytics',
                'category' => 'Data and analytics',
                'description_th' => 'การจัดเก็บ ประมวลผล ทำความสะอาด วิเคราะห์ และนำเสนอข้อมูลเชิงลึก',
                'levels' => [
                    1 => 'Remember: จดจำประเภทข้อมูล เครื่องมือวิเคราะห์ และขั้นตอนพื้นฐานของวงจรชีวิตข้อมูลได้',
                    2 => 'Understand: เข้าใจวิธีการทำความสะอาดข้อมูล (Data Cleaning) และสรุปสถิติเชิงพรรณนาได้',
                    3 => 'Apply: ประยุกต์สร้าง Data Pipeline วิเคราะห์ข้อมูล และสร้าง Dashboard แสดงผลเชิงลึกได้จริง',
                    4 => 'Analyze: วิเคราะห์แนวโน้มเชิงลึก ค้นหาความสัมพันธ์ซับซ้อน และวางกรอบธรรมาภิบาลข้อมูลได้',
                ],
                'recommended_activities' => [
                    3 => [
                        ['title' => 'สร้าง Dashboard วิเคราะห์ข้อมูลจริงด้วย Python / Power BI / Looker Studio', 'type' => 'project'],
                        ['title' => 'อบรม Google Data Analytics Professional Certificate', 'type' => 'certification'],
                    ],
                    4 => [
                        ['title' => 'โครงงานวิเคราะห์ข้อมูลขนาดใหญ่และสรุปข้อเสนอแนะเชิงธุรกิจ', 'type' => 'project'],
                    ],
                ],
            ],
            [
                'code' => 'IT-PORT',
                'name_th' => 'การส่งมอบและปรับใช้ระบบ (Release & Deployment)',
                'name_en' => 'Release and Deployment',
                'category' => 'Delivery and operation',
                'description_th' => 'การบริหารจัดการขั้นตอนการสร้าง ติดตั้ง และส่งมอบระบบเข้าสู่สภาพแวดล้อมการใช้งานจริง',
                'levels' => [
                    1 => 'Remember: จดจำแนวคิด Version Control, Container และขั้นตอนการ Deploy พื้นฐานได้',
                    2 => 'Understand: เข้าใจการทำงานของ Git Workflow และสามารถ Deploy ระบบบนสภาพแวดล้อมทดสอบตามคู่มือได้',
                    3 => 'Apply: ประยุกต์สร้าง Docker Container และตั้งค่า CI/CD Pipeline เพื่อ Deploy อัตโนมัติได้จริง',
                    4 => 'Analyze: วิเคราะห์ปัญหา Production ออกแบบโครงสร้าง Cloud ที่ยืดหยุ่น และวางแผน Rollback ได้',
                ],
                'recommended_activities' => [
                    3 => [
                        ['title' => 'ตั้งค่า GitHub Actions CI/CD และ Docker Compose สำหรับโครงงานซอฟต์แวร์', 'type' => 'project'],
                        ['title' => 'สอบใบรับรอง AWS Certified Cloud Practitioner หรือ Docker Fundamentals', 'type' => 'certification'],
                    ],
                    4 => [
                        ['title' => 'ออกแบบสถาปัตยกรรม Cloud Deployment พร้อมระบบ Monitoring และ Auto-scaling', 'type' => 'project'],
                    ],
                ],
            ],
            [
                'code' => 'IT-DESN',
                'name_th' => 'การออกแบบระบบ (Systems Design)',
                'name_en' => 'Systems Design',
                'category' => 'Development and implementation',
                'description_th' => 'การกำหนดสถาปัตยกรรมระบบ โครงสร้างส่วนประกอบ และส่วนต่อประสานโปรแกรมประยุกต์',
                'levels' => [
                    1 => 'Remember: จดจำองค์ประกอบสถาปัตยกรรมซอฟต์แวร์และสัญลักษณ์ไดอะแกรมพื้นฐานได้',
                    2 => 'Understand: เข้าใจความเชื่อมโยงระหว่าง Frontend, Backend, API และฐานข้อมูลในระบบย่อยได้',
                    3 => 'Apply: ประยุกต์ออกแบบ UI/UX, Wireframe และ RESTful API Architecture ให้รองรับความต้องการจริงได้',
                    4 => 'Analyze: วิเคราะห์ข้อดี-ข้อเสียของสถาปัตยกรรมระบบ (Trade-offs) และกำหนดมาตรฐานการออกแบบได้',
                ],
                'recommended_activities' => [
                    3 => [
                        ['title' => 'ออกแบบ System Architecture, UX/UI Prototype และ OpenAPI Spec สำหรับโครงงาน', 'type' => 'project'],
                    ],
                    4 => [
                        ['title' => 'วิเคราะห์และปรับปรุงสถาปัตยกรรมระบบเดิมให้รองรับผู้ใช้งานจำนวนมาก', 'type' => 'project'],
                    ],
                ],
            ],
        ];

        $skillModels = [];
        foreach ($skillsData as $s) {
            $skill = Skill::updateOrCreate(
                ['code' => $s['code']],
                [
                    'framework' => 'Bloom',
                    'name_th' => $s['name_th'],
                    'name_en' => $s['name_en'],
                    'category' => $s['category'],
                    'description_th' => $s['description_th'],
                ]
            );
            $skillModels[$s['code']] = $skill;

            foreach ($s['levels'] as $lvl => $desc) {
                SkillLevel::updateOrCreate(
                    [
                        'skill_id' => $skill->id,
                        'level' => $lvl,
                    ],
                    [
                        'descriptor_th' => $desc,
                        'recommended_activities' => $s['recommended_activities'][$lvl] ?? null,
                    ]
                );
            }
        }

        // 2. เพิ่ม 5 ตำแหน่งงานตั้งต้นและเชื่อมโยงทักษะที่ต้องการ
        $rolesData = [
            [
                'title_th' => 'นักพัฒนาเว็บส่วนหน้า',
                'title_en' => 'Frontend Developer',
                'description_th' => 'พัฒนาและปรับแต่งส่วนประสานงานผู้ใช้เว็บแอปพลิเคชัน (UI/UX) ให้ตอบสนองรวดเร็ว สวยงาม และรองรับทุกอุปกรณ์',
                'skills' => [
                    ['code' => 'IT-PROG', 'level' => 2, 'importance' => 5, 'type' => 'must_have'],
                    ['code' => 'IT-DESN', 'level' => 2, 'importance' => 4, 'type' => 'must_have'],
                    ['code' => 'IT-TEST', 'level' => 1, 'importance' => 3, 'type' => 'nice_to_have'],
                ],
            ],
            [
                'title_th' => 'นักพัฒนาเว็บส่วนหลังและฟูลสแตก',
                'title_en' => 'Backend/Full-stack Developer',
                'description_th' => 'ออกแบบและพัฒนาตรรกะเบื้องหลัง ระบบฐานข้อมูล และ API ที่มีประสิทธิภาพ ปลอดภัย และเชื่อมต่อกับระบบภายนอกได้',
                'skills' => [
                    ['code' => 'IT-PROG', 'level' => 3, 'importance' => 5, 'type' => 'must_have'],
                    ['code' => 'IT-DBDS', 'level' => 2, 'importance' => 5, 'type' => 'must_have'],
                    ['code' => 'IT-TEST', 'level' => 2, 'importance' => 4, 'type' => 'must_have'],
                    ['code' => 'IT-PORT', 'level' => 2, 'importance' => 3, 'type' => 'nice_to_have'],
                ],
            ],
            [
                'title_th' => 'นักวิเคราะห์ข้อมูล',
                'title_en' => 'Data Analyst',
                'description_th' => 'รวบรวม ตรวจสอบ ทำความสะอาด และวิเคราะห์ข้อมูลธุรกิจเพื่อสร้างภาพการแสดงผลและข้อมูลเชิงลึกประกอบการตัดสินใจ',
                'skills' => [
                    ['code' => 'IT-DATM', 'level' => 3, 'importance' => 5, 'type' => 'must_have'],
                    ['code' => 'IT-DBDS', 'level' => 2, 'importance' => 4, 'type' => 'must_have'],
                    ['code' => 'IT-PROG', 'level' => 2, 'importance' => 3, 'type' => 'nice_to_have'],
                ],
            ],
            [
                'title_th' => 'ผู้ทดสอบและประกันคุณภาพซอฟต์แวร์',
                'title_en' => 'Software QA/Tester',
                'description_th' => 'วางแผนการทดสอบ ออกแบบชุดทดสอบ ดำเนินการทดสอบทั้งแบบอัตโนมัติและกำหนดเอง เพื่อให้มั่นใจในคุณภาพซอฟต์แวร์',
                'skills' => [
                    ['code' => 'IT-TEST', 'level' => 3, 'importance' => 5, 'type' => 'must_have'],
                    ['code' => 'IT-PROG', 'level' => 2, 'importance' => 4, 'type' => 'must_have'],
                    ['code' => 'IT-PORT', 'level' => 1, 'importance' => 3, 'type' => 'nice_to_have'],
                ],
            ],
            [
                'title_th' => 'วิศวกรระบบคลาวด์และเดฟออปส์',
                'title_en' => 'DevOps/Cloud Engineer',
                'description_th' => 'ออกแบบและดูแลระบบ CI/CD โครงสร้างพื้นฐานคลาวด์ ความมั่นคงปลอดภัย และการปรับใช้ระบบให้มีความพร้อมใช้งานสูง',
                'skills' => [
                    ['code' => 'IT-PORT', 'level' => 3, 'importance' => 5, 'type' => 'must_have'],
                    ['code' => 'IT-PROG', 'level' => 2, 'importance' => 4, 'type' => 'must_have'],
                    ['code' => 'IT-DBDS', 'level' => 2, 'importance' => 3, 'type' => 'nice_to_have'],
                ],
            ],
        ];

        foreach ($rolesData as $r) {
            $role = JobRole::updateOrCreate(
                ['title_en' => $r['title_en']],
                [
                    'title_th' => $r['title_th'],
                    'description_th' => $r['description_th'],
                    'status' => 'active',
                    'is_initial_seed' => true,
                ]
            );

            foreach ($r['skills'] as $rs) {
                if (isset($skillModels[$rs['code']])) {
                    RoleSkill::updateOrCreate(
                        [
                            'role_id' => $role->id,
                            'skill_id' => $skillModels[$rs['code']]->id,
                        ],
                        [
                            'required_level' => $rs['level'],
                            'importance' => $rs['importance'],
                            'type' => $rs['type'],
                        ]
                    );
                }
            }
        }
    }
}
