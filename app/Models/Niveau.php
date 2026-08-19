<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Niveau extends Model
{
    protected $fillable = ['nom', 'cycle'];

    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }

    public function cours()
    {
        return $this->hasMany(Cours::class);
    }

    public function emploiDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class, 'niveau_id');
    }
    
}
