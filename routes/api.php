<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json(['message' => 'API working']);
});

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    //     Route::get('/employees', [EmployeeController::class, 'index'])
    //         ->middleware('permission:view employees');

    //     Route::post('/employees', [EmployeeController::class, 'store'])
    //         ->middleware('permission:create employees');

    //     Route::put('/employees/{id}', [EmployeeController::class, 'update'])
    //         ->middleware('permission:edit employees');

    //     Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])
    //         ->middleware('permission:delete employees');
});
