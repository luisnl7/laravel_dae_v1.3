<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jugador extends Model
{
    use HasFactory;
    
    protected $table = 'jugadores';
    
    protected $fillable = [
        'equipo_id',
        'nombre_jugador',
        'apellido_paterno',
        'apellido_materno',
        'ciudad_jugador',
        'posicion_jugador',
        'telefono',
        'email',
        'matricula',
        'fecha_nacimiento',
        'peso_jugador',
        'altura_jugador',
        'lateralidad_jugador',
        'dorsal_jugador',
        'genero',
        'carrera',
        'turno',
        'foto_perfil',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'peso_jugador' => 'decimal:2',
        'altura_jugador' => 'decimal:2'
    ];

    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }

    public function goles()
    {
        return $this->hasMany(Gol::class);
    }

    public function puntosAnotados()
    {
        return $this->hasMany(PuntoAnotado::class);
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function incidentes()
    {
        return $this->hasMany(Incidente::class);
    }

    public function convocatorias()
    {
        return $this->hasMany(Convocatoria::class);
    }

    public function nombreCompleto()
    {
        return $this->nombre_jugador . ' ' . $this->apellido_paterno . 
               ($this->apellido_materno ? ' ' . $this->apellido_materno : '');
    }

    public function totalGoles()
    {
        return $this->goles()->count();
    }

    public function totalPuntos()
    {
        return $this->puntosAnotados()->sum('puntos');
    }

    public function tarjetasAmarillas()
    {
        return $this->incidentes()->where('tipo_incidente', 'tarjeta_amarilla')->count();
    }

    public function tarjetasRojas()
    {
        return $this->incidentes()->where('tipo_incidente', 'tarjeta_roja')->count();
    }

    public function partidosJugados()
    {
        return $this->asistencias()->where('presente', true)->count();
    }

    public function eventos()
    {
        return $this->hasMany(EventoJugador::class);
    }
}