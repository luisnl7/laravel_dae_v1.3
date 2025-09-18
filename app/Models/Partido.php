<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partido extends Model
{
    use HasFactory;

    protected $fillable = [
        'torneo_id',
        'jornada_id',
        'equipo_local_id',
        'equipo_visitante_id',
        'grupo_id',
        'fecha_partido',
        'hora_partido',
        'cancha',
        'status',
        'goles_local',
        'goles_visitante',
        'ganador_penales',
        'puntos_local',
        'puntos_visitante',
        'sets_local',
        'sets_visitante',
        'observaciones'
    ];

    protected $casts = [
        'fecha_partido' => 'date',
        'hora_partido' => 'datetime:H:i',
        'ganador_penales' => 'boolean'
    ];

    // Relación: Un partido pertenece a un torneo
    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }

    // Relación: Un partido pertenece a una jornada
    public function jornada()
    {
        return $this->belongsTo(Jornada::class);
    }

    // Relación: Un partido pertenece a un grupo (puede ser null)
    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    // Relación: Equipo local
    public function equipoLocal()
    {
        return $this->belongsTo(Equipo::class, 'equipo_local_id');
    }

    // Relación: Equipo visitante
    public function equipoVisitante()
    {
        return $this->belongsTo(Equipo::class, 'equipo_visitante_id');
    }

    // Relación: Un partido tiene muchos goles (fútbol)
    public function goles()
    {
        return $this->hasMany(Gol::class);
    }

    // Relación: Un partido tiene muchos sets (voleibol)
    public function sets()
    {
        return $this->hasMany(Set::class);
    }

    // Relación: Un partido tiene muchos cuartos (básquetbol)
    public function cuartos()
    {
        return $this->hasMany(Cuarto::class);
    }

    // Relación: Un partido tiene muchos puntos anotados
    public function puntosAnotados()
    {
        return $this->hasMany(PuntoAnotado::class);
    }

    // Relación: Un partido tiene muchas asistencias
    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    // Relación: Un partido tiene muchos incidentes
    public function incidentes()
    {
        return $this->hasMany(Incidente::class);
    }

    // Relación: Un partido tiene muchas convocatorias
    public function convocatorias()
    {
        return $this->hasMany(Convocatoria::class);
    }

    // Método: Determinar ganador según el deporte
    public function determinarGanador()
    {
        $deporte = $this->torneo->deporte_torneo;

        switch ($deporte) {
            case 'Fútbol':
                if ($this->goles_local > $this->goles_visitante) {
                    return 'local';
                } elseif ($this->goles_visitante > $this->goles_local) {
                    return 'visitante';
                } else {
                    return $this->ganador_penales ? 'local' : ($this->ganador_penales === false ? 'visitante' : 'empate');
                }
            
            case 'Básquetbol':
                return $this->puntos_local > $this->puntos_visitante ? 'local' : 'visitante';
            
            case 'Voleibol':
                return $this->sets_local > $this->sets_visitante ? 'local' : 'visitante';
        }
    }
}