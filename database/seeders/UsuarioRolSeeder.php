<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsuarioRolSeeder extends Seeder
{
    public function run()
    {
        DB::table('usuario_rol')->truncate();

        $this->asignarRol(1, 1); // Admin 1 -> Administrador
        $this->asignarRol(2, 1); // Admin 2 -> Administrador

        $this->asignarRol(3, 2); // Coordinador 1 -> Coordinador
        $this->asignarRol(4, 2); // Coordinador 2 -> Coordinador
        $this->asignarRol(5, 2); 

        for ($i = 6; $i <= 71; $i++) {
            $this->asignarRol($i, 3);
        }
    }

    protected function asignarRol($usuarioId, $rolId)
    {
        $existe = DB::table('usuario_rol')
            ->where('usuario_id', $usuarioId)
            ->where('rol_id', $rolId)
            ->exists();

        if (!$existe) {
            DB::table('usuario_rol')->insert([
                'usuario_id' => $usuarioId,
                'rol_id' => $rolId,
            ]);
        }
    }
}
