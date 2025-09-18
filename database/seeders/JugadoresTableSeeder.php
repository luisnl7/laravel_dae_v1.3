<?php

namespace Database\Seeders;

use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\Torneo;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class JugadoresTableSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_MX');
        $carreras = [
            'Licenciatura en Administración ( LAD )',
            'Ingeniería Ambiental y Sustentabilidad ( IAS )',
            'Ingeniería en Tecnologías de la Información ( IID )',
            'Ingeniería Financiera ( IFI )',
            'Ingeniería Industrial ( IIN )',
            'Ingeniería en Biotecnología ( IBT )',
            'Ingeniería en Sistemas Electrónicos ( ISE )',
        ];
        $posicionesPorDeporte = [
            'Fútbol' => ['Delantero', 'Mediocampista', 'Defensa', 'Portero'],
            'Básquetbol' => ['Base', 'Escolta', 'Alero', 'Ala-Pívot', 'Pívot'],
            'Voleibol' => ['Armador', 'Atacante', 'Central', 'Líbero', 'Opuesto'],
        ];

        $deportesPorTorneo = [
            1 => 'Fútbol',
            2 => 'Fútbol',
            3 => 'Básquetbol',
            4 => 'Básquetbol',
            5 => 'Voleibol',
            6 => 'Voleibol',
        ];

        // Obtener todos los equipos
        $equipos = Equipo::all();

        // Generar matrículas únicas
        $matriculas = [];
        for ($i = 1; $i <= 10000; $i++) {
            $matriculas[] = 'A' . str_pad($i, 8, '0', STR_PAD_LEFT);
        }
        shuffle($matriculas);
        $matriculaIndex = 0;

        // Generar emails únicos
        $emails = [];
        for ($i = 1; $i <= 1000; $i++) {
            $emails[] = $faker->unique()->safeEmail;
        }
        $emailIndex = 0;

        foreach ($equipos as $equipo) {
            $torneoId = $equipo->torneo_id;
            $deporte = $deportesPorTorneo[$torneoId] ?? 'Fútbol';
            $posiciones = $posicionesPorDeporte[$deporte];
            $dorsales = range(1, 99);
            shuffle($dorsales);
            $dorsalIndex = 0;

            for ($i = 1; $i <= 14; $i++) {
                Jugador::create([
                    'equipo_id' => $equipo->id,
                    'nombre_jugador' => $faker->firstName,
                    'apellido_paterno' => $faker->lastName,
                    'apellido_materno' => $faker->lastName,
                    'ciudad_jugador' => $faker->city,
                    'posicion_jugador' => $faker->randomElement($posiciones),
                    'telefono' => $faker->phoneNumber,
                    'email' => $emails[$emailIndex++],
                    'matricula' => $matriculas[$matriculaIndex++],
                    'fecha_nacimiento' => $faker->dateTimeBetween('-25 years', '-18 years')->format('Y-m-d'),
                    'peso_jugador' => $faker->randomFloat(2, 50, 100),
                    'altura_jugador' => $faker->randomFloat(2, 1.50, 2.10),
                    'lateralidad_jugador' => $faker->randomElement(['Diestro', 'Zurdo', 'Ambas']),
                    'dorsal_jugador' => $dorsales[$dorsalIndex++],
                    'genero' => $faker->randomElement(['Masculino', 'Femenino']),
                    'carrera' => $faker->randomElement($carreras),
                    'turno' => $faker->randomElement(['Matutino', 'Vespertino']),
                    'foto_perfil' => null,
                ]);
            }
        }
    }
}
