<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\MouvementStockController;
use App\Http\Controllers\InventaireController;
use App\Http\Controllers\DepotController;
use App\Http\Controllers\UniteMesureController;
use App\Http\Controllers\TaxeController;
use App\Http\Controllers\LivraisonController;
use App\Http\Controllers\HistoriquePrixController;
use App\Http\Controllers\VirementController;

Route::middleware('web')->group(function () {
    // Produits & Catégories
    Route::resource('produits', ProduitController::class);
    Route::resource('categories', CategorieController::class);

    // Mouvements de stock
    Route::resource('mouvements', MouvementStockController::class);

    // Virements (Transferts)
    Route::resource('virements', VirementController::class);
    Route::patch('virements/{virement}/statut', [VirementController::class, 'updateStatut'])->name('virements.update-statut');

    // Inventaires
    Route::resource('inventaires', InventaireController::class);
    Route::patch('inventaires/{inventaire}/reel', [InventaireController::class, 'updateReel'])->name('inventaires.updateReel');
    Route::post('inventaires/{inventaire}/valider', [InventaireController::class, 'valider'])->name('inventaires.valider');

    // Livraisons
    Route::resource('livraisons', LivraisonController::class);

    // Historique des prix
    Route::resource('historique-prix', HistoriquePrixController::class);

    // Référentiels Stock
    Route::resource('depots', DepotController::class);
    Route::resource('unites', UniteMesureController::class)->except(['show']);
    Route::resource('taxes', TaxeController::class)->except(['show']);
});
