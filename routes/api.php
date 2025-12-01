<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ShifhtController;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function () {
    Route::get('/employees', [EmployeeController::class, 'index']);
    Route::post('/employees', [EmployeeController::class, 'create']);
    Route::put('/employees', [EmployeeController::class, 'update']);
    Route::delete('/employees', [EmployeeController::class, 'delete']);

    Route::get('/shifts', [ShifhtController::class, 'index']);
    Route::post('/shifts', [ShifhtController::class, 'create']);
    Route::put('/shifts', [ShifhtController::class, 'update']);
    Route::delete('/shifts', [ShifhtController::class, 'delete']);

    Route::get('/employees/{employee}/attendances', [AttendanceController::class, 'reports']);
    Route::post('/employees/{employee}/shifts/{shift}/check-in', [AttendanceController::class, 'checkIn']);
    Route::post('/employees/{employee}/shifts/{shift}/check-out', [AttendanceController::class, 'checkOut']);
});

