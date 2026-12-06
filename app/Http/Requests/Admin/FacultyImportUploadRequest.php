<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

/**
 * ตรวจสอบความถูกต้องของไฟล์ CSV สำหรับนำเข้าอาจารย์ (F01)
 */
class FacultyImportUploadRequest extends BaseCsvUploadRequest {}
