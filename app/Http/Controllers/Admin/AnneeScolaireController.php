<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;

class AnneeScolaireController
{
    public function index()
    {
        $annees = AnneeScolaire::all();
        return view('admin.annees.index', compact('annees'));
    }

    public function create()
    {
        return view('admin.annees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'active' => 'boolean',
        ]);

        if ($request->active) {
            AnneeScolaire::where('active', true)->update(['active' => false]);
        }

        AnneeScolaire::create($request->all());

        return redirect()->route('admin.annees.index')->with('success', 'Année scolaire ajoutée avec succès.');
    }

    public function edit(AnneeScolaire $annee)
    {
        return view('admin.annees.edit', compact('annee'));
    }

    public function update(Request $request, AnneeScolaire $annee)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'active' => 'boolean',
        ]);

        if ($request->active) {
            AnneeScolaire::where('active', true)->update(['active' => false]);
        }

        $annee->update($request->all());

        return redirect()->route('admin.annees.index')->with('success', 'Année scolaire mise à jour avec succès.');
    }

    public function destroy(AnneeScolaire $annee)
    {
        $annee->delete();
        return redirect()->route('admin.annees.index')->with('success', 'Année scolaire supprimée avec succès.');
    }
}
