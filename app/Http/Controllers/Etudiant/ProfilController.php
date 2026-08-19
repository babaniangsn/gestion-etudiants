<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController
{
    // Affiche le profil : nom, téléphone, email, classe... en lecture seule
    public function show()
    {
        $etudiant = Auth::user()->etudiant()->with('niveau')->first();
        return view('etudiant.profil', compact('etudiant'));
    }

    // Seul le mot de passe peut être modifié par l'étudiant lui-même
    public function modifierMotDePasse(Request $request)
    {
        $request->validate([
            'mot_de_passe_actuel' => 'required',
            'nouveau_mot_de_passe' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->mot_de_passe_actuel, $user->password)) {
            return back()->withErrors(['mot_de_passe_actuel' => 'Mot de passe actuel incorrect.']);
        }

        $user->update(['password' => Hash::make($request->nouveau_mot_de_passe)]);

        return back()->with('success', 'Mot de passe mis à jour avec succès.');
    }
}
