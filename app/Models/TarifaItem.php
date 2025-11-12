<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TarifaItem extends Model
{
    use HasFactory;
    protected $fillable = ['titulo','orden','min_cm','max_cm'];
    public function precios(){ return $this->hasMany(TarifaPrecio::class); }
}
