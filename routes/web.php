<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\EtudiantController;
use App\Http\Controllers\Admin\ProfesseurController;
use App\Http\Controllers\Admin\CoursController;
use App\Http\Controllers\Admin\NoteController as AdminNoteController;
use App\Http\Controllers\Admin\BulletinController as AdminBulletinController;
use App\Http\Controllers\Admin\PresenceController as AdminPresenceController;
use App\Http\Controllers\Admin\EmploiDuTempsController;
use App\Http\Controllers\Admin\PaiementController;
use App\Http\Controllers\Admin\NiveauController;
use App\Http\Controllers\Admin\DepartementController;
use App\Http\Controllers\Admin\AnneeScolaireController;
use App\Http\Controllers\Admin\ProfilAdminController;

use App\Http\Controllers\Professeur\DashboardController as ProfDashboard;
use App\Http\Controllers\Professeur\NoteController as ProfNoteController;
use App\Http\Controllers\Professeur\PresenceController as ProfPresenceController;

use App\Http\Controllers\Etudiant\DashboardController as EtuDashboard;
use App\Http\Controllers\Etudiant\BulletinController as EtuBulletinController;
use App\Http\Controllers\Etudiant\ProfilController;


/*
|--------------------------------------------------------------------------
| Page d'accueil : redirige selon le rôle de l'utilisateur connecté
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'professeur' => redirect()->route('professeur.dashboard'),
        'etudiant' => redirect()->route('etudiant.dashboard'),
        default => redirect()->route('login'),
    };
})->name('home');

/*
|--------------------------------------------------------------------------
| Routes ADMIN — préfixe /admin, middleware auth + role:admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/profil', [ProfilAdminController::class, 'index'])->name('profil');
    Route::put('/profil', [ProfilAdminController::class, 'update'])->name('profil.update');

    Route::get('/mot-de-passe', [ProfilAdminController::class, 'password'])->name('password');
    Route::put('/mot-de-passe', [ProfilAdminController::class, 'updatePassword'])->name('password.update');

});
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // CRUD Étudiants
    Route::resource('etudiants', EtudiantController::class);
    Route::get('etudiants/{etudiant}/bulletin', [AdminBulletinController::class, 'show'])->name('etudiants.bulletin');

    // CRUD Professeurs
    Route::resource('professeurs', ProfesseurController::class);

    // CRUD Classes (niveaux)
    Route::resource('niveaux', \App\Http\Controllers\Admin\NiveauController::class)->except('show');
    Route::resource('classes', NiveauController::class);

    // CRUD Départements
    Route::resource('departements', \App\Http\Controllers\Admin\DepartementController::class)->except('show');
    
    // CRUD Cours
    Route::resource('cours', CoursController::class);
    
    // CRUD années scolaires
    // Route::prefix('admin')->name('admin.')->group(function () {
    // Route::resource('annees', AnneeScolaireController::class);});
        Route::resource('annees', \App\Http\Controllers\Admin\AnneeScolaireController::class)->except('show');


    // Notes (saisie en masse par cours)
    Route::get('notes', [AdminNoteController::class, 'index'])->name('notes.index');
    Route::get('notes/{cour}/saisie', [AdminNoteController::class, 'saisie'])->name('notes.saisie');
    Route::post('notes/{cour}/enregistrer', [AdminNoteController::class, 'enregistrer'])->name('notes.enregistrer');

    // Présences (appel par cours et par date)
    Route::get('presences', [AdminPresenceController::class, 'index'])->name('presences.index');
    Route::get('presences/{cour}/appel', [AdminPresenceController::class, 'appel'])->name('presences.appel');
    Route::post('presences/{cour}/enregistrer', [AdminPresenceController::class, 'enregistrer'])->name('presences.enregistrer');

    // Emploi du temps
    Route::get('emploi-du-temps', [EmploiDuTempsController::class, 'index'])->name('emploi-du-temps.index');
    Route::get('emploi-du-temps/creer', [EmploiDuTempsController::class, 'create'])->name('emploi-du-temps.create');
    Route::post('emploi-du-temps', [EmploiDuTempsController::class, 'store'])->name('emploi-du-temps.store');
    Route::delete('emploi-du-temps/{emploiDuTempse}', [EmploiDuTempsController::class, 'destroy'])->name('emploi-du-temps.destroy');

    // Paiements
    Route::get('paiements', [PaiementController::class, 'index'])->name('paiements.index');
    Route::get('paiements/creer', [PaiementController::class, 'create'])->name('paiements.create');
    Route::post('paiements', [PaiementController::class, 'store'])->name('paiements.store');
    Route::get('paiements/{paiement}/recu', [PaiementController::class, 'recu'])->name('paiements.recu');
    Route::delete('paiements/{paiement}', [PaiementController::class, 'destroy'])->name('paiements.destroy');
});

/*
|--------------------------------------------------------------------------
| Routes PROFESSEUR — préfixe /professeur, middleware auth + role:professeur
|--------------------------------------------------------------------------
*/
Route::prefix('professeur')->middleware(['auth', 'role:professeur'])->name('professeur.')->group(function () {

    Route::get('/dashboard', [ProfDashboard::class, 'index'])->name('dashboard');

    Route::get('notes/{cour}/saisie', [ProfNoteController::class, 'saisie'])->name('notes.saisie');
    Route::post('notes/{cour}/enregistrer', [ProfNoteController::class, 'enregistrer'])->name('notes.enregistrer');

    Route::get('presences/{cour}/appel', [ProfPresenceController::class, 'appel'])->name('presences.appel');
    Route::post('presences/{cour}/enregistrer', [ProfPresenceController::class, 'enregistrer'])->name('presences.enregistrer');
});

/*
|--------------------------------------------------------------------------
| Routes ÉTUDIANT — préfixe /etudiant, middleware auth + role:etudiant
|--------------------------------------------------------------------------
*/
Route::prefix('etudiant')->middleware(['auth', 'role:etudiant'])->name('etudiant.')->group(function () {

    Route::get('/dashboard', [EtuDashboard::class, 'index'])->name('dashboard');
    Route::get('/bulletin', [EtuBulletinController::class, 'show'])->name('bulletin');
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::put('/profil/mot-de-passe', [ProfilController::class, 'modifierMotDePasse'])->name('profil.mot-de-passe');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('etudiants', EtudiantController::class);
});


// Routes d'authentification fournies par Laravel Breeze
require __DIR__.'/auth.php';

