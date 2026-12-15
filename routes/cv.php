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

// Page publique des tarifs
Route::get('tarifs', function () {
    $packages = \Illuminate\Support\Facades\DB::table('packages')->where('is_active', true)->orderBy('price')->orderBy('id')->get();

    return view('pricing', compact('packages'));
})->name('pricing');
