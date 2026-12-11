<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sous_Location extends Model
{
    use HasFactory;
    protected $table = 'sous_locations';

    protected $fillable = [
        'Nom_voiture',
        'Immatriculation',
        'Date_début',
        'Date_fin',
        'Prix_total',
        'Statut',
        'client_name',
        'client_phone',
        'sub_agency_id',
    ];

    public function subAgency()
    {
        return $this->belongsTo(SubAgency::class, 'sub_agency_id');
    }
}
