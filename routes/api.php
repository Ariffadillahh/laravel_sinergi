<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::post('/login', 'signIn');

    Route::post('/register', 'register');
    Route::post('/register/verify-otp', 'verifyOtp');
    Route::post('/register/resend-otp', 'resendRegistrationOtp');

    // Forget Password
    Route::post('/forget-password/send-otp', 'sendPasswordResetOtp');
    Route::post('/forget-password/verify-otp', 'verifyOtpForgetPassword');
    Route::post('/forget-password/resend-otp', 'resendOtpForgetPassword');

});


Route::middleware('auth:sanctum')->group(function () {

    // Auth & Profile
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/setup-profile', [AuthController::class, 'setUp']);

    // User Data Management
    Route::get('/users/regular', [UserController::class, 'getRegularUsers']);
    Route::get('/users/all', [UserController::class, 'getAllUsers']);
    Route::get('/users', [UserController::class, 'getPaginatedUsers']);

    // Admin / Approval Routes
    Route::get('/users/pending', [UserController::class, 'getPendingRequests']);
    Route::post('/users/{id}/approve', [UserController::class, 'approveUser']);
    Route::delete('/users/{id}/reject', [UserController::class, 'rejectUser']);
});
