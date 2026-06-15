<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'association_id',
        'membre_id',
        'type',
        'categorie',
        'description',
        'montant',
        'date',
        'mode_paiement',
        'reference'
        
    ];

    public function association()
    {
        return $this->belongsTo(Association::class);
    }

    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }
}
