<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Professeur;
use App\Models\Niveau;
use App\Models\Departement;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RegisteredUserController
{
    // Affiche le formulaire d'inscription (étudiant ou professeur)
    public function create(): View
    {
        $niveaux = Niveau::all();
        $departements = Departement::all();

        return view('auth.register', compact('niveaux', 'departements'));
    }

    // Traite l'inscription selon le rôle choisi
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'role' => ['required', 'in:etudiant,professeur'],
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'telephone' => ['nullable', 'string', 'max:20'],
            // Champs spécifiques étudiant
            'niveau_id' => ['required_if:role,etudiant', 'nullable', 'exists:niveaux,id'],
            'date_naissance' => ['nullable', 'date'],
            // Champs spécifiques professeur
            'departement_id' => ['required_if:role,professeur', 'nullable', 'exists:departements,id'],
            'specialite' => ['nullable', 'string', 'max:255'],
        ]);

        $user = DB::transaction(function () use ($request) {
            // 1. Création du compte de connexion avec le rôle choisi
            $user = User::create([
                'name' => $request->prenom . ' ' . $request->nom,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            // 2. Création de la fiche correspondante selon le rôle
            if ($request->role === 'etudiant') {
                Etudiant::create([
                    'user_id' => $user->id,
                    'niveau_id' => $request->niveau_id,
                    // Le matricule est généré automatiquement, l'étudiant ne le saisit pas
                    'matricule' => Etudiant::genererMatricule(),
                    'nom' => $request->nom,
                    'prenom' => $request->prenom,
                    'date_naissance' => $request->date_naissance,
                    'telephone' => $request->telephone,
                ]);
            } else {
                Professeur::create([
                    'user_id' => $user->id,
                    'departement_id' => $request->departement_id,
                    'nom' => $request->nom,
                    'prenom' => $request->prenom,
                    'telephone' => $request->telephone,
                    'specialite' => $request->specialite,
                ]);
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('home');
    }
}
