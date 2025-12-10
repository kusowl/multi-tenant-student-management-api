<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::group(['prefix' => 'v1', 'namespace' => 'App\Http\Controllers\V1'], function () {
    require __DIR__.'/V1/auth/auth.php';
    require __DIR__.'/V1/auth/guest.php';
    require __DIR__.'/V1/profile/profile.php';
    require __DIR__.'/V1/institute/batch.php';
    require __DIR__.'/V1/batch/student.php';
});
