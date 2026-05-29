<?php

use Illuminate\Support\Facades\Route;
use Modules\Identity\app\Http\Controllers\AdminAuthController;
use Modules\Identity\app\Http\Controllers\StaffAuthController;

Route::prefix('admin')->group(function () {
    Route::post('login', [AdminAuthController::class, 'login']);
    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout']);
    });
});

Route::prefix('staff')->group(function () {
    Route::post('login', [StaffAuthController::class, 'login']);
    Route::middleware('auth:staff')->group(function () {
        Route::post('logout', [StaffAuthController::class, 'logout']);
    });
});

Route::prefix('auth')->group(function () {
    Route::post('register', [\Modules\Identity\app\Http\Controllers\RegisterController::class, 'index']);
});
