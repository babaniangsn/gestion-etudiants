<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use Illuminate\Http\Request;

class DepartementController
{
    public function index()
    {
        $departements = Departement::withCount('professeurs')->latest()->get();
        return view('admin.departements.index', compact('departements'));
    }

    public function create()
    {
        return view('admin.departements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        Departement::create($request->only('nom'));

        return redirect()->route('admin.departements.index')->with('success', 'Département créé avec succès.');
    }

    public function edit(Departement $departement)
    {
        return view('admin.departements.edit', compact('departement'));
    }

    public function update(Request $request, Departement $departement)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $departement->update($request->only('nom'));

        return redirect()->route('admin.departements.index')->with('success', 'Département mis à jour avec succès.');
    }

    public function destroy(Departement $departement)
    {
        if ($departement->professeurs()->exists()) {
            return back()->with('error', 'Impossible de supprimer : des professeurs sont encore liés à ce département.');
        }

        $departement->delete();
        return redirect()->route('admin.departements.index')->with('success', 'Département supprimé avec succès.');
    }
}
