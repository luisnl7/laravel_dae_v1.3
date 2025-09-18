<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $fillable = [
        'torneo_id',  
        'nombre_equipo',
        'logo_equipo',
        'fundacion_equipo',
        'uniforme_equipo',
    ];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }

    public function jugadores()
    {
        return $this->hasMany(Jugador::class);
    }

    public function partidosLocal()
    {
        return $this->hasMany(Partido::class, 'equipo_local_id');
    }

    public function partidosVisitante()
    {
        return $this->hasMany(Partido::class, 'equipo_visitante_id');
    }

    public function partidos()
    {
        return $this->partidosLocal()->union($this->partidosVisitante());
    }

    public function grupos()
    {
        return $this->belongsToMany(Grupo::class, 'equipo_grupo');
    }

    public function goles()
    {
        return $this->hasMany(Gol::class);
    }

    public function puntosAnotados()
    {
        return $this->hasMany(PuntoAnotado::class);
    }

    public function incidentes()
    {
        return $this->hasManyThrough(Incidente::class, Jugador::class);
    }

    public function convocatorias()
    {
        return $this->hasMany(Convocatoria::class);
    }

    public function cantidadJugadores()
    {
        return $this->jugadores()->count();
    }

    public function partidosJugados()
    {
        return Partido::where(function($query) {
            $query->where('equipo_local_id', $this->id)
                  ->orWhere('equipo_visitante_id', $this->id);
        })->where('status', 'Finalizado')->count();
    }

    public function partidosGanados()
    {
        $ganados = 0;
        $partidos = Partido::where(function($query) {
            $query->where('equipo_local_id', $this->id)
                  ->orWhere('equipo_visitante_id', $this->id);
        })->where('status', 'Finalizado')->get();

        foreach ($partidos as $partido) {
            $ganador = $partido->determinarGanador();
            if (($ganador === 'local' && $partido->equipo_local_id === $this->id) ||
                ($ganador === 'visitante' && $partido->equipo_visitante_id === $this->id)) {
                $ganados++;
            }
        }

        return $ganados;
    }

    public function estadisticas()
    {
        return $this->hasOne(EstadisticaEquipo::class);
    }

}