<?php

use App\Http\Controllers\CvController;
use App\Http\Controllers\CvSectionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::resource('cvs', CvController::class)->except('show');
    Route::resource('cvs.sections', CvSectionController::class)->only(['store', 'update', 'destroy']);
});
