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
use App\Http\Controllers\SubDashboardController;
use App\Http\Controllers\UserFormController;

Route::get('/', [AuthController::class, 'showLogin'])->middleware('prevent-back');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('prevent-back')->controller(AuthController::class)->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('/login', 'showLogin')->name('show.login');
        Route::post('/login', 'login')->name('login');
    });
});

Route::middleware(['auth', 'prevent-back'])->group(function () {

    // User Management Routes - Super Admin Only
    Route::middleware('role:Super Admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::post('/users/import/preview', [UserController::class, 'importPreview'])->name('users.import.preview');
        Route::post('/users/import', [UserController::class, 'import'])->name('users.import');
        Route::get('/users/template', [UserController::class, 'downloadTemplate'])->name('users.template');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // overview
    Route::prefix('overview')->controller(OverviewController::class)->group(function () {
        // Route::get('/', 'index')->name('overview');
        Route::get('/', 'listData')->name('overview');
    });

    // Dashboard & Form management - only for Super Admin and Admin
    Route::middleware('role:Super Admin,Admin')->group(function () {
        // Dashboard Routes
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/top-forms', [DashboardController::class, 'topFormsJson'])->name('dashboard.topForms');
        Route::get('/subdashboard', [SubDashboardController::class, 'index'])->name('subdashdashboard');

        Route::prefix('Form')->group(function () {
            Route::get('/', [SurveyController::class, 'list'])->name('Form.list');
            Route::match(['get', 'post'], '/Design', [SurveyController::class, 'create'])->name('Form.create');
            // Save survey payload (called from builder JS)
            Route::post('/save', [SurveyController::class, 'store'])->name('Form.save');
            // Backwards-compatible endpoint used by the frontend
            Route::post('/save-survey', [SurveyController::class, 'store']);
            // Note: viewing/submitting forms moved to public routes so guests can access
        });

        // Route to show subdashboard for a specific form (analytics page)
        Route::get('/Form/{id}/subdashboard', [SubDashboardController::class, 'index'])->name('Form.subdashboard');
    });
});

// Keep a root-level endpoint for legacy frontend POST path /save-survey
// Some older frontend bundles post to /save-survey (no /Form prefix).
// Provide a simple compatibility route so those clients do not get 404s.
Route::post('/save-survey', [SurveyController::class, 'store']);
Route::get('/accept/{formId?}', [SurveyController::class, 'accept'])->name('accept');
Route::get('/alert/{formId?}', [SurveyController::class, 'rolealert'])->name('rolealert');

// Public routes for taking and submitting forms (allow guests when form has no role restriction)
Route::get('/Form/{id}', [SurveyController::class, 'take'])->name('Form.take');
Route::post('/Form/{id}/submit', [SurveyController::class, 'submit'])->name('Form.submit');

// Backwards-compatible Accept URL used by some frontends: /Form/{id}/accept
Route::get('/Form/{id}/accept', [SurveyController::class, 'accept']);


// Route to redirect to Google's OAuth page
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');

// Route to handle the callback from Google
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::get('/userform', [UserFormController::class, 'index'])->name('user.form');
// Route to display responses for a specific form (clicking a form should go here)
Route::get('/Form/{id}/users', [UserFormController::class, 'index'])->name('Form.users');
