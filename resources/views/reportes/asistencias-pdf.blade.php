<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de Asistencias - {{ $torneo->nombre_torneo }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; color: #333; }
        .header h2 { margin: 5px 0; color: #666; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px; border-bottom: 1px solid #ddd; }
        .main-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .main-table th, .main-table td { 
            border: 1px solid #333; 
            padding: 8px; 
            text-align: center; 
        }
        .main-table th { 
            background-color: #f0f0f0; 
            font-weight: bold; 
        }
        .asistidor-1 { background-color: #ffd700; font-weight: bold; }
        .asistidor-2 { background-color: #c0c0c0; }
        .asistidor-3 { background-color: #cd7f32; }
        .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #666; }
        .stats-summary { margin-top: 20px; }
        .stats-summary table { width: 100%; border-collapse: collapse; }
        .stats-summary th, .stats-summary td { 
            border: 1px solid #ddd; 
            padding: 4px; 
            text-align: center; 
        }
        .stats-summary th { background-color: #f9f9f9; }
        .player-name { text-align: left !important; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $torneo->nombre_torneo }}</h1>
        <h2>Tabla de Asistencias</h2>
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
            <td><strong>Total Asistidores:</strong></td>
            <td>{{ $asistidores->count() }}</td>
            <td><strong>Fecha Reporte:</strong></td>
            <td>{{ now()->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Total Asistencias:</strong></td>
            <td>{{ $asistidores->sum('total_asistencias') }}</td>
            <td><strong>Promedio por Jugador:</strong></td>
            <td>{{ $asistidores->count() > 0 ? round($asistidores->sum('total_asistencias') / $asistidores->count(), 2) : 0 }}</td>
        </tr>
    </table>

    @if($asistidores->count() > 0)
        <table class="main-table">
            <thead>
                <tr>
                    <th>Pos</th>
                    <th>Dorsal</th>
                    <th>Jugador</th>
                    <th>Equipo</th>
                    <th>Total Asist.</th>
                    
                    @if($torneo->deporte_torneo === 'Fútbol')
                        <th>Pases</th>
                        <th>Centros</th>
                        <th>Rebotes</th>
                    @elseif($torneo->deporte_torneo === 'Básquetbol')
                        <th>Pases</th>
                        <th>Pantallas</th>
                        <th>Rebotes Of.</th>
                    @elseif($torneo->deporte_torneo === 'Voleibol')
                        <th>Levantadas</th>
                        <th>Recepciones</th>
                        <th>Digs</th>
                    @endif
                    
                    <th>Otros</th>
                </tr>
            </thead>
            <tbody>
                @foreach($asistidores as $index => $asistidor)
                    <tr class="{{ $index == 0 ? 'asistidor-1' : ($index == 1 ? 'asistidor-2' : ($index == 2 ? 'asistidor-3' : '')) }}">
                        <td>
                            <strong>
                                @if($index == 0)
                                    1
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </strong>
                        </td>
                        <td>
                            @if($asistidor->dorsal_jugador)
                                #{{ $asistidor->dorsal_jugador }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="player-name">
                            <strong>{{ $asistidor->nombre_jugador }} {{ $asistidor->apellido_paterno }}</strong>
                        </td>
                        <td class="player-name">{{ $asistidor->nombre_equipo }}</td>
                        <td><strong>{{ $asistidor->total_asistencias }}</strong></td>
                        
                        @if($torneo->deporte_torneo === 'Fútbol')
                            <td>{{ $asistidor->pases }}</td>
                            <td>{{ $asistidor->centros }}</td>
                            <td>{{ $asistidor->rebotes }}</td>
                        @elseif($torneo->deporte_torneo === 'Básquetbol')
                            <td>{{ $asistidor->pases }}</td>
                            <td>{{ $asistidor->centros }}</td> {{-- Pantallas --}}
                            <td>{{ $asistidor->rebotes }}</td>
                        @elseif($torneo->deporte_torneo === 'Voleibol')
                            <td>{{ $asistidor->levantadas }}</td>
                            <td>{{ $asistidor->centros }}</td> {{-- Recepciones --}}
                            <td>{{ $asistidor->rebotes }}</td> {{-- Digs --}}
                        @endif
                        
                        <td>
                            {{ $asistidor->total_asistencias - ($asistidor->pases + $asistidor->centros + $asistidor->rebotes + $asistidor->levantadas) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="stats-summary">
            <h4>Análisis por Tipo de Asistencia:</h4>
            <table>
                <thead>
                    <tr>
                        <th>Tipo de Asistencia</th>
                        <th>Cantidad</th>
                        <th>Porcentaje</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalAsistencias = $asistidores->sum('total_asistencias');
                        $totalPases = $asistidores->sum('pases');
                        $totalCentros = $asistidores->sum('centros');
                        $totalRebotes = $asistidores->sum('rebotes');
                        $totalLevantadas = $asistidores->sum('levantadas');
                    @endphp
                    
                    @if($torneo->deporte_torneo === 'Fútbol')
                        <tr>
                            <td>Pases</td>
                            <td>{{ $totalPases }}</td>
                            <td>{{ $totalAsistencias > 0 ? round(($totalPases / $totalAsistencias) * 100, 1) : 0 }}%</td>
                            <td>Pases directos que resultaron en gol</td>
                        </tr>
                        <tr>
                            <td>Centros</td>
                            <td>{{ $totalCentros }}</td>
                            <td>{{ $totalAsistencias > 0 ? round(($totalCentros / $totalAsistencias) * 100, 1) : 0 }}%</td>
                            <td>Centros desde las bandas</td>
                        </tr>
                        <tr>
                            <td>Rebotes</td>
                            <td>{{ $totalRebotes }}</td>
                            <td>{{ $totalAsistencias > 0 ? round(($totalRebotes / $totalAsistencias) * 100, 1) : 0 }}%</td>
                            <td>Rechaces que terminaron en gol</td>
                        </tr>
                    @elseif($torneo->deporte_torneo === 'Básquetbol')
                        <tr>
                            <td>Pases</td>
                            <td>{{ $totalPases }}</td>
                            <td>{{ $totalAsistencias > 0 ? round(($totalPases / $totalAsistencias) * 100, 1) : 0 }}%</td>
                            <td>Pases directos para anotación</td>
                        </tr>
                        <tr>
                            <td>Pantallas</td>
                            <td>{{ $totalCentros }}</td>
                            <td>{{ $totalAsistencias > 0 ? round(($totalCentros / $totalAsistencias) * 100, 1) : 0 }}%</td>
                            <td>Pantallas que liberaron al anotador</td>
                        </tr>
                        <tr>
                            <td>Rebotes Ofensivos</td>
                            <td>{{ $totalRebotes }}</td>
                            <td>{{ $totalAsistencias > 0 ? round(($totalRebotes / $totalAsistencias) * 100, 1) : 0 }}%</td>
                            <td>Rebotes ofensivos que generaron puntos</td>
                        </tr>
                    @elseif($torneo->deporte_torneo === 'Voleibol')
                        <tr>
                            <td>Levantadas</td>
                            <td>{{ $totalLevantadas }}</td>
                            <td>{{ $totalAsistencias > 0 ? round(($totalLevantadas / $totalAsistencias) * 100, 1) : 0 }}%</td>
                            <td>Levantadas para ataque efectivo</td>
                        </tr>
                        <tr>
                            <td>Recepciones</td>
                            <td>{{ $totalCentros }}</td>
                            <td>{{ $totalAsistencias > 0 ? round(($totalCentros / $totalAsistencias) * 100, 1) : 0 }}%</td>
                            <td>Recepciones de saque perfectas</td>
                        </tr>
                        <tr>
                            <td>Digs</td>
                            <td>{{ $totalRebotes }}</td>
                            <td>{{ $totalAsistencias > 0 ? round(($totalRebotes / $totalAsistencias) * 100, 1) : 0 }}%</td>
                            <td>Defensas que iniciaron contraataque</td>
                        </tr>
                    @endif
                    
                    <tr style="font-weight: bold; background-color: #f0f0f0;">
                        <td>TOTAL</td>
                        <td>{{ $totalAsistencias }}</td>
                        <td>100%</td>
                        <td>Todas las asistencias registradas</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            <h4>Jugadores Más Colaborativos:</h4>
            <table class="stats-summary">
                <thead>
                    <tr>
                        <th>Jugador</th>
                        <th>Equipo</th>
                        <th>Asistencias</th>
                        <th>Colaboración</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($asistidores->take(5) as $top)
                        <tr>
                            <td class="player-name">{{ $top->nombre_jugador }} {{ $top->apellido_paterno }}</td>
                            <td class="player-name">{{ $top->nombre_equipo }}</td>
                            <td>{{ $top->total_asistencias }}</td>
                            <td>
                                @php
                                    $colaboracion = $totalAsistencias > 0 ? ($top->total_asistencias / $totalAsistencias) * 100 : 0;
                                @endphp
                                {{ round($colaboracion, 1) }}%
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else
        <div style="text-align: center; margin: 50px 0; font-size: 16px; color: #666;">
            <p>No hay asistencias registradas en este torneo de {{ $torneo->deporte_torneo }}.</p>
            <p style="font-size: 12px; margin-top: 10px;">
                Las asistencias se registran cuando un jugador realiza un pase directo que resulta en 
                {{ $torneo->deporte_torneo === 'Fútbol' ? 'gol' : 'puntos' }}.
            </p>
        </div>
    @endif

    <div class="footer">
        <p>Reporte generado el {{ now()->format('d/m/Y') }} a las {{ now()->format('H:i') }} hrs</p>
        <p>Sistema de Gestión de Torneos Deportivos</p>
        <p style="margin-top: 5px; font-style: italic;">
            "El trabajo en equipo hace que el sueño funcione" - Las asistencias reflejan la colaboración en el juego
        </p>
    </div>
</body>
</html>