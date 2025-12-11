<?php

use App\Http\Controllers\AuthController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OverviewController;

Route::get('/', [AuthController::class, 'showLogin']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('/login', 'showLogin')->name('show.login');
        Route::post('/login', 'login')->name('login');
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

    Route::prefix('Form')->group(function () {
    Route::get('/', [SurveyController::class, 'list'])->name('Form.list');
    Route::match(['get', 'post'], '/Design', [SurveyController::class, 'create'])->name('Form.create');
    // Save survey payload (called from builder JS)
    Route::post('/save', [SurveyController::class, 'store'])->name('Form.save');
    // Backwards-compatible endpoint used by the frontend
    Route::post('/save-survey', [SurveyController::class, 'store']);
});
});

// Keep a root-level endpoint for legacy frontend POST path `/save-survey`
Route::post('/save-survey', [SurveyController::class, 'store']);





Route::get('/overview', [OverviewController::class, 'index'])->name('overview');


Route::get('/users', [UserController::class, 'index'])->name('users');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

