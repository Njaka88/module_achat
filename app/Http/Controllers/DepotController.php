<?php

namespace App\Http\Controllers;

use App\Models\Depot;
use Illuminate\Http\Request;

class DepotController extends Controller
{
    public function index()
    {
        $depots = Depot::withCount('stockDepots')->get();
        return view('depots.index', compact('depots'));
    }

    public function show(Depot $depot)
    {
        $stocks = $depot->stockDepots()->with('produit.categorie', 'produit.unite')->get();
        return view('depots.show', compact('depot', 'stocks'));
    }

    public function create()
    {
        return view('depots.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'principal' => 'boolean',
        ]);

        if ($request->has('principal') && $request->principal) {
            Depot::where('principal', true)->update(['principal' => false]);
        }

        Depot::create($validated);

        return redirect()->route('depots.index')->with('success', 'Dépôt créé avec succès.');
    }

    public function edit(Depot $depot)
    {
        return view('depots.edit', compact('depot'));
    }

    public function update(Request $request, Depot $depot)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'principal' => 'boolean',
            'actif' => 'required|boolean',
        ]);

        if ($request->has('principal') && $request->principal) {
            Depot::where('id_depot', '!=', $depot->id_depot)->update(['principal' => false]);
        }

        $depot->update($validated);

        return redirect()->route('depots.index')->with('success', 'Dépôt mis à jour avec succès.');
    }

    public function destroy(Depot $depot)
    {
        $depot->delete();
        return redirect()->route('depots.index')->with('success', 'Dépôt supprimé avec succès.');
    }
}
