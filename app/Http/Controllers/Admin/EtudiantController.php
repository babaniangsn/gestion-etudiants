<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Niveau;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EtudiantController
{
    // Affiche la liste de tous les étudiants
    public function index()
    {
        $etudiants = Etudiant::with('niveau')->latest()->paginate(15);
        return view('admin.etudiants.index', compact('etudiants'));
    }

    // supprime un étudiant spécifique
    public function destroy(Etudiant $etudiant)
    {
        // Supprimer la photo si elle existe
        if ($etudiant->photo) {
            Storage::disk('public')->delete($etudiant->photo);
        }
        $etudiant->delete();
        return redirect()->route('admin.etudiants.index')->with('success', 'Étudiant supprimé avec succès.');
    }

    // Affiche le formulaire de création
    public function create()
    {
        $niveaux = Niveau::all();
        return view('admin.etudiants.create', compact('niveaux'));
    }

     public function edit(Etudiant $etudiant)
    {
        $niveaux = Niveau::all();
        return view('admin.etudiants.edit', compact('etudiant', 'niveaux'));
    }
    
    // affiche les détails d'un étudiant spécifique
    public function show(Etudiant $etudiant)
    {
        // Charger les relations utiles
        $etudiant->load('niveau', 'notes.cours', 'presences', 'paiements.typePaiement');
        
        // Retourner la vue avec les données
        return view('admin.etudiants.show', compact('etudiant'));
    }

    // Met à jour les informations d'un étudiant
    public function update(Request $request, Etudiant $etudiant)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',  
        ]);

        $etudiant->update($request->all());

        return redirect()->route('admin.etudiants.index')->with('success', 'Étudiant mis à jour avec succès.');
    }

    // Enregistre un nouvel étudiant
    public function store(Request $request)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'date_naissance' => 'nullable|date',
        'telephone' => 'nullable|string|max:20',
        'adresse' => 'nullable|string|max:255',
        'niveau_id' => 'nullable|exists:niveaux,id',
        'photo' => 'nullable|image|max:2048',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
    ]);

    DB::transaction(function () use ($request) {
        // 1. Créer le compte utilisateur
        $user = User::create([
            'name' => $request->prenom . ' ' . $request->nom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'etudiant',
        ]);

        // 2. Gérer l'upload de la photo
        $cheminPhoto = null;
        if ($request->hasFile('photo')) {
            $cheminPhoto = $request->file('photo')->store('etudiants', 'public');
        }

        

        // 3. Créer la fiche étudiant avec matricule auto-généré
        Etudiant::create([
            'user_id' => $user->id,
            'niveau_id' => $request->niveau_id,
            'matricule' => Etudiant::genererMatricule(),
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'date_naissance' => $request->date_naissance,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
            'photo' => $cheminPhoto,
        ]);
    });

    return redirect()->route('admin.etudiants.index')->with('success', 'Étudiant créé avec succès.');
}
}