<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ล้างข้อมูลเก่าก่อน (ถ้ามี)
        DB::table('Status')->delete();

        // ใส่ข้อมูล 2 สถานะ
        DB::table('Status')->insert([
            [
                'Status_id' => 1,
                'Status_name' => 'Active' // หรือ 'เปิดใช้งาน'
            ],
            [
                'Status_id' => 2,
                'Status_name' => 'Inactive' // หรือ 'ปิดใช้งาน'
            ]
        ]);
    }
}
