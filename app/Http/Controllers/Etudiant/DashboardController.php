<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\AnneeScolaire;
use Illuminate\Support\Facades\Auth;

class DashboardController
{
    public function index()
    {
        // Fiche étudiant liée au compte connecté
        $etudiant = Auth::user()->etudiant;
        $anneeActive = AnneeScolaire::where('active', true)->first();

        $notes = $etudiant->notes()
            ->with('cours')
            ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
            ->get();

        $present = $etudiant->presences()->where('statut', 'present')->count();
        $retard = $etudiant->presences()->where('statut', 'retard')->count();
        $absences = $etudiant->presences()->where('statut', 'absent')->count();

        $emploiDuTemps = $etudiant->niveau
            ? $etudiant->niveau->emploiDuTemps()->with('cours')->orderBy('jour')->orderBy('heure_debut')->get()
            : collect();

        return view('etudiant.dashboard', compact('etudiant', 'notes', 'absences', 'emploiDuTemps'));
    }
}
