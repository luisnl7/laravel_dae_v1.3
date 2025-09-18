<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventoJugador extends Model
{
    use HasFactory;

    protected $fillable = [
        'partido_id',
        'jugador_id',
        'tipo_evento',
        'minuto',
    ];

    // Relaciones
    public function partido()
    {
        return $this->belongsTo(Partido::class);
    }

    public function jugador()
    {
        return $this->belongsTo(Jugador::class);
    }
}
