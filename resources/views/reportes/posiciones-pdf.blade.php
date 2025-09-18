<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de Posiciones - {{ $torneo->nombre_torneo }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; color: #333; }
        .header h2 { margin: 5px 0; color: #666; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px; border-bottom: 1px solid #ddd; }
        .main-table { width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 30px; }
        .main-table th, .main-table td { 
            border: 1px solid #333; 
            padding: 8px; 
            text-align: center; 
        }
        .main-table th { 
            background-color: #f0f0f0; 
            font-weight: bold; 
        }
        .position-1 { background-color: #fff3cd; font-weight: bold; }
        .position-2 { background-color: #d1ecf1; }
        .position-3 { background-color: #f8d7da; }
        .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #666; }
        .legend { margin-top: 20px; font-size: 10px; }
        .legend table { width: 100%; border-collapse: collapse; }
        .legend th, .legend td { 
            border: 1px solid #ddd; 
            padding: 4px; 
            text-align: left; 
        }
        .legend th { background-color: #f9f9f9; }
        .group-header { 
            background-color: #007bff; 
            color: white; 
            padding: 10px; 
            margin: 20px 0 10px 0; 
            text-align: center; 
            font-weight: bold; 
        }
        .general-header { 
            background-color: #28a745; 
            color: white; 
            padding: 10px; 
            margin: 20px 0 10px 0; 
            text-align: center; 
            font-weight: bold; 
        }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $torneo->nombre_torneo }}</h1>
        <h2>Tabla de Posiciones</h2>
        <p>{{ $torneo->deporte_torneo }} - {{ $torneo->categoria_torneo }}</p>
    </div>

    <table class="info-table">
        <tr>
            <td><strong>Deporte:</strong></td>
            <td>{{ $torneo->deporte_torneo }}</td>
            <td><strong>Categoría:</strong></td>
            <td>{{ $torneo->categoria_torneo }}</td>
        </tr>
        <tr>
            <td><strong>Fecha Inicio:</strong></td>
            <td>{{ $torneo->fecha_inicio->format('d/m/Y') }}</td>
            <td><strong>Estado:</strong></td>
            <td>{{ $torneo->status_torneo }}</td>
        </tr>
        <tr>
            <td><strong>Total Equipos:</strong></td>
            <td>{{ count($tablaposiciones) }}</td>
            <td><strong>Fecha Reporte:</strong></td>
            <td>{{ now()->format('d/m/Y H:i') }}</td>
        </tr>
    </table>

    <!-- CLASIFICACIÓN GENERAL -->
    <div class="general-header">
        CLASIFICACIÓN GENERAL
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th>Pos</th>
                <th>Equipo</th>
                <th>PJ</th>
                
                @if($torneo->deporte_torneo === 'Fútbol')
                    <th>PG</th>
                    <th>PE</th>
                    <th>PP</th>
                    <th>GF</th>
                    <th>GC</th>
                    <th>DG</th>
                    <th>PTS</th>
                @elseif($torneo->deporte_torneo === 'Básquetbol')
                    <th>PG</th>
                    <th>PP</th>
                    <th>PV</th>
                    <th>PPA</th>
                    <th>PPR</th>
                    <th>DIF</th>
                @elseif($torneo->deporte_torneo === 'Voleibol')
                    <th>PG</th>
                    <th>PP</th>
                    <th>SF</th>
                    <th>SC</th>
                    <th>PPF</th>
                    <th>PPC</th>
                    <th>DIF</th>
                    <th>PTS</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($tablaposiciones as $index => $fila)
                <tr class="{{ $index == 0 ? 'position-1' : ($index == 1 ? 'position-2' : ($index == 2 ? 'position-3' : '')) }}">
                    <td><strong>{{ $index + 1 }}</strong></td>
                    <td style="text-align: left;"><strong>{{ $fila['equipo'] }}</strong></td>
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

    <!-- CLASIFICACIONES POR GRUPO -->
    @if(isset($equiposPorGrupo) && count($equiposPorGrupo) > 0)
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
                
                <div class="group-header">
                    {{ $nombreGrupo }}
                </div>

                <table class="main-table">
                    <thead>
                        <tr>
                            <th>Pos</th>
                            <th>Equipo</th>
                            <th>PJ</th>
                            
                            @if($torneo->deporte_torneo === 'Fútbol')
                                <th>PG</th>
                                <th>PE</th>
                                <th>PP</th>
                                <th>GF</th>
                                <th>GC</th>
                                <th>DG</th>
                                <th>PTS</th>
                            @elseif($torneo->deporte_torneo === 'Básquetbol')
                                <th>PG</th>
                                <th>PP</th>
                                <th>PV</th>
                                <th>PPA</th>
                                <th>PPR</th>
                                <th>DIF</th>
                            @elseif($torneo->deporte_torneo === 'Voleibol')
                                <th>PG</th>
                                <th>PP</th>
                                <th>SF</th>
                                <th>SC</th>
                                <th>PPF</th>
                                <th>PPC</th>
                                <th>DIF</th>
                                <th>PTS</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($equiposGrupo as $index => $fila)
                            <tr class="{{ $index == 0 ? 'position-1' : '' }}">
                                <td><strong>{{ $index + 1 }}</strong></td>
                                <td style="text-align: left;"><strong>{{ $fila['equipo'] }}</strong></td>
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
            @endif
        @endforeach
    @endif

    <div class="legend">
        <h4>Leyenda:</h4>
        <table>
            <thead>
                <tr>
                    <th>Abreviatura</th>
                    <th>Significado</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>PJ</td><td>Partidos Jugados</td></tr>
                <tr><td>PG</td><td>Partidos Ganados</td></tr>
                @if($torneo->deporte_torneo === 'Fútbol')
                    <tr><td>PE</td><td>Partidos Empatados</td></tr>
                    <tr><td>PP</td><td>Partidos Perdidos</td></tr>
                    <tr><td>GF</td><td>Goles a Favor</td></tr>
                    <tr><td>GC</td><td>Goles en Contra</td></tr>
                    <tr><td>DG</td><td>Diferencia de Goles</td></tr>
                    <tr><td>PTS</td><td>Puntos</td></tr>
                @elseif($torneo->deporte_torneo === 'Básquetbol')
                    <tr><td>PP</td><td>Partidos Perdidos</td></tr>
                    <tr><td>PV</td><td>Porcentaje de Victorias (formato NBA)</td></tr>
                    <tr><td>PPA</td><td>Puntos Anotados</td></tr>
                    <tr><td>PPR</td><td>Puntos Recibidos</td></tr>
                    <tr><td>DIF</td><td>Diferencia de Puntos</td></tr>
                @elseif($torneo->deporte_torneo === 'Voleibol')
                    <tr><td>PP</td><td>Partidos Perdidos</td></tr>
                    <tr><td>SF</td><td>Sets a Favor</td></tr>
                    <tr><td>SC</td><td>Sets en Contra</td></tr>
                    <tr><td>PPF</td><td>Puntos a Favor</td></tr>
                    <tr><td>PPC</td><td>Puntos en Contra</td></tr>
                    <tr><td>DIF</td><td>Diferencia de Puntos</td></tr>
                    <tr><td>PTS</td><td>Puntos</td></tr>
                @endif
            </tbody>
        </table>
        
        @if($torneo->deporte_torneo === 'Básquetbol')
            <p style="margin-top: 10px; font-style: italic;">
                <strong>Nota:</strong> El Porcentaje de Victorias (PV) se muestra en formato NBA (ej: .750 = 75% victorias)
            </p>
        @endif
    </div>

    <div class="footer">
        <p>Reporte generado el {{ now()->format('d/m/Y') }} a las {{ now()->format('H:i') }} hrs</p>
        <p>Sistema de Gestión de Torneos Deportivos</p>
    </div>
</body>
</html>