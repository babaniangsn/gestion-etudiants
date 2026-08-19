<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController
{
    public function index()
    {
        // On récupère la fiche professeur liée au compte connecté
        $professeur = Auth::user()->professeur;
        $cours = $professeur->cours()->with('niveau')->get();

        return view('professeur.dashboard', compact('professeur', 'cours'));
    }
}
