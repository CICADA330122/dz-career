<?php

use App\Http\Controllers\CvController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::resource('cvs', CvController::class)->except('show');
});
