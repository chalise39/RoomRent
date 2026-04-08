<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\PropertyApiController;
use App\Http\Controllers\Api\WalletApiController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'data' => [
            'service' => 'realestate-nepal-backend',
            'status' => 'healthy',
        ],
    ]);
});

Route::prefix('v1')->group(function () {
    Route::post('/auth/register', [AuthApiController::class, 'register'])->middleware('throttle:auth-register');
    Route::post('/auth/verify-otp', [AuthApiController::class, 'verifyOtp'])->middleware('throttle:auth-otp');
    Route::post('/auth/login', [AuthApiController::class, 'login'])->middleware('throttle:auth-login');

    Route::get('/properties', [PropertyApiController::class, 'index']);

    Route::middleware('api.token')->group(function () {
        Route::get('/auth/me', [AuthApiController::class, 'me']);
        Route::post('/auth/logout', [AuthApiController::class, 'logout']);

        Route::get('/wallet', [WalletApiController::class, 'show']);
        Route::get('/payments/packages', [WalletApiController::class, 'packages']);

        Route::get('/my-properties', [PropertyApiController::class, 'mine']);
        Route::get('/properties/{property}', [PropertyApiController::class, 'show'])->whereNumber('property');
        Route::post('/properties', [PropertyApiController::class, 'store']);
        Route::post('/properties/{property}/unlock-details', [PropertyApiController::class, 'unlockDetails'])->whereNumber('property');
        Route::post('/properties/{property}/contact-owner', [PropertyApiController::class, 'contactOwner'])->whereNumber('property');
    });
});
