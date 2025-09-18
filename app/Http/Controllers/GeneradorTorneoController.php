<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use App\Models\Grupo;
use App\Models\Jornada;
use App\Models\Partido;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GeneradorTorneoController extends Controller
{
    public function mostrarGenerador(Torneo $torneo)
    {
        $cantidadEquipos = $torneo->cantidadEquipos();
        $tipoCompetencia = $torneo->tipoCompetencia();
        
        return view('torneos.generador', compact('torneo', 'cantidadEquipos', 'tipoCompetencia'));
    }

    public function generarTorneo(Request $request, Torneo $torneo)
    {
        $request->validate([
            'fecha_inicio_jornadas' => 'required|date',
            'confirmar' => 'required|accepted'
        ]);

        try {
            // 1. Limpiar datos previos si existen
            $this->limpiarTorneoAnterior($torneo);

            // 2. Generar grupos
            $grupos = $this->generarGrupos($torneo);

            // 3. Generar partidos
            $partidos = $this->generarPartidos($torneo, $grupos);

            // 4. Generar jornadas y distribuir partidos
            $this->generarJornadas($torneo, $partidos, $request->fecha_inicio_jornadas);

            return redirect()->route('torneos.show', $torneo)
                            ->with('success', 'Torneo generado correctamente. Grupos, jornadas y partidos creados.');

        } catch (\Exception $e) {
            return redirect()->back()
                            ->with('error', 'Error al generar torneo: ' . $e->getMessage());
        }
    }

    private function limpiarTorneoAnterior(Torneo $torneo)
    {
        // Desasociar equipos de grupos
        foreach ($torneo->grupos as $grupo) {
            $grupo->equipos()->detach();
        }
        
        // Eliminar registros relacionados
        $torneo->partidos()->delete();
        $torneo->jornadas()->delete();
        $torneo->grupos()->delete();
    }

    private function generarGrupos(Torneo $torneo)
    {
        $equipos = $torneo->equipos()->get();
        $cantidadEquipos = $equipos->count();
        $tipoCompetencia = $torneo->tipoCompetencia();
        $cantidadGrupos = $tipoCompetencia['grupos'];

        $grupos = [];

        if ($cantidadGrupos === 1) {
            // Un solo grupo
            $grupo = $torneo->grupos()->create(['nombre_grupo' => 'Grupo A']);
            $grupo->equipos()->attach($equipos->pluck('id'));
            $grupos[] = $grupo;
        } else {
            // Múltiples grupos - distribución aleatoria
            $equiposShuffled = $equipos->shuffle();
            $nombresGrupos = ['Grupo A', 'Grupo B', 'Grupo C', 'Grupo D'];

            for ($i = 0; $i < $cantidadGrupos; $i++) {
                $grupo = $torneo->grupos()->create(['nombre_grupo' => $nombresGrupos[$i]]);
                $grupos[] = $grupo;
            }

            // Distribuir equipos
            foreach ($equiposShuffled as $index => $equipo) {
                $grupoIndex = $index % $cantidadGrupos;
                $grupos[$grupoIndex]->equipos()->attach($equipo->id);
            }
        }

        return $grupos;
    }

    private function generarPartidos(Torneo $torneo, $grupos)
    {
        $tipoCompetencia = $torneo->tipoCompetencia();
        $partidos = [];

        switch ($tipoCompetencia['tipo']) {
            case 'todos_vs_todos_ida_vuelta':
                $partidos = $this->generarTodosVsTodosIdaVuelta($grupos[0]);
                break;
                
            case 'intragrupo_ida_vuelta':
                foreach ($grupos as $grupo) {
                    $partidos = array_merge($partidos, $this->generarTodosVsTodosIdaVuelta($grupo));
                }
                break;
                
            case 'todos_vs_todos_una_vuelta':
                foreach ($grupos as $grupo) {
                    $partidos = array_merge($partidos, $this->generarTodosVsTodosUnaVuelta($grupo));
                }
                break;
                
            case 'intragrupo_intergrupo':
                $partidos = $this->generarIntragrupoIntergrupo($grupos);
                break;
        }

        return $partidos;
    }

    private function generarTodosVsTodosIdaVuelta($grupo)
    {
        $equipos = $grupo->equipos;
        $partidos = [];

        for ($i = 0; $i < count($equipos); $i++) {
            for ($j = $i + 1; $j < count($equipos); $j++) {
                // Ida
                $partidos[] = [
                    'equipo_local_id' => $equipos[$i]->id,
                    'equipo_visitante_id' => $equipos[$j]->id,
                    'grupo_id' => $grupo->id
                ];
                // Vuelta
                $partidos[] = [
                    'equipo_local_id' => $equipos[$j]->id,
                    'equipo_visitante_id' => $equipos[$i]->id,
                    'grupo_id' => $grupo->id
                ];
            }
        }

        return $partidos;
    }

    private function generarTodosVsTodosUnaVuelta($grupo)
    {
        $equipos = $grupo->equipos;
        $partidos = [];

        for ($i = 0; $i < count($equipos); $i++) {
            for ($j = $i + 1; $j < count($equipos); $j++) {
                $partidos[] = [
                    'equipo_local_id' => $equipos[$i]->id,
                    'equipo_visitante_id' => $equipos[$j]->id,
                    'grupo_id' => $grupo->id
                ];
            }
        }

        return $partidos;
    }

    private function generarIntragrupoIntergrupo($grupos)
    {
        $partidos = [];

        // Primero intragrupo
        foreach ($grupos as $grupo) {
            $partidos = array_merge($partidos, $this->generarTodosVsTodosUnaVuelta($grupo));
        }

        // Después intergrupo: A vs B y C vs D
        if (count($grupos) >= 4) {
            $partidos = array_merge($partidos, $this->generarIntergrupo($grupos[0], $grupos[1]));
            $partidos = array_merge($partidos, $this->generarIntergrupo($grupos[2], $grupos[3]));
        }

        return $partidos;
    }

    private function generarIntergrupo($grupo1, $grupo2)
    {
        $partidos = [];
        $equipos1 = $grupo1->equipos;
        $equipos2 = $grupo2->equipos;

        foreach ($equipos1 as $equipo1) {
            foreach ($equipos2 as $equipo2) {
                $partidos[] = [
                    'equipo_local_id' => $equipo1->id,
                    'equipo_visitante_id' => $equipo2->id,
                    'grupo_id' => null // Intergrupo no tiene grupo específico
                ];
            }
        }

        return $partidos;
    }

    private function generarJornadas(Torneo $torneo, $partidos, $fechaInicio)
    {
        $equipos = $torneo->equipos->pluck('id');
        $fecha = Carbon::parse($fechaInicio);
        $jornadaNum = 1;
        
        while (!empty($partidos)) {
            // Crear jornada
            $jornada = $torneo->jornadas()->create([
                'numero_jornada' => $jornadaNum,
                'nombre_jornada' => "Jornada {$jornadaNum}",
                'fecha_inicio' => $fecha->toDateString(),
                'fecha_fin' => $fecha->addDays(6)->toDateString(),
                'status' => 'Programada'
            ]);

            // Equipos ocupados en esta jornada
            $equiposOcupados = [];
            $partidosJornada = [];

            // Seleccionar partidos para esta jornada
            foreach ($partidos as $index => $partidoData) {
                $local = $partidoData['equipo_local_id'];
                $visitante = $partidoData['equipo_visitante_id'];

                if (!in_array($local, $equiposOcupados) && !in_array($visitante, $equiposOcupados)) {
                    $equiposOcupados[] = $local;
                    $equiposOcupados[] = $visitante;
                    $partidosJornada[] = $partidoData;
                    unset($partidos[$index]);
                }
            }

            // Crear partidos de la jornada
            foreach ($partidosJornada as $partidoData) {
                $torneo->partidos()->create([
                    'jornada_id' => $jornada->id,
                    'torneo_id' => $torneo->id,
                    'equipo_local_id' => $partidoData['equipo_local_id'],
                    'equipo_visitante_id' => $partidoData['equipo_visitante_id'],
                    'grupo_id' => $partidoData['grupo_id'],
                    'fecha_partido' => $fecha->toDateString(),
                    'hora_partido' => '15:00',
                    'status' => 'Programado'
                ]);
            }

            $fecha->addWeek();
            $jornadaNum++;
            $partidos = array_values($partidos); // Reindexar array
        }
    }
}