<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
            // dd($user);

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

            if ($request->filled('search')) {
                $query->where('Form_name', 'like', '%' . $request->search . '%');
            }

            // Date filter
            if ($request->filled('date')) {
                $query->whereDate('Form_end_date', $request->date);
            }

            // Status filter
            // dd($request->filled('status'));
            if ($request->filled('status') && $request->status !== 'all') {
                if ($request->status === 'pending') {
                    // ยังไม่ได้ทำ → ไม่มี response ของ user นี้
                    $query->whereDoesntHave('responses', function ($q) use ($user) {
                        $q->where('User_id', $user->User_id);
                    });
                } elseif ($request->status === 'completed') {
                    // ทำแล้ว → มี response ของ user นี้
                    $query->whereHas('responses', function ($q) use ($user) {
                        $q->where('User_id', $user->User_id);
                    });
                }
            }

            // --- 7. เรียงจากวันใกล้หมด ---
            $assessments = $query
                ->where('Form_status', 1)      // ใช้ status เป็นตัวกรอง
                ->orderByRaw('Form_end_date IS NULL')     // null ไปท้าย
                ->orderBy('Form_end_date', 'asc')   // ใกล้หมดขึ้นก่อน
                ->paginate(10)
                ->withQueryString();

            // if ($request->ajax()) {
            //     return view('path.to._table_overview', compact('assessments'))->render();
            // }

            // ถ้าโหลดปกติ ให้ return หน้าเต็ม
            return view('overview.overview', compact('assessments'));
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
