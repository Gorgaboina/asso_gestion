<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membre extends Model
{
    protected $fillable = [
        'association_id',
        'nom',
        'prenom',
        'email',
        'telephone',
        'role',
        'date_adhesion',
        'actif'
    ];

    public function association()
    {
        return $this->belongsTo(Association::class);
    }

   public function transaction()
    {
        return $this->hasMany(Transaction::class);
       
   }
}
