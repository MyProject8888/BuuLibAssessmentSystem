<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Response;
use App\Models\Form;

class UserFormController extends Controller
{
    /**
     * แสดงหน้า UserForm (รายชื่อผู้ทำแบบประเมินทั้งหมด)
     * ดึงข้อมูลจาก Response table พร้อม User และ Form
     */
    public function index($formId = null)
    {
        // ถ้ามี $formId ให้กรองผลลัพธ์เฉพาะ Response ของ Form นั้น
        $query = Response::with(['user', 'form'])->orderBy('Time', 'desc');
        if ($formId) {
            $query->where('Form_id', $formId);
        }

        $responses = $query->get();

        // เติมฟิลด์ช่วยสำหรับแสดงชื่อผู้ตอบ: ถ้าผู้ใช้ล็อกอินให้ใช้ชื่อจาก relation `user`
        // มิฉะนั้นให้ระบุเป็น "Guest" และต่อด้วย guest_identifier ถ้ามี
        foreach ($responses as $resp) {
            $name = null;
            if (!empty($resp->user) && !empty($resp->user->User_name)) {
                $name = $resp->user->User_name;
            } else {
                $name = 'Guest';
                if (!empty($resp->guest_identifier)) {
                    $name .= ' - ' . $resp->guest_identifier;
                }
            }
            $resp->display_name = $name;
        }

        // นับจำนวนผู้ทำแบบประเมินที่ถูกดึงมา
        $totalUsers = $responses->count();

        // โหลดข้อมูลฟอร์มเพื่อแสดงหัวเรื่องหรือใช้ใน view (ถ้ามี)
        $form = null;
        if ($formId) {
            $form = Form::find($formId);
        }

        return view('dashboard.UserForm', compact('responses', 'totalUsers', 'form', 'formId'));
    }
}
