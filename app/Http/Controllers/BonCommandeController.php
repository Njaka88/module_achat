<?php

namespace App\Http\Controllers;

use App\Models\BonCommande;
use App\Models\DetailsBonCommande;
use App\Models\DemandeAchat;
use App\Models\Fournisseur;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BonCommandeController extends Controller
{
    public function index()
    {
        $bons = BonCommande::with('fournisseur')->latest('date_commande')->paginate(15);
        return view('bons_commande.index', compact('bons'));
    }

    public function create(Request $request)
    {
        $fournisseurs = Fournisseur::where('actif', true)->get();
        $produits = Produit::all();
        $da = null;

        if ($request->has('id_da')) {
            $da = DemandeAchat::with('details.produit')->findOrFail($request->id_da);
        }

        return view('bons_commande.create', compact('fournisseurs', 'produits', 'da'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_fournisseur' => 'required|exists:fournisseurs,id_fournisseur',
            'id_da' => 'nullable|exists:demandes_achat,id_da',
            'produits' => 'required|array|min:1',
            'produits.*.id_produit' => 'required|exists:produit,id_produit',
            'produits.*.quantite' => 'required|numeric|min:0.01',
            'produits.*.prix_unitaire' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $total_ht = 0;
            foreach ($request->produits as $item) {
                $total_ht += $item['quantite'] * $item['prix_unitaire'];
            }

            // Calcul simplifié de la TVA (pour l'exemple, à adapter avec le modèle Taxe)
            $total_tva = $total_ht * 0.20; 
            $total_ttc = $total_ht + $total_tva;

            $bc = BonCommande::create([
                'reference' => 'BC-' . date('Ymd-His'),
                'id_fournisseur' => $request->id_fournisseur,
                'id_da' => $request->id_da,
                'date_commande' => now(),
                'statut' => 'en_attente',
                'total_ht' => $total_ht,
                'total_tva' => $total_tva,
                'total_ttc' => $total_ttc,
                'notes' => $request->notes,
            ]);

            foreach ($request->produits as $item) {
                DetailsBonCommande::create([
                    'id_bc' => $bc->id_bc,
                    'id_produit' => $item['id_produit'],
                    'quantite_commandee' => $item['quantite'],
                    'prix_unitaire_ht' => $item['prix_unitaire'],
                    'total_ligne_ht' => $item['quantite'] * $item['prix_unitaire'],
                ]);
            }

            if ($request->id_da) {
                DemandeAchat::where('id_da', $request->id_da)->update(['statut' => 'transforme']);
            }
        });

        return redirect()->route('bons_commande.index')->with('success', 'Bon de commande créé avec succès.');
    }

    public function show(BonCommande $bonCommande)
    {
        $bonCommande->load(['fournisseur', 'details.produit', 'demandeAchat']);
        return view('bons_commande.show', compact('bonCommande'));
    }

    public function updateStatut(Request $request, BonCommande $bonCommande)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,approuve,annule,reçu_partiel,reçu_total',
        ]);

        $oldStatut = $bonCommande->statut;
        $bonCommande->update(['statut' => $request->statut]);

        // Si le statut passe à "reçu_total", on met à jour les stocks et le prix de revient (CUMP)
        if ($request->statut == 'reçu_total' && $oldStatut != 'reçu_total') {
            DB::transaction(function () use ($bonCommande) {
                foreach ($bonCommande->details as $detail) {
                    $produit = $detail->produit;
                    
                    // 1. Calcul du nouveau CUMP
                    // Formule: ((Stock Actuel * CUMP Actuel) + (Nouvelle Qté * Nouveau Prix)) / (Stock Actuel + Nouvelle Qté)
                    $stockActuel = $produit->stock_calcule;
                    $cumpActuel = $produit->prix_actuel;
                    $nouvelleQte = $detail->quantite_commandee;
                    $nouveauPrix = $detail->prix_unitaire_ht;

                    $nouveauCump = (($stockActuel * $cumpActuel) + ($nouvelleQte * $nouveauPrix)) / ($stockActuel + $nouvelleQte);

                    // Enregistrer dans l'historique des prix
                    \App\Models\HistoriquePrix::create([
                        'id_produit' => $produit->id_produit,
                        'prix_achat' => $nouveauCump,
                        'date_prix' => now(),
                    ]);

                    // 2. Mettre à jour le stock (Dépôt principal par défaut pour cet exemple)
                    $depotPrincipal = \App\Models\Depot::where('principal', true)->first() ?? \App\Models\Depot::first();
                    if ($depotPrincipal) {
                        $stockDepot = \App\Models\StockDepot::firstOrNew([
                            'id_depot' => $depotPrincipal->id_depot,
                            'id_produit' => $produit->id_produit,
                        ]);
                        $stockDepot->quantite += $nouvelleQte;
                        $stockDepot->save();

                        // Créer un mouvement de stock
                        \App\Models\MouvementStock::create([
                            'id_produit' => $produit->id_produit,
                            'quantite' => $nouvelleQte,
                            'type_mouvement_stock' => 'entree',
                            'date_mouv' => now(),
                        ]);
                    }
                }
            });
        }

        return back()->with('success', 'Statut mis à jour et stocks/prix actualisés.');
    }
}
