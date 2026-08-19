<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypePaiement extends Model
{
    // La table en base s'appelle "payment_types"
    protected $table = 'payment_types';

    protected $fillable = ['nom', 'montant'];

    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'payment_type_id');
    }
}
