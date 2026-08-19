<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmploiDuTemps extends Model
{
    // La table en base s'appelle "timetables"
    protected $table = 'timetables';

    protected $fillable = ['cours_id', 'niveau_id', 'jour', 'heure_debut', 'heure_fin', 'salle'];

    public function cours()
    {
        return $this->belongsTo(Cours::class, 'cours_id');
    }

    public function niveau()
    {
        return $this->belongsTo(Niveau::class);
    }
}
