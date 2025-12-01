<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/employees', [EmployeeController::class, 'index']);
Route::post('/employees', [EmployeeController::class, 'create']);
Route::put('/employees', [EmployeeController::class, 'update']);
Route::delete('/employees', [EmployeeController::class, 'delete']);
