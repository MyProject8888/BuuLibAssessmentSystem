<?php

use App\Http\Controllers\AuthController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('Home');
    }
    return redirect()->route('show.login');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::prefix('Auth')->group(function () {
        Route::get('/Login', 'showLogin')->name('show.login');
        Route::post('/Login', 'login')->name('login');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/home', function () {
        return view('home', ['tests' => Auth::user()]);
    })->name('Home');

    Route::middleware('role:Super Admin')->group(function () {
        Route::get('/users', function () {
            return view('User_Management.user');
        })->name('users');
    });
});

Route::prefix('Form')->group(function () {
    Route::get('/', [SurveyController::class, 'list'])->name('Form.list');
    Route::match(['get', 'post'], '/Design', [SurveyController::class, 'create'])->name('Form.create');
});

Route::get('/users', [UserController::class, 'index'])->name('users');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');