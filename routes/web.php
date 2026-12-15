<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AdminManageController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [AuthController::class, 'home'])->name('home');
    Route::middleware('role:student')->prefix('student')->group(function () {
        Route::get('/', [StudentController::class, 'dashboard'])->name('student.dashboard');
        Route::get('/grades', [StudentController::class, 'grades'])->name('student.grades');
        Route::get('/timetable', [StudentController::class, 'timetable'])->name('student.timetable');
        Route::get('/absences', [StudentController::class, 'absences'])->name('student.absences');
    });
    Route::middleware('role:teacher')->prefix('teacher')->group(function () {
        Route::get('/', [TeacherController::class, 'dashboard'])->name('teacher.dashboard');
        Route::get('/lessons/{lesson}', [TeacherController::class, 'lesson'])->name('teacher.lesson');
        Route::post('/lessons/{lesson}/grades', [TeacherController::class, 'storeGrade'])->name('teacher.grades.store');
        Route::post('/lessons/{lesson}/absences', [TeacherController::class, 'storeAbsences'])->name('teacher.absences.store');
    });
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/students', [AdminManageController::class, 'students'])->name('admin.students');
        Route::post('/students', [AdminManageController::class, 'storeStudent'])->name('admin.students.store');

        Route::get('/subjects', [AdminManageController::class, 'subjects'])->name('admin.subjects');
        Route::post('/subjects', [AdminManageController::class, 'storeSubject'])->name('admin.subjects.store');

        Route::get('/timetable', [AdminManageController::class, 'timetable'])->name('admin.timetable');
        Route::post('/timetable', [AdminManageController::class, 'storeLesson'])->name('admin.lessons.store');
        Route::delete('/timetable/{lesson}', [AdminManageController::class, 'destroyLesson'])->name('admin.lessons.destroy');
        
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/schools', [AdminController::class, 'storeSchool'])->name('admin.schools.store');

        Route::get('/classes', [AdminController::class, 'classes'])->name('admin.classes');
        Route::post('/classes', [AdminController::class, 'storeClass'])->name('admin.classes.store');

        Route::get('/teachers/create', [AdminController::class, 'createTeacher'])->name('admin.teachers.create');
        Route::post('/teachers', [AdminController::class, 'storeTeacher'])->name('admin.teachers.store');
    });
});