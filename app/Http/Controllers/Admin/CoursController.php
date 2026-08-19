<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\Professeur;
use App\Models\Niveau;
use Illuminate\Http\Request;

class CoursController
{
    public function index()
    {
        $cours = Cours::with('professeur', 'niveau')->latest()->paginate(15);
        return view('admin.cours.index', compact('cours'));
    }

    public function create()
    {
        $professeurs = Professeur::all();
        $niveaux = Niveau::all();
        return view('admin.cours.create', compact('professeurs', 'niveaux'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'teacher_id' => 'nullable|exists:teachers,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'coefficient' => 'required|integer|min:1|max:10',
        ]);

        Cours::create($request->only('nom', 'teacher_id', 'niveau_id', 'coefficient'));

        return redirect()->route('admin.cours.index')->with('success', 'Cours créé avec succès.');
    }

    public function edit(Cours $cour)
    {
        $professeurs = Professeur::all();
        $niveaux = Niveau::all();
        return view('admin.cours.edit', ['cours' => $cour, 'professeurs' => $professeurs, 'niveaux' => $niveaux]);
    }

    public function update(Request $request, Cours $cour)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'teacher_id' => 'nullable|exists:teachers,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'coefficient' => 'required|integer|min:1|max:10',
        ]);

        $cour->update($request->only('nom', 'teacher_id', 'niveau_id', 'coefficient'));

        return redirect()->route('admin.cours.index')->with('success', 'Cours mis à jour avec succès.');
    }

    public function destroy(Cours $cour)
    {
        $cour->delete();
        return redirect()->route('admin.cours.index')->with('success', 'Cours supprimé avec succès.');
    }
}
