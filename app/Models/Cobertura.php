<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cobertura extends Model
{
    use HasFactory;

    protected $table = 'cobertura';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'titulo',
        'ciudad'
    ];
}
