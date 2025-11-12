<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destino extends Model
{
    use HasFactory;
    protected $fillable = ['numero','nombre','grupo_id','orden'];
    public function grupo(){ return $this->belongsTo(Grupo::class); }
}
