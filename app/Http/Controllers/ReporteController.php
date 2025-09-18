<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use App\Models\Gol;
use App\Models\PuntoAnotado;
use App\Models\Asistencia;
use App\Models\Partido;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    // REPORTE: Tabla de Posiciones PDF
    public function posicionesPdf(Torneo $torneo)
    {
        $equipos = $torneo->equipos()->with('jugadores', 'grupos')->get();
        
        // Calcular tabla de posiciones
        $tablaposiciones = [];
        foreach($equipos as $equipo) {
            $partidos = Partido::where(function($query) use ($equipo) {
                $query->where('equipo_local_id', $equipo->id)
                      ->orWhere('equipo_visitante_id', $equipo->id);
            })->where('status', 'Finalizado')->get();
            
            $pj = $partidos->count();
            $pg = 0; $pe = 0; $pp = 0; $pts = 0;
            $gf = 0; $gc = 0; $ppa = 0; $ppr = 0;
            
            foreach($partidos as $partido) {
                $esLocal = $partido->equipo_local_id == $equipo->id;
                
                if($torneo->deporte_torneo === 'Fútbol') {
                    $golesA = $esLocal ? $partido->goles_local : $partido->goles_visitante;
                    $golesC = $esLocal ? $partido->goles_visitante : $partido->goles_local;
                    $gf += $golesA; $gc += $golesC;
                    
                    if($golesA > $golesC) { $pg++; $pts += 3; }
                    elseif($golesA == $golesC) { $pe++; $pts += 1; }
                    else { $pp++; }
                    
                    if($partido->ganador_penales) { $pts += 1; }
                    
                } elseif($torneo->deporte_torneo === 'Básquetbol') {
                    $puntosA = $esLocal ? $partido->puntos_local : $partido->puntos_visitante;
                    $puntosC = $esLocal ? $partido->puntos_visitante : $partido->puntos_local;
                    $ppa += $puntosA; $ppr += $puntosC;
                    
                    if($puntosA > $puntosC) { $pg++; }
                    else { $pp++; }
                    
                } elseif($torneo->deporte_torneo === 'Voleibol') {
                    $puntosA = $esLocal ? $partido->puntos_local : $partido->puntos_visitante;
                    $puntosC = $esLocal ? $partido->puntos_visitante : $partido->puntos_local;
                    $setsA = $esLocal ? $partido->sets_local : $partido->sets_visitante;
                    $setsC = $esLocal ? $partido->sets_visitante : $partido->sets_local;
                    
                    $ppa += $puntosA; $ppr += $puntosC;
                    $gf += $setsA; $gc += $setsC;
                    
                    if($setsA > $setsC) { $pg++; $pts += 3; }
                    else { $pp++; }
                }
            }
            
            // Obtener grupos del equipo
            $gruposEquipo = $equipo->grupos->pluck('nombre_grupo')->toArray();
            
            $tablaposiciones[] = [
                'equipo' => $equipo->nombre_equipo,
                'grupos' => $gruposEquipo,
                'pj' => $pj, 'pg' => $pg, 'pe' => $pe, 'pp' => $pp,
                'gf' => $gf, 'gc' => $gc, 'dg' => $gf - $gc,
                'ppa' => $ppa, 'ppr' => $ppr, 'dif' => $ppa - $ppr,
                'pts' => $pts, 'pv' => $pj > 0 ? round($pg / $pj, 3) : 0
            ];
        }
        
        // Ordenar según el deporte
        if($torneo->deporte_torneo === 'Básquetbol') {
            usort($tablaposiciones, function($a, $b) { return $b['pv'] <=> $a['pv']; });
        } else {
            usort($tablaposiciones, function($a, $b) { 
                if($b['pts'] === $a['pts']) return $b['dg'] <=> $a['dg'];
                return $b['pts'] <=> $a['pts']; 
            });
        }
        
        // Agrupar por grupos
        $grupos = ['Grupo A', 'Grupo B', 'Grupo C', 'Grupo D'];
        $equiposPorGrupo = [];
        $equiposSinGrupo = [];
        
        foreach($tablaposiciones as $equipo) {
            $asignado = false;
            foreach($grupos as $nombreGrupo) {
                if(in_array($nombreGrupo, $equipo['grupos'])) {
                    if(!isset($equiposPorGrupo[$nombreGrupo])) {
                        $equiposPorGrupo[$nombreGrupo] = [];
                    }
                    $equiposPorGrupo[$nombreGrupo][] = $equipo;
                    $asignado = true;
                    break;
                }
            }
            if(!$asignado) {
                $equiposSinGrupo[] = $equipo;
            }
        }
        
        $pdf = Pdf::loadView('reportes.posiciones-pdf', compact('torneo', 'tablaposiciones', 'equiposPorGrupo'));
        return $pdf->download("tabla_posiciones_{$torneo->nombre_torneo}.pdf");
    }

    // REPORTE: Tabla de Goleadores PDF
    public function goleadoresPdf(Torneo $torneo)
    {
        $goleadores = Gol::join('jugadores', 'goles.jugador_id', '=', 'jugadores.id')
                         ->join('equipos', 'jugadores.equipo_id', '=', 'equipos.id')
                         ->join('partidos', 'goles.partido_id', '=', 'partidos.id')
                         ->where('partidos.torneo_id', $torneo->id)
                         ->where('goles.tipo_gol', '!=', 'Autogol') // EXCLUIR AUTOGOLES
                         ->select('jugadores.nombre_jugador', 'jugadores.apellido_paterno', 'equipos.nombre_equipo',
                                 'jugadores.dorsal_jugador',
                                 DB::raw('COUNT(goles.id) as total_goles'),
                                 DB::raw('SUM(CASE WHEN goles.tipo_gol = "Normal" THEN 1 ELSE 0 END) as goles_normales'),
                                 DB::raw('SUM(CASE WHEN goles.tipo_gol = "Penal" THEN 1 ELSE 0 END) as penales'),
                                 DB::raw('SUM(CASE WHEN goles.tipo_gol = "Tiro Libre" THEN 1 ELSE 0 END) as tiros_libres'))
                         ->groupBy('jugadores.id', 'jugadores.nombre_jugador', 'jugadores.apellido_paterno', 
                                  'equipos.nombre_equipo', 'jugadores.dorsal_jugador')
                         ->orderBy('total_goles', 'DESC')
                         ->get();
        
        $pdf = Pdf::loadView('reportes.goleadores-pdf', compact('torneo', 'goleadores'));
        return $pdf->download("tabla_goleadores_{$torneo->nombre_torneo}.pdf");
    }

    // REPORTE: Tabla de Puntuadores PDF
    public function puntuadoresPdf(Torneo $torneo)
    {
        $puntuadores = PuntoAnotado::join('jugadores', 'puntos_anotados.jugador_id', '=', 'jugadores.id')
                                  ->join('equipos', 'jugadores.equipo_id', '=', 'equipos.id')
                                  ->join('partidos', 'puntos_anotados.partido_id', '=', 'partidos.id')
                                  ->where('partidos.torneo_id', $torneo->id)
                                  ->select('jugadores.nombre_jugador', 'jugadores.apellido_paterno', 'equipos.nombre_equipo',
                                          'jugadores.dorsal_jugador',
                                          DB::raw('SUM(puntos_anotados.puntos) as total_puntos'),
                                          DB::raw('COUNT(puntos_anotados.id) as anotaciones'),
                                          DB::raw('ROUND(AVG(puntos_anotados.puntos), 2) as promedio'))
                                  ->groupBy('jugadores.id', 'jugadores.nombre_jugador', 'jugadores.apellido_paterno', 
                                           'equipos.nombre_equipo', 'jugadores.dorsal_jugador')
                                  ->orderBy('total_puntos', 'DESC')
                                  ->get();
        
        $pdf = Pdf::loadView('reportes.puntuadores-pdf', compact('torneo', 'puntuadores'));
        return $pdf->download("tabla_puntuadores_{$torneo->nombre_torneo}.pdf");
    }

    // REPORTE: Tabla de Asistencias PDF
    public function asistenciasPdf(Torneo $torneo)
    {
        $asistidores = Asistencia::join('jugadores', 'asistencias.jugador_id', '=', 'jugadores.id')
                                ->join('equipos', 'jugadores.equipo_id', '=', 'equipos.id')
                                ->join('partidos', 'asistencias.partido_id', '=', 'partidos.id')
                                ->where('partidos.torneo_id', $torneo->id)
                                ->select('jugadores.nombre_jugador', 'jugadores.apellido_paterno', 'equipos.nombre_equipo',
                                        'jugadores.dorsal_jugador',
                                        DB::raw('COUNT(asistencias.id) as total_asistencias'),
                                        DB::raw('SUM(CASE WHEN asistencias.tipo_asistencia = "Pase" THEN 1 ELSE 0 END) as pases'),
                                        DB::raw('SUM(CASE WHEN asistencias.tipo_asistencia = "Centro" THEN 1 ELSE 0 END) as centros'),
                                        DB::raw('SUM(CASE WHEN asistencias.tipo_asistencia = "Rebote" THEN 1 ELSE 0 END) as rebotes'),
                                        DB::raw('SUM(CASE WHEN asistencias.tipo_asistencia = "Levantada" THEN 1 ELSE 0 END) as levantadas'))
                                ->groupBy('jugadores.id', 'jugadores.nombre_jugador', 'jugadores.apellido_paterno', 
                                         'equipos.nombre_equipo', 'jugadores.dorsal_jugador')
                                ->orderBy('total_asistencias', 'DESC')
                                ->get();
        
        $pdf = Pdf::loadView('reportes.asistencias-pdf', compact('torneo', 'asistidores'));
        return $pdf->download("tabla_asistencias_{$torneo->nombre_torneo}.pdf");
    }
}

?>