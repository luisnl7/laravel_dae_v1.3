<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $fillable = ['torneo_id', 'nombre_grupo'];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }

    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }

    public function jornadas()
    {
        return $this->hasMany(Jornada::class);
    }
}