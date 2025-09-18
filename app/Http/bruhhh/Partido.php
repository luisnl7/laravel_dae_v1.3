<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partido extends Model
{
    use HasFactory;

    protected $fillable = [
        'torneo_id',
        'grupo_id',
        'jornada_id',
        'equipo_local',
        'equipo_visitante',
        'fecha',
        'hora',
        'goles_local',
        'goles_visitante',
        'sets_local',
        'sets_visitante',
        'puntos_local',
        'puntos_visitante',
    ];

    // Relaciones
    public function torneo()         { return $this->belongsTo(\App\Models\Torneo::class); }
    public function grupo()          { return $this->belongsTo(\App\Models\Grupo::class); }
    public function jornada()        { return $this->belongsTo(\App\Models\Jornada::class); }
    public function equipoLocal()    { return $this->belongsTo(\App\Models\Equipo::class, 'equipo_local'); }
    public function equipoVisitante(){ return $this->belongsTo(\App\Models\Equipo::class, 'equipo_visitante'); }


    public function eventos()
    {
        return $this->hasMany(EventoJugador::class);
    }
}
