<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OverviewController;
use App\Http\Controllers\UserFormController;
use App\Http\Controllers\SubDashboardController;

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

    // User Management Routes - Super Admin Only
    Route::middleware('role:Super Admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // Dashboard Routes
    Route::get('/overview', [OverviewController::class, 'index'])->name('overview');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/subdashboard', [SubDashboardController::class, 'index'])->name('subdashdashboard');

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



// Route to redirect to Google's OAuth page
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');

// Route to handle the callback from Google
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::prefix('Form')->group(function () {
    Route::get('/', [SurveyController::class, 'list'])->name('Form.list');
    Route::match(['get', 'post'], '/Design', [SurveyController::class, 'create'])->name('Form.create');
    // Public route for taking/responding to a survey by id
    Route::get('/{id}', [SurveyController::class, 'take'])->name('Form.take');
});

Route::get('/overview', [OverviewController::class, 'index'])->name('overview');


Route::get('/users', [UserController::class, 'index'])->name('users');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/userform', [UserFormController::class, 'index'])->name('user.form');

Route::get('/subdashboard', [SubDashboardController::class, 'index'])->name('subdashdashboard');