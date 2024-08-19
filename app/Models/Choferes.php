<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Choferes extends Model
{
    use HasFactory;

    protected $table = 'choferes';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'nombre', 
        'telefono',
        'nro' 
    ];
}
