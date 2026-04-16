<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FaceRegistrationController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// ─── Guest Routes ─────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// ─── Redirect root to dashboard ──────────────────────────
Route::get('/', fn() => redirect()->route('dashboard'));

// ─── Authenticated Routes ─────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Admin & Guru Routes ───────────────────────────────
    Route::middleware('role:admin,guru')->group(function () {
        // Students CRUD
        Route::resource('students', StudentController::class);

        // Classrooms CRUD
        Route::resource('classrooms', ClassroomController::class);

        // Face Registration
        Route::get('/face', [FaceRegistrationController::class, 'index'])->name('face.index');
        Route::get('/face/register/{student}', [FaceRegistrationController::class, 'register'])->name('face.register');
        Route::post('/face/register/{student}', [FaceRegistrationController::class, 'store'])->name('face.store');
        Route::delete('/face/encoding/{faceEncoding}', [FaceRegistrationController::class, 'deleteEncoding'])->name('face.delete');

        // Attendance Camera
        Route::get('/attendance/camera', [AttendanceController::class, 'camera'])->name('attendance.camera');

        // Attendance History & Export
        Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('attendance.history');
        Route::get('/attendance/export/pdf', [AttendanceController::class, 'exportPdf'])->name('attendance.export.pdf');
        Route::get('/attendance/export/excel', [AttendanceController::class, 'exportExcel'])->name('attendance.export.excel');
    });

    // ── Admin Only Routes ─────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
