<?php

use Illuminate\Support\Facades\Route;
use Modules\Judge\Http\Controllers\JudgeController;

Route::resource('judges', JudgeController::class)->names('judge');
