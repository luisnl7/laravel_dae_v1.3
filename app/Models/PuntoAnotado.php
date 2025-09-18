<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PuntoAnotado extends Model
{
    use HasFactory;

    protected $table = 'puntos_anotados';

    protected $fillable = [
        'partido_id',
        'jugador_id',
        'equipo_id',
        'puntos',
        'set_numero',
        'cuarto_numero'
    ];

    // Relación: Un punto pertenece a un partido
    public function partido()
    {
        return $this->belongsTo(Partido::class);
    }

    // Relación: Un punto pertenece a un jugador
    public function jugador()
    {
        return $this->belongsTo(Jugador::class);
    }

    // Relación: Un punto pertenece a un equipo
    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }
}