<?php

use App\Http\Controllers\V1\Batch\BatchStudentController;
use App\Http\Controllers\V1\Batch\BatchTecaherController;
use Illuminate\Support\Facades\Route;

Route::apiResource('batches.student', BatchStudentController::class)->except(['update', 'show'])->middleware('auth:sanctum');
Route::apiResource('batches.teacher', BatchTecaherController::class)->except(['update', 'show'])->middleware('auth:sanctum');
