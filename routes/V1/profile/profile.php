<?php

use App\Http\Controllers\V1\Profile\InstituteProfileController;
use App\Http\Controllers\V1\Profile\RoleController;
use App\Http\Controllers\V1\Profile\StudentProfileController;
use App\Http\Controllers\V1\Profile\TeacherProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::group(['prefix' => 'user/profile'], function () {
        Route::apiResource('/roles', RoleController::class);
        Route::apiResource('/students', StudentProfileController::class);
        Route::apiResource('/teachers', TeacherProfileController::class);
        Route::apiResource('/institutes', InstituteProfileController::class);
    });
});
