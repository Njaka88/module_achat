<?php

namespace App\Http\Controllers;

use App\Models\Virement;
use App\Models\DetailsVirement;
use App\Models\Depot;
use App\Models\Produit;
use App\Models\StockDepot;
use App\Models\MouvementStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VirementController extends Controller
{
    public function index()
    {
        $virements = Virement::with(['depotDepart', 'depotArrivee'])->latest('date_virement')->paginate(15);
        return view('virements.index', compact('virements'));
    }

    public function create()
    {
        $depots = Depot::where('actif', true)->get();
        $produits = Produit::all();
        return view('virements.create', compact('depots', 'produits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_depot_depart' => 'required|exists:depots,id_depot',
            'id_depot_arrivee' => 'required|exists:depots,id_depot|different:id_depot_depart',
            'produits' => 'required|array|min:1',
            'produits.*.id_produit' => 'required|exists:produit,id_produit',
            'produits.*.quantite' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($request) {
            $virement = Virement::create([
                'reference' => 'VIR-' . date('Ymd-His'),
                'id_depot_depart' => $request->id_depot_depart,
                'id_depot_arrivee' => $request->id_depot_arrivee,
                'date_virement' => now(),
                'statut' => 'en_attente',
                'notes' => $request->notes,
            ]);

            foreach ($request->produits as $item) {
                DetailsVirement::create([
                    'id_virement' => $virement->id_virement,
                    'id_produit' => $item['id_produit'],
                    'quantite' => $item['quantite'],
                ]);
            }
        });

        return redirect()->route('virements.index')->with('success', 'Virement créé avec succès.');
    }

    public function show(Virement $virement)
    {
        $virement->load(['depotDepart', 'depotArrivee', 'details.produit']);
        return view('virements.show', compact('virement'));
    }

    public function updateStatut(Request $request, Virement $virement)
    {
        $request->validate([
            'statut' => 'required|in:complete,annule',
        ]);

        if ($virement->statut != 'en_attente') {
            return back()->with('error', 'Ce virement ne peut plus être modifié.');
        }

        DB::transaction(function () use ($request, $virement) {
            $virement->update(['statut' => $request->statut]);

            if ($request->statut == 'complete') {
                foreach ($virement->details as $detail) {
                    // 1. Sortie du dépôt de départ
                    $stockDepart = StockDepot::firstOrNew([
                        'id_depot' => $virement->id_depot_depart,
                        'id_produit' => $detail->id_produit,
                    ]);
                    $stockDepart->quantite -= $detail->quantite;
                    $stockDepart->save();

                    // 2. Entrée dans le dépôt d'arrivée
                    $stockArrivee = StockDepot::firstOrNew([
                        'id_depot' => $virement->id_depot_arrivee,
                        'id_produit' => $detail->id_produit,
                    ]);
                    $stockArrivee->quantite += $detail->quantite;
                    $stockArrivee->save();

                    // 3. Mouvements de stock
                    MouvementStock::create([
                        'id_produit' => $detail->id_produit,
                        'id_categorie' => $detail->produit->id_categorie,
                        'quantite' => -$detail->quantite,
                        'type_mouvement_stock' => 'transfert',
                        'id_depot' => $virement->id_depot_depart,
                        'date_mouv' => now(),
                    ]);

                    MouvementStock::create([
                        'id_produit' => $detail->id_produit,
                        'id_categorie' => $detail->produit->id_categorie,
                        'quantite' => $detail->quantite,
                        'type_mouvement_stock' => 'transfert',
                        'id_depot' => $virement->id_depot_arrivee,
                        'date_mouv' => now(),
                    ]);
                }
            }
        });

        return redirect()->route('virements.index')->with('success', 'Statut du virement mis à jour.');
    }
}
