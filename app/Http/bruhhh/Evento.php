<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $fillable = ['partido_id','jugador_id','tipo_evento','cantidad'];

    public function partido() {
        return $this->belongsTo(Partido::class);
    }

    public function jugador() {
        return $this->belongsTo(Jugador::class);
    }
}
