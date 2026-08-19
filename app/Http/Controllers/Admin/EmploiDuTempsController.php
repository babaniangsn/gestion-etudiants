<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps;
use App\Models\Cours;
use App\Models\Niveau;
use Illuminate\Http\Request;

class EmploiDuTempsController
{
    public function index()
    {
        $niveaux = Niveau::with(['emploiDuTemps' => function ($q) {
            $q->with('cours')->orderBy('jour')->orderBy('heure_debut');
        }])->get();

        return view('admin.emploi-du-temps.index', compact('niveaux'));
    }

    public function create()
    {
        $cours = Cours::all();
        $niveaux = Niveau::all();
        return view('admin.emploi-du-temps.create', compact('cours', 'niveaux'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cours_id' => 'required|exists:courses,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'jour' => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            'heure_debut' => 'required',
            'heure_fin' => 'required|after:heure_debut',
            'salle' => 'nullable|string|max:50',
        ]);

        EmploiDuTemps::create($request->only('cours_id', 'niveau_id', 'jour', 'heure_debut', 'heure_fin', 'salle'));

        return redirect()->route('admin.emploi-du-temps.index')->with('success', 'Créneau ajouté avec succès.');
    }

    public function destroy(EmploiDuTemps $emploiDuTempse)
    {
        $emploiDuTempse->delete();
        return redirect()->route('admin.emploi-du-temps.index')->with('success', 'Créneau supprimé avec succès.');
    }
}
