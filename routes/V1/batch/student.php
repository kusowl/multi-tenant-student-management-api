<?php

use App\Http\Controllers\V1\Batch\BatchStudentController;
use Illuminate\Support\Facades\Route;

Route::apiResource('batches.student', BatchStudentController::class)->except(['update', 'show'])->middleware('auth:sanctum');
