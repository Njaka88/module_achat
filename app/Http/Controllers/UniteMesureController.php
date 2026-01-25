<?php

namespace App\Http\Controllers;

use App\Models\UniteMesure;
use Illuminate\Http\Request;

class UniteMesureController extends Controller
{
    public function index()
    {
        $unites = UniteMesure::all();
        return view('unites.index', compact('unites'));
    }

    public function create()
    {
        return view('unites.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'libelle' => 'required|string|max:50',
            'symbole' => 'required|string|max:10',
        ]);

        UniteMesure::create($validated);

        return redirect()->route('unites.index')->with('success', 'Unité de mesure créée avec succès.');
    }

    public function edit(UniteMesure $uniteMesure)
    {
        return view('unites.edit', compact('uniteMesure'));
    }

    public function update(Request $request, UniteMesure $uniteMesure)
    {
        $validated = $request->validate([
            'libelle' => 'required|string|max:50',
            'symbole' => 'required|string|max:10',
        ]);

        $uniteMesure->update($validated);

        return redirect()->route('unites.index')->with('success', 'Unité de mesure mise à jour avec succès.');
    }

    public function destroy(UniteMesure $uniteMesure)
    {
        $uniteMesure->delete();
        return redirect()->route('unites.index')->with('success', 'Unité de mesure supprimée avec succès.');
    }
}
