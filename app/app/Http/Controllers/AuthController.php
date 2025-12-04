<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function showLogin()
    {
        return view('Login.login');
    }
    public function login(Request $request)
    {
        $data = $request->all();

        // ตรงนี้จะทำงานได้ ถ้า Model map ถูกต้อง
        $User = User::where('User_name', $data['username'])->first();
        $pass = hash::check($data['password'], $User->User_password);

        // เช็ค User และ รหัสผ่าน (แบบ Plain text ตามที่คุณทำอยู่)
        if ($User && $User->User_password == $pass) {
            Auth::login($User);
            $request->session()->regenerate();
            return redirect()->route('Home');
        } else {
            // dd('login fail No data User');
            return back()->withErrors(['msg' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
        }
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}