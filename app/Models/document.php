<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class document extends Model
{
    use HasFactory;
     protected $table = 'documents';

    protected $fillable = [
        'Id_Voiture',
        'Type_Documment',
        'Début',
        'Statut',
        'Date_expiration',
        'Fichier',
    ];
}
