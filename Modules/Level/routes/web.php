<?php

use Illuminate\Support\Facades\Route;
use Modules\Level\Http\Controllers\LevelController;

Route::resource('levels', LevelController::class)->names('level');
