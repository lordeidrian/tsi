<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TarifaPrecio extends Model
{
    use HasFactory;
    protected $fillable = ['tarifa_item_id','grupo_id','precio'];
    public function grupo(){ return $this->belongsTo(Grupo::class); }
    public function item(){ return $this->belongsTo(TarifaItem::class); }
}
