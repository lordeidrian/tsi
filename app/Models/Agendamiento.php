<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agendamiento extends Model
{
    use HasFactory;
    protected $table = 'agendamiento';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'fecha', 
        'nombre', 
        'telefono', 
        'ciudad', 
        'barrio',
        'direccion',
        'referencia',  
        'lat', 
        'lng', 
        'volumen', 
        'descripcion',
        'remitente', 
        'situacion',
        'personal_asignado', 
        'nombre_destinatario',
        'telefono_detinatario',
        'documento_detinatario',
        'ciudad_detinatario',
        'barrio_detinatario',
        'direccion_detinatario',
        'lat_detinatario',
        'lng_detinatario',
        'id_user'
    ];
}
