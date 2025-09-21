<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProfileController;

// Public routes (no authentication required)
Route::prefix('auth')->group(function () {
    Route::post('/register', [ProfileController::class, 'register']);
    Route::post('/login', [ProfileController::class, 'login']);
    // Route::post('/send-otp', [ProfileController::class, 'sendOtp']);
    // Route::post('/verify-otp', [ProfileController::class, 'verifyOtp']);
    Route::get('/test', [ProfileController::class, 'test']);
});

// Protected routes (authentication required)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [ProfileController::class, 'logout']);
    Route::get('/profile', [ProfileController::class, 'profile']);
    
    // Additional protected routes can be added here
    // Route::get('/dashboard', [DashboardController::class, 'index']);
    // Route::post('/profile/update', [ProfileController::class, 'updateProfile']);
    // Route::post('/upload-photo', [ProfileController::class, 'uploadPhoto']);
});
