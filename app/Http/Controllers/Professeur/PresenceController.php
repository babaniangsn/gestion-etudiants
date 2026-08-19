<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\Presence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresenceController 
{
    /**
     * Afficher la feuille d'appel
     */
    public function appel(Request $request, Cours $cour)
    {
        // Vérifier que le cours appartient au professeur connecté
        if ($cour->teacher_id != Auth::user()->professeur->id) {
            abort(403, 'Ce cours ne vous appartient pas.');
        }

        // Date choisie ou aujourd'hui
        $date = $request->get('date', now()->format('Y-m-d'));

        // Charger les étudiants de la classe avec leur présence du jour
        $etudiants = $cour->niveau->etudiants()
            ->with([
                'presences' => function ($query) use ($cour, $date) {
                    $query->where('cours_id', $cour->id)
                          ->where('date', $date);
                }
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('professeur.presences.appel', compact(
            'cour',
            'etudiants',
            'date'
        ));
    }

    /**
     * Enregistrer les présences
     */
    public function enregistrer(Request $request, Cours $cour)
    {
        // Vérifier que le cours appartient au professeur connecté
        if ($cour->teacher_id != Auth::user()->professeur->id) {
            abort(403, 'Ce cours ne vous appartient pas.');
        }

        $request->validate([
            'date' => 'required|date',
            'presences' => 'required|array',
            'presences.*.student_id' => 'required|exists:students,id',
            'presences.*.statut' => 'required|in:present,absent,retard',
        ]);

        foreach ($request->presences as $presence) {

            Presence::updateOrCreate(
                [
                    'student_id' => $presence['student_id'],
                    'cours_id'   => $cour->id,
                    'date'       => $request->date,
                ],
                [
                    'statut' => $presence['statut'],
                ]
            );
        }

        return redirect()->route('professeur.presences.appel', [
            'cour' => $cour->id,
            'date' => $request->date
        ])->with('success', 'Présences enregistrées avec succès.');
    }
}