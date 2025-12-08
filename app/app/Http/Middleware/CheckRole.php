<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // ถ้ายังไม่ Login ให้ดีดไปหน้า Login
        if (!Auth::check()) {
            return redirect('/auth/login');
        }

        //ดึง Role ของคนปัจจุบันออกมา
        $userRole = Auth::user()->role->Role_name;
        //เช็คว่า Role ของเขา อยู่ในรายการที่อนุญาตไหม
        if (!in_array($userRole, $roles)) {
            // ถ้าไม่มีสิทธิ์ ให้แสดง Error 403 หรือดีดไปหน้าอื่น
            abort(403, 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้');
        }

        return $next($request);
    }
}
