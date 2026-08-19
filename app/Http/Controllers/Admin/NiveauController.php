<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Niveau;
use Illuminate\Http\Request;

class NiveauController
{
    public function index()
    {
        $niveaux = Niveau::withCount('etudiants')->latest()->get();
        return view('admin.niveaux.index', compact('niveaux'));
    }

    public function create()
    {
        return view('admin.niveaux.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'cycle' => 'nullable|string|max:255',
        ]);

        Niveau::create($request->only('nom', 'cycle'));

        return redirect()->route('admin.niveaux.index')->with('success', 'Classe créée avec succès.');
    }

    public function edit(Niveau $niveau)
    {
        return view('admin.niveaux.edit', compact('niveau'));
    }

    public function update(Request $request, Niveau $niveau)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'cycle' => 'nullable|string|max:255',
        ]);

        $niveau->update($request->only('nom', 'cycle'));

        return redirect()->route('admin.niveaux.index')->with('success', 'Classe mise à jour avec succès.');
    }

    public function destroy(Niveau $niveau)
    {
        // On empêche la suppression si des étudiants sont encore dans cette classe
        if ($niveau->etudiants()->exists()) {
            return back()->with('error', 'Impossible de supprimer : des étudiants sont encore dans cette classe.');
        }

        $niveau->delete();
        return redirect()->route('admin.niveaux.index')->with('success', 'Classe supprimée avec succès.');
    }
}
