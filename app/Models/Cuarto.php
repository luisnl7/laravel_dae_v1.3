<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuarto extends Model
{
    use HasFactory;

    protected $fillable = [
        'partido_id',
        'numero_cuarto',
        'puntos_local',
        'puntos_visitante'
    ];

    // Relación: Un cuarto pertenece a un partido
    public function partido()
    {
        return $this->belongsTo(Partido::class);
    }
}