<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CustomerRoleController;
use App\Http\Controllers\Api\V1\OnboardingController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Middleware\VerifyResetToken;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/customer')->group(function (): void {
    // Forgot Password
    Route::post('/forgot-password', [ForgotPasswordController::class, 'forgotPassword'])->name('customer.forgot-password');
    Route::post('/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('customer.verify-otp');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])
        ->middleware(VerifyResetToken::class)
        ->name('customer.reset-password');

    // Auth
    Route::post('/register', [AuthController::class, 'register'])->name('customer.register');
    Route::post('/login', [AuthController::class, 'login'])->name('customer.login');

    // Customer Roles
    Route::get('/customer-roles', [CustomerRoleController::class, 'index'])->name('customer.roles');
    
    // Onboarding
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/onboarding', [OnboardingController::class, 'update']);
    });

    // Route::get('/feelings', [FeelingsController::class, 'index'])->name('customer.roles');

});