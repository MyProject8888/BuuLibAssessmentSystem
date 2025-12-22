<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Validation\ValidationException;
use Throwable;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to Google’s OAuth page.
     */
    public function redirect()
    {
        // return Socialite::driver("google")->with(['prompt' => 'select_account'])->redirect();
        return Socialite::driver("google")->redirect();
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
            return redirect('/')->with('error', 'Google authentication failed.');
        }

        // Check if the user already exists in the database
        $existingUser = User::where('User_Email', $user->getEmail())->first();

        if (!$existingUser) {
            return redirect('auth/login')->with('error', 'กรุณาติดต่อผู้ดูแลระบบเพื่อสร้างบัญชีผู้ใช้');
        }
        if (!$existingUser->User_status) {
            return redirect('auth/login')->with('error', 'บัญชีของคุณถูกปิดใช้งานกรุณาติดต่อผู้ดูแลระบบ');
        }
        Auth::login($existingUser);
        // Redirect the user to the dashboard or any other secure page
        return redirect('/overview');
    }
}
