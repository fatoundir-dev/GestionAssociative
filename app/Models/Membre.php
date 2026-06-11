<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membre extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'adresse',
        'date_adhesion',
        'role',
        'statut',
        'association_id',
    ];

    public function association()
    {
        return $this->belongsTo(Association::class);
    }
}