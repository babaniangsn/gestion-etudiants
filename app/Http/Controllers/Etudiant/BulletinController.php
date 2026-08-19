<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\AnneeScolaire;
use Illuminate\Support\Facades\Auth;

class BulletinController
{
    // L'étudiant ne peut voir que SON propre bulletin
    public function show()
    {
        $etudiant = Auth::user()->etudiant;
        $anneeActive = AnneeScolaire::where('active', true)->first();

        $notes = $etudiant->notes()
            ->with('cours')
            ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
            ->get();

        $totalPoints = 0;
        $totalCoefficients = 0;
        foreach ($notes as $note) {
            $coef = $note->cours->coefficient ?? 1;
            $totalPoints += $note->moyenne * $coef;
            $totalCoefficients += $coef;
        }
        $moyenneGenerale = $totalCoefficients > 0 ? round($totalPoints / $totalCoefficients, 2) : 0;

        return view('etudiant.bulletin', compact('etudiant', 'notes', 'moyenneGenerale', 'anneeActive'));
    }
}
