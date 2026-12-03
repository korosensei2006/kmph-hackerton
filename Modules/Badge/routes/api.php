<?php

use Illuminate\Support\Facades\Route;
use Modules\Badge\Http\Controllers\BadgeController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('badges', BadgeController::class)->names('badge');
});
