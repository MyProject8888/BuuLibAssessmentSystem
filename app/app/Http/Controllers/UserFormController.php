<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserFormController extends Controller
{
    /**
     * แสดงหน้า UserForm (รายชื่อผู้ทำแบบประเมิน)
     * ส่งข้อมูล mock data ไปยัง view
     */
    public function index()
    {
        // ตัวอย่างข้อมูลผู้ใช้ที่ทำแบบประเมิน (สามารถเปลี่ยนเป็น query จริงได้)
        $users = [
            ['name' => 'John Doe', 'email' => 'john@example.com', 'date' => '2025-12-16'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'date' => '2025-12-15'],
        ];

        // คำนวณข้อมูลสรุป
        $totalUsers = count($users);
        $latestDate = collect($users)->max('date');

        return view('dashboard.UserForm', compact('users', 'totalUsers', 'latestDate'));
    }
}