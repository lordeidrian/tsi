<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    use HasFactory;

    protected $fillable = ['codigo','nombre','orden'];
    public function precios(){ return $this->hasMany(TarifaPrecio::class); }
    public function destinos(){ return $this->hasMany(Destino::class); }
}
