<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZonaLocalidad extends Model
{
    use HasFactory;

    protected $table = 'zona_localidad';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'id_zona_ciudad', 
        'localidad'
    ];
}
