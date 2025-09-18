<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gol extends Model
{
    use HasFactory;

    protected $table = 'goles';

    protected $fillable = [
        'partido_id',
        'jugador_id',
        'equipo_id',
        'minuto_gol',
        'tipo_gol'
    ];

    // Relación: Un gol pertenece a un partido
    public function partido()
    {
        return $this->belongsTo(Partido::class);
    }

    // Relación: Un gol pertenece a un jugador
    public function jugador()
    {
        return $this->belongsTo(Jugador::class);
    }

    // Relación: Un gol pertenece a un equipo
    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }
}