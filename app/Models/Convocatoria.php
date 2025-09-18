<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Convocatoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'partido_id',
        'equipo_id',
        'jugador_id',
        'es_titular',
        'numero_dorsal'
    ];

    protected $casts = [
        'es_titular' => 'boolean'
    ];

    // Relación: Una convocatoria pertenece a un partido
    public function partido()
    {
        return $this->belongsTo(Partido::class);
    }

    // Relación: Una convocatoria pertenece a un equipo
    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }

    // Relación: Una convocatoria pertenece a un jugador
    public function jugador()
    {
        return $this->belongsTo(Jugador::class);
    }
}