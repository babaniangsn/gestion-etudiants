<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    // La table en base s'appelle "grades"
    protected $table = 'grades';

    protected $fillable = [
        'student_id',
        'cours_id',
        'annee_scolaire_id',
        'note_controle',
        'note_examen',
        'moyenne',
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'student_id');
    }

    public function cours()
    {
        return $this->belongsTo(Cours::class, 'cours_id');
    }

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class, 'annee_scolaire_id');
    }

    // Calcule la moyenne : 40% contrôle continu + 60% examen
    public static function calculerMoyenne(float $controle, float $examen): float
    {
        return round(($controle * 0.4) + ($examen * 0.6), 2);
    }
}
