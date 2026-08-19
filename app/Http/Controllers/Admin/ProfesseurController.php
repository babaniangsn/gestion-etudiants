<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Professeur;
use App\Models\Departement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfesseurController
{
    public function index()
    {
        $professeurs = Professeur::with('departement')->latest()->paginate(15);
        return view('admin.professeurs.index', compact('professeurs'));
    }

    public function create()
    {
        $departements = Departement::all();
        return view('admin.professeurs.create', compact('departements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'specialite' => 'nullable|string|max:255',
            'departement_id' => 'nullable|exists:departements,id',
            'photo' => 'nullable|image|max:2048',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->prenom . ' ' . $request->nom,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'professeur',
            ]);

            $cheminPhoto = null;
            if ($request->hasFile('photo')) {
                $cheminPhoto = $request->file('photo')->store('professeurs', 'public');
            }

            Professeur::create([
                'user_id' => $user->id,
                'departement_id' => $request->departement_id,
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'telephone' => $request->telephone,
                'specialite' => $request->specialite,
                'photo' => $cheminPhoto,
            ]);
        });

        return redirect()->route('admin.professeurs.index')->with('success', 'Professeur créé avec succès.');
    }

    public function show(Professeur $professeur)
    {
        $professeur->load('departement', 'cours');
        return view('admin.professeurs.show', compact('professeur'));
    }

    public function edit(Professeur $professeur)
    {
        $departements = Departement::all();
        return view('admin.professeurs.edit', compact('professeur', 'departements'));
    }

    public function update(Request $request, Professeur $professeur)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'specialite' => 'nullable|string|max:255',
            'departement_id' => 'nullable|exists:departements,id',
            'photo' => 'nullable|image|max:2048',
        ]);

        $donnees = $request->only(['nom', 'prenom', 'telephone', 'specialite', 'departement_id']);

        if ($request->hasFile('photo')) {
            if ($professeur->photo) {
                Storage::disk('public')->delete($professeur->photo);
            }
            $donnees['photo'] = $request->file('photo')->store('professeurs', 'public');
        }

        $professeur->update($donnees);

        return redirect()->route('admin.professeurs.index')->with('success', 'Professeur mis à jour avec succès.');
    }

    public function destroy(Professeur $professeur)
    {
        if ($professeur->photo) {
            Storage::disk('public')->delete($professeur->photo);
        }

        $professeur->user?->delete();
        $professeur->delete();

        return redirect()->route('admin.professeurs.index')->with('success', 'Professeur supprimé avec succès.');
    }
}
