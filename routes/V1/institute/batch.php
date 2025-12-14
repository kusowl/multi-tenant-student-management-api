<?php

use App\Enums\Roles;
use App\Http\Controllers\V1\Institute\BatchController;
use App\Http\Middleware\EnsureProfileIsComplete;
use Illuminate\Support\Facades\Route;

Route::apiResource('institute.batches', BatchController::class)
    ->middleware([
        'auth:sanctum',
        EnsureProfileIsComplete::class.':'.Roles::Institute->value,
    ]);
