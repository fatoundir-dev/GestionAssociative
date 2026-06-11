<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activite extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'type',
        'date_activite',
        'lieu',
        'description',
        'budget',
        'statut',
        'association_id',
        'bilan_genere',
    ];

    public function association()
    {
        return $this->belongsTo(Association::class);
    }
}