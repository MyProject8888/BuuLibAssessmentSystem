<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * เตรียมข้อมูลสรุปสถิติที่ใช้แสดงบนหน้า Dashboard แล้วส่งไปยัง view
     * - ดึงผู้ใช้ที่ล็อกอิน
     * - นับจำนวนผู้ใช้ทั้งหมด
     * - นับแบบฟอร์มทั้งหมด และแบบฟอร์มที่สถานะเป็น active (สมมติค่า 1 = active)
     * - นับการตอบทั้งหมด
     * - ส่งตัวแปรทั้งหมดไปยัง view `dashboard.dashboard`
     */
    public function index()
    {
        // ผู้ใช้ที่กำลังล็อกอิน (ถ้าใช้ข้อมูลผู้ใช้ใน view)
        $user = Auth::user();

        // นับจำนวนผู้ใช้ทั้งหมดในระบบ
        $usersCount = \App\Models\User::count();

        // นับแบบฟอร์มที่สถานะ active (สมมติคอลัมน์ชื่อ `Form_status` และค่า 1 = active)
        // หากโครงสร้างจริงแตกต่าง ต้องปรับเงื่อนไขที่นี่
        $activeFormsCount = \App\Models\Form::where('Form_status', 1)->count();

        // นับจำนวนแบบฟอร์มทั้งหมด
        $totalFormsCount = \App\Models\Form::count();

        // นับจำนวนการตอบแบบประเมินทั้งหมด
        $totalResponsesCount = \App\Models\Response::count();

        // ค่าสำหรับการแจ้งเตือนหรือการตรวจสอบที่รอดำเนินการ
        // (ตอนนี้ยังไม่มีฟิลด์สถานะชัดเจนใน Response จึงเก็บเป็น 0 เป็นค่า placeholder)
        $pendingReviewsCount = 0;

        // ส่งตัวแปรทั้งหมดไปยัง view
        return view('dashboard.dashboard', compact(
            'user',
            'usersCount',
            'activeFormsCount',
            'totalFormsCount',
            'totalResponsesCount',
            'pendingReviewsCount'
        ));
    }
}