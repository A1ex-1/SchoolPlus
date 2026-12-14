<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', [AuthController::class, 'home'])->name('home');

    Route::get('/student', [StudentController::class, 'dashboard'])->middleware('role:student');

    Route::get('/teacher', fn () => view('teacher.dashboard'))->middleware('role:teacher');
    Route::get('/admin', fn () => view('admin.dashboard'))->middleware('role:admin');
});