<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professeur extends Model
{
    // La table en base s'appelle "teachers"
    protected $table = 'teachers';

    protected $fillable = [
        'user_id',
        'departement_id',
        'nom',
        'prenom',
        'telephone',
        'specialite',
        'photo',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }

    public function cours()
    {
        return $this->hasMany(Cours::class, 'teacher_id');
    }

    public function nomComplet(): string
    {
        return "{$this->prenom} {$this->nom}";
    }
    
}
