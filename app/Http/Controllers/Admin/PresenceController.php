<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\Presence;
use Illuminate\Http\Request;

class PresenceController
{
    public function index()
    {
        $cours = Cours::with('niveau')->get();
        return view('admin.presences.index', compact('cours'));
    }

    // Affiche la feuille d'appel pour un cours, à une date donnée
    public function appel(Request $request, Cours $cour)
    {
        $date = $request->get('date', now()->format('Y-m-d'));

        $etudiants = $cour->niveau->etudiants()
            ->with(['presences' => function ($q) use ($cour, $date) {
                $q->where('cours_id', $cour->id)->where('date', $date);
            }])
            ->get();

        return view('admin.presences.appel', compact('cour', 'etudiants', 'date'));
    }

    // Enregistre l'appel pour tous les étudiants en une fois
    public function enregistrer(Request $request, Cours $cour)
    {
        $request->validate([
            'date' => 'required|date',
            'presences' => 'required|array',
            'presences.*.student_id' => 'required|exists:students,id',
            'presences.*.statut' => 'required|in:present,absent,retard',
        ]);

        foreach ($request->presences as $ligne) {
            Presence::updateOrCreate(
                [
                    'student_id' => $ligne['student_id'],
                    'cours_id' => $cour->id,
                    'date' => $request->date,
                ],
                [
                    'statut' => $ligne['statut'],
                ]
            );
        }

        return redirect()->route('admin.presences.appel', ['cour' => $cour->id, 'date' => $request->date])
            ->with('success', 'Présences enregistrées avec succès.');
    }
}
