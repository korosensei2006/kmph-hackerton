<?php

use Illuminate\Support\Facades\Route;
use Modules\Attempt\Http\Controllers\AttemptController;

Route::resource('attempts', AttemptController::class)->names('attempt');
