<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use App\Models\Etudiant;
use App\Models\TypePaiement;
use Illuminate\Http\Request;

class PaiementController
{
    public function index()
    {
        $paiements = Paiement::with('etudiant', 'typePaiement')->latest()->paginate(15);
        return view('admin.paiements.index', compact('paiements'));
    }

    public function create()
    {
        $etudiants = Etudiant::all();
        $typesPaiement = TypePaiement::all();
        return view('admin.paiements.create', compact('etudiants', 'typesPaiement'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'payment_type_id' => 'required|exists:payment_types,id',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
        ]);

        $paiement = Paiement::create([
            'student_id' => $request->student_id,
            'payment_type_id' => $request->payment_type_id,
            'montant' => $request->montant,
            'date_paiement' => $request->date_paiement,
            'reference' => Paiement::genererReference(),
        ]);

        return redirect()->route('admin.paiements.recu', $paiement)->with('success', 'Paiement enregistré avec succès.');
    }

    // Affiche le reçu de paiement (à imprimer)
    public function recu(Paiement $paiement)
    {
        $paiement->load('etudiant', 'typePaiement');
        return view('admin.paiements.recu', compact('paiement'));
    }

    public function destroy(Paiement $paiement)
    {
        $paiement->delete();
        return redirect()->route('admin.paiements.index')->with('success', 'Paiement supprimé avec succès.');
    }
}
