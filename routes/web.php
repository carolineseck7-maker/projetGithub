<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Pages publiques
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/produits/{product}', [ProductController::class, 'show'])->name('products.show');

// Import : réservé aux utilisateurs connectés
Route::middleware('auth')->group(function () {
    Route::get('/admin/import-produits', [ProductController::class, 'importForm'])->name('products.import.form');
    Route::post('/admin/import-produits', [ProductController::class, 'import'])->name('products.import');
});


