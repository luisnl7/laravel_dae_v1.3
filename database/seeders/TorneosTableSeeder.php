<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Torneo;
use Carbon\Carbon;

class TorneosTableSeeder extends Seeder
{
    public function run()
    {
        $torneos = [
            [
                'nombre_torneo' => 'Champions League',
                'deporte_torneo' => 'Fútbol',
                'categoria_torneo' => 'Varonil',
                'logo_torneo' => null,
                'descripcion_torneo' => 'Torneo anual de fútbol varonil para universidades.',
                'status_torneo' => 'Programado',
                'fecha_inicio' => Carbon::now()->addDays(10),
            ],
            [
                'nombre_torneo' => 'Liga MX',
                'deporte_torneo' => 'Fútbol',
                'categoria_torneo' => 'Varonil',
                'logo_torneo' => null,
                'descripcion_torneo' => 'Torneo semestral de fútbol',
                'status_torneo' => 'Programado',
                'fecha_inicio' => Carbon::now()->addDays(10),
            ],
            [
                'nombre_torneo' => 'Liga de Básquet',
                'deporte_torneo' => 'Básquetbol',
                'categoria_torneo' => 'Varonil',
                'logo_torneo' => null,
                'descripcion_torneo' => 'Competencia de básquetbol interuniversitaria.',
                'status_torneo' => 'Programado',
                'fecha_inicio' => Carbon::now()->addDays(15),
            ],
            [
                'nombre_torneo' => 'Torneo NBA',
                'deporte_torneo' => 'Básquetbol',
                'categoria_torneo' => 'Femenil',
                'logo_torneo' => null,
                'descripcion_torneo' => 'Competencia de básquetbol profesional.',
                'status_torneo' => 'Programado',
                'fecha_inicio' => Carbon::now()->addDays(15),
            ],
            [
                'nombre_torneo' => 'Voleibol Mixto',
                'deporte_torneo' => 'Voleibol',
                'categoria_torneo' => 'Mixto',
                'logo_torneo' => null,
                'descripcion_torneo' => 'Torneo mixto de voleibol entre Universidades.',
                'status_torneo' => 'Programado',
                'fecha_inicio' => Carbon::now()->addDays(20),
            ],
            [
                'nombre_torneo' => 'Voleibol Profesional',
                'deporte_torneo' => 'Voleibol',
                'categoria_torneo' => 'Varonil',
                'logo_torneo' => null,
                'descripcion_torneo' => 'Torneo de Voleibol Profesional.',
                'status_torneo' => 'Programado',
                'fecha_inicio' => Carbon::now()->addDays(20),
            ],
        ];

        foreach ($torneos as $torneo) {
            Torneo::create($torneo);
        }
    }
}