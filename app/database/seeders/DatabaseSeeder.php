<?php

namespace Database\Seeders;

// 1. เพิ่มบรรทัด use เพื่อเรียกใช้ Model
use App\Models\User;
use App\Models\Role;
use App\Models\Status;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 2. เรียก StatusSeeder ที่เราเพิ่งสร้าง (เพื่อให้มี Status 1, 2 ก่อน)
        $this->call([
            StatusSeeder::class,
        ]);

        // 3. สร้าง Role ตัวอย่าง (เพราะ User ต้องใช้ Role_id)
        $role = Role::create([
            'Role_name' => 'Admin'
        ]);

        // 4. สร้าง User (แก้ชื่อ column ให้ตรงกับ Database ใหม่ของคุณ)
        User::create([
            'User_name' => 'Test User',
            'User_Email' => 'test@example.com',
            'User_password' => Hash::make('password'), // เข้ารหัสรหัสผ่าน
            'User_type' => 'internal',
            'Role_id' => $role->Role_id,     // เอา ID จาก Role ที่เพิ่งสร้าง
            'Status_id' => 1,                // ให้เป็นสถานะ Active (จาก StatusSeeder)
        ]);
    }
}