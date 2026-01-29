<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Mock Roles
        DB::table('Role')->insert([
            ['Role_id' => 1, 'Role_name' => 'Super Admin'],
            ['Role_id' => 2, 'Role_name' => 'Admin'],
            ['Role_id' => 3, 'Role_name' => 'User'],
        ]);

        DB::table('Form_Status')->insert([
            ['Status_id' => 0, 'Status_name' => 'inactive'],
            ['Status_id' => 1, 'Status_name' => 'active'],
            ['Status_id' => 2, 'Status_name' => 'pending'],
            ['Status_id' => 3, 'Status_name' => 'draft'],
        ]);

        // Mock Users
        DB::table('User')->insert([
            [
                'User_id' => 1,
                'User_name' => 'chanom114',
                'User_Email' => 'chanom114@example.com',
                'User_password' => bcrypt('12345678'),
                'User_type' => 'internal',
                'Role_id' => 1,
                'User_status' => '1',
                'is_hidden' => false,
                'User_created_at' => Carbon::now(),
            ],
            [
                'User_id' => 2,
                'User_name' => 'ball123',
                'User_Email' => 'ball123@example.com',
                'User_password' => bcrypt('password'),
                'User_type' => 'internal',
                'Role_id' => 1,
                'User_status' => '1',
                'is_hidden' => false,
                'User_created_at' => Carbon::now(),
            ],
            [
                'User_id' => 3,
                'User_name' => 'nutz',
                'User_Email' => 'nutz@example.com',
                'User_password' => bcrypt('password'),
                'User_type' => 'external',
                'Role_id' => 1,
                'User_status' => '1',
                'is_hidden' => false,
                'User_created_at' => Carbon::now(),
            ],
            [
                'User_id' => 4,
                'User_name' => 'bright',
                'User_Email' => 'bright@example.com',
                'User_password' => bcrypt('password'),
                'User_type' => 'external',
                'Role_id' => 1,
                'User_status' => '1',
                'is_hidden' => false,
                'User_created_at' => Carbon::now(),
            ],
            [
                'User_id' => 5,
                'User_name' => 'bam123',
                'User_Email' => 'bam123@example.com',
                'User_password' => bcrypt('12345678'),
                'User_type' => 'external',
                'Role_id' => 1,
                'User_status' => '1',
                'is_hidden' => false,
                'User_created_at' => Carbon::now(),
            ],
        ]);

        // Mock Forms (3 อัน)
        DB::table('Form')->insert([
            [
                'Form_id' => 1,
                'Form_uuid' => Str::random(16),
                'Form_name' => 'Customer Satisfaction',
                'Form_status' => 1,
                'Form_limit' => 100,
                'Form_start_date' => Carbon::now(),
                'Form_end_date' => Carbon::now()->addDays(30),
                'Form_create_at' => Carbon::now(),
                'User_id' => 1,
                'Form_json' => json_encode(['title' => 'CSAT', 'pages' => []]),
                'course' => null,
            ],
            [
                'Form_id' => 2,
                'Form_uuid' => Str::random(16),
                'Form_name' => 'Employee Feedback',
                'Form_status' => 1,
                'Form_limit' => 0,
                'Form_start_date' => Carbon::now(),
                'Form_end_date' => null,
                'Form_create_at' => Carbon::now(),
                'User_id' => 2,
                'Form_json' => json_encode(['title' => 'Feedback', 'pages' => []]),
                'course' => null,
            ],
            [
                'Form_id' => 3,
                'Form_uuid' => Str::random(16),
                'Form_name' => 'Event Registration',
                'Form_status' => 2, // draft
                'Form_limit' => 500,
                'Form_start_date' => Carbon::now(),
                'Form_end_date' => Carbon::now()->addDays(7),
                'Form_create_at' => Carbon::now(),
                'User_id' => 3,
                'Form_json' => json_encode(['title' => 'Event', 'pages' => []]),
                'course' => null,
            ],
        ]);
    }
}
