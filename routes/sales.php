<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VenteController;

Route::middleware('web')->group(function () {
    // Ventes
    Route::get('/ventes', [VenteController::class, 'index'])->name('ventes.index');
    Route::get('/ventes/create', [VenteController::class, 'create'])->name('ventes.create');
    Route::post('/ventes', [VenteController::class, 'store'])->name('ventes.store');
    Route::get('/ventes/{id_ticket}', [VenteController::class, 'show'])->name('ventes.show');

    // Panier
    Route::get('/panier', [VenteController::class, 'indexPanier'])->name('panier.index');
    Route::post('/panier/add', [VenteController::class, 'addToCart'])->name('panier.addToCart');
    Route::delete('/panier/remove/{id_produit}', [VenteController::class, 'removeFromCart'])->name('ventes.removeFromCart');
});
