<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'partido_id',
        'jugador_id',
        'gol_id',         // Para fútbol
        'punto_id',       // Para básquet/voley  
        'tipo_asistencia'
    ];

    // Relación: Una asistencia pertenece a un partido
    public function partido()
    {
        return $this->belongsTo(Partido::class);
    }

    // Relación: Una asistencia pertenece a un jugador
    public function jugador()
    {
        return $this->belongsTo(Jugador::class);
    }

    // Relación: Una asistencia puede estar relacionada con un gol (fútbol)
    public function gol()
    {
        return $this->belongsTo(Gol::class);
    }

    // Relación: Una asistencia puede estar relacionada con puntos (básquet/voley)
    public function puntoAnotado()
    {
        return $this->belongsTo(PuntoAnotado::class, 'punto_id');
    }
}
