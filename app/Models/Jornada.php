<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jornada extends Model
{
    use HasFactory;

    protected $fillable = [
        'torneo_id',
        'numero_jornada',
        'nombre_jornada',
        'fecha_inicio',
        'fecha_fin',
        'status'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date'
    ];

    // Relación: Una jornada pertenece a un torneo
    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }

    // Relación: Una jornada tiene muchos partidos
    public function partidos()
    {
        return $this->hasMany(Partido::class);
    }

    // Método: Contar partidos de la jornada
    public function cantidadPartidos()
    {
        return $this->partidos()->count();
    }

    // Método: Verificar si la jornada está completa
    public function estaCompleta()
    {
        return $this->partidos()->where('status', 'Finalizado')->count() === $this->cantidadPartidos();
    }
}