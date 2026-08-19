<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    // La table en base s'appelle "students"
    protected $table = 'students';

    protected $fillable = [
        'user_id',
        'niveau_id',
        'matricule',
        'nom',
        'prenom',
        'date_naissance',
        'telephone',
        'adresse',
        'photo',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function niveau()
    {
        return $this->belongsTo(Niveau::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'student_id');
    }

    public function presences()
    {
        return $this->hasMany(Presence::class, 'student_id');
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'student_id');
    }

    public function nomComplet(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    // Génère un matricule automatique du type ETU-2026-0001
    public static function genererMatricule(): string
    {
        $annee = now()->format('Y');
        $dernier = self::whereYear('created_at', $annee)->count() + 1;

        return 'ETU-' . $annee . '-' . str_pad($dernier, 4, '0', STR_PAD_LEFT);
    }
}
