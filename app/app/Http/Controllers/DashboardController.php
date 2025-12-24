<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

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
            $remainingSeconds = $end->diffInSeconds($now);

            // แจ้งเตือนก่อน 1 วัน (<=24h && >2h)
            // แจ้งเตือนรอบสุดท้ายเมื่อเหลือไม่เกิน 2 ชั่วโมง (<=2h && >0)
            if ($diffHours <= 24 && $diffHours > 2) {
                $notifications[] = [
                    'form_name' => $form->Form_name,
                    'message' => $form->Form_name . ' ใกล้จะหมดเวลาทำแบบประเมินแล้ว',
                    'level' => 'day',
                    'remaining' => $end->diffForHumans($now, true),
                    'remaining_seconds' => (int) $remainingSeconds,
                ];
            } elseif ($diffHours <= 2 && $diffHours > 0) {
                $notifications[] = [
                    'form_name' => $form->Form_name,
                    'message' => $form->Form_name . ' กำลังจะปิดในอีกไม่กี่ชั่วโมง (เตือนสุดท้าย)',
                    'level' => 'final',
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

        // ดึงรายการแบบประเมินที่กำลัง Active ตามสถานะและช่วงเวลา
        $activeForms = \App\Models\Form::where('Form_status', 1)
            ->where(function ($q) use ($now) {
                $q->whereNull('Form_start_date')->orWhere('Form_start_date', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('Form_end_date')->orWhere('Form_end_date', '>=', $now);
            })
            ->orderByDesc('Form_view_count')
            ->take(5)
            ->get(['Form_id', 'Form_name', 'Form_start_date', 'Form_end_date', 'Form_view_count']);

        // ดึงรายการแบบประเมินที่สิ้นสุดหรือไม่ใช้งาน (inactive)
        // เงื่อนไข: Form_status != 1 OR มี Form_end_date ที่น้อยกว่าเวลาปัจจุบัน
        $inactiveForms = \App\Models\Form::where(function($q) use ($now) {
                $q->where('Form_status', '!=', 1)
                  ->orWhere(function($q2) use ($now) {
                      $q2->whereNotNull('Form_end_date')->where('Form_end_date', '<', $now);
                  });
            })
            ->orderByDesc('Form_view_count')
            ->take(5)
            ->get(['Form_id', 'Form_name', 'Form_start_date', 'Form_end_date', 'Form_view_count']);

        // นับจำนวนแบบประเมินที่ไม่ใช้งาน (นับทั้งหมด ไม่ใช่แค่ 5)
        $inactiveFormsCount = \App\Models\Form::where(function($q) use ($now) {
                $q->where('Form_status', '!=', 1)
                  ->orWhere(function($q2) use ($now) {
                      $q2->whereNotNull('Form_end_date')->where('Form_end_date', '<', $now);
                  });
            })->count();

        // ดึง Top 5 แบบประเมินโดยนับจำนวน Response (ผู้ตอบ) เรียงจากมากไปน้อย
        $topForms = \App\Models\Form::leftJoin('Response', 'Form.Form_id', '=', 'Response.Form_id')
            ->select('Form.Form_id', 'Form.Form_name', 'Form.Form_start_date', 'Form.Form_end_date', DB::raw('COUNT(Response.Response_id) as responses_count'))
            ->groupBy('Form.Form_id', 'Form.Form_name', 'Form.Form_start_date', 'Form.Form_end_date')
            ->orderByDesc('responses_count')
            ->take(5)
            ->get();

        // ฟังก์ชันช่วยดึง top-forms แบบ JSON จะถูกเรียกจาก AJAX polling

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
            'moreNotificationsCount',
            'activeForms', 'topForms', 'inactiveForms', 'inactiveFormsCount'
        ));
    }

    /**
     * Return top 5 forms (by response count) as JSON for polling.
     */
    public function topFormsJson()
    {
        $topForms = \App\Models\Form::leftJoin('Response', 'Form.Form_id', '=', 'Response.Form_id')
            ->select('Form.Form_id', 'Form.Form_name', 'Form.Form_start_date', 'Form.Form_end_date', DB::raw('COUNT(Response.Response_id) as responses_count'))
            ->groupBy('Form.Form_id', 'Form.Form_name', 'Form.Form_start_date', 'Form.Form_end_date')
            ->orderByDesc('responses_count')
            ->take(5)
            ->get();

        return response()->json($topForms);
    }
}