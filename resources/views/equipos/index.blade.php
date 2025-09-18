<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipos - {{ $torneo->nombre_torneo }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header Principal -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h2><i class="fas fa-users"></i> {{ $torneo->nombre_torneo }}</h2>
                            <p class="mb-0">{{ $torneo->deporte_torneo }} - {{ $torneo->categoria_torneo }}</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-light text-dark fs-6">{{ $equipos->count() }} equipos</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="btn-group me-2" role="group">
                        <a href="{{ route('equipos.exportpdf', $torneo->id) }}" class="btn btn-info">
                            <i class="fas fa-file-pdf"></i> Lista de Equipos PDF
                        </a>
                    </div>
                    <div class="btn-group me-2" role="group">
                        <a href="{{ route('torneos.equipos.create', $torneo) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-magic"></i> Crear Equipo
                        </a>
                    </div>
                    <div class="btn-group me-2" role="group">
                        <a href="{{ route('torneos.generador', $torneo) }}" class="btn btn-warning">
                            <i class="fas fa-magic"></i> Generar Torneo
                        </a>
                    </div>
                    <div class="btn-group me-2" role="group">
                        <a href="{{ route('torneos.partidos.index', $torneo) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-magic"></i> Gestionar Partidos
                        </a>
                    </div>
                    <div class="btn-group me-2" role="group">
                        <a href="{{ route('torneos.grupos.index', $torneo) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-magic"></i> Gestionar Grupos
                        </a>
                    </div>
                    <div class="btn-group me-2" role="group">
                        <a href="{{ route('torneos.jornadas.index', $torneo) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-magic"></i> Gestionar Jornadas
                        </a>
                    </div>
                    <div class="btn-group" role="group">
                        <a href="{{ route('torneos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver a Torneos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Lista de Equipos -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-list"></i> Equipos Registrados</h4>
                </div>
                <div class="card-body">
                    @if($equipos->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Nombre</th>
                                        <th>Fundación</th>
                                        <th>Uniforme</th>
                                        <th>Jugadores</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($equipos as $index => $equipo)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><strong>{{ $equipo->nombre_equipo }}</strong></td>
                                            <td>{{ $equipo->fundacion_equipo ?? 'N/A' }}</td>
                                            <td>{{ $equipo->uniforme_equipo ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge bg-primary">{{ $equipo->jugadores->count() }}</span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('torneos.equipos.edit', [$torneo->id, $equipo->id]) }}" 
                                                       class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"> _ Editar _ Equipo</i>
                                                    </a>
                                                    <a href="{{ route('equipos.jugadores.index', $equipo->id) }}" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="fas fa-users"> _ Ver _ Jugadores</i>
                                                    </a>
                                                    <form action="{{ route('torneos.equipos.destroy', [$torneo->id, $equipo->id]) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('¿Eliminar equipo?')">
                                                            <i class="fas fa-trash"> _ Eliminar _ Equipo</i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <h5><i class="fas fa-info-circle"></i> No hay equipos registrados</h5>
                            <p>Registra al menos 2 equipos para poder generar el torneo.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- SECCIÓN A: TABLA DE POSICIONES -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-trophy"></i> Tabla de Posiciones</h4>
                    <a href="{{ route('torneos.reportes.posiciones-pdf', $torneo) }}" class="btn btn-success btn-sm">
                        <i class="fas fa-file-pdf"></i> Descargar PDF
                    </a>
                </div>
                <div class="card-body">
                    @php
                        // Calcular tabla de posiciones según el deporte
                        $tablaposiciones = [];
                        foreach($equipos as $equipo) {
                            $partidos = \App\Models\Partido::where(function($query) use ($equipo) {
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
                                    $gf += $setsA; $gc += $setsC; // Sets como goles
                                    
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
                    @endphp
                    
                    @if(count($tablaposiciones) > 0)
                        <!-- TABLA GENERAL -->
                        <h5><i class="fas fa-globe"></i> Clasificación General</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-sm table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Pos</th>
                                        <th>Equipo</th>
                                        <th>PJ</th>
                                        
                                        @if($torneo->deporte_torneo === 'Fútbol')
                                            <th>PG</th><th>PE</th><th>PP</th>
                                            <th>GF</th><th>GC</th><th>DG</th><th>PTS</th>
                                        @elseif($torneo->deporte_torneo === 'Básquetbol')
                                            <th>PG</th><th>PP</th><th>PV</th>
                                            <th>PPA</th><th>PPR</th><th>DIF</th>
                                        @elseif($torneo->deporte_torneo === 'Voleibol')
                                            <th>PG</th><th>PP</th><th>SF</th><th>SC</th>
                                            <th>PPF</th><th>PPC</th><th>DIF</th><th>PTS</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tablaposiciones as $index => $fila)
                                        <tr>
                                            <td><strong>{{ $index + 1 }}</strong></td>
                                            <td>{{ $fila['equipo'] }}</td>
                                            <td>{{ $fila['pj'] }}</td>
                                            
                                            @if($torneo->deporte_torneo === 'Fútbol')
                                                <td>{{ $fila['pg'] }}</td>
                                                <td>{{ $fila['pe'] }}</td>
                                                <td>{{ $fila['pp'] }}</td>
                                                <td>{{ $fila['gf'] }}</td>
                                                <td>{{ $fila['gc'] }}</td>
                                                <td>{{ $fila['dg'] }}</td>
                                                <td><strong>{{ $fila['pts'] }}</strong></td>
                                            @elseif($torneo->deporte_torneo === 'Básquetbol')
                                                <td>{{ $fila['pg'] }}</td>
                                                <td>{{ $fila['pp'] }}</td>
                                                <td><strong>.{{ str_pad((int)($fila['pv'] * 1000), 3, '0', STR_PAD_LEFT) }}</strong></td>
                                                <td>{{ $fila['ppa'] }}</td>
                                                <td>{{ $fila['ppr'] }}</td>
                                                <td>{{ $fila['dif'] }}</td>
                                            @elseif($torneo->deporte_torneo === 'Voleibol')
                                                <td>{{ $fila['pg'] }}</td>
                                                <td>{{ $fila['pp'] }}</td>
                                                <td>{{ $fila['gf'] }}</td>
                                                <td>{{ $fila['gc'] }}</td>
                                                <td>{{ $fila['ppa'] }}</td>
                                                <td>{{ $fila['ppr'] }}</td>
                                                <td>{{ $fila['dif'] }}</td>
                                                <td><strong>{{ $fila['pts'] }}</strong></td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- TABLAS POR GRUPO -->
                        @foreach($equiposPorGrupo as $nombreGrupo => $equiposGrupo)
                            @if(count($equiposGrupo) > 0)
                                @php
                                    // Ordenar equipos del grupo
                                    if($torneo->deporte_torneo === 'Básquetbol') {
                                        usort($equiposGrupo, function($a, $b) { return $b['pv'] <=> $a['pv']; });
                                    } else {
                                        usort($equiposGrupo, function($a, $b) { 
                                            if($b['pts'] === $a['pts']) return $b['dg'] <=> $a['dg'];
                                            return $b['pts'] <=> $a['pts']; 
                                        });
                                    }
                                @endphp
                                <h5><i class="fas fa-layer-group"></i> {{ $nombreGrupo }}</h5>
                                <div class="table-responsive mb-4">
                                    <table class="table table-sm table-striped">
                                        <thead class="table-info">
                                            <tr>
                                                <th>Pos</th>
                                                <th>Equipo</th>
                                                <th>PJ</th>
                                                
                                                @if($torneo->deporte_torneo === 'Fútbol')
                                                    <th>PG</th><th>PE</th><th>PP</th>
                                                    <th>GF</th><th>GC</th><th>DG</th><th>PTS</th>
                                                @elseif($torneo->deporte_torneo === 'Básquetbol')
                                                    <th>PG</th><th>PP</th><th>PV</th>
                                                    <th>PPA</th><th>PPR</th><th>DIF</th>
                                                @elseif($torneo->deporte_torneo === 'Voleibol')
                                                    <th>PG</th><th>PP</th><th>SF</th><th>SC</th>
                                                    <th>PPF</th><th>PPC</th><th>DIF</th><th>PTS</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($equiposGrupo as $index => $fila)
                                                <tr class="{{ $index == 0 ? 'table-warning' : '' }}">
                                                    <td><strong>{{ $index + 1 }}</strong></td>
                                                    <td>{{ $fila['equipo'] }}</td>
                                                    <td>{{ $fila['pj'] }}</td>
                                                    
                                                    @if($torneo->deporte_torneo === 'Fútbol')
                                                        <td>{{ $fila['pg'] }}</td>
                                                        <td>{{ $fila['pe'] }}</td>
                                                        <td>{{ $fila['pp'] }}</td>
                                                        <td>{{ $fila['gf'] }}</td>
                                                        <td>{{ $fila['gc'] }}</td>
                                                        <td>{{ $fila['dg'] }}</td>
                                                        <td><strong>{{ $fila['pts'] }}</strong></td>
                                                    @elseif($torneo->deporte_torneo === 'Básquetbol')
                                                        <td>{{ $fila['pg'] }}</td>
                                                        <td>{{ $fila['pp'] }}</td>
                                                        <td><strong>.{{ str_pad((int)($fila['pv'] * 1000), 3, '0', STR_PAD_LEFT) }}</strong></td>
                                                        <td>{{ $fila['ppa'] }}</td>
                                                        <td>{{ $fila['ppr'] }}</td>
                                                        <td>{{ $fila['dif'] }}</td>
                                                    @elseif($torneo->deporte_torneo === 'Voleibol')
                                                        <td>{{ $fila['pg'] }}</td>
                                                        <td>{{ $fila['pp'] }}</td>
                                                        <td>{{ $fila['gf'] }}</td>
                                                        <td>{{ $fila['gc'] }}</td>
                                                        <td>{{ $fila['ppa'] }}</td>
                                                        <td>{{ $fila['ppr'] }}</td>
                                                        <td>{{ $fila['dif'] }}</td>
                                                        <td><strong>{{ $fila['pts'] }}</strong></td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @endforeach
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> 
                            La tabla se actualiza de manera automática. 
                        </small>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No hay partidos finalizados para mostrar posiciones.
                        </div>
                    @endif
                </div>
            </div>

<!-- SECCIÓN B: TABLA DE GOLEADORES (Solo Fútbol) -->
@if($torneo->deporte_torneo === 'Fútbol')
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4><i class="fas fa-futbol"></i> Tabla de Goleadores</h4>
        <a href="{{ route('torneos.reportes.goleadores-pdf', $torneo) }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-pdf"></i> Descargar PDF
        </a>
    </div>
    <div class="card-body">
        @php
            $goleadores = \App\Models\Gol::join('jugadores', 'goles.jugador_id', '=', 'jugadores.id')
                                       ->join('equipos', 'jugadores.equipo_id', '=', 'equipos.id')
                                       ->join('partidos', 'goles.partido_id', '=', 'partidos.id')
                                       ->where('partidos.torneo_id', $torneo->id)
                                       ->where('goles.tipo_gol', '!=', 'Autogol') // EXCLUIR AUTOGOLES
                                       ->select('jugadores.nombre_jugador', 'jugadores.apellido_paterno', 'equipos.nombre_equipo',
                                               \DB::raw('COUNT(goles.id) as total_goles'),
                                               \DB::raw('SUM(CASE WHEN goles.tipo_gol = "Normal" THEN 1 ELSE 0 END) as goles_normales'),
                                               \DB::raw('SUM(CASE WHEN goles.tipo_gol = "Penal" THEN 1 ELSE 0 END) as penales'),
                                               \DB::raw('SUM(CASE WHEN goles.tipo_gol = "Tiro Libre" THEN 1 ELSE 0 END) as tiros_libres'))
                                       ->groupBy('jugadores.id', 'jugadores.nombre_jugador', 'jugadores.apellido_paterno', 'equipos.nombre_equipo')
                                       ->orderBy('total_goles', 'DESC')
                                       ->limit(10)
                                       ->get();
        @endphp
        
        @if($goleadores->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Pos</th>
                            <th>Jugador</th>
                            <th>Equipo</th>
                            <th>Goles</th>
                            <th>Normales</th>
                            <th>Penales</th>
                            <th>T. Libres</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($goleadores as $index => $goleador)
                            <tr>
                                <td>
                                    @if($index == 0)
                                        <i>- 1 -</i>
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </td>
                                <td><strong>{{ $goleador->nombre_jugador }} {{ $goleador->apellido_paterno }}</strong></td>
                                <td>{{ $goleador->nombre_equipo }}</td>
                                <td><span class="badge bg-success fs-6">{{ $goleador->total_goles }}</span></td>
                                <td>{{ $goleador->goles_normales }}</td>
                                <td>{{ $goleador->penales }}</td>
                                <td>{{ $goleador->tiros_libres }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <small class="text-muted">
                <i class="fas fa-info-circle"></i> 
                La tabla se actualiza de manera automática. 
            </small>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No hay goles registrados aún.
            </div>
        @endif
    </div>
</div>
@endif

            <!-- SECCIÓN C: TABLA DE PUNTUADORES (Básquetbol y Voleibol) -->
            @if($torneo->deporte_torneo !== 'Fútbol')
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-basketball-ball"></i> Tabla de Puntuadores</h4>
                    <a href="{{ route('torneos.reportes.puntuadores-pdf', $torneo) }}" class="btn btn-success btn-sm">
                        <i class="fas fa-file-pdf"></i> Descargar PDF
                    </a>
                </div>
                <div class="card-body">
                    @php
                        $puntuadores = \App\Models\PuntoAnotado::join('jugadores', 'puntos_anotados.jugador_id', '=', 'jugadores.id')
                                                            ->join('equipos', 'jugadores.equipo_id', '=', 'equipos.id')
                                                            ->join('partidos', 'puntos_anotados.partido_id', '=', 'partidos.id')
                                                            ->where('partidos.torneo_id', $torneo->id)
                                                            ->select('jugadores.nombre_jugador', 'jugadores.apellido_paterno', 'equipos.nombre_equipo',
                                                                   \DB::raw('SUM(puntos_anotados.puntos) as total_puntos'),
                                                                   \DB::raw('COUNT(puntos_anotados.id) as anotaciones'))
                                                            ->groupBy('jugadores.id', 'jugadores.nombre_jugador', 'jugadores.apellido_paterno', 'equipos.nombre_equipo')
                                                            ->orderBy('total_puntos', 'DESC')
                                                            ->limit(10)
                                                            ->get();
                    @endphp
                    
                    @if($puntuadores->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Pos</th>
                                        <th>Jugador</th>
                                        <th>Equipo</th>
                                        <th>Puntos</th>
                                        <th>Anotaciones</th>
                                        <th>Promedio</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($puntuadores as $index => $puntuador)
                                        <tr>
                                            <td>
                                                @if($index == 0)
                                                    <i>- 1 -</i>
                                                @else
                                                    {{ $index + 1 }}
                                                @endif
                                            </td>
                                            <td><strong>{{ $puntuador->nombre_jugador }} {{ $puntuador->apellido_paterno }}</strong></td>
                                            <td>{{ $puntuador->nombre_equipo }}</td>
                                            <td><span class="badge bg-primary fs-6">{{ $puntuador->total_puntos }}</span></td>
                                            <td>{{ $puntuador->anotaciones }}</td>
                                            <td>{{ round($puntuador->total_puntos / $puntuador->anotaciones, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        La tabla se actualiza de manera automática. 
                                    </small>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No hay puntos registrados aún.
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- SECCIÓN D: TABLA DE ASISTENCIAS (Todos los deportes) -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-hands-helping"></i> Tabla de Asistencias</h4>
                    <a href="{{ route('torneos.reportes.asistencias-pdf', $torneo) }}" class="btn btn-success btn-sm">
                        <i class="fas fa-file-pdf"></i> Descargar PDF
                    </a>
                </div>
                <div class="card-body">
                    @php
                        $asistidores = \App\Models\Asistencia::join('jugadores', 'asistencias.jugador_id', '=', 'jugadores.id')
                                                           ->join('equipos', 'jugadores.equipo_id', '=', 'equipos.id')
                                                           ->join('partidos', 'asistencias.partido_id', '=', 'partidos.id')
                                                           ->where('partidos.torneo_id', $torneo->id)
                                                           ->select('jugadores.nombre_jugador', 'jugadores.apellido_paterno', 'equipos.nombre_equipo',
                                                                   \DB::raw('COUNT(asistencias.id) as total_asistencias'),
                                                                   \DB::raw('SUM(CASE WHEN asistencias.tipo_asistencia = "Pase" THEN 1 ELSE 0 END) as pases'),
                                                                   \DB::raw('SUM(CASE WHEN asistencias.tipo_asistencia = "Centro" THEN 1 ELSE 0 END) as centros'),
                                                                   \DB::raw('SUM(CASE WHEN asistencias.tipo_asistencia = "Rebote" THEN 1 ELSE 0 END) as rebotes'))
                                                           ->groupBy('jugadores.id', 'jugadores.nombre_jugador', 'jugadores.apellido_paterno', 'equipos.nombre_equipo')
                                                           ->orderBy('total_asistencias', 'DESC')
                                                           ->limit(10)
                                                           ->get();
                    @endphp
                    
                    @if($asistidores->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Pos</th>
                                        <th>Jugador</th>
                                        <th>Equipo</th>
                                        <th>Asistencias</th>
                                        <th>Pases</th>
                                        <th>Centros</th>
                                        <th>Rebotes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($asistidores as $index => $asistidor)
                                        <tr>
                                            <td>
                                                @if($index == 0)
                                                    <i>- 1 -</i>
                                                @else
                                                    {{ $index + 1 }}
                                                @endif
                                            </td>
                                            <td><strong>{{ $asistidor->nombre_jugador }} {{ $asistidor->apellido_paterno }}</strong></td>
                                            <td>{{ $asistidor->nombre_equipo }}</td>
                                            <td><span class="badge bg-info fs-6">{{ $asistidor->total_asistencias }}</span></td>
                                            <td>{{ $asistidor->pases }}</td>
                                            <td>{{ $asistidor->centros }}</td>
                                            <td>{{ $asistidor->rebotes }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> 
                                La tabla se actualiza de manera automática. 
                            </small>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No hay asistencias registradas aún.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>