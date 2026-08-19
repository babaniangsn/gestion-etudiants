<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\AnneeScolaire;

class BulletinController
{
    // Affiche le bulletin d'un étudiant pour l'année scolaire active
    public function show(Etudiant $etudiant)
    {
        $anneeActive = AnneeScolaire::where('active', true)->first();

        $notes = $etudiant->notes()
            ->with('cours')
            ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
            ->get();

        // Moyenne générale = moyenne des moyennes pondérée par le coefficient de chaque cours
        $totalPoints = 0;
        $totalCoefficients = 0;
        foreach ($notes as $note) {
            $coef = $note->cours->coefficient ?? 1;
            $totalPoints += $note->moyenne * $coef;
            $totalCoefficients += $coef;
        }
        $moyenneGenerale = $totalCoefficients > 0 ? round($totalPoints / $totalCoefficients, 2) : 0;

        return view('admin.etudiants.bulletin', compact('etudiant', 'notes', 'moyenneGenerale', 'anneeActive'));
    }
}
