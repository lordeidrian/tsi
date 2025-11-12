<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsersDirecciones extends Model
{
    use HasFactory;

    protected $table = 'users_direcciones';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'id_users', 
        'ciudad',
        'barrio', 
        'direccion', 
        'referencia', 
        'lat', 
        'lng', 
        'principal'
    ];
}
