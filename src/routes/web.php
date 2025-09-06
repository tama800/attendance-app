<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\BreakTimeController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\Admin\AdminAttendanceController;
use App\Http\Controllers\Admin\AdminUserController;

Route::redirect('/', '/attendance');


Route::get('/admin/login', function () {
    session(['url.intended' => '/admin/attendances']);
    return view('admin.login');
})->middleware('guest');

Route::get('/login', function () {
    session()->forget('url.intended');
    return view('auth.login');
})->middleware('guest')->name('login');

Route::middleware(['auth'])->group(function () {
    Route::get('/attendance', [AttendanceController::class, 'dashboard']);
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn']);
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut']);
    Route::post('/attendance/break/start', [BreakTimeController::class, 'start']);
    Route::post('/attendance/break/end', [BreakTimeController::class, 'end']);
    Route::get('/attendance/list', [AttendanceController::class, 'index'])->name('attendance.list');
    Route::redirect('/attendance/index', '/attendance/list', 301);
    Route::get('/attendance/detail/{id}', [AttendanceController::class, 'edit']);
    Route::post('/attendance/detail/{id}', [AttendanceController::class, 'update']);

    Route::get('/stamp_correction_request/list', [RequestController::class, 'index']);
    Route::get('/stamp_correction_request/{id}', [RequestController::class, 'show']);
});

// 管理者
    Route::middleware(['auth'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::get('/', fn () => redirect('/admin/attendances'));
        Route::get('/attendances', [AdminAttendanceController::class, 'index'])
            ->name('attendances.index');
        Route::get('/requests', [RequestController::class, 'index'])
            ->name('requests.index');
        Route::get('/attendances/{id}', [AttendanceController::class, 'edit'])
            ->name('attendances.show');
        Route::post('/attendances/{id}', [AttendanceController::class, 'update'])
            ->name('attendances.update');
        Route::get('/requests/{id}', [RequestController::class, 'show'])
            ->name('requests.show');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/attendances', [AttendanceController::class, 'index'])
            ->name('users.attendances');
    });