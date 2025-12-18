<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to Google’s OAuth page.
     */
    public function redirect($type)
    {
        session(['login_user_type' => $type]);
        return Socialite::driver("google")->with(['prompt' => 'select_account'])->redirect();
    }

    /**
     * Handle the callback from Google.
     */
    public function callback()
    {
        try {
            // Get the user information from Google
            $user = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            session()->forget('login_user_type');
            return redirect('/')->with('error', 'Google authentication failed.');
        }
        $type = session('login_user_type');
        if ($type === 'internal') {
            $email = $user->getEmail();

            // เช็คว่าเป็นอีเมลองค์กรหรือไม่
            if (!str_ends_with($email, '@go.buu.ac.th')) { // เปลี่ยนเป็นโดเมนของคุณ
                session()->forget('login_user_type');
                return redirect('auth/login')->with('error', 'กรุณาใช้อีเมล @go.buu.ac.th');
            }
        }

        if ($type === 'external') {
            $email = $user->getEmail();

            // เช็คว่าเป็นอีเมลองค์กรหรือไม่
            if (str_ends_with($email, '@go.buu.ac.th')) { // เปลี่ยนเป็นโดเมนของคุณ
                session()->forget('login_user_type');
                return redirect('auth/login')->with('error', 'กรุณาเลือก login @go.buu.ac.th');
            }
        }

        // Check if the user already exists in the database
        $existingUser = User::where('User_Email', $user->getEmail())->first();

        if ($existingUser) {
            if ($existingUser->User_status !== '1') {
                session()->forget('login_user_type');
                return redirect('auth/login')->with('error', 'บัญชีของคุณถูกปิดใช้งาน');
            }

            // เช็ค User_type ตรงกันหรือไม่
            if ($existingUser->User_type !== $type) {
                session()->forget('login_user_type');
                return redirect('auth/login')->with(
                    'error',
                    'บัญชีนี้ลงทะเบียนเป็น ' .
                        ($existingUser->User_type === 'internal' ? 'ผู้ใช้ภายใน' : 'ผู้ใช้ทั่วไป') .
                        ' กรุณาใช้ปุ่ม Login ที่ถูกต้อง'
                );
            }

            Auth::login($existingUser);
        } else {
            // Otherwise, create a new user and log them in
            $newUser = User::updateOrCreate([
                'User_Email' => $user->getEmail()
            ], [
                'User_name' => $user->getName(),
                'User_password' => bcrypt(Str::random(16)), // Set a random password
                'User_created_at' => now(),
                'Role_id' => 3,
                'User_status' => '1',
                'User_type' => $type
            ]);

            Auth::login($newUser);
        }

        // Redirect the user to the dashboard or any other secure page
        return redirect('/overview');
    }
}
