<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de Goleadores - {{ $torneo->nombre_torneo }}</title>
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
        .goleador-1 { background-color: #ffd700; font-weight: bold; }
        .goleador-2 { background-color: #c0c0c0; }
        .goleador-3 { background-color: #cd7f32; }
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
        <h2>Tabla de Goleadores</h2>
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
            <td><strong>Total Goleadores:</strong></td>
            <td>{{ $goleadores->count() }}</td>
            <td><strong>Fecha Reporte:</strong></td>
            <td>{{ now()->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Total Goles:</strong></td>
            <td>{{ $goleadores->sum('total_goles') }}</td>
            <td><strong>Promedio por Jugador:</strong></td>
            <td>{{ $goleadores->count() > 0 ? round($goleadores->sum('total_goles') / $goleadores->count(), 2) : 0 }}</td>
        </tr>
    </table>

    @if($goleadores->count() > 0)
        <table class="main-table">
            <thead>
                <tr>
                    <th>Pos</th>
                    <th>Dorsal</th>
                    <th>Jugador</th>
                    <th>Equipo</th>
                    <th>Total Goles</th>
                    <th>Normales</th>
                    <th>Penales</th>
                    <th>T. Libres</th>
                    <th>Autogoles</th>
                </tr>
            </thead>
            <tbody>
                @foreach($goleadores as $index => $goleador)
                    <tr class="{{ $index == 0 ? 'goleador-1' : ($index == 1 ? 'goleador-2' : ($index == 2 ? 'goleador-3' : '')) }}">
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
                            @if($goleador->dorsal_jugador)
                                #{{ $goleador->dorsal_jugador }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="player-name">
                            <strong>{{ $goleador->nombre_jugador }} {{ $goleador->apellido_paterno }}</strong>
                        </td>
                        <td class="player-name">{{ $goleador->nombre_equipo }}</td>
                        <td><strong>{{ $goleador->total_goles }}</strong></td>
                        <td>{{ $goleador->goles_normales }}</td>
                        <td>{{ $goleador->penales }}</td>
                        <td>{{ $goleador->tiros_libres }}</td>
                        <td>{{ $goleador->autogoles }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="stats-summary">
            <h4>Resumen Estadístico:</h4>
            <table>
                <thead>
                    <tr>
                        <th>Tipo de Gol</th>
                        <th>Cantidad</th>
                        <th>Porcentaje</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalGoles = $goleadores->sum('total_goles');
                        $totalNormales = $goleadores->sum('goles_normales');
                        $totalPenales = $goleadores->sum('penales');
                        $totalLibres = $goleadores->sum('tiros_libres');
                        $totalAutogoles = $goleadores->sum('autogoles');
                    @endphp
                    <tr>
                        <td>Goles Normales</td>
                        <td>{{ $totalNormales }}</td>
                        <td>{{ $totalGoles > 0 ? round(($totalNormales / $totalGoles) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td>Penales</td>
                        <td>{{ $totalPenales }}</td>
                        <td>{{ $totalGoles > 0 ? round(($totalPenales / $totalGoles) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td>Tiros Libres</td>
                        <td>{{ $totalLibres }}</td>
                        <td>{{ $totalGoles > 0 ? round(($totalLibres / $totalGoles) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td>Autogoles</td>
                        <td>{{ $totalAutogoles }}</td>
                        <td>{{ $totalGoles > 0 ? round(($totalAutogoles / $totalGoles) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr style="font-weight: bold; background-color: #f0f0f0;">
                        <td>TOTAL</td>
                        <td>{{ $totalGoles }}</td>
                        <td>100%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <div style="text-align: center; margin: 50px 0; font-size: 16px; color: #666;">
            <p>No hay goles registrados en este torneo.</p>
        </div>
    @endif

    <div class="footer">
        <p>Reporte generado el {{ now()->format('d/m/Y') }} a las {{ now()->format('H:i') }} hrs</p>
        <p>Sistema de Gestión de Torneos Deportivos</p>
    </div>
</body>
</html>