<?php

use Illuminate\Support\Facades\Route;
use Modules\Judge\Http\Controllers\JudgeController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('judges', JudgeController::class)->names('judge');
});
