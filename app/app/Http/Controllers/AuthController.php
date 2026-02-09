<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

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
        $user = User::where('User_name', $data['username'])->first();
        if ($user && $user->User_status !== '1') {
            throw ValidationException::withMessages(['msg' => 'บัญชีของคุณถูกปิดใช้งานกรุณาติดต่อผู้ดูแลระบบ']);
        }
        // ถ้าเจอ User ในระบบ และเป็นแบบ Local
        if ($user && !is_null($user->User_password)) {
            if (Hash::check($data['password'], $user->User_password)) {
                return $this->completeLogin($user, $request);
            } else {
                throw ValidationException::withMessages(['msg' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
            }
        }

        try {
            $accessToken = Cache::remember('buu_oauth_token', 50 * 60, function () {
                $ldapData = User::API_Oauth2('service-api/ldap.loginBuu', 'read', 'm4uWGFUSP39Wl7E0pRlEcvy4F75dCsJK');
                Log::info('Fetched new BUU OAuth token' . json_encode($ldapData));
                return $ldapData['access_token'] ?? null;
            });

            // Log::info('accessToken' . json_encode($accessToken));
            if (!$accessToken) {
                throw new Exception('Cannot get access token');
            }

            $api = User::APILoginBuu('service-api/ldap.loginBuu', $data['username'], $data['password'], $accessToken);
            // API มอ susses
            if (isset($api['status']) && $api['status'] !== 'fail') {
                $apiData = $api['result'];
                // ค้นหา User ที่มีอยู่แล้ว (เช็คทั้ง Username หรือ Email)
                $user = User::where('User_name', $data['username'])
                    ->orWhere('User_Email', $apiData['email'])
                    ->first();

                if ($user && $user->User_status !== '1') {
                    throw ValidationException::withMessages(['msg' => 'บัญชีของคุณถูกปิดใช้งานกรุณาติดต่อผู้ดูแลระบบ']);
                }

                if ($user) {
                    // กรณี "ซ้ำ": ให้ทำการ Sync ข้อมูลจากมอทับลงไป (หรือเลือก Update เฉพาะจุด)
                    $user->update([
                        'User_name'  => $data['username'], // เผื่อกรณี Email ซ้ำแต่ Username ในระบบไม่ตรงกับมอ
                        'User_Email' => $apiData['email'],
                        'login_type' => 'buu',
                        'User_type'   => 'internal',
                        'User_password' => null, // ลบรหัสผ่านเก่าออก
                    ]);
                } else {
                    // กรณี "ไม่ซ้ำเลย": สร้างใหม่
                    $user = User::create([
                        'User_name'   => $data['username'],
                        'User_Email'  => $apiData['email'],
                        'login_type'  => 'buu',
                        'User_type'   => 'internal',
                        'User_status' => '1',
                        'Role_id'     => 3,
                    ]);
                }

                return $this->completeLogin($user, $request);
            }
        } catch (Exception $e) {
            Log::error('BUU API Error: ' . $e->getMessage());
            throw ValidationException::withMessages(['msg' => 'เกิดปัญหาขัดข้องชั่วคราว กรุณาลองใหม่ภายหลัง']);
        }

        throw ValidationException::withMessages(['msg' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
    }

    private function completeLogin($user, $request)
    {
        // dd($user);
        Auth::login($user);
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

    public function login1()
    {
        $Ldap = User::API_Oauth2('service-api/ldap.loginBuu', 'read', 'm4uWGFUSP39Wl7E0pRlEcvy4F75dCsJK');
        $Ldap2 = User::APILoginBuu('service-api/ldap.loginBuu', '', '', $Ldap['access_token']);
        dd($Ldap, $Ldap2);
    }
}
