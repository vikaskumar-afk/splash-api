<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CustomerRoleController;
use App\Http\Controllers\Api\V1\OnboardingController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/customer')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register'])->name('customer.register');
    Route::post('/login', [AuthController::class, 'login'])->name('customer.login');


    Route::get('/customer-roles', [CustomerRoleController::class, 'index'])->name('customer.roles');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/onboarding', [OnboardingController::class, 'update']);
    });
});