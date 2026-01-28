<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('overview');
        }
        return view('Login.login');
    }

    public function login(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('overview');
        }
        $data = $request->all();

        // ตรงนี้จะทำงานได้ ถ้า Model map ถูกต้อง
        $User = User::where('User_name', $data['username'])->first();

        // เช็คว่า User มีอยู่หรือไม่
        if (!$User) {
            throw ValidationException::withMessages(['msg' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
        }

        // เช็ค User ถูกปิดใช้งานหรือไม่
        if ($User->User_status !== '1') { // หรือใช้ != '1' ถ้า status เป็น string
            throw ValidationException::withMessages(['msg' => 'บัญชีของคุณถูกปิดใช้งานกรุณาติดต่อผู้ดูแลระบบ']);
        }

        // เช็ครหัสผ่าน
        if (!Hash::check($data['password'], $User->User_password)) {
            throw ValidationException::withMessages(['msg' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
        }

        // Login สำเร็จ
        Auth::login($User);
        $request->session()->regenerate();

        return redirect()->route('overview');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('show.login');
    }
}
