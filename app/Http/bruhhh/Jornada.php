<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jornada extends Model
{
    use HasFactory;

    protected $fillable = [
        'torneo_id',
        'grupo_id',
        'numero_jornada',
        'fecha_jornada',
    ];

    public function torneo()  { return $this->belongsTo(\App\Models\Torneo::class); }
    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    public function partidos()
    {
        return $this->hasMany(Partido::class);
    }

}
