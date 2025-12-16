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
    public function index()
    {
        // ดึง Response ทั้งหมดพร้อมข้อมูล User และ Form
        $responses = Response::with(['user', 'form'])
            ->orderBy('Time', 'desc')
            ->get();

        // นับจำนวนผู้ทำแบบประเมินทั้งหมด
        $totalUsers = $responses->count();

        return view('dashboard.UserForm', compact('responses', 'totalUsers'));
    }
}
