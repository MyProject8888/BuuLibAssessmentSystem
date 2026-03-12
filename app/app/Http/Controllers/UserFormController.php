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

        // ปกปิดชื่อผู้ตอบทั้งหมดเป็น XXXXX เพื่อความเป็นส่วนตัว
        $shouldRevealNames = false;

        // เติมฟิลด์ช่วยสำหรับแสดงชื่อผู้ตอบ: ปกปิดชื่อทั้งหมดเป็น XXXXX
        foreach ($responses as $resp) {
            $resp->display_name = 'XXXXX';
        }

        return view('dashboard.UserForm', compact('responses', 'totalUsers', 'form', 'formId', 'formUuid', 'shouldRevealNames'));
    }
}
