<?php

use Illuminate\Support\Facades\Route;
use Modules\Lecturer\Http\Controllers\LecturerController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('lecturers', LecturerController::class)->names('lecturer');
});
