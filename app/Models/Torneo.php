<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Torneo extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_torneo',
        'deporte_torneo', 
        'categoria_torneo',
        'logo_torneo',
        'descripcion_torneo',
        'status_torneo',
        'fecha_inicio'
    ];

    protected $casts = [
        'fecha_inicio' => 'date'
    ];

    public function grupos()
    {
        return $this->hasMany(\App\Models\Grupo::class);
    }

    public function jornadas()
    {
        return $this->hasMany(\App\Models\Jornada::class);
    }

    public function partidos()
    {
        return $this->hasMany(\App\Models\Partido::class);
    }

    public function equipos()
    {
        return $this->hasMany(\App\Models\Equipo::class);
    }

    public function goles()
    {
        return $this->hasManyThrough(\App\Models\Gol::class, \App\Models\Partido::class);
    }

    public function incidentes()
    {
        return $this->hasManyThrough(\App\Models\Incidente::class, \App\Models\Partido::class);
    }

    public function asistencias()
    {
        return $this->hasManyThrough(\App\Models\Asistencia::class, \App\Models\Partido::class);
    }

    public function cantidadEquipos()
    {
        return $this->equipos()->count();
    }

    public function esFutbol()
    {
        return $this->deporte_torneo === 'Fútbol';
    }

    public function esBasquetbol()
    {
        return $this->deporte_torneo === 'Básquetbol';
    }

    public function esVoleibol()
    {
        return $this->deporte_torneo === 'Voleibol';
    }

    public function tipoCompetencia()
    {
        $cantidad = $this->cantidadEquipos();
        
        if ($cantidad <= 7) {
            return ['grupos' => 1, 'tipo' => 'todos_vs_todos_ida_vuelta'];
        } elseif ($cantidad <= 15) {
            return ['grupos' => 2, 'tipo' => 'intragrupo_ida_vuelta'];
        } elseif ($cantidad <= 23) {
            return ['grupos' => 4, 'tipo' => 'todos_vs_todos_una_vuelta'];
        } else {
            return ['grupos' => 4, 'tipo' => 'intragrupo_intergrupo'];
        }
    }

    public function estadisticas()
    {
        return $this->hasMany(EstadisticaEquipo::class);
    }
}