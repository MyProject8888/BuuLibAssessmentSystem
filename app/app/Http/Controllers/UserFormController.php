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
    public function index($uuid = null)
    {
        // ถ้ามี $uuid ให้กรองผลลัพธ์เฉพาะ Response ของ Form นั้น
        $form = null;
        $formId = null;
        $formUuid = $uuid;
        
        if ($uuid) {
            $form = Form::where('Form_uuid', $uuid)->first();
            $formId = $form ? $form->Form_id : null;
        }
        
        $query = Response::with(['user', 'form'])->orderBy('Time', 'desc');
        if ($formId) {
            $query->where('Form_id', $formId);
        }

        $responses = $query->get();

        // นับจำนวนผู้ทำแบบประเมินที่ถูกดึงมา
        $totalUsers = $responses->count();

        // กำหนดว่าจะเปิดเผยชื่อหรือไม่: ต้องมีผู้ทำแบบประเมินอย่างน้อย 5 คนขึ้นไป
        $shouldRevealNames = $totalUsers >= 5;

        // เติมฟิลด์ช่วยสำหรับแสดงชื่อผู้ตอบ: ถ้าผู้ใช้ล็อกอินให้ใช้ชื่อจาก relation `user`
        // มิฉะนั้นให้ระบุเป็น "Guest" และต่อด้วย guest_identifier ถ้ามี
        // ถ้าจำนวนผู้ตอบน้อยกว่า 5 คน จะแสดงเป็น "XXXXX" เพื่อปกป้องความเป็นส่วนตัว
        foreach ($responses as $resp) {
            if ($shouldRevealNames) {
                // มีผู้ตอบ >= 5 คน สามารถเปิดเผยชื่อได้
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
            } else {
                // มีผู้ตอบ < 5 คน ปกปิดชื่อเพื่อความเป็นส่วนตัว
                $resp->display_name = 'XXXXX';
            }
        }

        return view('dashboard.UserForm', compact('responses', 'totalUsers', 'form', 'formId', 'formUuid', 'shouldRevealNames'));
    }
}
