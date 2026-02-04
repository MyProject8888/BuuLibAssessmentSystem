<?php
/**
 * =============================================================================
 * DashboardController.php
 * =============================================================================
 * 
 * Controller สำหรับจัดการหน้า Dashboard หลักของระบบ
 * ทำหน้าที่ดึงข้อมูลสถิติต่างๆ มาแสดงผลในรูปแบบ Card และตาราง
 * 
 * หน้าที่หลัก:
 * - แสดงจำนวนแบบประเมินแยกตามสถานะ (ใช้งาน, รอดำเนินการ, สิ้นสุด, ทั้งหมด)
 * - แสดงการแจ้งเตือนสำหรับแบบประเมินที่ใกล้หมดเวลา
 * - แสดง Top 5 แบบประเมินที่มีผู้ตอบมากที่สุด
 * - แสดงตารางแบบประเมินที่กำลังใช้งานและที่สิ้นสุด
 * 
 * Dependencies:
 * - App\Models\User     : Model ผู้ใช้งาน
 * - App\Models\Form     : Model แบบประเมิน
 * - App\Models\Response : Model การตอบแบบประเมิน
 * - Carbon\Carbon       : Library จัดการวันที่/เวลา
 * - Illuminate\Support\Facades\DB   : Query Builder สำหรับ JOIN และ GROUP BY
 * - Illuminate\Support\Facades\Auth : ดึงข้อมูลผู้ใช้ที่ล็อกอิน
 * 
 * =============================================================================
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;  // ใช้สำหรับดึงข้อมูลผู้ใช้ที่ล็อกอินอยู่
use Carbon\Carbon;                     // Library จัดการวันที่/เวลา (เช่น เปรียบเทียบ, format)
use Illuminate\Support\Facades\DB;     // Query Builder สำหรับ raw SQL, JOIN, GROUP BY

class DashboardController extends Controller
{
    /**
     * ==========================================================================
     * index() - แสดงหน้า Dashboard หลัก
     * ==========================================================================
     * 
     * Method นี้ทำหน้าที่:
     * 1. ดึงข้อมูลสถิติจาก Database
     * 2. คำนวณจำนวนแบบประเมินแต่ละประเภท
     * 3. สร้างการแจ้งเตือนสำหรับแบบประเมินที่ใกล้หมดเวลา
     * 4. ส่งข้อมูลทั้งหมดไปยัง View
     * 
     * @return \Illuminate\View\View - หน้า dashboard.dashboard
     */
    public function index()
    {
        // =====================================================================
        // ส่วนที่ 1: ดึงข้อมูลผู้ใช้และสถิติพื้นฐาน
        // =====================================================================
        
        /**
         * ดึงข้อมูลผู้ใช้ที่กำลังล็อกอินอยู่
         * - ใช้ Auth::user() เพื่อดึงข้อมูลจาก session
         * - สามารถนำไปใช้แสดงชื่อผู้ใช้หรือ role ใน view
         */
        $user = Auth::user();

        /**
         * นับจำนวนผู้ใช้ทั้งหมดในระบบ
         * - ใช้ Eloquent count() เพื่อนับจำนวน record ในตาราง User
         */
        $usersCount = \App\Models\User::count();

        // =====================================================================
        // ส่วนที่ 2: นับจำนวนแบบประเมินแยกตามสถานะ
        // =====================================================================
        
        /**
         * นับแบบประเมินที่สถานะ Active (กำลังใช้งาน)
         * - Form_status = 1 หมายถึง แบบประเมินที่เปิดใช้งาน
         * - ไม่ได้ตรวจสอบวันที่เริ่ม/สิ้นสุด (นับเฉพาะตามสถานะ)
         */
        // active count will be calculated after $now is defined (below)

        /**
         * นับจำนวนแบบประเมินทั้งหมดในระบบ
         * - นับทุก record ไม่ว่าจะสถานะใด
         */
        $totalFormsCount = \App\Models\Form::count();

        /**
         * กำหนดเวลาปัจจุบัน
         * - ใช้ Carbon::now() เพื่อดึงวันที่/เวลาปัจจุบัน
         * - นำไปใช้เปรียบเทียบกับ Form_start_date และ Form_end_date
         */
        // Use Asia/Bangkok timezone for all date comparisons
        $now = Carbon::now('Asia/Bangkok');
        $todayDate = $now->copy()->startOfDay()->toDateString();

        // Calculate active forms count (consider both date and time)
        $activeFormsCount = \App\Models\Form::where('Form_status', 1)
            ->where(function ($q) use ($now) {
                $q->whereNull('Form_start_date')->orWhere('Form_start_date', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('Form_end_date')->orWhere('Form_end_date', '>=', $now);
            })
            ->count();

        /**
         * นับแบบประเมินที่รอดำเนินการ (Pending)
         * เงื่อนไข:
         * 1. Form_start_date > $now (ยังไม่ถึงเวลาเริ่ม) หรือ
         * 2. Form_status != 1 และยังไม่หมดอายุ (Form_end_date >= $now หรือ null)
         */
        $pendingFormsCount = \App\Models\Form::where(function ($query) use ($now) {
            // เงื่อนไข 1: ยังไม่ถึงเวลาเริ่ม
            $query->where(function ($q) use ($now) {
                $q->whereNotNull('Form_start_date')
                  ->where('Form_start_date', '>', $now);
            })
            // เงื่อนไข 2: Form_status != 1 และยังไม่หมดอายุ
            ->orWhere(function ($q) use ($now) {
                $q->where('Form_status', '!=', 1)
                  ->where(function ($q2) use ($now) {
                      $q2->whereNull('Form_end_date')
                         ->orWhere('Form_end_date', '>=', $now);
                  });
            });
        })->count();

        // =====================================================================
        // ส่วนที่ 3: นับจำนวนการตอบแบบประเมิน
        // =====================================================================
        
        /**
         * นับจำนวนการตอบแบบประเมินทั้งหมด
         * - นับทุก record ในตาราง Response
         */
        $totalResponsesCount = \App\Models\Response::count();

        /**
         * นับจำนวนผู้ที่ได้ตอบแบบประเมิน (Unique Respondents)
         * - ใช้ distinct() เพื่อไม่นับซ้ำ User_id เดียวกัน
         * - ผู้ใช้คนเดียวกันตอบหลายแบบประเมิน จะนับเป็น 1 คน
         */
        $totalRespondentsCount = \App\Models\Response::distinct('User_id')->count('User_id');

        // =====================================================================
        // ส่วนที่ 4: สร้างการแจ้งเตือนสำหรับแบบประเมินที่ใกล้หมดเวลา
        // =====================================================================
        
        /**
         * Array สำหรับเก็บรายการแจ้งเตือน
         * แต่ละ item จะมีข้อมูล:
         * - form_name: ชื่อแบบประเมิน
         * - message: ข้อความแจ้งเตือน
         * - level: ระดับความเร่งด่วน ('day' หรือ 'final')
         * - remaining: เวลาที่เหลือในรูปแบบอ่านง่าย (เช่น "2 ชั่วโมง")
         * - remaining_seconds: เวลาที่เหลือในหน่วยวินาที (ใช้สำหรับเรียงลำดับ)
         */
        $notifications = [];

        /**
         * ดึงแบบประเมินที่มีวันสิ้นสุด (Form_end_date)
         * - ใช้ whereNotNull เพื่อกรองเฉพาะที่มีค่า Form_end_date
         */
        $formsWithEnd = \App\Models\Form::whereNotNull('Form_end_date')->get();
        
        /**
         * วนลูปตรวจสอบแต่ละแบบประเมิน
         * เพื่อสร้างการแจ้งเตือนตามเงื่อนไขเวลาที่เหลือ
         */
        foreach ($formsWithEnd as $form) {
            // ข้ามถ้าไม่มี Form_end_date
            if (!$form->Form_end_date) {
                continue;
            }
            
            // แปลง Form_end_date เป็น Carbon object
            $end = Carbon::parse($form->Form_end_date);
            
            // ถ้าหมดเวลาแล้ว (end <= now) ให้ข้าม ไม่ต้องแจ้งเตือน
            if ($end->lessThanOrEqualTo($now)) {
                continue;
            }

            // คำนวณเวลาที่เหลือ
            $diffHours = $now->floatDiffInHours($end);  // ส่วนต่างเป็นชั่วโมง (ทศนิยม)
            $remainingSeconds = $end->diffInSeconds($now);  // ส่วนต่างเป็นวินาที

            /**
             * เงื่อนไขการแจ้งเตือน:
             * 
             * 1. Level 'day' (แจ้งเตือนก่อน 1 วัน):
             *    - เหลือเวลา <= 24 ชั่วโมง และ > 2 ชั่วโมง
             *    - แสดงข้อความ "ใกล้จะหมดเวลาทำแบบประเมินแล้ว"
             * 
             * 2. Level 'final' (แจ้งเตือนรอบสุดท้าย):
             *    - เหลือเวลา <= 2 ชั่วโมง และ > 0
             *    - แสดงข้อความ "กำลังจะปิดในอีกไม่กี่ชั่วโมง (เตือนสุดท้าย)"
             */
            if ($diffHours <= 24 && $diffHours > 3) {
                // When within 1 day (but more than 3 hours) -> yellow/day level
                $notifications[] = [
                    'form_name' => $form->Form_name,
                    // Show the 1-day warning message (no real-time remaining display)
                    'message' => $form->Form_name . ' นี้จะหมดอายุในการทำอีก 1 วัน',
                    'level' => 'day',
                    // Keep remaining_seconds for sorting, but do not show a live remaining string
                    'remaining' => '',
                    'remaining_seconds' => (int) $remainingSeconds,
                ];
            } elseif ($diffHours <= 3 && $diffHours > 0) {
                // Final warning within 3 hours -> red/final level
                $notifications[] = [
                    'form_name' => $form->Form_name,
                    // Final warning message (no real-time remaining display)
                    'message' => $form->Form_name . ' นี้ใกล้จะสิ้นสุดการทำแล้ว',
                    'level' => 'final',
                    'remaining' => '',
                    'remaining_seconds' => (int) $remainingSeconds,
                ];
            }
        }

        /**
         * นับจำนวนแจ้งเตือนทั้งหมด
         */
        $pendingReviewsCount = count($notifications);

        /**
         * เรียงลำดับ notifications ตามเวลาที่เหลือน้อยที่สุดก่อน (Urgent First)
         * - ใช้ usort() กับ spaceship operator (<=>)
         * - remaining_seconds น้อย = เร่งด่วนกว่า = แสดงก่อน
         */
        usort($notifications, function ($a, $b) {
            return $a['remaining_seconds'] <=> $b['remaining_seconds'];
        });

        /**
         * เลือกการแจ้งเตือนหลัก (แจ้งเตือนที่ใกล้หมดเวลามากที่สุด)
         * และนับจำนวนแจ้งเตือนที่เหลือ
         */
        $primaryNotification = count($notifications) ? $notifications[0] : null;
        $moreNotificationsCount = max(0, count($notifications) - 1);

        // =====================================================================
        // ส่วนที่ 5: ดึงรายการแบบประเมินสำหรับแสดงในตาราง
        // =====================================================================
        
        /**
         * ดึงรายการแบบประเมินที่กำลัง Active (Top 5)
         * 
         * เงื่อนไข:
         * 1. Form_status = 1 (เปิดใช้งาน)
         * 2. ถึงวันเริ่มต้นแล้ว (Form_start_date <= now หรือ null)
         * 3. ยังไม่ถึงวันสิ้นสุด (Form_end_date >= now หรือ null)
         * 
         * เรียงลำดับ: ตาม Form_view_count (จำนวนการเข้าชม) มากไปน้อย
         */
        // $activeForms = \App\Models\Form::where('Form_status', 1)
        //     ->where(function ($q) use ($now) {
        //         // วันเริ่มต้นเป็น null หรือ <= ปัจจุบัน
        //         $q->whereNull('Form_start_date')->orWhere('Form_start_date', '<=', $now);
        //     })
        //     ->where(function ($q) use ($now) {
        //         // วันสิ้นสุดเป็น null หรือ >= ปัจจุบัน
        //         $q->whereNull('Form_end_date')->orWhere('Form_end_date', '>=', $now);
        //     })
        //     ->orderByDesc('Form_view_count')  // เรียงตามยอดเข้าชมมากไปน้อย
        //     ->take(5)  // จำกัด 5 รายการ
        //     ->get(['Form_id', 'Form_name', 'Form_start_date', 'Form_end_date', 'Form_view_count']);

        /**
         * ดึงรายการแบบประเมินที่สิ้นสุดหรือไม่ใช้งาน (Inactive) (Top 5)
         * 
         * เงื่อนไข:
         * 1. Form_status != 1 (ปิดใช้งาน)
         * หรือ
         * 2. มี Form_end_date และ < now (หมดเวลาแล้ว)
         */
        // $inactiveForms = \App\Models\Form::where(function($q) use ($now) {
        //         $q->where('Form_status', '!=', 1)
        //           ->orWhere(function($q2) use ($now) {
        //               $q2->whereNotNull('Form_end_date')->where('Form_end_date', '<', $now);
        //           });
        //     })
        //     ->orderByDesc('Form_view_count')
        //     ->take(5)
        //     ->get(['Form_id', 'Form_name', 'Form_start_date', 'Form_end_date', 'Form_view_count']);

        /**
         * นับจำนวนแบบประเมินที่สิ้นสุดแล้ว (หมดอายุ)
         * เงื่อนไข: Form_end_date < now (หมดเวลาแล้ว)
         * ตรงกับการแสดงสถานะ 'ended' ใน Blade template
         */
        $inactiveFormsCount = \App\Models\Form::whereNotNull('Form_end_date')
            ->where('Form_end_date', '<', $now)
            ->count();

        // =====================================================================
        // ส่วนที่ 6: ดึง Top 5 แบบประเมินที่มีผู้ตอบมากที่สุด
        // =====================================================================
        
        /**
         * ดึง Top 5 แบบประเมินโดยนับจำนวน Response (ผู้ตอบ)
         * 
         * การทำงาน:
         * 1. LEFT JOIN ตาราง Form กับ Response
         *    - ใช้ LEFT JOIN เพื่อรวมแบบประเมินที่ยังไม่มีผู้ตอบด้วย
         * 2. COUNT จำนวน Response_id ของแต่ละ Form
         * 3. GROUP BY ตาม Form_id และข้อมูลอื่นๆ ของ Form
         * 4. เรียงลำดับตาม responses_count มากไปน้อย
         * 5. จำกัด 5 รายการ
         * 
         * หมายเหตุ:
         * - ใช้ DB::raw() สำหรับ COUNT() เพราะเป็น SQL function
         */
        $topForms = \App\Models\Form::leftJoin('Response', 'Form.Form_id', '=', 'Response.Form_id')
            ->select(
                'Form.Form_id', 
                'Form.Form_name', 
                'Form.Form_start_date', 
                'Form.Form_end_date', 
                DB::raw('COUNT(Response.Response_id) as responses_count')
            )
            ->groupBy('Form.Form_id', 'Form.Form_name', 'Form.Form_start_date', 'Form.Form_end_date')
            ->orderByDesc('responses_count')
            ->take(5)
            ->get();

            // ดึงแบบประเมินทั้งหมด (สำหรับตารางแบบ default)
            // ใช้การ join กับ Response เพื่อนับจำนวนผู้ตอบแทน Form_view_count
            $allForms = \App\Models\Form::leftJoin('Response', 'Form.Form_id', '=', 'Response.Form_id')
                ->select(
                    'Form.Form_id',
                    'Form.Form_uuid',
                    'Form.Form_name',
                    'Form.Form_start_date',
                    'Form.Form_end_date',
                    'Form.Form_status',
                    DB::raw('COUNT(Response.Response_id) as responses_count')
                )
                ->groupBy('Form.Form_id', 'Form.Form_uuid', 'Form.Form_name', 'Form.Form_start_date', 'Form.Form_end_date', 'Form.Form_status')
                ->orderByDesc('responses_count')
                ->get();

        // =====================================================================
        // ส่วนที่ 7: ส่งข้อมูลไปยัง View
        // =====================================================================
        
        /**
         * ส่งตัวแปรทั้งหมดไปยัง view 'dashboard.dashboard'
         * 
         * ตัวแปรที่ส่งไป:
         * - $user                   : ข้อมูลผู้ใช้ที่ล็อกอิน
         * - $usersCount             : จำนวนผู้ใช้ทั้งหมด
         * - $activeFormsCount       : จำนวนแบบประเมินที่ใช้งาน
         * - $totalFormsCount        : จำนวนแบบประเมินทั้งหมด
         * - $totalResponsesCount    : จำนวนการตอบทั้งหมด
         * - $pendingReviewsCount    : จำนวนแจ้งเตือน
         * - $pendingFormsCount      : จำนวนแบบประเมินที่รอดำเนินการ
         * - $totalRespondentsCount  : จำนวนผู้ตอบ (unique)
         * - $notifications          : รายการแจ้งเตือนทั้งหมด
         * - $primaryNotification    : แจ้งเตือนหลัก
         * - $moreNotificationsCount : จำนวนแจ้งเตือนที่เหลือ
         * - $activeForms            : รายการแบบประเมินที่ใช้งาน (Top 5)
         * - $topForms               : รายการแบบประเมินที่มีผู้ตอบมากที่สุด (Top 5)
         * - $inactiveForms          : รายการแบบประเมินที่สิ้นสุด (Top 5)
         * - $inactiveFormsCount     : จำนวนแบบประเมินที่สิ้นสุดทั้งหมด
         */
        return view('dashboard.dashboard', compact(
            'user',
            'usersCount',
            'activeFormsCount',
            'totalFormsCount',
            'totalResponsesCount',
            'pendingReviewsCount',
            'pendingFormsCount',
            'now',
            'allForms',
            'totalRespondentsCount',
            'notifications',
            'primaryNotification',
            'moreNotificationsCount',
            'inactiveFormsCount'
        ));
    }

    /**
     * ==========================================================================
     * topFormsJson() - ดึง Top 5 แบบประเมินในรูปแบบ JSON
     * ==========================================================================
     * 
     * Method นี้ใช้สำหรับ AJAX Polling
     * เพื่อให้หน้าเว็บสามารถอัพเดทข้อมูล Top 5 แบบประเมินแบบ Real-time
     * โดยไม่ต้อง refresh หน้า
     * 
     * การทำงาน:
     * 1. ใช้ Query เดียวกับ $topForms ใน index()
     * 2. Return เป็น JSON response
     * 
     * @return \Illuminate\Http\JsonResponse - JSON array ของ top 5 forms
     */
    public function topFormsJson()
    {
        $topForms = \App\Models\Form::leftJoin('Response', 'Form.Form_id', '=', 'Response.Form_id')
            ->select(
                'Form.Form_id', 
                'Form.Form_name', 
                'Form.Form_start_date', 
                'Form.Form_end_date', 
                DB::raw('COUNT(Response.Response_id) as responses_count')
            )
            ->groupBy('Form.Form_id', 'Form.Form_name', 'Form.Form_start_date', 'Form.Form_end_date')
            ->orderByDesc('responses_count')
            ->take(5)
            ->get();

        return response()->json($topForms);
    }

    /**
     * Return a JSON map of Form_id => responses_count for all forms.
     * Used by the frontend to poll live respondent counts.
     */
    public function formResponsesJson()
    {
        $counts = \App\Models\Response::select('Form_id', DB::raw('COUNT(Response.Response_id) as responses_count'))
            ->groupBy('Form_id')
            ->get()
            ->pluck('responses_count', 'Form_id');

        return response()->json($counts);
    }
}