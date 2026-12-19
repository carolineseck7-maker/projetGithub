<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Pages publiques
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/produits/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/export-produits', [ProductController::class, 'export'])->name('products.export');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profil (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Import des produits
    Route::get('/admin/import-produits', [ProductController::class, 'importForm'])->name('products.import.form');
    Route::post('/admin/import-produits', [ProductController::class, 'import'])->name('products.import');
});

require __DIR__.'/auth.php';
