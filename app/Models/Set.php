<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Set extends Model
{
    use HasFactory;

    protected $fillable = [
        'partido_id',
        'numero_set',
        'puntos_local',
        'puntos_visitante',
        'ganador'
    ];

    // Relación: Un set pertenece a un partido
    public function partido()
    {
        return $this->belongsTo(Partido::class);
    }

    // Método: Determinar ganador del set
    public function determinarGanador()
    {
        return $this->puntos_local > $this->puntos_visitante ? 'local' : 'visitante';
    }
}