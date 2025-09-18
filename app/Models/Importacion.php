<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Importacion extends Model
{
    protected $table = 'importaciones'; 

    protected $fillable = [
        'archivo',
        'periodo',
        'total_registros',
    ];
}
