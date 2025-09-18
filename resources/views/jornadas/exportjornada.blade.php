<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Jornada - {{ $jornada->nombre_jornada }}</title>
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
            <img src="{{ public_path('images/banner_09.png') }}" class="banner">
        </div>
        <br>
        <br>
        <div class="date">Generado el: {{ date('d/m/Y') }}</div>


        

    <div class="jornada-header">
        <h3>Jornada {{ $jornada->numero_jornada }}:
        <p><strong>Fecha:</strong> {{ $jornada->fecha_inicio->format('d/m/Y') }} 
           @if($jornada->fecha_fin != $jornada->fecha_inicio)
           al {{ $jornada->fecha_fin->format('d/m/Y') }}
           @endif
        </p>
        <p><strong>Estado:</strong> {{ $jornada->status }} | 
           <strong>Partidos:</strong> {{ $jornada->partidos->count() }}</p>
    </div>

    @if($jornada->partidos->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Grupo</th>
                <th>Local</th>
                <th>Visitante</th>
                <th>Fecha/Hora</th>
                <th>Resultado</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jornada->partidos as $index => $partido)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    @if($partido->grupo)
                        {{ $partido->grupo->nombre_grupo }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($partido->equipoLocal)
                        {{ $partido->equipoLocal->nombre_equipo }}
                    @else
                        Equipo no disponible
                    @endif
                </td>
                <td>
                    @if($partido->equipoVisitante)
                        {{ $partido->equipoVisitante->nombre_equipo }}
                    @else
                        Equipo no disponible
                    @endif
                </td>
                <td>
                    @if($partido->fecha_partido)
                        {{ $partido->fecha_partido->format('d/m/Y') }}
                        @if($partido->hora_partido)
                            {{ $partido->hora_partido }}
                        @endif
                    @else
                        -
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
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="alert alert-info">
        <p>No hay partidos programados para esta jornada.</p>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <img src="{{ public_path('images/footer.png') }}" class="footer-img">
    </div>
</body>
</html>