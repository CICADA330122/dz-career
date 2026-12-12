<?php

use App\Http\Controllers\CvController;
use App\Http\Controllers\CvExportController;
use App\Http\Controllers\CvSectionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('cvs/{cv}/preview', [CvExportController::class, 'preview'])->name('cvs.preview');
    Route::get('cvs/{cv}/pdf', [CvExportController::class, 'pdf'])->name('cvs.pdf');
    Route::resource('cvs', CvController::class)->except('show');
    Route::resource('cvs.sections', CvSectionController::class)->only(['store', 'update', 'destroy']);
});
