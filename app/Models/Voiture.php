<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voiture extends Model
{
    use HasFactory;
    protected $table = 'voitures';

    protected $fillable = [
        'Nom_Voiture',
        'Annee',
        'Couleur',
        'Immatriculation',
        'Image',
        'Marque',
        'carburant',
        'Kilometrage',
        'Transmission',
        'Statut',
        'Prix_Jour',
        'Prix_Semain',
        'Prix_Mois',
    ];

    public function documents()
    {
        return $this->hasMany(document::class, 'Id_Voiture');
    }
}
