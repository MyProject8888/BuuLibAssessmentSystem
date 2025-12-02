<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SurveyController;

Route::get('/', function () {
    return view('welcome');
})->name('Home');


Route::prefix('Form')->group(function () {
    Route::match(['get', 'post'], '/Design', [SurveyController::class, 'create'])->name('Form.create');
});