<?php

use App\Http\Controllers\V1\Auth\AuthenticatedUserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthenticatedUserController::class, 'show']);
    Route::delete('/logout', [AuthenticatedUserController::class, 'destroy']);
});
