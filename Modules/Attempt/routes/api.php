<?php

use Illuminate\Support\Facades\Route;
use Modules\Attempt\Http\Controllers\AttemptController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('attempts', AttemptController::class)->names('attempt');
});
