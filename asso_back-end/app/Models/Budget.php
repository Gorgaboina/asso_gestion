<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = [
        'association_id',
        'titre',
        'description',
        'montant_prevu',
        'montant_utilise',
        'date_debut',
        'date_fin',
        'statut'
    ];

    public function association()
    {
        return $this->belongsTo(Association::class);
    }
}
