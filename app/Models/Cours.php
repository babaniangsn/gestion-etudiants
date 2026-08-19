<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    // La table en base s'appelle "courses"
    protected $table = 'courses';

    protected $fillable = ['nom', 'teacher_id', 'niveau_id', 'coefficient'];

    public function professeur()
    {
        return $this->belongsTo(Professeur::class, 'teacher_id');
    }

    public function niveau()
    {
        return $this->belongsTo(Niveau::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'cours_id');
    }

    public function presences()
    {
        return $this->hasMany(Presence::class, 'cours_id');
    }

    public function emploiDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class, 'cours_id');
    }
}
