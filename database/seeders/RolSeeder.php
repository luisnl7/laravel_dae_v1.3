<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['nombre_rol' => 'Administrador'],
            ['nombre_rol' => 'Coordinador'],
            ['nombre_rol' => 'Estudiante'],
        ];

        foreach ($roles as $rol) {
            DB::table('rol')->updateOrInsert($rol, $rol);
        }
    }
}