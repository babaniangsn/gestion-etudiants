<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    // La table en base s'appelle "attendances"
    protected $table = 'attendances';

    protected $fillable = ['student_id', 'cours_id', 'date', 'statut'];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'student_id');
    }

    public function cours()
    {
        return $this->belongsTo(Cours::class, 'cours_id');
    }
}
