<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            
            RolSeeder::class,
            UsuarioSeeder::class,
            UsuarioRolSeeder::class,
            TorneosTableSeeder::class,
            EquiposSeeder::class,
            JugadoresTableSeeder::class,
        ]);
    }
}