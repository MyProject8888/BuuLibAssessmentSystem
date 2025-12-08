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
            return redirect()->route('Home');
        }
        return view('Login.login');

    }
    public function login(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('Home');
        }
        $data = $request->all();

        // ตรงนี้จะทำงานได้ ถ้า Model map ถูกต้อง
        $User = User::where('User_name', $data['username'])->first();


        // เช็ค User และ รหัสผ่าน (แบบ hash)
        if ($User && Hash::check($data['password'], $User->User_password)) {
            Auth::login($User);
            $request->session()->regenerate();
            return redirect()->route('Home');
        }
        // $request->validate([
        //     'username' => 'required',
        //     'password' => 'required|string',
        // ]);

        // $credentials = [
        //     'User_name' => $request->username,
        //     'password' => $request->password
        // ];

        // if (Auth::attempt($credentials)) {
        //     $request->session()->regenerate();

        //     return redirect()->route('Home');
        // }

        throw ValidationException::withMessages(['msg' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);

    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('show.login');
    }
}