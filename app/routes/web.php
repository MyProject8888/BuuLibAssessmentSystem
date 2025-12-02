<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SurveyController;

Route::get('/', function () {
    return view('welcome');
});


Route::prefix('Form')->group(function () {
    Route::match(['get', 'post'], '/', [SurveyController::class, 'create'])->name('Form.create');
});