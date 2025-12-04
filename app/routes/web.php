<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SurveyController;

Route::get('/', function () {
    return view('welcome');
})->name('Home');

Route::get('/login', function () {
    return view('Login.login');
})->name('login');

Route::prefix('Form')->group(function () {
    Route::get('/', [SurveyController::class, 'list'])->name('Form.list');
    Route::match(['get', 'post'], '/Design', [SurveyController::class, 'create'])->name('Form.create');
});

Route::get('/users', function () {
    return view('User_Management.user');
})->name('users');