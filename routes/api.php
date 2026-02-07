<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\EmployeeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('auth/logout', [AuthController::class, 'logout']);
    
    // Employees
    Route::apiResource('employees', EmployeeController::class);
    
    // Attendance
    Route::apiResource('attendances', AttendanceController::class)->except(['store']);
    Route::post('attendances/clock', [AttendanceController::class, 'store']);
    Route::get('attendances/{employee}/status', [AttendanceController::class, 'currentStatus']);
    Route::get('attendances/report/pdf', [AttendanceController::class, 'generatePdfReport']);
    Route::get('attendances/report/excel', [AttendanceController::class, 'generateExcelReport']);
});