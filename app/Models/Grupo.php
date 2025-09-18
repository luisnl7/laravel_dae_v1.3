<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    use HasFactory;

    protected $fillable = [
        'torneo_id',
        'nombre_grupo'
    ];

    // Relación: Un grupo pertenece a un torneo
    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }

    // Relación: Un grupo tiene muchos equipos (many-to-many)
    public function equipos()
    {
        return $this->belongsToMany(Equipo::class, 'equipo_grupo');
    }

    // Relación: Un grupo tiene muchos partidos
    public function partidos()
    {
        return $this->hasMany(Partido::class);
    }

    // Método: Contar equipos en el grupo
    public function cantidadEquipos()
    {
        return $this->equipos()->count();
    }
}