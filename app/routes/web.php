<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\UserFormExportController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OverviewController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\SubDashboardController;
use App\Http\Controllers\SubDBGraphController;
use App\Http\Controllers\UserFormController;

// หน้าเริ่มต้นของแอป (แสดงหน้าเข้าสู่ระบบ)
// คืออะไร: เส้นทางหลักที่จะนำผู้ใช้ไปยังหน้า Login
// ทำไม: เซ็ตเป็นหน้าเริ่มต้นเพื่อบังคับให้ผู้ใช้เข้าสู่ระบบก่อนเข้าฟีเจอร์ที่ป้องกัน
Route::get('/', [AuthController::class, 'showLogin'])->middleware('prevent-back');

// เส้นทางออกจากระบบ
// คืออะไร: รับคำขอ POST เพื่อทำการ logout และรีเซ็ต session
// ทำไม: ต้องเป็น POST เพื่อความปลอดภัย (CSRF protection) และป้องกันการถูกเรียกโดย link
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// กลุ่มเส้นทางสำหรับการยืนยันตัวตน (Authentication)
// คืออะไร: กำหนดเส้นทางที่เกี่ยวข้องกับการเข้าสู่ระบบ (login) ทั้งแบบแสดงหน้าและรับ POST credential
// ทำไม: แยกไว้ในกลุ่มเพื่อใส่ middleware ร่วม (เช่น prevent-back) และจัดการ prefix ได้ง่าย
Route::middleware('prevent-back')->controller(AuthController::class)->group(function () {
    Route::prefix('auth')->group(function () {
        // แสดงฟอร์มเข้าสู่ระบบ
        Route::get('/login', 'showLogin')->name('show.login');
        // ประมวลผลคำขอเข้าสู่ระบบ (POST)
        Route::post('/login', 'login')->name('login');
    });
});

// กลุ่มเส้นทางที่ต้องการการล็อกอิน (`auth`) และป้องกันการ back-to-cached-pages
// คืออะไร: เส้นทางสำหรับการจัดการระบบภายใน (dashboard, user management)
// ทำไม: จำกัดการเข้าถึงเฉพาะผู้ใช้ที่ล็อกอินและตามบทบาทที่เหมาะสม
Route::middleware(['auth', 'prevent-back'])->group(function () {

    // Media Upload for Form Builder
    Route::post('/upload-media', [SurveyController::class, 'uploadMedia'])->name('upload.media');

    // การจัดการผู้ใช้ (User Management) — จำกัดเฉพาะ Super Admin
    // คืออะไร: CRUD สำหรับผู้ใช้ และการนำเข้าข้อมูลเป็นชุด
    // ทำไม: ฟีเจอร์นี้ต้องการสิทธิ์สูงสุดจึงใช้ middleware `role:Super Admin`
    Route::middleware('role:Super Admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::post('/users/import/preview', [UserController::class, 'importPreview'])->name('users.import.preview');
        Route::post('/users/import', [UserController::class, 'import'])->name('users.import');
        Route::get('/users/template', [UserController::class, 'downloadTemplate'])->name('users.template');
        Route::get('/users/hidden', [UserController::class, 'hiddenUsers'])->name('users.hidden');
        Route::get('/users/{id}/check-delete', [UserController::class, 'checkBeforeDelete'])->name('users.checkBeforeDelete');
        Route::post('/users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/bulk-delete', [UserController::class, 'bulkDestroy'])->name('users.bulkDestroy');
        Route::get('/api/users/search', [UserController::class, 'searchJson'])->name('users.search.json');
    });

    // Overview: หน้าแสดงข้อมูลสรุป/รายงาน
    // คืออะไร: ให้ข้อมูลสรุปของระบบสำหรับผู้ดูแล
    Route::prefix('overview')->controller(OverviewController::class)->group(function () {
        Route::get('/', 'listData')->name('overview');
    });

    // Dashboard & Form management - เฉพาะ Super Admin และ Admin
    // คืออะไร: ส่วนจัดการแบบสอบถามและแดชบอร์ดสำหรับผู้ดูแล
    Route::middleware('role:Super Admin,Admin')->group(function () {
        // Dashboard Routes
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/form-responses', [DashboardController::class, 'formResponsesJson'])->name('dashboard.formResponses');
        Route::get('/subdashboard', [SubDashboardController::class, 'index'])->name('subdashdashboard');

        // Form management (builder + save)
        // คืออะไร: หน้าจอสร้าง/จัดการแบบสอบถาม (builder) และ API สำหรับบันทึก
        // ทำไม: เส้นทางเหล่านี้เป็นส่วนจัดการภายใน จึงอยู่ภายใต้ middleware ของผู้ดูแล
        Route::prefix('Form')->group(function () {
            Route::get('/', [SurveyController::class, 'list'])->name('Form.list');
            Route::get('/status-counts', [SurveyController::class, 'statusCounts'])->name('Form.statusCounts');
            Route::match(['get', 'post'], '/Design', [SurveyController::class, 'create'])->name('Form.create');
            // Save survey payload (called from builder JS)
            Route::post('/save', [SurveyController::class, 'store'])->name('Form.save');
            // Edit existing survey (builder) and update endpoint
            Route::get('/{uuid}/edit', [SurveyController::class, 'edit'])->name('Form.edit');
            Route::post('/{uuid}/update', [SurveyController::class, 'update'])->name('Form.update');
            // Backwards-compatible endpoint used by some older frontend bundles
            Route::post('/save-survey', [SurveyController::class, 'store']);
            // หมายเหตุ: การดู/ส่งแบบสอบถามสำหรับผู้ใช้ทั่วไป (guests) ถูกย้ายออกไปยัง public routes
             Route::post('/{uuid}/clone', [SurveyController::class, 'cloneForm'])->name('Form.clone');
              // JSON: list respondents (names) for a form (used by random picker)
              Route::get('/{uuid}/respondents', [SurveyController::class, 'respondentsJson'])->name('Form.respondents');
        });

        // Subdashboard สำหรับฟอร์มเฉพาะ (analytics)
        Route::get('/Form/{uuid}/subdashboard', [SubDashboardController::class, 'index'])->name('Form.subdashboard');
        // Graph API for subdashboard (pie chart data)
        Route::get('/Form/{uuid}/subdashboard/graph', [SubDBGraphController::class, 'graph'])->name('Form.subdashboard.graph');
    });
});

// Keep a root-level endpoint for legacy frontend POST path /save-survey
// Some older frontend bundles post to /save-survey (no /Form prefix).
// Provide a simple compatibility route so those clients do not get 404s.
Route::post('/save-survey', [SurveyController::class, 'store']);
// Legacy/compat endpoint (kept for old links) - prefer named route 'accept' below
Route::get('/accept/{uuid?}', [SurveyController::class, 'accept'])->name('accept.legacy');
Route::get('/alert/{uuid?}', [SurveyController::class, 'rolealert'])->name('rolealert');

// Public routes for taking and submitting forms (allow guests when form has no role restriction)
Route::get('/Form/{uuid}', [SurveyController::class, 'take'])->name('Form.take');
Route::post('/Form/{uuid}/submit', [SurveyController::class, 'submit'])->name('Form.submit');
Route::get('/Form/{uuid}/status', [SurveyController::class, 'status'])->name('Form.status');
// File upload for respondents
Route::post('/form/upload-file', [SurveyController::class, 'uploadFile'])->name('form.upload-file');

// Canonical accept route used by controllers/apps
Route::get('/Form/{uuid}/accept', [SurveyController::class, 'accept'])->name('accept');
// เปลี่ยนจาก id เป็น uuid
Route::get('/form/take/{uuid}', [SurveyController::class, 'take'])->name('take');
Route::post('/form/submit/{uuid}', [SurveyController::class, 'submit'])->name('submit');
// Alternate lowercase path (kept for compatibility)
Route::get('/form/accept/{uuid}', [SurveyController::class, 'accept'])->name('accept.alias');

// Route to redirect to Google's OAuth page
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');

// Route to handle the callback from Google
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

// test api buu
Route::get('/api/buu', [AuthController::class, 'login1'])->name('auth.google.buu');
Route::get('/api/buu2', function () {
    $Ldap = User::API_Oauth2('service-api/ldap.loginBuu', 'read', 'm4uWGFUSP39Wl7E0pRlEcvy4F75dCsJK');
    dd($Ldap);
})->name('auth.google.buu');

Route::get('/userform', [UserFormController::class, 'index'])->name('user.form');
// Route to display responses for a specific form (clicking a form should go here)
Route::get('/Form/{uuid}/users', [UserFormController::class, 'index'])->name('Form.users');

// check form for training assess
Route::get('/check', [ResponseController::class, 'check'])->name('check.training');
Route::get('/checkSigned', [ResponseController::class, 'checkSigned'])->name('check.training2');
Route::get('/training', function () {
    return redirect()->away('http://dekjummum.buu.in.th:8310/historyenrollment');
});

// Export raw responses as Excel
Route::get('/form/{id}/export', [UserFormExportController::class, 'export'])->name('Form.export');

//test
Route::get('/assessment/{uuid}', [ResponseController::class, 'show'])->name('assessment.show');
Route::post('/assessment/{uuid}/submit', [ResponseController::class, 'store'])->name('assessment.submit');
