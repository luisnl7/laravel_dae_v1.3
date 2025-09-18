<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expediente extends Model
{
    protected $fillable = [
        'nombre','matricula','sexo','carrera','correo',
        'disciplina','libera','periodo','fuente_archivo'
    ];
}