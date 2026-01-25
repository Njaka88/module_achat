<?php

namespace App\Http\Controllers;

use App\Models\DemandeAchat;
use App\Models\DetailsDemandeAchat;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DemandeAchatController extends Controller
{
    public function index()
    {
        $demandes = DemandeAchat::with('demandeur')->latest('date_demande')->paginate(15);
        return view('demandes_achat.index', compact('demandes'));
    }

    public function create()
    {
        $produits = Produit::all();
        return view('demandes_achat.create', compact('produits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'notes' => 'nullable|string',
            'produits' => 'required|array|min:1',
            'produits.*.id_produit' => 'required|exists:produit,id_produit',
            'produits.*.quantite' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($request) {
            $da = DemandeAchat::create([
                'reference' => 'DA-' . date('Ymd-His'),
                'id_demandeur' => Auth::id() ?? 1, // Fallback si pas de auth
                'date_demande' => now(),
                'statut' => 'en_attente',
                'notes' => $request->notes,
            ]);

            foreach ($request->produits as $item) {
                DetailsDemandeAchat::create([
                    'id_da' => $da->id_da,
                    'id_produit' => $item['id_produit'],
                    'quantite' => $item['quantite'],
                ]);
            }
        });

        return redirect()->route('demandes_achat.index')->with('success', 'Demande d\'achat créée avec succès.');
    }

    public function show(DemandeAchat $demandeAchat)
    {
        $demandeAchat->load(['demandeur', 'details.produit']);
        return view('demandes_achat.show', compact('demandeAchat'));
    }

    public function updateStatut(Request $request, DemandeAchat $demandeAchat)
    {
        $request->validate([
            'statut' => 'required|in:brouillon,en_attente,approuve,rejete',
        ]);

        $demandeAchat->update(['statut' => $request->statut]);

        return back()->with('success', 'Statut mis à jour.');
    }
}
