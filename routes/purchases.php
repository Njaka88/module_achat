<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\DemandeAchatController;
use App\Http\Controllers\BonCommandeController;

Route::middleware('web')->group(function () {
    // Fournisseurs
    Route::resource('fournisseurs', FournisseurController::class);

    // Demandes d'achat
    Route::resource('demandes-achat', DemandeAchatController::class);
    Route::patch('demandes-achat/{demande_achat}/statut', [DemandeAchatController::class, 'updateStatut'])->name('demandes-achat.updateStatut');

    // Bons de commande
    Route::resource('bons-commande', BonCommandeController::class);
    Route::patch('bons-commande/{bon_commande}/statut', [BonCommandeController::class, 'updateStatut'])->name('bons-commande.updateStatut');
});
