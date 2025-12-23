<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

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

        // นับจำนวนผู้ที่ได้ตอบแบบประเมิน (unique respondents)
        $totalRespondentsCount = \App\Models\Response::distinct('User_id')->count('User_id');

        // สร้างรายการแจ้งเตือนสำหรับฟอร์มที่ใกล้จะหมดเวลา
        $notifications = [];
        $now = Carbon::now();

        $formsWithEnd = \App\Models\Form::whereNotNull('Form_end_date')->get();
        foreach ($formsWithEnd as $form) {
            if (!$form->Form_end_date) {
                continue;
            }
            $end = Carbon::parse($form->Form_end_date);
            // หากหมดเวลาแล้ว ให้ข้าม
            if ($end->lessThanOrEqualTo($now)) {
                continue;
            }

            $diffHours = $now->floatDiffInHours($end);

            // กำหนดช่วงแจ้งเตือน: ก่อน 1 วัน (<=24h && >12h), ก่อน 12 ชั่วโมง (<=12h && >1h), ก่อน 1 ชั่วโมง (<=1h && >0)
            $remainingSeconds = $end->diffInSeconds($now);
            if ($diffHours <= 24 && $diffHours > 12) {
                $notifications[] = [
                    'form_name' => $form->Form_name,
                    'message' => $form->Form_name . ' ใกล้จะหมดเวลาทำแบบประเมินแล้ว',
                    'level' => 'day',
                    'remaining' => $end->diffForHumans($now, true),
                    'remaining_seconds' => (int) $remainingSeconds,
                ];
            } elseif ($diffHours <= 12 && $diffHours > 1) {
                $notifications[] = [
                    'form_name' => $form->Form_name,
                    'message' => $form->Form_name . ' ใกล้จะหมดเวลาทำแบบประเมินแล้ว',
                    'level' => 'hours',
                    'remaining' => $end->diffForHumans($now, true),
                    'remaining_seconds' => (int) $remainingSeconds,
                ];
            } elseif ($diffHours <= 1 && $diffHours > 0) {
                $notifications[] = [
                    'form_name' => $form->Form_name,
                    'message' => $form->Form_name . ' ใกล้จะหมดเวลาทำแบบประเมินแล้ว',
                    'level' => 'hour',
                    'remaining' => $end->diffForHumans($now, true),
                    'remaining_seconds' => (int) $remainingSeconds,
                ];
            }
        }

        // จำนวนแจ้งเตือนทั้งหมด
        $pendingReviewsCount = count($notifications);

        // เรียง notifications ตามเวลาที่เหลือน้อยที่สุด (urgent first)
        usort($notifications, function ($a, $b) {
            return $a['remaining_seconds'] <=> $b['remaining_seconds'];
        });

        // เลือกแจ้งเตือนหลัก (ใกล้หมดเวลามากที่สุด) และนับรายการที่เหลือ
        $primaryNotification = count($notifications) ? $notifications[0] : null;
        $moreNotificationsCount = max(0, count($notifications) - 1);

        // ส่งตัวแปรทั้งหมดไปยัง view
        return view('dashboard.dashboard', compact(
            'user',
            'usersCount',
            'activeFormsCount',
            'totalFormsCount',
            'totalResponsesCount',
            'pendingReviewsCount',
            'totalRespondentsCount',
            'notifications',
            'primaryNotification',
            'moreNotificationsCount'
        ));
    }
}