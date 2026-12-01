<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\EmployerProfile;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegistrationService
{
    /**
     * ลงทะเบียนผู้ใช้งานใหม่พร้อมสร้างโปรไฟล์ตามบทบาท
     *
     * @param  array<string, mixed>  $data
     */
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            // 1. สร้างบัญชีผู้ใช้หลักในตาราง users
            $fullName = trim($data['first_name'].' '.$data['last_name']);
            $user = User::create([
                'name' => $fullName,
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'status' => 'active',
            ]);

            // 2. แยกสร้างโปรไฟล์ตามประเภทบัญชี
            if ($user->role === 'employer') {
                EmployerProfile::create([
                    'user_id' => $user->id,
                    'company_name' => $data['company_name'] ?? 'ไม่ระบุ',
                    'contact_person' => $fullName,
                    'contact_phone' => $data['contact_phone'] ?? '-',
                    'business_type' => 'ทั่วไป',
                ]);
            } else {
                // กรณีบุคคลภายนอก (external) ผูกกับ student_profiles
                StudentProfile::create([
                    'user_id' => $user->id,
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'opt_in_employer' => true,
                ]);
            }

            return $user;
        });
    }
}
