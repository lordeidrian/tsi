<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agencias extends Model
{
    use HasFactory;
    protected $table = 'agencias';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'ciudad_id',
        'nombre',
        'direccion', 
        'barrio', 
        'forma', 
        'dia_de_entrega', 
        'lunes_viernes', 
        'sabado', 
        'telefono', 
        'mapa'
    ];
}
