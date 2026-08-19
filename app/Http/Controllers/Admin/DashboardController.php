<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Professeur;
use App\Models\Cours;
use App\Models\Niveau;
use App\Models\Departement;
use App\Models\Paiement;
use App\Models\Presence;
use Illuminate\Support\Facades\DB;

class DashboardController
{
    

    public function index()
    {
        // Quelques statistiques globales pour le tableau de bord admin
        $stats = [
            'total_etudiants' => Etudiant::count(),
            'total_professeurs' => Professeur::count(),
            'total_cours' => Cours::count(),
            'total_niveaux' => Niveau::count(),
            'total_departements' => Departement::count(),
            'total_paiements' => Paiement::sum('montant'), // en CFA
            'presences_aujourdhui' => Presence::whereDate('date', today())->where('statut', 'present')->count(),
            'absences_aujourdhui' => Presence::whereDate('date', today())->where('statut', 'absent')->count(),
            'ratardataires_aujourdhui' => Presence::whereDate('date', today())->where('statut', 'retard')->count(),
            'dernier_inscrit' => Etudiant::latest()->first(),
            'dernier_professeur' => Professeur::latest()->first(),
            'paiements_mensuels' => Paiement::selectRaw('MONTH(created_at) as mois, SUM(montant) as total')
                ->whereYear('created_at', now()->year)
                ->groupBy('mois')
                ->orderBy('mois')
                ->get(),
        ];
        $inscriptionsParMois = Etudiant::selectRaw('MONTH(created_at) as mois, COUNT(*) as total')
        ->groupBy('mois')
        ->orderBy('mois')
        ->pluck('total');
        
        $mois = [
            'Jan','Fév','Mar','Avr','Mai','Juin',
            'Juil','Août','Sep','Oct','Nov','Déc'
            ];
            
            $etudiantsParClasse = DB::table('students')
    ->join('niveaux', 'students.niveau_id', '=', 'niveaux.id')
    ->select('niveaux.nom', DB::raw('COUNT(*) as total'))
    ->groupBy('niveaux.nom')
    ->get();
            return view('admin.dashboard', compact(
                'stats',
                'inscriptionsParMois',
                'mois',
                'etudiantsParClasse'
                ));
        return view('admin.dashboard', compact('stats'));
    }
}
