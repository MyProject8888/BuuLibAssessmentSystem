<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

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
            // return redirect()->route('Form.take', [
            //     'uuid'     => $form->Form_uuid,
            // ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'Not Found Assess for this course section or status Assess close or somthing from Assess system',  // <--- ระบบประเมินเช็คคำนี้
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
        $signed = $request->query('sig');     // รับลายเซ็นที่ส่งมา
        //$secret = env('CROSS_SYSTEM_SECRET');  // รหัสลับ

        // 1. ลองคำนวณลายเซ็นดูเอง
        //$myCalcSig = hash_hmac('sha256', $dataString, $secret);
        // 2. เทียบว่าตรงกันไหม
        if (!is_string($signed)) {
            abort(403, 'Missing or invalid signature');
        }

        //if (hash_equals($myCalcSig, $signed)) {
        // --- ผ่าน! ---
        // แปลว่าข้อมูลนี้มาจาก TMS จริงๆ และไม่ได้ถูกแก้
        list(, $courseUuid) = explode('|', $dataString);

        try {
            // 1. หาแบบประเมินที่ถูกต้องจาก course
            $form = Form::where('course', $courseUuid)
                ->where('Form_status', 1)
                ->firstOrFail();


            // // dd('enrollmentId: ' . $enrollmentId . ', form UUID: ' . $form->Form_uuid);
            // if (!empty($form->course)) {

            //     // 2. ถ้าเป็น "คนสร้างฟอร์ม" -> อนุญาตให้ผ่านไปทำต่อได้เลย
            //     // เช็คว่า User_id ของคนที่ล็อกอิน ตรงกับ User_id ของฟอร์ม
            //     $isCreator = true; //Auth::check() && (Auth::user()->User_id == $form->User_id);

            //     if (!$isCreator || !$enrollmentId) {

            //         try {
            //             // 3. ยิง API ถามระบบอบรม (ส่งแค่ enrollment_id)
            //             $apiUrl = 'http://127.0.0.1:8080/validate-enrollment';

            //             $response = Http::get($apiUrl, [
            //                 'enrollment_id' => $enrollmentId,
            //                 'course_session_uuid' => $form->course,
            //             ]);
            //             if (!$response) return;
            //             // dd($response->successful(), $response->json('status'));

            //             echo "<script>";
            //             echo "console.log(" . json_encode($response->json('data')) . ");";
            //             echo "</script>";


            //             if ($response->successful() && $response->json('status') == 'valid') {
            //                 if ($response->json('course_uuid') !== $form->course) {
            //                     abort(403, 'Course mismatch');
            //                 }
            //             } else {
            //                 // API บอกว่า enrollment_id ไม่ถูกต้อง หรือ status false
            //                 dd(
            //                     [
            //                         $response->status(),
            //                         $response->json()
            //                     ]
            //                 );
            //                 // ถ้าไม่ใช่คนสร้าง และไม่ได้ลงเรียน -> ห้ามเข้า
            //                 return redirect()->route('rolealert', ['uuid' => $uuid]);
            //             }
            //         } catch (\Exception $e) {
            //             dd('Training API Error: ' . $e->getMessage());
            //             return redirect()->route('rolealert', ['uuid' => $uuid]); // กันเหนียว ถ้า API ล่ม เข้าไม่ได้
            //         }
            //     }
            // }
            // dd($api);
            // return response()->json([
            //     'success' => true,
            //     'accept_url' => $api
            // ], 201);
            return redirect()->route('Form.take', [
                'data' => $dataString,
                'sig' => $signed,
                'uuid' => $form->Form_uuid,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'Not Found Assess for this course session or status Assess close or somthing from Assess system',  // <--- ระบบประเมินเช็คคำนี้
                'message' => $e->getMessage(),
            ], 404);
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
