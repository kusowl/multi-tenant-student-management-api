<?php

use App\Http\Controllers\V1\Institute\BatchController;
use Illuminate\Support\Facades\Route;

// TODO: add permission middleware
Route::apiResource('institute.batches', BatchController::class)->middleware('auth:sanctum');
