<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\Note;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;

class NoteController
{
    // Affiche la liste des cours pour choisir lequel noter
    public function index()
    {
        $cours = Cours::with('niveau')->get();
        return view('admin.notes.index', compact('cours'));
    }

    // Affiche le formulaire de saisie en masse pour un cours donné
    public function saisie(Cours $cour)
    {
        $anneeActive = AnneeScolaire::where('active', true)->first();

        // On récupère tous les étudiants du niveau de ce cours,
        // avec leur note existante pour ce cours (s'il y en a déjà une)
        $etudiants = $cour->niveau->etudiants()
            ->with(['notes' => function ($q) use ($cour, $anneeActive) {
                $q->where('cours_id', $cour->id)
                  ->when($anneeActive, fn($q2) => $q2->where('annee_scolaire_id', $anneeActive->id));
            }])
            ->get();

        return view('admin.notes.saisie', compact('cour', 'etudiants', 'anneeActive'));
    }

    // Enregistre toutes les notes saisies en une seule fois
    public function enregistrer(Request $request, Cours $cour)
    {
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
            $moyenne = Note::calculerMoyenne($controle, $examen);

            // updateOrCreate : met à jour la note si elle existe déjà, sinon la crée
            Note::updateOrCreate(
                [
                    'student_id' => $ligne['student_id'],
                    'cours_id' => $cour->id,
                    'annee_scolaire_id' => $request->annee_scolaire_id,
                ],
                [
                    'note_controle' => $controle,
                    'note_examen' => $examen,
                    'moyenne' => $moyenne,
                ]
            );
        }

        return redirect()->route('admin.notes.saisie', $cour)->with('success', 'Notes enregistrées avec succès.');
    }
}
