<?php

namespace App\Exports;

use App\Models\Usuario;
use Maatwebsite\Excel\Concerns\FromCollection;

class UsuariosExport implements FromCollection
{
    protected $rol;

    public function __construct($rol)
    {
        $this->rol = $rol;
    }

    public function collection()
    {
        return Usuario::where('rol', $this->rol)->get();
    }
}
