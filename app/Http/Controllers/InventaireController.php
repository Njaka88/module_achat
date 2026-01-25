<?php

namespace App\Http\Controllers;

use App\Models\Inventaire;
use App\Models\DetailsInventaire;
use App\Models\Depot;
use App\Models\StockDepot;
use App\Models\Produit;
use App\Models\MouvementStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventaireController extends Controller
{
    public function index()
    {
        $inventaires = Inventaire::with('depot')->latest('date_inventaire')->paginate(15);
        return view('inventaires.index', compact('inventaires'));
    }

    public function create()
    {
        $depots = Depot::where('actif', true)->get();
        return view('inventaires.create', compact('depots'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_depot' => 'required|exists:depots,id_depot',
            'date_inventaire' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $inventaire = Inventaire::create([
                'reference' => 'INV-' . date('Ymd-His'),
                'id_depot' => $request->id_depot,
                'date_inventaire' => $request->date_inventaire,
                'statut' => 'brouillon',
                'notes' => $request->notes,
            ]);

            // Pré-remplir avec les stocks actuels du dépôt
            $stocks = StockDepot::where('id_depot', $request->id_depot)->get();
            foreach ($stocks as $stock) {
                DetailsInventaire::create([
                    'id_inventaire' => $inventaire->id_inventaire,
                    'id_produit' => $stock->id_produit,
                    'stock_theorique' => $stock->quantite,
                    'stock_reel' => $stock->quantite,
                    'ecart' => 0,
                ]);
            }
        });

        return redirect()->route('inventaires.index')->with('success', 'Inventaire créé en brouillon.');
    }

    public function show(Inventaire $inventaire)
    {
        $inventaire->load(['depot', 'details.produit']);
        return view('inventaires.show', compact('inventaire'));
    }

    public function updateReel(Request $request, Inventaire $inventaire)
    {
        $request->validate([
            'details' => 'required|array',
            'details.*.id_details_inventaire' => 'required|exists:details_inventaire,id_details_inventaire',
            'details.*.stock_reel' => 'required|numeric|min:0',
        ]);

        foreach ($request->details as $item) {
            $detail = DetailsInventaire::find($item['id_details_inventaire']);
            $detail->update([
                'stock_reel' => $item['stock_reel'],
                'ecart' => $item['stock_reel'] - $detail->stock_theorique,
            ]);
        }

        return back()->with('success', 'Quantités réelles mises à jour.');
    }

    public function valider(Inventaire $inventaire)
    {
        if ($inventaire->statut !== 'brouillon') {
            return back()->with('error', 'Cet inventaire est déjà validé ou annulé.');
        }

        DB::transaction(function () use ($inventaire) {
            $inventaire->update(['statut' => 'valide']);

            foreach ($inventaire->details as $detail) {
                if ($detail->ecart != 0) {
                    // Créer un mouvement de stock pour ajuster
                    MouvementStock::create([
                        'id_produit' => $detail->id_produit,
                        'quantite' => abs($detail->ecart),
                        'type' => $detail->ecart > 0 ? 'entree' : 'sortie',
                        'date_mouvement' => now(),
                        'motif' => 'Ajustement Inventaire ' . $inventaire->reference,
                    ]);

                    // Mettre à jour le stock par dépôt
                    $stockDepot = StockDepot::where('id_depot', $inventaire->id_depot)
                                           ->where('id_produit', $detail->id_produit)
                                           ->first();
                    if ($stockDepot) {
                        $stockDepot->update(['quantite' => $detail->stock_reel]);
                    } else {
                        StockDepot::create([
                            'id_depot' => $inventaire->id_depot,
                            'id_produit' => $detail->id_produit,
                            'quantite' => $detail->stock_reel,
                        ]);
                    }
                }
            }
        });

        return back()->with('success', 'Inventaire validé et stocks ajustés.');
    }
}
