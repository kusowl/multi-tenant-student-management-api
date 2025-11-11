<?php

use App\Http\Controllers\V1\Auth\AuthenticatedUserController;
use App\Http\Controllers\V1\Auth\RegisteredUserController;
use App\Http\Controllers\V1\Auth\VerifiedUserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::post('/register', RegisteredUserController::class);

    Route::post('/login', [AuthenticatedUserController::class, 'store']);

    Route::post('/email/verify', [VerifiedUserController::class, 'show'])->middleware('throttle:6,1')->name('verification.verify');

    Route::post('/email/verify/resend', [VerifiedUserController::class, 'resendEmail'])->middleware('throttle:6,1')->name('verification.send');
});
