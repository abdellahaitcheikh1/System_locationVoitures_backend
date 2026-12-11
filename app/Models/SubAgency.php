<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubAgency extends Model
{
    use HasFactory;

    protected $table = 'sub_agencies';

    protected $fillable = [
        'name',
        'adresse',
        'telephone',
    ];
}
