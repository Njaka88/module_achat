<?php
namespace App\Http\Controllers;

use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Depot;
use App\Models\StockDepot;
use App\Models\StockDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MouvementStockController extends Controller
{

    public function index()
    {
        $produits = Produit::orderBy('nom')->get();
        $mouvements = MouvementStock::with(['produit', 'categorie'])
            ->orderBy('date_mouv', 'desc')
            ->paginate(15);
        
        return view('mouvements.index', compact('mouvements', 'produits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produits = Produit::orderBy('nom')->get();
        $categories = Categorie::orderBy('libelle')->get();
        $depots = Depot::where('actif', true)->get();
        $types = [
            'ENTREE' => 'Entree',
            'SORTIE' => 'Sortie',
        ];
        
        return view('mouvements.create', compact('produits', 'categories', 'types', 'depots'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type_mouvement_stock' => 'required|string|max:50',
            'quantite' => 'required|numeric|min:0.01',
            'id_produit' => 'required|exists:produit,id_produit',
            'id_categorie' => 'required|exists:categorie,id_categorie',
            'id_depot' => 'required|exists:depots,id_depot',
            'numero_lot' => 'nullable|string|max:50',
            'date_peremption' => 'nullable|date',
            'emplacement' => 'nullable|string|max:50',
            'date_mouv' => 'nullable|date',
        ]);

        DB::beginTransaction();
        
        try {
            $type = strtolower($request->type_mouvement_stock);
            
            if (!in_array($type, ['entree', 'sortie'])) {
                return back()->withInput()->with('error', 'Type invalide.');
            }
            
            // 1. Vérifier le stock par dépôt pour les sorties
            if ($type == 'sortie') {
                $stockDepot = StockDepot::where('id_depot', $request->id_depot)
                    ->where('id_produit', $request->id_produit)
                    ->first();
                
                if (!$stockDepot || $stockDepot->quantite < $request->quantite) {
                    return back()->withInput()->with('error', 'Stock insuffisant dans ce dépôt.');
                }
            }
            
            // 2. Créer le mouvement
            MouvementStock::create([
                'type_mouvement_stock' => $type,
                'quantite' => $type == 'sortie' ? -$request->quantite : $request->quantite,
                'id_produit' => $request->id_produit,
                'id_categorie' => $request->id_categorie,
                'date_mouv' => $request->date_mouv ?? now(),
            ]);

            // 3. Mettre à jour StockDepot
            $stockDepot = StockDepot::firstOrNew([
                'id_depot' => $request->id_depot,
                'id_produit' => $request->id_produit,
            ]);
            $stockDepot->quantite += ($type == 'sortie' ? -$request->quantite : $request->quantite);
            $stockDepot->save();

            // 4. Mettre à jour StockDetail (Lots/Emplacements)
            if ($request->numero_lot || $request->emplacement) {
                $stockDetail = StockDetail::firstOrNew([
                    'id_depot' => $request->id_depot,
                    'id_produit' => $request->id_produit,
                    'numero_lot' => $request->numero_lot,
                    'emplacement' => $request->emplacement,
                ]);
                $stockDetail->date_peremption = $request->date_peremption;
                $stockDetail->quantite += ($type == 'sortie' ? -$request->quantite : $request->quantite);
                $stockDetail->save();
            }

            DB::commit();

            return redirect()->route('mouvements.index')->with('success', 'Mouvement enregistré!');
                    
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $mouvement = MouvementStock::with(['produit', 'categorie'])
            ->findOrFail($id);
        
        return view('mouvements.show', compact('mouvement'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $mouvement = MouvementStock::findOrFail($id);
        $mouvement->delete();
        
        return redirect()->route('mouvements.index')
            ->with('success', 'Mouvement supprimé avec succès!');
    }

    /**
     * Filtre des mouvements
     */
    public function filter(Request $request)
    {
        $query = MouvementStock::with(['produit', 'categorie']);
        
        if ($request->type) {
            $query->where('type_mouvement_stock', 'like', '%' . $request->type . '%');
        }
        
        if ($request->produit_id) {
            $query->where('id_produit', $request->produit_id);
        }
        
        if ($request->date_debut) {
            $query->whereDate('date_mouv', '>=', $request->date_debut);
        }
        
        if ($request->date_fin) {
            $query->whereDate('date_mouv', '<=', $request->date_fin);
        }
        
        $mouvements = $query->orderBy('date_mouv', 'desc')->paginate(15);
        $produits = Produit::all();
        
        return view('mouvements.index', compact('mouvements', 'produits'));
    }
}
