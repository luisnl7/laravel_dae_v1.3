<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de Puntuadores - {{ $torneo->nombre_torneo }}</title>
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
        .puntuador-1 { background-color: #ffd700; font-weight: bold; }
        .puntuador-2 { background-color: #c0c0c0; }
        .puntuador-3 { background-color: #cd7f32; }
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
        <h2>Tabla de Puntuadores</h2>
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
            <td><strong>Total Puntuadores:</strong></td>
            <td>{{ $puntuadores->count() }}</td>
            <td><strong>Fecha Reporte:</strong></td>
            <td>{{ now()->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Total Puntos:</strong></td>
            <td>{{ $puntuadores->sum('total_puntos') }}</td>
            <td><strong>Promedio por Jugador:</strong></td>
            <td>{{ $puntuadores->count() > 0 ? round($puntuadores->sum('total_puntos') / $puntuadores->count(), 2) : 0 }}</td>
        </tr>
    </table>

    @if($puntuadores->count() > 0)
        <table class="main-table">
            <thead>
                <tr>
                    <th>Pos</th>
                    <th>Dorsal</th>
                    <th>Jugador</th>
                    <th>Equipo</th>
                    <th>Total Puntos</th>
                    <th>Anotaciones</th>
                    <th>Promedio</th>
                    <th>Eficiencia</th>
                </tr>
            </thead>
            <tbody>
                @foreach($puntuadores as $index => $puntuador)
                    <tr class="{{ $index == 0 ? 'puntuador-1' : ($index == 1 ? 'puntuador-2' : ($index == 2 ? 'puntuador-3' : '')) }}">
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
                            @if($puntuador->dorsal_jugador)
                                #{{ $puntuador->dorsal_jugador }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="player-name">
                            <strong>{{ $puntuador->nombre_jugador }} {{ $puntuador->apellido_paterno }}</strong>
                        </td>
                        <td class="player-name">{{ $puntuador->nombre_equipo }}</td>
                        <td><strong>{{ $puntuador->total_puntos }}</strong></td>
                        <td>{{ $puntuador->anotaciones }}</td>
                        <td>{{ $puntuador->promedio }}</td>
                        <td>
                            @php
                                $eficiencia = $puntuador->anotaciones > 0 ? ($puntuador->total_puntos / $puntuador->anotaciones) * 10 : 0;
                            @endphp
                            {{ round($eficiencia, 1) }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="stats-summary">
            <h4>Análisis Estadístico:</h4>
            <table>
                <thead>
                    <tr>
                        <th>Métrica</th>
                        <th>Valor</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalPuntos = $puntuadores->sum('total_puntos');
                        $totalAnotaciones = $puntuadores->sum('anotaciones');
                        $mejorPromedio = $puntuadores->max('promedio');
                        $jugadorMasAnotaciones = $puntuadores->sortByDesc('anotaciones')->first();
                    @endphp
                    <tr>
                        <td>Puntos Totales</td>
                        <td><strong>{{ $totalPuntos }}</strong></td>
                        <td>Suma de todos los puntos anotados</td>
                    </tr>
                    <tr>
                        <td>Anotaciones Totales</td>
                        <td><strong>{{ $totalAnotaciones }}</strong></td>
                        <td>Número total de anotaciones registradas</td>
                    </tr>
                    <tr>
                        <td>Promedio General</td>
                        <td><strong>{{ $totalAnotaciones > 0 ? round($totalPuntos / $totalAnotaciones, 2) : 0 }}</strong></td>
                        <td>Puntos por anotación del torneo</td>
                    </tr>
                    <tr>
                        <td>Mejor Promedio Individual</td>
                        <td><strong>{{ $mejorPromedio }}</strong></td>
                        <td>Mayor promedio por jugador</td>
                    </tr>
                    @if($jugadorMasAnotaciones)
                    <tr>
                        <td>Más Anotaciones</td>
                        <td><strong>{{ $jugadorMasAnotaciones->anotaciones }}</strong></td>
                        <td>{{ $jugadorMasAnotaciones->nombre_jugador }} {{ $jugadorMasAnotaciones->apellido_paterno }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @if($torneo->deporte_torneo === 'Básquetbol')
            <div style="margin-top: 20px; font-size: 10px; color: #666;">
                <p><strong>Nota para Básquetbol:</strong> La eficiencia se calcula como (Total Puntos / Anotaciones) × 10</p>
                <p>Un jugador eficiente mantiene un promedio alto de puntos por anotación registrada.</p>
            </div>
        @elseif($torneo->deporte_torneo === 'Voleibol')
            <div style="margin-top: 20px; font-size: 10px; color: #666;">
                <p><strong>Nota para Voleibol:</strong> Los puntos representan las anotaciones directas del jugador.</p>
                <p>En voleibol, cada "kill" o punto directo se registra como una anotación individual.</p>
            </div>
        @endif

    @else
        <div style="text-align: center; margin: 50px 0; font-size: 16px; color: #666;">
            <p>No hay puntos registrados en este torneo de {{ $torneo->deporte_torneo }}.</p>
        </div>
    @endif

    <div class="footer">
        <p>Reporte generado el {{ now()->format('d/m/Y') }} a las {{ now()->format('H:i') }} hrs</p>
        <p>Sistema de Gestión de Torneos Deportivos</p>
    </div>
</body>
</html>