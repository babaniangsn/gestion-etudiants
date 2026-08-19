<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    // La table en base s'appelle "payments"
    protected $table = 'payments';

    protected $fillable = [
        'student_id',
        'payment_type_id',
        'reference',
        'montant',
        'date_paiement',
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'student_id');
    }

    public function typePaiement()
    {
        return $this->belongsTo(TypePaiement::class, 'payment_type_id');
    }

    // Génère une référence unique du type PMT-20260621-XXXX
    public static function genererReference(): string
    {
        return 'PMT-' . now()->format('Ymd') . '-' . strtoupper(uniqid());
    }
}
