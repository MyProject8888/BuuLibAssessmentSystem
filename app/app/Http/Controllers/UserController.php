<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // ดึงข้อมูล User พร้อม Role และ Status
        $users = User::with(['role', 'status'])->get();
        
        return view('User_Management.user', compact('users'));
    }
}
