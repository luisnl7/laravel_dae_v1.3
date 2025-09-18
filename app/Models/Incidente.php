<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incidente extends Model
{
    use HasFactory;

    protected $fillable = [
        'partido_id',
        'jugador_id',
        'tipo_incidente',
        'nombre_incidente',
        'nombre_lesion',
        'minuto_incidente'
    ];

    // Relación: Un incidente pertenece a un partido
    public function partido()
    {
        return $this->belongsTo(Partido::class);
    }

    // Relación: Un incidente pertenece a un jugador
    public function jugador()
    {
        return $this->belongsTo(Jugador::class);
    }
}