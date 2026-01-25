<?php

namespace App\Http\Controllers;

use App\Models\Taxe;
use Illuminate\Http\Request;

class TaxeController extends Controller
{
    public function index()
    {
        $taxes = Taxe::all();
        return view('taxes.index', compact('taxes'));
    }

    public function create()
    {
        return view('taxes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:50',
            'taux' => 'required|numeric|min:0|max:100',
        ]);

        Taxe::create($validated);

        return redirect()->route('taxes.index')->with('success', 'Taxe créée avec succès.');
    }

    public function edit(Taxe $taxe)
    {
        return view('taxes.edit', compact('taxe'));
    }

    public function update(Request $request, Taxe $taxe)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:50',
            'taux' => 'required|numeric|min:0|max:100',
            'actif' => 'required|boolean',
        ]);

        $taxe->update($validated);

        return redirect()->route('taxes.index')->with('success', 'Taxe mise à jour avec succès.');
    }

    public function destroy(Taxe $taxe)
    {
        $taxe->delete();
        return redirect()->route('taxes.index')->with('success', 'Taxe supprimée avec succès.');
    }
}
