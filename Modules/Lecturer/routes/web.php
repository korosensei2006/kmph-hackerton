<?php

use Illuminate\Support\Facades\Route;
use Modules\Lecturer\Http\Controllers\LecturerController;

Route::resource('lecturers', LecturerController::class)->names('lecturer');
