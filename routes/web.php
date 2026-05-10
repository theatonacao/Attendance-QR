<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;

// Web routes for the QR Attendance system
Route::get('/', function () {
    return view('welcome');
});

// Group routes that require authentication
Route::middleware(['auth'])->group(function () {

    // Dashboard route with role-based view rendering
    Route::get('/dashboard', function () {

        if(auth()->user()->role == 'admin'){
            return view('admin.dashboard');
        }

        return view('teacher.dashboard');

    })->middleware(['verified'])->name('dashboard');

    // Student management routes
    Route::resource('students', StudentController::class);
    // Attendance management routes
    Route::get('/scanner', [AttendanceController::class, 'scanner']);
    //Process scanned QR attendance
    Route::post('/scan-attendance', [AttendanceController::class, 'scan']);
    // Attendance report route
    Route::get('/attendance-report', [AttendanceController::class, 'report'])->name('attendance.report');
});

// Include authentication routes (login, registration, etc.)
require __DIR__.'/auth.php';