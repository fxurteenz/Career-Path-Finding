<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

/**
 * ตรวจสอบความถูกต้องของไฟล์ CSV สำหรับนำเข้านักศึกษา (F01)
 */
class StudentImportUploadRequest extends BaseCsvUploadRequest {}
