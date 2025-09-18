<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UsuarioSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('es_ES');

        // Definir los datos de los administradores
        $adminData = [
            [
                'nombre' => 'Luis',
                'apellido_paterno' => 'Nuñez',
                'apellido_materno' => 'Lara',
                'telefono' => $faker->phoneNumber,
                'matricula' => 'ADM001',
                'email' => 'admin111@admin.com',
                'usuario' => 'luis_nl7',
                'password' => Hash::make('admin111@admin.com'),
                'rol' => 'Administrador',
                'fecharegistro' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Fernando',
                'apellido_paterno' => 'Borja',
                'apellido_materno' => 'Borja',
                'telefono' => $faker->phoneNumber,
                'matricula' => 'ADM002',
                'email' => 'admin222@admin.com',
                'usuario' => 'FerBorja',
                'password' => Hash::make('admin222@admin.com'),
                'rol' => 'Administrador',
                'fecharegistro' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Definir los datos de los coordinadores
        $coordData = [
            [
                'nombre' => 'Fernando',
                'apellido_paterno' => 'Borja',
                'apellido_materno' => 'Borja',
                'telefono' => $faker->phoneNumber,
                'matricula' => 'COO001',
                'email' => 'coordi111@coordi.com',
                'usuario' => 'FerBorjaJr',
                'password' => Hash::make('coordi111@coordi.com'),
                'rol' => 'Coordinador',
                'fecharegistro' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Luis Angel',
                'apellido_paterno' => 'Nuñez',
                'apellido_materno' => 'Lara',
                'telefono' => $faker->phoneNumber,
                'matricula' => 'COO002',
                'email' => 'coordi222@coordi.com',
                'usuario' => 'luis_nl',
                'password' => Hash::make('coordi222@coordi.com'),
                'rol' => 'Coordinador',
                'fecharegistro' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Coordinador',
                'apellido_paterno' => 'Académico',
                'apellido_materno' => 'Principal',
                'telefono' => $faker->phoneNumber,
                'matricula' => 'COO003',
                'email' => 'coordinador@escuela.com',
                'usuario' => 'coordinador',
                'password' => Hash::make('password'),
                'rol' => 'Coordinador',
                'fecharegistro' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insertar administradores
        foreach ($adminData as $admin) {
            DB::table('usuario')->updateOrInsert(
                ['matricula' => $admin['matricula']],
                $admin
            );
        }

        // Insertar coordinadores
        foreach ($coordData as $coord) {
            DB::table('usuario')->updateOrInsert(
                ['matricula' => $coord['matricula']],
                $coord
            );
        }

        // Insertar 66 estudiantes
        for ($i = 1; $i <= 66; $i++) {
            $genero = $faker->randomElement(['Masculino', 'Femenino']);
            $matricula = 'EST' . str_pad($i, 3, '0', STR_PAD_LEFT);

            $estudianteData = [
                'nombre' => $faker->firstName($genero),
                'apellido_paterno' => $faker->lastName,
                'apellido_materno' => $faker->lastName,
                'telefono' => $faker->phoneNumber,
                'matricula' => $matricula,
                'email' => 'estudiante' . $i . '@escuela.com',
                'usuario' => 'estudiante' . $i,
                'password' => Hash::make('password'),
                'rol' => 'Estudiante',
                'cuatrimestre' => $faker->randomElement(['1', '2', '3', '4', '5', '6', '7', '8', '9', '10']),
                'turno' => $faker->randomElement(['Matutino', 'Vespertino']),
                'grupo' => $faker->randomElement(['A', 'B', 'C']),
                'genero' => $genero,
                'nacionalidad' => $faker->country,
                'fecharegistro' => $faker->dateTimeBetween('-1 year', 'now'),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            DB::table('usuario')->updateOrInsert(
                ['matricula' => $matricula],
                $estudianteData
            );
        }
    }
}