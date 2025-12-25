<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Response;
use Illuminate\Http\Request;

class ResponseController extends Controller
{
    public function show(Request $request, $uuid)
    {

        // 1. ลอง Query ดูเองเลย (ถ้าไม่เจอให้ Fail)
        // วิธีนี้ชัวร์กว่า Auto Binding ในกรณีที่ Model config ไม่ถูก
        $form = Form::where('Form_uuid', $uuid)->first();

        // 2. เช็คว่าเจอไหม
        if (!$form) {
            // ถ้าไม่เจอ ให้ return error หรือ 404 แบบ Custom
            return "Error: ไม่พบแบบประเมินที่มี UUID: " . $uuid;
            // หรือจะใช้ abort(404);
        }

        // 3. รับค่า ref_enrollment_id (เหมือนเดิม)
        $refId = $request->query('ref_enrollment_id');

        // 4. ส่งไปหน้า View
        return view('welcome', compact('form', 'refId'));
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
}
