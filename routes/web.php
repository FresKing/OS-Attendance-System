<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/attendance');

Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
Route::get('/attendance/{employee}/status', [AttendanceController::class, 'status'])->name('attendance.status');
Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])
    ->middleware('throttle:attendance')
    ->name('attendance.check-in');
Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])
    ->middleware('throttle:attendance')
    ->name('attendance.check-out');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('sites', SiteController::class)->except(['show']);
    Route::resource('employees', EmployeeController::class)->except(['show']);

    Route::get('/attendances', [AttendanceReportController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/{attendance}', [AttendanceReportController::class, 'show'])->name('attendances.show');
});
