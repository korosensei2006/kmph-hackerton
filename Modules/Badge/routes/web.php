<?php

use Illuminate\Support\Facades\Route;
use Modules\Badge\Http\Controllers\BadgeController;

Route::resource('badges', BadgeController::class)->names('badge');
