<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Response;
use App\Models\Form;
use Illuminate\Support\Facades\Auth;

class OverviewController extends Controller
{
    public function index()
    {
        return view('overview.overview');
    }

    public function listData(Request $request)
    {
        try {
            // 1. ดึง User ปัจจุบัน
            $user = Auth::user();

            // หรือถ้ายังไม่ได้ทำ login: $user = \App\Models\User::find(1);

            // 2. เริ่ม Query จาก Form
            $query = \App\Models\Form::query();

            // --- กรอง 1: แสดงเฉพาะ Form ที่ Role ของ User นี้มีสิทธิ์เห็น ---
            // (เช็คจากตาราง Form_Role_Assignment)
            $query->whereHas('roles', function ($q) use ($user) {
                $q->where('Role.Role_id', $user->Role_id);
            });

            // --- กรอง 2: ตรวจสอบสถานะ ---
            // เพิ่ม field ชื่อ 'is_submitted' ติดไปกับข้อมูล
            // โดยใช้ withExists เช็คว่า User คนนี้ มีข้อมูลในตาราง Response ไหม
            $query->withExists(['responses as is_submitted' => function ($q) use ($user) {
                $q->where('User_id', $user->User_id);
            }]);

            // -- Filter จาก Dropdown --
            if ($request->filled('status')) {
                if ($request->status == 'done') {
                    // เลือก "ทำแล้ว": ดึงเฉพาะ Form ที่ User คนนี้มี Response
                    $query->whereHas('responses', function ($q) use ($user) {
                        $q->where('User_id', $user->User_id);
                    });
                } elseif ($request->status == 'todo') { // หรือค่าที่คุณตั้งไว้สำหรับ "ที่ต้องทำ"
                    // เลือก "ที่ต้องทำ": ดึงเฉพาะ Form ที่ "ไม่มี" Response ของ User คนนี้
                    $query->whereDoesntHave('responses', function ($q) use ($user) {
                        $q->where('User_id', $user->User_id);
                    });
                }
            }
            // --- Filter: Search ชื่อ ---
            if ($request->filled('search')) {
                $query->where('Form_name', 'like', '%' . $request->search . '%');
            }

            // --- Filter: วันที่ (เช็ควันหมดอายุ Form_end_date) ---
            if ($request->filled('date')) {
                $query->whereDate('Form_end_date', $request->date);
            }

            // 3. Pagination + เรียงลำดับ
            $assessments = $query->orderBy('Form_id', 'desc')
                ->paginate(10);


            //dd($assessments);

            return view('overview.overview', compact('assessments'));
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
