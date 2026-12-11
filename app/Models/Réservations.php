<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Réservations extends Model
{
    use HasFactory;
    protected $table = 'reservations';

    protected $fillable = [
        'Cin',
        'NomComplet',
        'Téléphone',
        'Adresse',
        'PhotoPermis',
        'PhotoCin',
        'Status',
        'Id_Voiture',
        'Type_Documment',
        'Date_Début',
        'Date_Fin',
        'Contrat',
    ];
}
