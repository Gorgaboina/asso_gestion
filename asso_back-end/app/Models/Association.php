<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Association extends Model
{

    protected $fillable = [
        'nom',
        'type',
        'description',
        'pays',
        'ville',
        'date_creation',
        'email',
        'telephone',
        'active'
    ];

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function membres()
    {
        return $this->hasMany(Membre::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
public function budget()
    {
        return $this->hasOne(Budget::class);
    }
    public function documents()
    {
        return $this->hasMany(Document::class);
    }


}
