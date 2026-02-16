<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ResponseController extends Controller
{
    public function checkSigned(Request $request)
    {
        $dataString = $request->query('data'); // รับค่า "55|abc-123"
        $signed = $request->query('sig');     // รับลายเซ็นที่ส่งมา
        $secret = env('CROSS_SYSTEM_SECRET');  // รหัสลับ

        // 1. ลองคำนวณลายเซ็นดูเอง
        $myCalcSig = hash_hmac('sha256', $dataString, $secret);
        // 2. เทียบว่าตรงกันไหม
        if (!is_string($signed)) {
            abort(403, 'Missing or invalid signature');
        }

        if (!hash_equals($myCalcSig, $signed)) {
            abort(403, 'signature not match');
        }
        // --- ผ่าน! ---
        // แปลว่าข้อมูลนี้มาจาก TMS จริงๆ และไม่ได้ถูกแก้
        list(, $courseUuid) = explode('|', $dataString);

        try {
            // 1. หาแบบประเมินที่ถูกต้องจาก course
            $form = Form::where('course', $courseUuid)
                ->where('Form_status', 1)
                ->firstOrFail();


            // // dd('enrollmentId: ' . $enrollmentId . ', form UUID: ' . $form->Form_uuid);
            return redirect()->route('Form.take', [
                'data' => $dataString,
                'sig' => $signed,
                'uuid' => $form->Form_uuid,
            ]);
        } catch (\Exception $e) {
            Log::error('Error finding form for course UUID: ' . $courseUuid, ['exception' => $e]);
            return view('Form.AlertPage.Assess', [
                'type' => 'warning',
                'title' => 'Access denied',
                'message' => 'Not Found Assess for this course session or status Assess close or somthing from Assess system',
                'action' => [
                    'text' => 'กลับหน้าแรก',
                    'url' => url('/')
                ]
            ]);
        }
        /*} else {
            // --- ไม่ผ่าน! ---
            // User อาจจะแอบแก้เลข 55 เป็น 56 ทำให้ลายเซ็นไม่ตรง
            abort(403, 'ลิงก์มีข้อผิดพลาด หรือถูกแก้ไข');
        }*/
    }
}
 /*$param = http_build_query([
            'ref_enrollment_id' => $enrollment->enrollment_id, // ส่ง ID นี้ไปอ้างอิง
            // อาจจะส่ง hash เพื่อความปลอดภัยด้วยก็ได้
        ]);
        redirect 'enrollment_id' => $enrollmentId,*/
        // อบรมดึง $url = "https://dekjummum.buu.in.th:8320/form/view/{$targetFormId}?{$param}";
