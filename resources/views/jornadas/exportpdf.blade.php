<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Jornadas por Equipo - {{ $torneo->nombre_torneo }}</title>
    <style>
        @page {
            margin: 100px 25px; /* header y footer */
            size: portrait; /* vertical */
        }
        
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
            margin: 0; 
            padding: 0; 
        }
        
        .header {
            position: fixed;
            top: -80px;
            left: 0;
            right: 0;
            height: 80px;
            text-align: center;
        }
        
        .footer {
            position: fixed;
            bottom: -68px;
            left: 0;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .footer-img {
            width: 100%;
            max-height: 90px;
            object-fit: contain;
            margin-top: 115px;
        }

        .content {
            margin-top: 130px;    
            margin-bottom: 40px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        
        .banner {
            display: block;
            width: 100%;          
            height: auto;         
            object-fit: contain;  
            margin: 0;
            padding: 0;
        }
        
        .title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .date {
            font-size: 10px;
            color: #666;
        }

        .logo { max-width: 150px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .page-break { page-break-after: always; }
        .bg-success { background-color: #d4edda; }
        .bg-warning { background-color: #fff3cd; }
        .bg-danger { background-color: #f8d7da; }
    </style>
</head>
<body>
    <div class="content">
        <div class="header">
            <img src="{{ public_path('images/banner_10.png') }}" class="banner">
        </div>
        <br>
        <br>
        <div class="date">Generado el: {{ date('d/m/Y') }}</div>

        @php
            // Obtener todos los equipos del torneo
            $equipos = $torneo->equipos;
        @endphp

        @foreach($equipos as $equipo)
        <h3>Equipo: {{ $equipo->nombre_equipo }}</h3>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Jornada</th>
                    <th>Fecha</th>
                    <th>Local</th>
                    <th>Visitante</th>
                    <th>Resultado</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jornadas as $jornada)
                    @php
                        $partido = $jornada->partidos->first(function($partido) use ($equipo) {
                            return $partido->equipo_local_id == $equipo->id || $partido->equipo_visitante_id == $equipo->id;
                        });
                    @endphp
                    
                    <tr>
                        <td>Jornada {{ $jornada->numero_jornada }}</td>
                        <td>{{ $jornada->fecha_inicio->format('d/m/Y') }}</td>
                        
                        @if($partido)
                            <td>
                                @if($partido->equipoLocal)
                                    {{ $partido->equipoLocal->nombre_equipo }}
                                    @if($partido->equipo_local_id == $equipo->id) <strong>(Local)</strong> @endif
                                @else
                                    Equipo no disponible
                                @endif
                            </td>
                            <td>
                                @if($partido->equipoVisitante)
                                    {{ $partido->equipoVisitante->nombre_equipo }}
                                    @if($partido->equipo_visitante_id == $equipo->id) <strong>(Visitante)</strong> @endif
                                @else
                                    Equipo no disponible
                                @endif
                            </td>
                            <td class="text-center">
                                @if($partido->goles_local !== null && $partido->goles_visitante !== null)
                                    {{ $partido->goles_local }} - {{ $partido->goles_visitante }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                @if($partido->estado_partido == 'Finalizado')
                                    <span class="bg-success">Finalizado</span>
                                @elseif($partido->estado_partido == 'En Juego')
                                    <span class="bg-warning">En Juego</span>
                                @else
                                    <span class="bg-danger">Pendiente</span>
                                @endif
                            </td>
                        @else
                            <td colspan="4" class="text-center">- Sin partido -</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if(!$loop->last)
        <div class="page-break"></div>
        @endif
        @endforeach
    </div>

    <!-- Footer -->
    <div class="footer">
        <img src="{{ public_path('images/footer.png') }}" class="footer-img">
    </div>
</body>
</html>