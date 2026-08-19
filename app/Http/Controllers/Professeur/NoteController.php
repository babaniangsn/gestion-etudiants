<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\Note;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController
{
    // Affiche le formulaire de saisie pour un cours du professeur connecté
    public function saisie(Cours $cour)
    {
        // Sécurité : on vérifie que ce cours appartient bien au professeur connecté
        if ($cour->teacher_id !== Auth::user()->professeur->id) {
            abort(403, 'Ce cours ne vous appartient pas.');
        }

        $anneeActive = AnneeScolaire::where('active', true)->first();

        $etudiants = $cour->niveau->etudiants()
            ->with(['notes' => function ($q) use ($cour, $anneeActive) {
                $q->where('cours_id', $cour->id)
                  ->when($anneeActive, fn($q2) => $q2->where('annee_scolaire_id', $anneeActive->id));
            }])
            ->get();

        return view('professeur.notes.saisie', compact('cour', 'etudiants', 'anneeActive'));
    }

    public function enregistrer(Request $request, Cours $cour)
    {
        if ($cour->teacher_id !== Auth::user()->professeur->id) {
            abort(403, 'Ce cours ne vous appartient pas.');
        }

        $request->validate([
            'annee_scolaire_id' => 'required|exists:annees_scolaires,id',
            'notes' => 'required|array',
            'notes.*.student_id' => 'required|exists:students,id',
            'notes.*.note_controle' => 'nullable|numeric|min:0|max:20',
            'notes.*.note_examen' => 'nullable|numeric|min:0|max:20',
        ]);

        foreach ($request->notes as $ligne) {
            $controle = $ligne['note_controle'] ?? 0;
            $examen = $ligne['note_examen'] ?? 0;

            Note::updateOrCreate(
                [
                    'student_id' => $ligne['student_id'],
                    'cours_id' => $cour->id,
                    'annee_scolaire_id' => $request->annee_scolaire_id,
                ],
                [
                    'note_controle' => $controle,
                    'note_examen' => $examen,
                    'moyenne' => Note::calculerMoyenne($controle, $examen),
                ]
            );
        }

        return redirect()->route('professeur.notes.saisie', $cour)->with('success', 'Notes enregistrées avec succès.');
    }
}
