<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZonaCiudad extends Model
{
    use HasFactory;

    protected $table = 'zona_ciudad';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'nombre', 
        'ciudad'
    ];
}
