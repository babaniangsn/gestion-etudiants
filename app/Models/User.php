<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Un user "étudiant" est lié à une fiche Etudiant
    public function etudiant()
    {
        return $this->hasOne(Etudiant::class);
    }

    // Un user "professeur" est lié à une fiche Professeur
    public function professeur()
    {
        return $this->hasOne(Professeur::class);
    }

    // Petits raccourcis pratiques pour vérifier le rôle
    public function estAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function estProfesseur(): bool
    {
        return $this->role === 'professeur';
    }

    public function estEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }
}
