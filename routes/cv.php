<?php

use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CvExportController;
use App\Http\Controllers\CvSectionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('cvs/{cv}/preview', [CvExportController::class, 'preview'])->name('cvs.preview');
    Route::get('cvs/{cv}/pdf', [CvExportController::class, 'pdf'])->name('cvs.pdf');
    Route::get('commander/{slug}', [OrderController::class, 'create'])->name('orders.create');
    Route::get('commandes', [OrderController::class, 'index'])->name('orders.index');
    Route::post('commandes', [OrderController::class, 'store'])->name('orders.store');
    Route::get('admin/commandes', [AdminOrderController::class, 'index'])->name('admin.orders');
    Route::post('admin/commandes/{id}/valider', [AdminOrderController::class, 'verify'])->name('admin.orders.verify');
    Route::post('admin/commandes/{id}/refuser', [AdminOrderController::class, 'reject'])->name('admin.orders.reject');
    Route::resource('cvs', CvController::class)->except('show');
    Route::resource('cvs.sections', CvSectionController::class)->only(['store', 'update', 'destroy']);
});

// Page publique des tarifs
Route::get('tarifs', function () {
    $packages = \Illuminate\Support\Facades\DB::table('packages')->where('is_active', true)->orderBy('price')->orderBy('id')->get();

    return view('pricing', compact('packages'));
})->name('pricing');

// Page d'accueil (remplace celle de Laravel, car ce fichier est chargé en dernier)
Route::view('/', 'home')->name('home');
