<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class PasswordService
{
    /**
     * เปลี่ยนรหัสผ่านและยกเลิกโทเคนจดจำการเข้าสู่ระบบเดิม
     */
    public function update(User $user, string $password): void
    {
        // User Model มี password => hashed จึงแฮชก่อนบันทึกอัตโนมัติ
        $user->password = $password;
        $user->setRememberToken(Str::random(60));
        $user->save();
    }
}
