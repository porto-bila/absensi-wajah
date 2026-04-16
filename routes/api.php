<?php

use App\Http\Controllers\Api\FaceRecognitionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// ─── Face Recognition API (no auth for camera kiosk mode) ──
Route::prefix('face')->group(function () {
    Route::get('/descriptors', [FaceRecognitionController::class, 'getDescriptors']);
    Route::post('/register', [FaceRecognitionController::class, 'register']);
    Route::post('/recognize', [FaceRecognitionController::class, 'markAttendance']);
});

// ─── Attendance API ────────────────────────────────────────
Route::post('/attendance/mark', [FaceRecognitionController::class, 'markAttendance']);

// ─── Stats API ─────────────────────────────────────────────
Route::get('/attendance/stats', [DashboardController::class, 'statsApi']);
