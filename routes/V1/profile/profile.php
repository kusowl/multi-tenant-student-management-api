<?php

use App\Http\Controllers\V1\Profile\RoleController;
use App\Http\Controllers\V1\Profile\StudentProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::group(['prefix' => 'user/profile'], function () {
        Route::apiResource('/role', RoleController::class);
        Route::apiResource('/students', StudentProfileController::class);
    });
});
