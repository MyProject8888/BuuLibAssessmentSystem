<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Response;
use Illuminate\Http\Request;

class ResponseController extends Controller
{
    public function check(Request $request)
    {
        $enrollmentId = $request->query('enrollment_id');
        $courseUuid = $request->query('course_uuid'); // หรือมาจากการ query

        try {
            // 1. หาแบบประเมินที่ถูกต้องจาก course
            $form = Form::where('course', $courseUuid)
                ->where('Form_status', 1)
                ->firstOrFail();
            echo "<script>";
            echo "console.log(" . "dfdsf" . json_encode($form) . ");";
            echo "</script>";
            // 2. redirect ไป หน้าทำแบบประเมิน
            return redirect()->route('Form.take', [
                'uuid'     => $form->Form_uuid,
                'enrollment_id' => $enrollmentId,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'database issue or someting',  // <--- ระบบประเมินเช็คคำนี้
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    public function store(Request $request, Form $form)
    {
        // *** จุดสังเกต *** // Laravel รับค่า UUID จาก URL -> ไปค้นใน DB -> แปลงเป็น Object $form ให้แล้ว

        // dd($form->Form_id, $form->uuid); 
        // ผลลัพธ์ต้องได้: 7 และ a0eebc99...
        dd("Test UUID Success! Saved Response using Form ID: " . $form->Form_id);
        // 1. ตอนบันทึก Response เราจะใช้ Form_id (INT)
        $response = new Response();
        $response->Form_id = $form->Form_id; // <-- ต้องใช้ ID ที่เป็น INT บันทึก
        $response->ref_enrollment_id = $request->input('ref_enrollment_id'); // ค่า 9999
        $response->save();


        // return redirect()->back()->with('success', 'Test ผ่าน!');
    }

    public function checkSigned(Request $request)
    {
        $dataString = $request->query('data'); // รับค่า "55|abc-123"
        $userSig = $request->query('sig');     // รับลายเซ็นที่ส่งมา
        $secret = env('CROSS_SYSTEM_SECRET');  // รหัสลับ (ต้องตรงกับ TMS)

        // 1. ลองคำนวณลายเซ็นดูเอง
        $myCalcSig = hash_hmac('sha256', $dataString, $secret);
        // 2. เทียบว่าตรงกันไหม
        if (hash_equals($myCalcSig, $userSig)) {
            // --- ผ่าน! ---
            // แปลว่าข้อมูลนี้มาจาก TMS จริงๆ และไม่ได้ถูกแก้
            list($enrollmentId, $courseUuid) = explode('|', $dataString);

            $form = Form::where('course', $courseUuid)
                ->where('Form_status', 1)
                ->firstOrFail();

            dd('enrollmentId: ' . $enrollmentId . ', form UUID: ' . $form->Form_uuid);
            return redirect()->route('Form.take', [
                'uuid'     => $form->Form_uuid,
            ]);
        } else {
            // --- ไม่ผ่าน! ---
            // User อาจจะแอบแก้เลข 55 เป็น 56 ทำให้ลายเซ็นไม่ตรง
            abort(403, 'ลิงก์ปลอม หรือถูกแก้ไขข้อมูล');
        }
    }
}
 /*$param = http_build_query([
            'ref_enrollment_id' => $enrollment->enrollment_id, // ส่ง ID นี้ไปอ้างอิง
            // อาจจะส่ง hash เพื่อความปลอดภัยด้วยก็ได้
        ]);
        redirect 'enrollment_id' => $enrollmentId,*/
        // อบรมดึง $url = "https://dekjummum.buu.in.th:8320/form/view/{$targetFormId}?{$param}";