<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'association_id',
        'membre_id',
        'titre',
        'type',
         'fichier',
        'description',
        'date_upload'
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
